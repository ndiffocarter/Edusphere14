<?php
/**
 * Contrôleur Ventes du Professeur
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers\Professor;

use App\Controllers\Controller;

class SalesController extends Controller {
    
    public function __construct() {
        require_role('professor');
    }

    public function index(): void {
        $db = \Database::getInstance();
        $professorId = $_SESSION['user_id'];

        // Récupérer toutes les ventes - FIX: Remove payment_method column that doesn't exist
        $sales = $db->fetchAll("
            SELECT 
                pay.id,
                pay.amount,
                pay.professor_amount,
                pay.commission_amount,
                pay.status,
                pay.created_at,
                pay.paypal_transaction_id,
                c.title as course_title,
                p.full_name as student_name,
                u.email as student_email
            FROM payments pay
            JOIN courses c ON pay.course_id = c.id
            JOIN users u ON pay.student_id = u.id
            LEFT JOIN profiles p ON u.id = p.user_id
            WHERE c.professor_id = :professor_id
            ORDER BY pay.created_at DESC
        ", ['professor_id' => $professorId]);

        // Statistiques
        $stats = $db->fetchOne("
            SELECT 
                COUNT(*) as total_sales,
                COALESCE(SUM(CASE WHEN pay.status = 'completed' THEN pay.amount ELSE 0 END), 0) as total_amount,
                COALESCE(SUM(CASE WHEN pay.status = 'completed' THEN pay.professor_amount ELSE 0 END), 0) as total_revenue,
                COALESCE(SUM(CASE WHEN pay.status = 'completed' AND MONTH(pay.created_at) = MONTH(CURRENT_DATE()) THEN pay.professor_amount ELSE 0 END), 0) as monthly_revenue
            FROM payments pay
            JOIN courses c ON pay.course_id = c.id
            WHERE c.professor_id = :professor_id
        ", ['professor_id' => $professorId]);

        // Calculer le solde disponible (revenus - retraits)
        $payoutStats = $db->fetchOne("
            SELECT 
                COALESCE(SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END), 0) as withdrawn,
                COALESCE(SUM(CASE WHEN status IN ('pending', 'approved') THEN amount ELSE 0 END), 0) as pending
            FROM payouts 
            WHERE professor_id = :professor_id
        ", ['professor_id' => $professorId]);

        $totalRevenue = $stats['total_revenue'] ?? 0;
        $withdrawn = $payoutStats['withdrawn'] ?? 0;
        $pending = $payoutStats['pending'] ?? 0;
        $availableBalance = $totalRevenue - $withdrawn - $pending;

        $this->view('professor.sales', [
            'sales' => $sales,
            'stats' => $stats ?: ['total_sales' => 0, 'total_amount' => 0, 'total_revenue' => 0, 'monthly_revenue' => 0],
            'availableBalance' => $availableBalance,
            'withdrawn' => $withdrawn,
            'pending' => $pending
        ]);
    }
}