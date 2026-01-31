<?php
/**
 * Contrôleur Notes Étudiant
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers\Student;

use App\Controllers\Controller;

class NoteController extends Controller {
    
    /**
     * Récupérer les notes d'une leçon
     */
    public function index(string $lessonId): void {
        require_role('student');

        $userId = current_user()['id'];
        $db = \Database::getInstance();
        
        $notes = $db->fetchAll(
            "SELECT * FROM student_notes 
             WHERE lesson_id = :lesson_id AND student_id = :student_id
             ORDER BY timestamp_seconds ASC, created_at ASC",
            ['lesson_id' => $lessonId, 'student_id' => $userId]
        );

        $this->json(['success' => true, 'notes' => $notes]);
    }

    /**
     * Créer une note
     */
    public function store(): void {
        require_role('student');

        $data = json_decode(file_get_contents('php://input'), true);
        
        $lessonId = $data['lesson_id'] ?? null;
        $content = trim($data['content'] ?? '');
        $timestampSeconds = $data['timestamp_seconds'] ?? null;

        if (!$lessonId || !$content) {
            $this->json(['error' => 'Données manquantes'], 400);
        }

        $userId = current_user()['id'];
        $db = \Database::getInstance();

        // Vérifier l'accès à la leçon (via inscription au cours)
        $lesson = $db->fetchOne(
            "SELECT cl.id, cs.course_id FROM course_lessons cl
             JOIN course_sections cs ON cl.section_id = cs.id
             WHERE cl.id = :lesson_id",
            ['lesson_id' => $lessonId]
        );

        if (!$lesson) {
            $this->json(['error' => 'Leçon non trouvée'], 404);
        }

        $enrollment = $db->fetchOne(
            "SELECT id FROM enrollments WHERE course_id = :course_id AND student_id = :student_id",
            ['course_id' => $lesson['course_id'], 'student_id' => $userId]
        );

        if (!$enrollment) {
            $this->json(['error' => 'Accès refusé'], 403);
        }

        $noteId = $this->generateUUID();
        $db->insert('student_notes', [
            'id' => $noteId,
            'lesson_id' => $lessonId,
            'student_id' => $userId,
            'content' => $content,
            'timestamp_seconds' => $timestampSeconds
        ]);

        $note = $db->fetchOne("SELECT * FROM student_notes WHERE id = :id", ['id' => $noteId]);

        $this->json(['success' => true, 'note' => $note]);
    }

    /**
     * Mettre à jour une note
     */
    public function update(string $noteId): void {
        require_role('student');

        $data = json_decode(file_get_contents('php://input'), true);
        $content = trim($data['content'] ?? '');

        if (!$content) {
            $this->json(['error' => 'Contenu requis'], 400);
        }

        $userId = current_user()['id'];
        $db = \Database::getInstance();

        $note = $db->fetchOne(
            "SELECT id FROM student_notes WHERE id = :id AND student_id = :student_id",
            ['id' => $noteId, 'student_id' => $userId]
        );

        if (!$note) {
            $this->json(['error' => 'Note non trouvée'], 404);
        }

        $db->update('student_notes',
            ['content' => $content, 'updated_at' => date('Y-m-d H:i:s')],
            'id = :id',
            ['id' => $noteId]
        );

        $this->json(['success' => true]);
    }

    /**
     * Supprimer une note
     */
    public function delete(string $noteId): void {
        require_role('student');

        $userId = current_user()['id'];
        $db = \Database::getInstance();

        $note = $db->fetchOne(
            "SELECT id FROM student_notes WHERE id = :id AND student_id = :student_id",
            ['id' => $noteId, 'student_id' => $userId]
        );

        if (!$note) {
            $this->json(['error' => 'Note non trouvée'], 404);
        }

        $db->delete('student_notes', 'id = :id', ['id' => $noteId]);

        $this->json(['success' => true]);
    }

    /**
     * Exporter toutes les notes d'un cours
     */
    public function exportCourse(string $courseId): void {
        require_role('student');

        $userId = current_user()['id'];
        $db = \Database::getInstance();

        // Vérifier l'inscription
        $enrollment = $db->fetchOne(
            "SELECT id FROM enrollments WHERE course_id = :course_id AND student_id = :student_id",
            ['course_id' => $courseId, 'student_id' => $userId]
        );

        if (!$enrollment) {
            $this->redirect('/student/courses', ['error' => 'Cours non trouvé.']);
        }

        $course = $db->fetchOne("SELECT title FROM courses WHERE id = :id", ['id' => $courseId]);

        $notes = $db->fetchAll(
            "SELECT sn.*, cl.title as lesson_title, cs.title as section_title
             FROM student_notes sn
             JOIN course_lessons cl ON sn.lesson_id = cl.id
             JOIN course_sections cs ON cl.section_id = cs.id
             WHERE cs.course_id = :course_id AND sn.student_id = :student_id
             ORDER BY cs.order_index, cl.order_index, sn.timestamp_seconds",
            ['course_id' => $courseId, 'student_id' => $userId]
        );

        // Générer le contenu Markdown
        $content = "# Mes notes - {$course['title']}\n\n";
        $content .= "Exporté le " . date('d/m/Y à H:i') . "\n\n---\n\n";

        $currentSection = '';
        foreach ($notes as $note) {
            if ($note['section_title'] !== $currentSection) {
                $currentSection = $note['section_title'];
                $content .= "## {$currentSection}\n\n";
            }

            $content .= "### {$note['lesson_title']}\n";
            if ($note['timestamp_seconds']) {
                $minutes = floor($note['timestamp_seconds'] / 60);
                $seconds = $note['timestamp_seconds'] % 60;
                $content .= "📍 *{$minutes}:{$seconds}*\n\n";
            }
            $content .= "{$note['content']}\n\n";
        }

        header('Content-Type: text/markdown; charset=utf-8');
        header('Content-Disposition: attachment; filename="notes-' . sanitize_filename($course['title']) . '.md"');
        echo $content;
        exit;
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

    /**
     * Récupérer les notes d'une leçon (par ID de leçon)
     */
    public function getByLesson(string $lessonId): void {
        require_role('student');

        $userId = current_user()['id'];
        $db = \Database::getInstance();
        
        // Vérifier l'accès
        $lesson = $db->fetchOne(
            "SELECT cl.id, cs.course_id FROM course_lessons cl
             JOIN course_sections cs ON cl.section_id = cs.id
             WHERE cl.id = :lesson_id",
            ['lesson_id' => $lessonId]
        );

        if (!$lesson) {
            $this->json(['error' => 'Leçon non trouvée'], 404);
            return;
        }

        $enrollment = $db->fetchOne(
            "SELECT id FROM enrollments WHERE course_id = :course_id AND student_id = :student_id",
            ['course_id' => $lesson['course_id'], 'student_id' => $userId]
        );

        if (!$enrollment) {
            $this->json(['error' => 'Accès refusé'], 403);
            return;
        }
        
        $notes = $db->fetchAll(
            "SELECT * FROM student_notes 
             WHERE lesson_id = :lesson_id AND student_id = :student_id
             ORDER BY created_at DESC LIMIT 1",
            ['lesson_id' => $lessonId, 'student_id' => $userId]
        );

        $content = '';
        if (!empty($notes)) {
            $content = $notes[0]['content'];
        }

        $this->json(['success' => true, 'content' => $content]);
    }

    /**
     * Sauvegarder ou mettre à jour les notes d'une leçon
     */
    public function saveForLesson(string $lessonId): void {
        require_role('student');

        $data = json_decode(file_get_contents('php://input'), true);
        $content = trim($data['content'] ?? '');

        $userId = current_user()['id'];
        $db = \Database::getInstance();

        // Vérifier l'accès
        $lesson = $db->fetchOne(
            "SELECT cl.id, cs.course_id FROM course_lessons cl
             JOIN course_sections cs ON cl.section_id = cs.id
             WHERE cl.id = :lesson_id",
            ['lesson_id' => $lessonId]
        );

        if (!$lesson) {
            $this->json(['error' => 'Leçon non trouvée'], 404);
            return;
        }

        $enrollment = $db->fetchOne(
            "SELECT id FROM enrollments WHERE course_id = :course_id AND student_id = :student_id",
            ['course_id' => $lesson['course_id'], 'student_id' => $userId]
        );

        if (!$enrollment) {
            $this->json(['error' => 'Accès refusé'], 403);
            return;
        }

        // Vérifier si une note existe déjà
        $existing = $db->fetchOne(
            "SELECT id FROM student_notes WHERE lesson_id = :lesson_id AND student_id = :student_id",
            ['lesson_id' => $lessonId, 'student_id' => $userId]
        );

        if ($existing) {
            // Mettre à jour
            $db->update('student_notes',
                ['content' => $content, 'updated_at' => date('Y-m-d H:i:s')],
                'id = :id',
                ['id' => $existing['id']]
            );
        } else {
            // Créer
            $noteId = $this->generateUUID();
            $db->insert('student_notes', [
                'id' => $noteId,
                'lesson_id' => $lessonId,
                'student_id' => $userId,
                'content' => $content
            ]);
        }

        $this->json(['success' => true, 'message' => 'Notes sauvegardées']);
    }
}

function sanitize_filename(string $filename): string {
    return preg_replace('/[^a-zA-Z0-9_-]/', '-', strtolower($filename));
}
