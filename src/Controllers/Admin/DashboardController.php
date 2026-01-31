<?php
/**
 * Contrôleur Dashboard Admin
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Models\User;
use App\Models\Course;
use App\Models\Payment;
use App\Models\Payout;

class DashboardController extends Controller {
    
    public function index(): void {
        require_role('admin');

        $userModel = new User();
        $courseModel = new Course();
        $paymentModel = new Payment();
        $payoutModel = new Payout();
        $db = \Database::getInstance();

        $platformRevenue = $paymentModel->getPlatformRevenue();
        $monthlyStats = $paymentModel->getMonthlyStats(6);
        $pendingPayouts = $payoutModel->getPendingStats();

        // Récupérer les professeurs avec le plus de cours
        $topProfessors = $db->fetchAll("
            SELECT u.id, p.full_name, p.avatar_url, u.email,
                   COUNT(DISTINCT c.id) as course_count,
                   COUNT(DISTINCT e.student_id) as total_students
            FROM users u
            LEFT JOIN profiles p ON u.id = p.user_id
            LEFT JOIN courses c ON u.id = c.professor_id AND c.status = 'published'
            LEFT JOIN enrollments e ON c.id = e.course_id
            WHERE u.role = 'professor'
            GROUP BY u.id, p.full_name, p.avatar_url, u.email
            HAVING course_count > 0
            ORDER BY course_count DESC, total_students DESC
            LIMIT 10
        ");

        // Récupérer les étudiants actifs avec leurs cours
        $topStudents = $db->fetchAll("
            SELECT u.id, p.full_name, p.avatar_url, u.email,
                   COUNT(e.id) as enrolled_count,
                   AVG(e.progress) as avg_progress,
                   COUNT(CASE WHEN e.completed_at IS NOT NULL THEN 1 END) as completed_count
            FROM users u
            LEFT JOIN profiles p ON u.id = p.user_id
            LEFT JOIN enrollments e ON u.id = e.student_id
            WHERE u.role = 'student'
            GROUP BY u.id, p.full_name, p.avatar_url, u.email
            HAVING enrolled_count > 0
            ORDER BY enrolled_count DESC, avg_progress DESC
            LIMIT 10
        ");

        $this->view('admin.dashboard', [
            'stats' => [
                'totalUsers' => $userModel->count(),
                'totalStudents' => $userModel->count(['role' => 'student']),
                'totalProfessors' => $userModel->count(['role' => 'professor']),
                'totalCourses' => $courseModel->count(),
                'publishedCourses' => $courseModel->count(['status' => 'published']),
                'totalRevenue' => $platformRevenue['total_revenue'] ?? 0,
                'totalCommission' => $platformRevenue['total_commission'] ?? 0,
                'monthlyCommission' => $platformRevenue['monthly_commission'] ?? 0,
                'pendingPayoutsCount' => $pendingPayouts['pending_count'] ?? 0,
                'pendingPayoutsAmount' => $pendingPayouts['pending_amount'] ?? 0
            ],
            'monthlyStats' => $monthlyStats,
            'topProfessors' => $topProfessors,
            'topStudents' => $topStudents
        ]);
    }
}
