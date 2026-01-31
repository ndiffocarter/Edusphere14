<?php
/**
 * Contrôleur Progression Étudiant
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers\Student;

use App\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Badge;
use App\Services\EmailService;

class ProgressController extends Controller {
    private Enrollment $enrollmentModel;
    private Badge $badgeModel;

    public function __construct() {
        $this->enrollmentModel = new Enrollment();
        $this->badgeModel = new Badge();
    }

    /**
     * Marquer une leçon comme complétée
     */
    public function markComplete(): void {
        require_role('student');

        $data = json_decode(file_get_contents('php://input'), true);
        $lessonId = $data['lesson_id'] ?? null;

        if (!$lessonId) {
            $this->json(['error' => 'ID de leçon requis'], 400);
        }

        $userId = current_user()['id'];
        $db = \Database::getInstance();

        // Récupérer les infos de la leçon et du cours
        $lesson = $db->fetchOne(
            "SELECT cl.*, cs.course_id, c.title as course_title
             FROM course_lessons cl
             JOIN course_sections cs ON cl.section_id = cs.id
             JOIN courses c ON cs.course_id = c.id
             WHERE cl.id = :lesson_id",
            ['lesson_id' => $lessonId]
        );

        if (!$lesson) {
            $this->json(['error' => 'Leçon non trouvée'], 404);
        }

        // Vérifier l'inscription
        if (!$this->enrollmentModel->isEnrolled($lesson['course_id'], $userId)) {
            $this->json(['error' => 'Accès refusé'], 403);
        }

        // Vérifier si déjà complété
        $existing = $db->fetchOne(
            "SELECT id, completed FROM lesson_progress 
             WHERE lesson_id = :lesson_id AND student_id = :student_id",
            ['lesson_id' => $lessonId, 'student_id' => $userId]
        );

        if ($existing && $existing['completed']) {
            $this->json(['success' => true, 'already_completed' => true]);
            return;
        }

        if ($existing) {
            $db->update('lesson_progress',
                ['completed' => true, 'completed_at' => date('Y-m-d H:i:s')],
                'id = :id',
                ['id' => $existing['id']]
            );
        } else {
            $progressId = $this->generateUUID();
            $db->insert('lesson_progress', [
                'id' => $progressId,
                'lesson_id' => $lessonId,
                'student_id' => $userId,
                'completed' => true,
                'completed_at' => date('Y-m-d H:i:s')
            ]);
        }

        // Mettre à jour la progression globale du cours
        $progressData = $this->enrollmentModel->updateProgress($userId, $lesson['course_id']);

        // Vérifier si le cours est terminé
        $courseCompleted = false;
        if ($progressData['progress'] >= 100) {
            $courseCompleted = true;
            $this->handleCourseCompletion($userId, $lesson['course_id'], $lesson['course_title']);
        }

        // Vérifier les badges
        $this->checkLessonBadges($userId);

        $this->json([
            'success' => true,
            'progress' => $progressData['progress'],
            'course_completed' => $courseCompleted
        ]);
    }

    /**
     * Marquer une leçon comme non complétée
     */
    public function markIncomplete(): void {
        require_role('student');

        $data = json_decode(file_get_contents('php://input'), true);
        $lessonId = $data['lesson_id'] ?? null;

        if (!$lessonId) {
            $this->json(['error' => 'ID de leçon requis'], 400);
        }

        $userId = current_user()['id'];
        $db = \Database::getInstance();

        $lesson = $db->fetchOne(
            "SELECT cl.*, cs.course_id FROM course_lessons cl
             JOIN course_sections cs ON cl.section_id = cs.id
             WHERE cl.id = :lesson_id",
            ['lesson_id' => $lessonId]
        );

        if (!$lesson) {
            $this->json(['error' => 'Leçon non trouvée'], 404);
        }

        $db->update('lesson_progress',
            ['completed' => false, 'completed_at' => null],
            'lesson_id = :lesson_id AND student_id = :student_id',
            ['lesson_id' => $lessonId, 'student_id' => $userId]
        );

        // Mettre à jour la progression globale
        $progressData = $this->enrollmentModel->updateProgress($userId, $lesson['course_id']);

        // Supprimer le completed_at de l'enrollment si existant
        $db->update('enrollments',
            ['completed_at' => null],
            'course_id = :course_id AND student_id = :student_id',
            ['course_id' => $lesson['course_id'], 'student_id' => $userId]
        );

        $this->json([
            'success' => true,
            'progress' => $progressData['progress']
        ]);
    }
    /**
     * Marquer une leçon comme complétée (API)
     */
    public function markLessonComplete(string $id): void {
        require_role('student');

        $userId = current_user()['id'];
        $db = \Database::getInstance();

        // Récupérer les infos de la leçon et du cours
        $lesson = $db->fetchOne(
            "SELECT cl.*, cs.course_id, c.title as course_title
             FROM course_lessons cl
             JOIN course_sections cs ON cl.section_id = cs.id
             JOIN courses c ON cs.course_id = c.id
             WHERE cl.id = :lesson_id",
            ['lesson_id' => $id]
        );

        if (!$lesson) {
            $this->json(['error' => 'Leçon non trouvée'], 404);
            return;
        }

        // Vérifier l'inscription
        if (!$this->enrollmentModel->isEnrolled($userId, $lesson['course_id'])) {
            $this->json(['error' => 'Accès refusé'], 403);
            return;
        }

        // Vérifier si déjà complété
        $existing = $db->fetchOne(
            "SELECT id, completed FROM lesson_progress 
             WHERE lesson_id = :lesson_id AND student_id = :student_id",
            ['lesson_id' => $id, 'student_id' => $userId]
        );

        if ($existing && $existing['completed']) {
            $this->json(['success' => true, 'already_completed' => true]);
            return;
        }

        if ($existing) {
            $db->update('lesson_progress',
                ['completed' => true, 'completed_at' => date('Y-m-d H:i:s')],
                'id = :id',
                ['id' => $existing['id']]
            );
        } else {
            $progressId = $this->generateUUID();
            $db->insert('lesson_progress', [
                'id' => $progressId,
                'lesson_id' => $id,
                'student_id' => $userId,
                'completed' => true,
                'completed_at' => date('Y-m-d H:i:s')
            ]);
        }

        // Mettre à jour la progression globale du cours
        $this->enrollmentModel->updateProgress($userId, $lesson['course_id']);

        // Récupérer la nouvelle progression
        $enrollment = $db->fetchOne(
            "SELECT progress FROM enrollments WHERE student_id = :student_id AND course_id = :course_id",
            ['student_id' => $userId, 'course_id' => $lesson['course_id']]
        );

        // Vérifier si le cours est terminé
        $courseCompleted = false;
        if ($enrollment && $enrollment['progress'] >= 100) {
            $courseCompleted = true;
            $this->handleCourseCompletion($userId, $lesson['course_id'], $lesson['course_title']);
        }

        // Vérifier les badges
        $this->checkLessonBadges($userId);

        $this->json([
            'success' => true,
            'progress' => $enrollment ? $enrollment['progress'] : 0,
            'course_completed' => $courseCompleted
        ]);
    }


    /**
     * Obtenir la progression d'un cours
     */
    public function getCourseProgress(string $courseId): void {
        require_role('student');

        $userId = current_user()['id'];
        $db = \Database::getInstance();

        // Vérifier l'inscription
        $enrollment = $db->fetchOne(
            "SELECT * FROM enrollments WHERE course_id = :course_id AND student_id = :student_id",
            ['course_id' => $courseId, 'student_id' => $userId]
        );

        if (!$enrollment) {
            $this->json(['error' => 'Non inscrit'], 403);
        }

        // Obtenir la progression par section
        $sections = $db->fetchAll(
            "SELECT cs.id, cs.title,
                    (SELECT COUNT(*) FROM course_lessons WHERE section_id = cs.id) as total_lessons,
                    (SELECT COUNT(*) FROM course_lessons cl
                     JOIN lesson_progress lp ON cl.id = lp.lesson_id
                     WHERE cl.section_id = cs.id AND lp.student_id = :student_id AND lp.completed = 1) as completed_lessons
             FROM course_sections cs
             WHERE cs.course_id = :course_id
             ORDER BY cs.order_index",
            ['course_id' => $courseId, 'student_id' => $userId]
        );

        // Leçons complétées
        $completedLessons = $db->fetchAll(
            "SELECT lp.lesson_id FROM lesson_progress lp
             JOIN course_lessons cl ON lp.lesson_id = cl.id
             JOIN course_sections cs ON cl.section_id = cs.id
             WHERE cs.course_id = :course_id AND lp.student_id = :student_id AND lp.completed = 1",
            ['course_id' => $courseId, 'student_id' => $userId]
        );

        $this->json([
            'success' => true,
            'enrollment' => $enrollment,
            'sections' => $sections,
            'completed_lessons' => array_column($completedLessons, 'lesson_id')
        ]);
    }

    /**
     * Gérer la complétion d'un cours
     */
    private function handleCourseCompletion(string $userId, string $courseId, string $courseTitle): void {
        $db = \Database::getInstance();

        // Marquer l'enrollment comme terminé
        $db->update('enrollments',
            ['completed_at' => date('Y-m-d H:i:s'), 'progress' => 100],
            'course_id = :course_id AND student_id = :student_id',
            ['course_id' => $courseId, 'student_id' => $userId]
        );

        // Générer le certificat
        $certificateId = $this->generateUUID();
        $certificateNumber = 'CERT-' . strtoupper(substr($certificateId, 0, 8));
        
        $db->insert('certificates', [
            'id' => $certificateId,
            'enrollment_id' => $db->fetchOne(
                "SELECT id FROM enrollments WHERE course_id = :course_id AND student_id = :student_id",
                ['course_id' => $courseId, 'student_id' => $userId]
            )['id'],
            'certificate_number' => $certificateNumber,
            'issued_at' => date('Y-m-d H:i:s')
        ]);

        // Créer une notification
        $notificationId = $this->generateUUID();
        $db->insert('notifications', [
            'id' => $notificationId,
            'user_id' => $userId,
            'type' => 'course_completed',
            'title' => 'Cours terminé !',
            'message' => "Félicitations ! Vous avez terminé le cours \"{$courseTitle}\". Votre certificat est disponible.",
            'data' => json_encode(['course_id' => $courseId, 'certificate_id' => $certificateId])
        ]);

        // Envoyer un email
        $user = $db->fetchOne("SELECT * FROM profiles WHERE id = :id", ['id' => $userId]);
        $emailService = new EmailService();
        $emailService->sendCertificateReady(
            $user['email'],
            $user['full_name'] ?? 'Étudiant',
            $courseTitle,
            APP_URL . '/certificates/' . $certificateId
        );

        // Vérifier les badges de complétion
        $this->checkCompletionBadges($userId);
    }

    /**
     * Vérifier les badges de leçons
     */
    private function checkLessonBadges(string $userId): void {
        $db = \Database::getInstance();
        
        $completedCount = $db->fetchOne(
            "SELECT COUNT(*) as count FROM lesson_progress 
             WHERE student_id = :student_id AND completed = 1",
            ['student_id' => $userId]
        )['count'];

        $this->badgeModel->checkAndAward($userId, 'lessons_completed', $completedCount);
    }

    /**
     * Vérifier les badges de complétion de cours
     */
    private function checkCompletionBadges(string $userId): void {
        $db = \Database::getInstance();
        
        $completedCount = $db->fetchOne(
            "SELECT COUNT(*) as count FROM enrollments 
             WHERE student_id = :student_id AND completed_at IS NOT NULL",
            ['student_id' => $userId]
        )['count'];

        $this->badgeModel->checkAndAward($userId, 'courses_completed', $completedCount);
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
