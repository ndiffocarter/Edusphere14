<?php
/**
 * Contrôleur Sessions Live Professeur
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers\Professor;

use App\Controllers\Controller;

class LiveSessionController extends Controller {
    
    public function __construct() {
        require_role('professor');
    }

    public function index(): void {
        $db = \Database::getInstance();
        $professorId = $_SESSION['user_id'];

        $sessions = $db->fetchAll("
            SELECT 
                ls.*,
                c.title as course_title,
                (SELECT COUNT(*) FROM session_participants WHERE session_id = ls.id) as participant_count
            FROM live_sessions ls
            LEFT JOIN courses c ON ls.course_id = c.id
            WHERE ls.professor_id = :professor_id
            ORDER BY ls.scheduled_at DESC
        ", ['professor_id' => $professorId]);

        $this->view('professor.live-sessions.index', [
            'sessions' => $sessions
        ]);
    }

    public function create(): void {
        $db = \Database::getInstance();
        $professorId = $_SESSION['user_id'];

        $courses = $db->fetchAll("
            SELECT id, title FROM courses 
            WHERE professor_id = :professor_id AND status = 'published'
            ORDER BY title
        ", ['professor_id' => $professorId]);

        $this->view('professor.live-sessions.create', [
            'courses' => $courses
        ]);
    }

    public function store(): void {
        $db = \Database::getInstance();
        $professorId = $_SESSION['user_id'];

        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $courseId = $_POST['course_id'] ?: null;
        $scheduledDate = $_POST['scheduled_date'] ?? '';
        $scheduledTime = $_POST['scheduled_time'] ?? '';
        $durationMinutes = (int)($_POST['duration_minutes'] ?? 60);
        $maxParticipants = (int)($_POST['max_participants'] ?? 100);

        if (empty($title) || empty($scheduledDate) || empty($scheduledTime)) {
            flash('error', 'Veuillez remplir tous les champs obligatoires');
            redirect('/professor/live-sessions/create');
            return;
        }

        $scheduledAt = $scheduledDate . ' ' . $scheduledTime . ':00';
        $roomId = 'edusphere-' . uniqid();

        $sessionId = $this->generateUUID();

        $db->query("
            INSERT INTO live_sessions (id, professor_id, course_id, title, description, room_id, scheduled_at, duration_minutes, max_participants, status, created_at)
            VALUES (:id, :professor_id, :course_id, :title, :description, :room_id, :scheduled_at, :duration_minutes, :max_participants, 'scheduled', NOW())
        ", [
            'id' => $sessionId,
            'professor_id' => $professorId,
            'course_id' => $courseId,
            'title' => $title,
            'description' => $description,
            'room_id' => $roomId,
            'scheduled_at' => $scheduledAt,
            'duration_minutes' => $durationMinutes,
            'max_participants' => $maxParticipants
        ]);

        flash('success', 'Session planifiée avec succès');
        redirect('/professor/live-sessions');
    }

    public function edit(string $id): void {
        $db = \Database::getInstance();
        $professorId = $_SESSION['user_id'];

        $session = $db->fetchOne("
            SELECT * FROM live_sessions 
            WHERE id = :id AND professor_id = :professor_id
        ", ['id' => $id, 'professor_id' => $professorId]);

        if (!$session) {
            flash('error', 'Session non trouvée');
            redirect('/professor/live-sessions');
            return;
        }

        $courses = $db->fetchAll("
            SELECT id, title FROM courses 
            WHERE professor_id = :professor_id AND status = 'published'
            ORDER BY title
        ", ['professor_id' => $professorId]);

        $this->view('professor.live-sessions.edit', [
            'session' => $session,
            'courses' => $courses
        ]);
    }

    public function update(string $id): void {
        $db = \Database::getInstance();
        $professorId = $_SESSION['user_id'];

        $session = $db->fetchOne("
            SELECT * FROM live_sessions 
            WHERE id = :id AND professor_id = :professor_id
        ", ['id' => $id, 'professor_id' => $professorId]);

        if (!$session) {
            flash('error', 'Session non trouvée');
            redirect('/professor/live-sessions');
            return;
        }

        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $courseId = $_POST['course_id'] ?: null;
        $scheduledDate = $_POST['scheduled_date'] ?? '';
        $scheduledTime = $_POST['scheduled_time'] ?? '';
        $durationMinutes = (int)($_POST['duration_minutes'] ?? 60);
        $maxParticipants = (int)($_POST['max_participants'] ?? 100);

        $scheduledAt = $scheduledDate . ' ' . $scheduledTime . ':00';

        $db->query("
            UPDATE live_sessions SET
                title = :title,
                description = :description,
                course_id = :course_id,
                scheduled_at = :scheduled_at,
                duration_minutes = :duration_minutes,
                max_participants = :max_participants,
                updated_at = NOW()
            WHERE id = :id
        ", [
            'id' => $id,
            'title' => $title,
            'description' => $description,
            'course_id' => $courseId,
            'scheduled_at' => $scheduledAt,
            'duration_minutes' => $durationMinutes,
            'max_participants' => $maxParticipants
        ]);

        flash('success', 'Session mise à jour');
        redirect('/professor/live-sessions');
    }

    public function delete(string $id): void {
        $db = \Database::getInstance();
        $professorId = $_SESSION['user_id'];

        $db->query("DELETE FROM live_sessions WHERE id = :id AND professor_id = :professor_id", [
            'id' => $id,
            'professor_id' => $professorId
        ]);

        if ($this->isAjax()) {
            $this->json(['success' => true]);
            return;
        }

        flash('success', 'Session supprimée');
        redirect('/professor/live-sessions');
    }

    public function end(string $id): void {
        $db = \Database::getInstance();
        $professorId = $_SESSION['user_id'];

        $db->query("UPDATE live_sessions SET status = 'ended', updated_at = NOW() WHERE id = :id AND professor_id = :professor_id", [
            'id' => $id,
            'professor_id' => $professorId
        ]);

        flash('success', 'Session terminée');
        redirect('/professor/live-sessions');
    }

    private function generateUUID(): string {
        return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );
    }

    private function isAjax(): bool {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
}
