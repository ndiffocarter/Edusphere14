<?php
/**
 * Contrôleur Sessions en Direct Étudiant
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers\Student;

use App\Controllers\Controller;
use App\Models\LiveSession;
use App\Models\Enrollment;

class LiveSessionController extends Controller {
    private LiveSession $sessionModel;
    private Enrollment $enrollmentModel;

    public function __construct() {
        $this->sessionModel = new LiveSession();
        $this->enrollmentModel = new Enrollment();
    }

    /**
     * Liste des sessions disponibles pour l'étudiant
     */
    public function index(): void {
        require_role('student');

        $userId = current_user()['id'];
        $db = \Database::getInstance();
        
        // Sessions des cours auxquels l'étudiant est inscrit
        $enrolledSessions = $db->fetchAll(
            "SELECT ls.*, c.title as course_title, c.thumbnail_url,
                    p.full_name as professor_name, p.avatar_url as professor_avatar,
                    (SELECT COUNT(*) FROM session_participants WHERE session_id = ls.id) as participants_count,
                    EXISTS(SELECT 1 FROM session_participants WHERE session_id = ls.id AND user_id = :user_id) as is_registered
             FROM live_sessions ls
             JOIN courses c ON ls.course_id = c.id
             JOIN profiles p ON ls.professor_id = p.id
             JOIN enrollments e ON e.course_id = c.id AND e.student_id = :user_id2
             WHERE ls.status IN ('scheduled', 'live')
             AND ls.scheduled_at > NOW() - INTERVAL 2 HOUR
             ORDER BY ls.scheduled_at ASC",
            ['user_id' => $userId, 'user_id2' => $userId]
        );

        // Sessions publiques (sans cours associé)
        $publicSessions = $db->fetchAll(
            "SELECT ls.*, p.full_name as professor_name, p.avatar_url as professor_avatar,
                    (SELECT COUNT(*) FROM session_participants WHERE session_id = ls.id) as participants_count,
                    EXISTS(SELECT 1 FROM session_participants WHERE session_id = ls.id AND user_id = :user_id) as is_registered
             FROM live_sessions ls
             JOIN profiles p ON ls.professor_id = p.id
             WHERE ls.course_id IS NULL
             AND ls.status IN ('scheduled', 'live')
             AND ls.scheduled_at > NOW() - INTERVAL 2 HOUR
             ORDER BY ls.scheduled_at ASC",
            ['user_id' => $userId]
        );

        // Mes inscriptions à des sessions
        $myRegistrations = $db->fetchAll(
            "SELECT ls.*, c.title as course_title, p.full_name as professor_name,
                    sp.created_at as registered_at
             FROM session_participants sp
             JOIN live_sessions ls ON sp.session_id = ls.id
             LEFT JOIN courses c ON ls.course_id = c.id
             JOIN profiles p ON ls.professor_id = p.id
             WHERE sp.user_id = :user_id
             AND ls.status IN ('scheduled', 'live')
             ORDER BY ls.scheduled_at ASC",
            ['user_id' => $userId]
        );

        $this->view('student.live-sessions', [
            'enrolledSessions' => $enrolledSessions,
            'publicSessions' => $publicSessions,
            'myRegistrations' => $myRegistrations
        ]);
    }

    /**
     * S'inscrire à une session
     */
    public function register(string $sessionId): void {
        require_role('student');

        $userId = current_user()['id'];
        $db = \Database::getInstance();
        
        $session = $db->fetchOne(
            "SELECT ls.*, c.id as course_id
             FROM live_sessions ls
             LEFT JOIN courses c ON ls.course_id = c.id
             WHERE ls.id = :id AND ls.status = 'scheduled'",
            ['id' => $sessionId]
        );

        if (!$session) {
            $this->redirect('/student/live-sessions', ['error' => 'Session non trouvée.']);
        }

        // Vérifier si la session est liée à un cours
        if ($session['course_id']) {
            // Vérifier l'inscription au cours
            if (!$this->enrollmentModel->isEnrolled($session['course_id'], $userId)) {
                $this->redirect('/student/live-sessions', ['error' => 'Vous devez être inscrit au cours pour participer.']);
            }
        }

        // Vérifier le nombre max de participants
        if ($session['max_participants']) {
            $currentCount = $db->fetchOne(
                "SELECT COUNT(*) as count FROM session_participants WHERE session_id = :session_id",
                ['session_id' => $sessionId]
            )['count'];

            if ($currentCount >= $session['max_participants']) {
                $this->redirect('/student/live-sessions', ['error' => 'Cette session est complète.']);
            }
        }

        // Vérifier si déjà inscrit
        $existing = $db->fetchOne(
            "SELECT id FROM session_participants WHERE session_id = :session_id AND user_id = :user_id",
            ['session_id' => $sessionId, 'user_id' => $userId]
        );

        if ($existing) {
            $this->redirect('/student/live-sessions', ['error' => 'Vous êtes déjà inscrit à cette session.']);
        }

        $participantId = $this->generateUUID();
        $db->insert('session_participants', [
            'id' => $participantId,
            'session_id' => $sessionId,
            'user_id' => $userId
        ]);

        // Créer un rappel
        $reminderId = $this->generateUUID();
        $db->insert('session_reminders', [
            'id' => $reminderId,
            'session_id' => $sessionId,
            'user_id' => $userId,
            'remind_before_minutes' => 30,
            'notified' => false
        ]);

        $this->redirect('/student/live-sessions', ['success' => 'Inscription confirmée ! Vous recevrez un rappel.']);
    }

    /**
     * Se désinscrire d'une session
     */
    public function unregister(string $sessionId): void {
        require_role('student');

        $userId = current_user()['id'];
        $db = \Database::getInstance();
        
        $db->delete('session_participants', 
            'session_id = :session_id AND user_id = :user_id',
            ['session_id' => $sessionId, 'user_id' => $userId]
        );

        $db->delete('session_reminders',
            'session_id = :session_id AND user_id = :user_id',
            ['session_id' => $sessionId, 'user_id' => $userId]
        );

        $this->redirect('/student/live-sessions', ['success' => 'Désinscription effectuée.']);
    }

    /**
     * Rejoindre une session
     */
    public function join(string $sessionId): void {
        require_role('student');

        $userId = current_user()['id'];
        $db = \Database::getInstance();
        
        $session = $db->fetchOne(
            "SELECT ls.*, p.full_name as professor_name
             FROM live_sessions ls
             JOIN profiles p ON ls.professor_id = p.id
             WHERE ls.id = :id",
            ['id' => $sessionId]
        );

        if (!$session) {
            $this->redirect('/student/live-sessions', ['error' => 'Session non trouvée.']);
        }

        // Vérifier l'inscription
        $registration = $db->fetchOne(
            "SELECT id FROM session_participants WHERE session_id = :session_id AND user_id = :user_id",
            ['session_id' => $sessionId, 'user_id' => $userId]
        );

        if (!$registration) {
            $this->redirect('/student/live-sessions', ['error' => 'Vous devez être inscrit pour rejoindre.']);
        }

        // Vérifier que la session est en cours ou sur le point de commencer
        $scheduledTime = strtotime($session['scheduled_at']);
        $now = time();
        $minutesBefore = 10;

        if ($session['status'] !== 'live' && $now < ($scheduledTime - ($minutesBefore * 60))) {
            $this->redirect('/student/live-sessions', ['error' => 'La session n\'a pas encore commencé.']);
        }

        if ($session['status'] === 'ended') {
            $this->redirect('/student/live-sessions', ['error' => 'Cette session est terminée.']);
        }

        // Mettre à jour le temps de connexion
        $db->update('session_participants',
            ['joined_at' => date('Y-m-d H:i:s')],
            'session_id = :session_id AND user_id = :user_id',
            ['session_id' => $sessionId, 'user_id' => $userId]
        );

        $user = current_user();

        $this->view('live-sessions.join', [
            'session' => $session,
            'user' => $user,
            'jitsiDomain' => JITSI_DOMAIN
        ]);
    }

    /**
     * Quitter une session
     */
    public function leave(string $sessionId): void {
        require_role('student');

        $userId = current_user()['id'];
        $db = \Database::getInstance();
        
        $db->update('session_participants',
            ['left_at' => date('Y-m-d H:i:s')],
            'session_id = :session_id AND user_id = :user_id',
            ['session_id' => $sessionId, 'user_id' => $userId]
        );

        $this->redirect('/student/live-sessions', ['success' => 'Vous avez quitté la session.']);
    }

    private function generateUUID(): string {
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );
    }
}
