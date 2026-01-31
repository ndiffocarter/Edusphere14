<?php
/**
 * Contrôleur Dashboard Professeur
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers\Professor;

use App\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;

class DashboardController extends Controller {
    
    public function index(): void {
        require_role('professor');

        $userId = current_user()['id'];
        $courseModel = new Course();
        $enrollmentModel = new Enrollment();
        $paymentModel = new Payment();

        $courses = $courseModel->getByProfessor($userId);
        $recentEnrollments = $enrollmentModel->getRecentByProfessor($userId, 5);
        $revenue = $paymentModel->getProfessorRevenue($userId);

        // Statistiques
        $totalStudents = 0;
        foreach ($courses as $course) {
            $totalStudents += $course['enrollment_count'] ?? 0;
        }

        $this->view('professor.dashboard', [
            'courses' => $courses,
            'recentEnrollments' => $recentEnrollments,
            'stats' => [
                'totalCourses' => count($courses),
                'publishedCourses' => count(array_filter($courses, fn($c) => $c['status'] === 'published')),
                'totalStudents' => $totalStudents,
                'totalRevenue' => $revenue['total_revenue'] ?? 0,
                'monthlyRevenue' => $revenue['monthly_revenue'] ?? 0
            ]
        ]);
    }
}
