<?php
/**
 * Contrôleur Cours Étudiant
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers\Student;

use App\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Course;

class CourseController extends Controller {
    private Enrollment $enrollmentModel;
    private Course $courseModel;

    public function __construct() {
        $this->enrollmentModel = new Enrollment();
        $this->courseModel = new Course();
    }

    public function index(): void {
        require_role('student');

        $userId = current_user()['id'];
        $enrollments = $this->enrollmentModel->getByStudent($userId);

        // Calculer les stats
        $inProgressCount = 0;
        $completedCount = 0;
        $totalProgress = 0;

        foreach ($enrollments as $enrollment) {
            if ($enrollment['completed_at']) {
                $completedCount++;
            } else {
                $inProgressCount++;
            }
            $totalProgress += $enrollment['progress'] ?? 0;
        }

        $avgProgress = count($enrollments) > 0 ? round($totalProgress / count($enrollments)) : 0;

        $this->view('student.courses', [
            'enrollments' => $enrollments,
            'inProgressCount' => $inProgressCount,
            'completedCount' => $completedCount,
            'avgProgress' => $avgProgress
        ]);
    }

    /**
     * Afficher un cours spécifique et commencer l'apprentissage
     */
    public function show(string $id): void {
        require_role('student');

        $userId = current_user()['id'];
        
        // Vérifier l'inscription
        if (!$this->courseModel->isEnrolled($id, $userId)) {
            $this->redirect('/courses/' . $id, ['error' => 'Vous devez être inscrit pour accéder à ce cours.']);
            return;
        }

        // Rediriger vers la page d'apprentissage
        $this->redirect('/student/courses/' . $id . '/learn');
    }

    public function learn(string $courseId, string $lessonId = null): void {
        require_role('student');

        $userId = current_user()['id'];
        
        // Vérifier l'inscription
        if (!$this->courseModel->isEnrolled($courseId, $userId)) {
            $this->redirect('/courses/' . $courseId, ['error' => 'Vous devez être inscrit pour accéder à ce cours.']);
            return;
        }

        $course = $this->courseModel->getWithDetails($courseId);
        $sections = $this->courseModel->getSections($courseId);

        // Récupérer la progression
        $db = \Database::getInstance();
        $progress = $db->fetchAll(
            "SELECT lesson_id, completed FROM lesson_progress WHERE student_id = :student_id",
            ['student_id' => $userId]
        );
        $progressMap = [];
        foreach ($progress as $p) {
            $progressMap[$p['lesson_id']] = $p['completed'];
        }

        // Trouver la leçon courante
        $currentLessonId = $lessonId ?? $_GET['lesson'] ?? null;
        $currentLesson = null;

        if (!$currentLessonId) {
            // Trouver la première leçon non complétée
            foreach ($sections as $section) {
                foreach ($section['lessons'] as $lesson) {
                    if (!isset($progressMap[$lesson['id']]) || !$progressMap[$lesson['id']]) {
                        $currentLessonId = $lesson['id'];
                        $currentLesson = $lesson;
                        break 2;
                    }
                }
            }
            // Si tout est complété, prendre la première leçon
            if (!$currentLessonId && !empty($sections) && !empty($sections[0]['lessons'])) {
                $currentLessonId = $sections[0]['lessons'][0]['id'];
                $currentLesson = $sections[0]['lessons'][0];
            }
        } else {
            // Trouver la leçon demandée
            foreach ($sections as $section) {
                foreach ($section['lessons'] as $lesson) {
                    if ($lesson['id'] === $currentLessonId) {
                        $currentLesson = $lesson;
                        break 2;
                    }
                }
            }
        }

        $this->view('student.course-player', [
            'course' => $course,
            'sections' => $sections,
            'currentLesson' => $currentLesson,
            'progressMap' => $progressMap
        ]);
    }

    public function markComplete(): void {
        require_role('student');

        $lessonId = $_POST['lesson_id'] ?? null;
        if (!$lessonId) {
            $this->json(['error' => 'ID de leçon requis'], 400);
        }

        $userId = current_user()['id'];
        $db = \Database::getInstance();

        // Vérifier si le progrès existe
        $existing = $db->fetchOne(
            "SELECT id FROM lesson_progress WHERE student_id = :student_id AND lesson_id = :lesson_id",
            ['student_id' => $userId, 'lesson_id' => $lessonId]
        );

        if ($existing) {
            $db->update('lesson_progress', 
                ['completed' => true, 'completed_at' => date('Y-m-d H:i:s')],
                'id = :id',
                ['id' => $existing['id']]
            );
        } else {
            $db->insert('lesson_progress', [
                'id' => $this->generateUUID(),
                'student_id' => $userId,
                'lesson_id' => $lessonId,
                'completed' => true,
                'completed_at' => date('Y-m-d H:i:s')
            ]);
        }

        // Mettre à jour la progression globale
        $lesson = $db->fetchOne(
            "SELECT cs.course_id FROM course_lessons cl 
             JOIN course_sections cs ON cl.section_id = cs.id 
             WHERE cl.id = :lesson_id",
            ['lesson_id' => $lessonId]
        );

        if ($lesson) {
            $this->enrollmentModel->updateProgress($userId, $lesson['course_id']);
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
