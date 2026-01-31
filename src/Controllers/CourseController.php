<?php
/**
 * Contrôleur des cours (public)
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers;

use App\Models\Course;
use App\Models\Category;
use App\Models\Enrollment;

class CourseController extends Controller {
    private Course $courseModel;
    private Category $categoryModel;

    public function __construct() {
        $this->courseModel = new Course();
        $this->categoryModel = new Category();
    }

    public function index(): void {
        $query = $_GET['q'] ?? '';
        $categoryId = $_GET['category'] ?? null;
        $level = $_GET['level'] ?? null;

        $courses = $this->courseModel->search($query, $categoryId, $level);
        $categories = $this->categoryModel->all();

        $this->view('courses.index', [
            'courses' => $courses,
            'categories' => $categories,
            'filters' => [
                'query' => $query,
                'category' => $categoryId,
                'level' => $level
            ]
        ]);
    }

    public function show(string $id): void {
        $course = $this->courseModel->getWithDetails($id);
        
        if (!$course) {
            $this->redirect('/courses', ['error' => 'Cours non trouvé.']);
        }

        $sections = $this->courseModel->getSections($id);
        $isEnrolled = false;
        $canReview = false;
        $hasReviewed = false;

        if (is_logged_in()) {
            $isEnrolled = $this->courseModel->isEnrolled($id, current_user()['id']);
            
            // Vérifier si l'utilisateur peut laisser un avis (doit être inscrit)
            if ($isEnrolled) {
                $canReview = true;
                
                // Vérifier si l'utilisateur a déjà laissé un avis
                $db = \Database::getInstance();
                $existingReview = $db->fetchOne(
                    "SELECT id FROM reviews WHERE course_id = :course_id AND student_id = :student_id",
                    ['course_id' => $id, 'student_id' => current_user()['id']]
                );
                
                if ($existingReview) {
                    $hasReviewed = true;
                    $canReview = false;
                }
            }
        }

        // Récupérer les avis
        $db = \Database::getInstance();
        $reviews = $db->fetchAll(
            "SELECT r.*, p.full_name, p.avatar_url 
             FROM reviews r 
             LEFT JOIN profiles p ON r.student_id = p.user_id 
             WHERE r.course_id = :course_id 
             ORDER BY r.created_at DESC",
            ['course_id' => $id]
        );

        $this->view('courses.show', [
            'course' => $course,
            'sections' => $sections,
            'isEnrolled' => $isEnrolled,
            'canReview' => $canReview,
            'hasReviewed' => $hasReviewed,
            'reviews' => $reviews
        ]);
    }
}