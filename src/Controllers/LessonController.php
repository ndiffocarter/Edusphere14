<?php
/**
 * Contrôleur Leçons
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers;

use App\Models\Course;

class LessonController extends Controller {
    private Course $courseModel;

    public function __construct() {
        $this->courseModel = new Course();
    }

    /**
     * Créer une nouvelle leçon
     */
    public function store(): void {
        require_role('professor');

        if (!verify_csrf($_POST['csrf_token'] ?? '')) {
            $this->json(['error' => 'Session expirée'], 403);
        }

        $sectionId = $_POST['section_id'] ?? null;
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $videoUrl = trim($_POST['video_url'] ?? '');
        $durationMinutes = (int) ($_POST['duration_minutes'] ?? 0);
        $isFree = isset($_POST['is_free']) && $_POST['is_free'] === '1';

        if (!$sectionId || !$title) {
            $this->json(['error' => 'Données manquantes'], 400);
        }

        $db = \Database::getInstance();
        
        // Vérifier que la section appartient à un cours du professeur
        $section = $db->fetchOne(
            "SELECT cs.*, c.professor_id FROM course_sections cs 
             JOIN courses c ON cs.course_id = c.id 
             WHERE cs.id = :id",
            ['id' => $sectionId]
        );

        if (!$section || $section['professor_id'] !== current_user()['id']) {
            $this->json(['error' => 'Section non trouvée'], 404);
        }

        // Obtenir le prochain order_index
        $lastLesson = $db->fetchOne(
            "SELECT MAX(order_index) as max_order FROM course_lessons WHERE section_id = :section_id",
            ['section_id' => $sectionId]
        );
        $orderIndex = ($lastLesson['max_order'] ?? 0) + 1;

        $lessonId = $this->generateUUID();
        $db->insert('course_lessons', [
            'id' => $lessonId,
            'section_id' => $sectionId,
            'title' => $title,
            'content' => $content,
            'video_url' => $videoUrl ?: null,
            'duration_minutes' => $durationMinutes,
            'is_free' => $isFree,
            'order_index' => $orderIndex
        ]);

        // Mettre à jour la durée totale du cours
        $this->updateCourseDuration($section['course_id']);

        $this->json([
            'success' => true,
            'lesson' => [
                'id' => $lessonId,
                'title' => $title,
                'content' => $content,
                'video_url' => $videoUrl,
                'duration_minutes' => $durationMinutes,
                'is_free' => $isFree,
                'order_index' => $orderIndex
            ]
        ]);
    }

    /**
     * Obtenir une leçon
     */
    public function show(string $id): void {
        require_auth();

        $db = \Database::getInstance();
        
        $lesson = $db->fetchOne(
            "SELECT cl.*, cs.course_id, cs.title as section_title 
             FROM course_lessons cl
             JOIN course_sections cs ON cl.section_id = cs.id
             WHERE cl.id = :id",
            ['id' => $id]
        );

        if (!$lesson) {
            $this->json(['error' => 'Leçon non trouvée'], 404);
        }

        // Vérifier l'accès (professeur du cours ou étudiant inscrit)
        $userId = current_user()['id'];
        $userRole = current_user()['role'];

        $course = $this->courseModel->find($lesson['course_id']);
        
        if ($userRole === 'professor' && $course['professor_id'] !== $userId) {
            $this->json(['error' => 'Accès refusé'], 403);
        }

        if ($userRole === 'student') {
            if (!$lesson['is_free'] && !$this->courseModel->isEnrolled($lesson['course_id'], $userId)) {
                $this->json(['error' => 'Vous devez être inscrit pour accéder à cette leçon'], 403);
            }
        }

        $this->json(['success' => true, 'lesson' => $lesson]);
    }

    /**
     * Mettre à jour une leçon
     */
    public function update(string $id): void {
        require_role('professor');

        if (!verify_csrf($_POST['csrf_token'] ?? '')) {
            $this->json(['error' => 'Session expirée'], 403);
        }

        $db = \Database::getInstance();
        
        // Vérifier que la leçon appartient à un cours du professeur
        $lesson = $db->fetchOne(
            "SELECT cl.*, cs.course_id, c.professor_id FROM course_lessons cl 
             JOIN course_sections cs ON cl.section_id = cs.id
             JOIN courses c ON cs.course_id = c.id 
             WHERE cl.id = :id",
            ['id' => $id]
        );

        if (!$lesson || $lesson['professor_id'] !== current_user()['id']) {
            $this->json(['error' => 'Leçon non trouvée'], 404);
        }

        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $videoUrl = trim($_POST['video_url'] ?? '');
        $durationMinutes = (int) ($_POST['duration_minutes'] ?? 0);
        $isFree = isset($_POST['is_free']) && $_POST['is_free'] === '1';

        if (!$title) {
            $this->json(['error' => 'Le titre est requis'], 400);
        }

        $db->update('course_lessons', 
            [
                'title' => $title,
                'content' => $content,
                'video_url' => $videoUrl ?: null,
                'duration_minutes' => $durationMinutes,
                'is_free' => $isFree
            ],
            'id = :id',
            ['id' => $id]
        );

        // Mettre à jour la durée totale du cours
        $this->updateCourseDuration($lesson['course_id']);

        $this->json(['success' => true]);
    }

    /**
     * Supprimer une leçon
     */
    public function delete(string $id): void {
        require_role('professor');

        $db = \Database::getInstance();
        
        // Vérifier que la leçon appartient à un cours du professeur
        $lesson = $db->fetchOne(
            "SELECT cl.*, cs.course_id, c.professor_id FROM course_lessons cl 
             JOIN course_sections cs ON cl.section_id = cs.id
             JOIN courses c ON cs.course_id = c.id 
             WHERE cl.id = :id",
            ['id' => $id]
        );

        if (!$lesson || $lesson['professor_id'] !== current_user()['id']) {
            $this->json(['error' => 'Leçon non trouvée'], 404);
        }

        // Supprimer la progression des étudiants
        $db->delete('lesson_progress', 'lesson_id = :lesson_id', ['lesson_id' => $id]);
        
        // Supprimer les notes des étudiants
        $db->delete('student_notes', 'lesson_id = :lesson_id', ['lesson_id' => $id]);
        
        // Supprimer les favoris
        $db->delete('student_favorites', 'lesson_id = :lesson_id', ['lesson_id' => $id]);
        
        // Supprimer les discussions
        $db->delete('lesson_discussions', 'lesson_id = :lesson_id', ['lesson_id' => $id]);
        
        // Supprimer la leçon
        $db->delete('course_lessons', 'id = :id', ['id' => $id]);

        // Mettre à jour la durée totale du cours
        $this->updateCourseDuration($lesson['course_id']);

        $this->json(['success' => true]);
    }

    /**
     * Réordonner les leçons
     */
    public function reorder(): void {
        require_role('professor');

        $data = json_decode(file_get_contents('php://input'), true);
        $lessons = $data['lessons'] ?? [];

        if (empty($lessons)) {
            $this->json(['error' => 'Données manquantes'], 400);
        }

        $db = \Database::getInstance();
        $userId = current_user()['id'];

        foreach ($lessons as $index => $lessonId) {
            // Vérifier que la leçon appartient au professeur
            $lesson = $db->fetchOne(
                "SELECT cl.id FROM course_lessons cl 
                 JOIN course_sections cs ON cl.section_id = cs.id
                 JOIN courses c ON cs.course_id = c.id 
                 WHERE cl.id = :id AND c.professor_id = :professor_id",
                ['id' => $lessonId, 'professor_id' => $userId]
            );

            if ($lesson) {
                $db->update('course_lessons', 
                    ['order_index' => $index + 1],
                    'id = :id',
                    ['id' => $lessonId]
                );
            }
        }

        $this->json(['success' => true]);
    }

    /**
     * Télécharger une ressource pour une leçon
     */
    public function uploadResource(string $id): void {
        require_role('professor');

        $db = \Database::getInstance();
        
        // Vérifier que la leçon appartient au professeur
        $lesson = $db->fetchOne(
            "SELECT cl.*, c.professor_id FROM course_lessons cl 
             JOIN course_sections cs ON cl.section_id = cs.id
             JOIN courses c ON cs.course_id = c.id 
             WHERE cl.id = :id",
            ['id' => $id]
        );

        if (!$lesson || $lesson['professor_id'] !== current_user()['id']) {
            $this->json(['error' => 'Leçon non trouvée'], 404);
        }

        if (empty($_FILES['resource'])) {
            $this->json(['error' => 'Aucun fichier envoyé'], 400);
        }

        try {
            $allowedTypes = [
                'application/pdf',
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'application/vnd.ms-powerpoint',
                'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                'application/zip',
                'image/jpeg',
                'image/png'
            ];
            
            $filePath = $this->uploadFile($_FILES['resource'], 'resources', $allowedTypes);
            
            $this->json([
                'success' => true,
                'url' => $filePath
            ]);
        } catch (\Exception $e) {
            $this->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Mettre à jour la durée totale du cours
     */
    private function updateCourseDuration(string $courseId): void {
        $db = \Database::getInstance();
        
        $result = $db->fetchOne(
            "SELECT COALESCE(SUM(cl.duration_minutes), 0) as total_minutes 
             FROM course_lessons cl
             JOIN course_sections cs ON cl.section_id = cs.id
             WHERE cs.course_id = :course_id",
            ['course_id' => $courseId]
        );

        $hours = round($result['total_minutes'] / 60, 1);
        
        $db->update('courses', 
            ['duration_hours' => $hours],
            'id = :id',
            ['id' => $courseId]
        );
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
