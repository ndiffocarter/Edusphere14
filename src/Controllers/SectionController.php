<?php
/**
 * Contrôleur Sections de cours
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers;

use App\Models\Course;

class SectionController extends Controller {
    private Course $courseModel;

    public function __construct() {
        $this->courseModel = new Course();
    }

    /**
     * Créer une nouvelle section
     */
    public function store(): void {
        require_role('professor');

        if (!verify_csrf($_POST['csrf_token'] ?? '')) {
            $this->json(['error' => 'Session expirée'], 403);
        }

        $courseId = $_POST['course_id'] ?? null;
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if (!$courseId || !$title) {
            $this->json(['error' => 'Données manquantes'], 400);
        }

        // Vérifier que le cours appartient au professeur
        $course = $this->courseModel->find($courseId);
        if (!$course || $course['professor_id'] !== current_user()['id']) {
            $this->json(['error' => 'Cours non trouvé'], 404);
        }

        $db = \Database::getInstance();
        
        // Obtenir le prochain order_index
        $lastSection = $db->fetchOne(
            "SELECT MAX(order_index) as max_order FROM course_sections WHERE course_id = :course_id",
            ['course_id' => $courseId]
        );
        $orderIndex = ($lastSection['max_order'] ?? 0) + 1;

        $sectionId = $this->generateUUID();
        $db->insert('course_sections', [
            'id' => $sectionId,
            'course_id' => $courseId,
            'title' => $title,
            'description' => $description,
            'order_index' => $orderIndex
        ]);

        $this->json([
            'success' => true,
            'section' => [
                'id' => $sectionId,
                'title' => $title,
                'description' => $description,
                'order_index' => $orderIndex
            ]
        ]);
    }

    /**
     * Mettre à jour une section
     */
    public function update(string $id): void {
        require_role('professor');

        if (!verify_csrf($_POST['csrf_token'] ?? '')) {
            $this->json(['error' => 'Session expirée'], 403);
        }

        $db = \Database::getInstance();
        
        // Vérifier que la section appartient à un cours du professeur
        $section = $db->fetchOne(
            "SELECT cs.*, c.professor_id FROM course_sections cs 
             JOIN courses c ON cs.course_id = c.id 
             WHERE cs.id = :id",
            ['id' => $id]
        );

        if (!$section || $section['professor_id'] !== current_user()['id']) {
            $this->json(['error' => 'Section non trouvée'], 404);
        }

        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if (!$title) {
            $this->json(['error' => 'Le titre est requis'], 400);
        }

        $db->update('course_sections', 
            ['title' => $title, 'description' => $description],
            'id = :id',
            ['id' => $id]
        );

        $this->json(['success' => true]);
    }

    /**
     * Supprimer une section
     */
    public function delete(string $id): void {
        require_role('professor');

        $db = \Database::getInstance();
        
        // Vérifier que la section appartient à un cours du professeur
        $section = $db->fetchOne(
            "SELECT cs.*, c.professor_id FROM course_sections cs 
             JOIN courses c ON cs.course_id = c.id 
             WHERE cs.id = :id",
            ['id' => $id]
        );

        if (!$section || $section['professor_id'] !== current_user()['id']) {
            $this->json(['error' => 'Section non trouvée'], 404);
        }

        // Supprimer les leçons associées
        $db->delete('course_lessons', 'section_id = :section_id', ['section_id' => $id]);
        
        // Supprimer les quiz associés
        $quiz = $db->fetchOne("SELECT id FROM quizzes WHERE section_id = :section_id", ['section_id' => $id]);
        if ($quiz) {
            $db->delete('quiz_answers', 'question_id IN (SELECT id FROM quiz_questions WHERE quiz_id = :quiz_id)', ['quiz_id' => $quiz['id']]);
            $db->delete('quiz_questions', 'quiz_id = :quiz_id', ['quiz_id' => $quiz['id']]);
            $db->delete('quizzes', 'id = :id', ['id' => $quiz['id']]);
        }
        
        // Supprimer la section
        $db->delete('course_sections', 'id = :id', ['id' => $id]);

        $this->json(['success' => true]);
    }

    /**
     * Réordonner les sections
     */
    public function reorder(): void {
        require_role('professor');

        $data = json_decode(file_get_contents('php://input'), true);
        $sections = $data['sections'] ?? [];

        if (empty($sections)) {
            $this->json(['error' => 'Données manquantes'], 400);
        }

        $db = \Database::getInstance();
        $userId = current_user()['id'];

        foreach ($sections as $index => $sectionId) {
            // Vérifier que la section appartient au professeur
            $section = $db->fetchOne(
                "SELECT cs.id FROM course_sections cs 
                 JOIN courses c ON cs.course_id = c.id 
                 WHERE cs.id = :id AND c.professor_id = :professor_id",
                ['id' => $sectionId, 'professor_id' => $userId]
            );

            if ($section) {
                $db->update('course_sections', 
                    ['order_index' => $index + 1],
                    'id = :id',
                    ['id' => $sectionId]
                );
            }
        }

        $this->json(['success' => true]);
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
