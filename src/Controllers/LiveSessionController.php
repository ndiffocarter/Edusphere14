<?php
/**
 * Contrôleur Sessions Live (Jitsi)
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers;

use App\Models\LiveSession;
use App\Models\Notification;

class LiveSessionController extends Controller {
    private LiveSession $sessionModel;

    public function __construct() {
        $this->sessionModel = new LiveSession();
    }

    /**
     * Liste des sessions (étudiants)
     */
    public function index(): void {
        require_auth();

        $sessions = $this->sessionModel->getUpcoming();
        
        // Récupérer les sessions où l'utilisateur est inscrit
        $db = \Database::getInstance();
        $registeredIds = $db->fetchAll("
            SELECT session_id FROM session_participants 
            WHERE user_id = :user_id
        ", ['user_id' => $_SESSION['user_id']]);
        $registeredIds = array_column($registeredIds, 'session_id');

        $this->view('live-sessions.index', [
            'sessions' => $sessions,
            'registeredIds' => $registeredIds
        ]);
    }

    /**
     * Créer une session (professeur)
     */
    public function create(): void {
        require_role('professor');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'professor_id' => $_SESSION['user_id'],
                'course_id' => $_POST['course_id'] ?: null,
                'title' => $_POST['title'],
                'description' => $_POST['description'] ?? null,
                'scheduled_at' => $_POST['scheduled_at'],
                'duration_minutes' => (int)($_POST['duration_minutes'] ?? 60),
                'max_participants' => (int)($_POST['max_participants'] ?? 100),
                'room_id' => 'edusphere-' . uniqid()
            ];

            $sessionId = $this->sessionModel->create($data);

            // Notifier les étudiants inscrits au cours
            if ($data['course_id']) {
                $this->notifyStudents($data['course_id'], $data['title'], $data['scheduled_at']);
            }

            redirect('/professor/live-sessions', ['success' => 'Session créée avec succès']);
        }

        // Récupérer les cours du professeur
        $db = \Database::getInstance();
        $courses = $db->fetchAll("
            SELECT id, title FROM courses 
            WHERE professor_id = :professor_id AND status = 'published'
        ", ['professor_id' => $_SESSION['user_id']]);

        $this->view('professor.live-sessions.create', ['courses' => $courses]);
    }

    /**
     * Modifier une session
     */
    public function edit(string $sessionId): void {
        require_role('professor');

        $session = $this->sessionModel->find($sessionId);
        if (!$session || $session['professor_id'] !== $_SESSION['user_id']) {
            redirect('/professor/live-sessions', ['error' => 'Session non trouvée']);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->sessionModel->update($sessionId, [
                'title' => $_POST['title'],
                'description' => $_POST['description'] ?? null,
                'scheduled_at' => $_POST['scheduled_at'],
                'duration_minutes' => (int)($_POST['duration_minutes'] ?? 60),
                'max_participants' => (int)($_POST['max_participants'] ?? 100)
            ]);

            redirect('/professor/live-sessions', ['success' => 'Session modifiée']);
        }

        $db = \Database::getInstance();
        $courses = $db->fetchAll("
            SELECT id, title FROM courses 
            WHERE professor_id = :professor_id AND status = 'published'
        ", ['professor_id' => $_SESSION['user_id']]);

        $this->view('professor.live-sessions.edit', [
            'session' => $session,
            'courses' => $courses
        ]);
    }

    /**
     * Supprimer une session
     */
    public function delete(string $sessionId): void {
        require_role('professor');

        $session = $this->sessionModel->find($sessionId);
        if ($session && $session['professor_id'] === $_SESSION['user_id']) {
            $this->sessionModel->delete($sessionId);
        }

        redirect('/professor/live-sessions', ['success' => 'Session supprimée']);
    }

    /**
     * S'inscrire à une session
     */
    public function register(string $sessionId): void {
        require_auth();

        $session = $this->sessionModel->find($sessionId);
        if (!$session) {
            $this->json(['error' => 'Session non trouvée'], 404);
        }

        // Vérifier le nombre de participants
        $db = \Database::getInstance();
        $count = $db->fetchOne("
            SELECT COUNT(*) as count FROM session_participants 
            WHERE session_id = :session_id
        ", ['session_id' => $sessionId]);

        if ($count['count'] >= $session['max_participants']) {
            $this->json(['error' => 'Session complète'], 400);
        }

        // Vérifier si déjà inscrit
        $existing = $db->fetchOne("
            SELECT id FROM session_participants 
            WHERE session_id = :session_id AND user_id = :user_id
        ", ['session_id' => $sessionId, 'user_id' => $_SESSION['user_id']]);

        if ($existing) {
            $this->json(['error' => 'Déjà inscrit'], 400);
        }

        $db->insert('session_participants', [
            'id' => $this->generateUUID(),
            'session_id' => $sessionId,
            'user_id' => $_SESSION['user_id']
        ]);

        $this->json(['success' => true, 'message' => 'Inscription réussie']);
    }

    /**
     * Se désinscrire d'une session
     */
    public function unregister(string $sessionId): void {
        require_auth();

        $db = \Database::getInstance();
        $db->delete('session_participants', 
            'session_id = :session_id AND user_id = :user_id',
            ['session_id' => $sessionId, 'user_id' => $_SESSION['user_id']]
        );

        $this->json(['success' => true]);
    }

    /**
     * Rejoindre une session (page Jitsi)
     */
    public function join(string $sessionId): void {
        require_auth();

        $session = $this->sessionModel->find($sessionId);
        if (!$session) {
            redirect('/live-sessions', ['error' => 'Session non trouvée']);
        }

        // Vérifier si la session est active ou sur le point de commencer
        $scheduledTime = strtotime($session['scheduled_at']);
        $now = time();
        $earlyJoinMinutes = 10;

        if ($now < ($scheduledTime - $earlyJoinMinutes * 60)) {
            redirect('/live-sessions', ['error' => 'La session n\'a pas encore commencé']);
        }

        // Mettre à jour le statut si c'est le professeur
        if ($session['professor_id'] === $_SESSION['user_id'] && $session['status'] === 'scheduled') {
            $this->sessionModel->update($sessionId, ['status' => 'live']);
        }

        // Enregistrer la participation
        $db = \Database::getInstance();
        $db->query("
            UPDATE session_participants 
            SET joined_at = NOW() 
            WHERE session_id = :session_id AND user_id = :user_id
        ", ['session_id' => $sessionId, 'user_id' => $_SESSION['user_id']]);

        $this->view('live-sessions.join', [
            'session' => $session,
            'jitsiDomain' => JITSI_DOMAIN,
            'isProfessor' => $session['professor_id'] === $_SESSION['user_id']
        ]);
    }

    /**
     * Terminer une session (professeur)
     */
    public function end(string $sessionId): void {
        require_role('professor');

        $session = $this->sessionModel->find($sessionId);
        if ($session && $session['professor_id'] === $_SESSION['user_id']) {
            $this->sessionModel->update($sessionId, ['status' => 'ended']);
        }

        redirect('/professor/live-sessions');
    }

    /**
     * Notifier les étudiants d'une nouvelle session
     */
    private function notifyStudents(string $courseId, string $title, string $scheduledAt): void {
        $db = \Database::getInstance();
        $notification = new Notification();

        $students = $db->fetchAll("
            SELECT student_id FROM enrollments WHERE course_id = :course_id
        ", ['course_id' => $courseId]);

        foreach ($students as $student) {
            $notification->create([
                'user_id' => $student['student_id'],
                'type' => 'live_session',
                'title' => 'Nouvelle session live',
                'message' => "Session \"$title\" prévue le " . date('d/m/Y à H:i', strtotime($scheduledAt))
            ]);
        }
    }

    private function generateUUID(): string {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}
