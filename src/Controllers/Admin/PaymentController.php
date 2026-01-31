<?php
/**
 * Contrôleur Paiements Admin
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers\Admin;

use App\Controllers\Controller;

class PaymentController extends Controller {
    
    public function __construct() {
        require_role('admin');
    }

    public function index(): void {
        $db = \Database::getInstance();

        // Filtres
        $status = $_GET['status'] ?? '';
        $from = $_GET['from'] ?? '';
        $to = $_GET['to'] ?? '';

        $sql = "
            SELECT 
                pay.*,
                c.title as course_title,
                ps.full_name as student_name,
                pp.full_name as professor_name
            FROM payments pay
            JOIN courses c ON pay.course_id = c.id
            JOIN users us ON pay.student_id = us.id
            LEFT JOIN profiles ps ON us.id = ps.user_id
            JOIN users up ON c.professor_id = up.id
            LEFT JOIN profiles pp ON up.id = pp.user_id
            WHERE 1=1
        ";
        $params = [];

        if ($status) {
            $sql .= " AND pay.status = :status";
            $params['status'] = $status;
        }

        if ($from) {
            $sql .= " AND DATE(pay.created_at) >= :from_date";
            $params['from_date'] = $from;
        }

        if ($to) {
            $sql .= " AND DATE(pay.created_at) <= :to_date";
            $params['to_date'] = $to;
        }

        $sql .= " ORDER BY pay.created_at DESC";

        $payments = $db->fetchAll($sql, $params);

        // Statistiques
        $stats = $db->fetchOne("
            SELECT 
                COALESCE(SUM(amount), 0) as total_amount,
                COALESCE(SUM(commission_amount), 0) as total_commission,
                COALESCE(SUM(CASE WHEN MONTH(created_at) = MONTH(CURRENT_DATE()) THEN amount ELSE 0 END), 0) as monthly_amount,
                COUNT(*) as total_count
            FROM payments
            WHERE status = 'completed'
        ");

        $this->view('admin.payments', [
            'payments' => $payments,
            'stats' => $stats ?: ['total_amount' => 0, 'total_commission' => 0, 'monthly_amount' => 0, 'total_count' => 0],
            'filters' => [
                'status' => $status,
                'from' => $from,
                'to' => $to
            ]
        ]);
    }

    public function show(string $id): void {
        $db = \Database::getInstance();

        $payment = $db->fetchOne("
            SELECT 
                pay.*,
                c.title as course_title,
                ps.full_name as student_name,
                us.email as student_email,
                pp.full_name as professor_name
            FROM payments pay
            JOIN courses c ON pay.course_id = c.id
            JOIN users us ON pay.student_id = us.id
            LEFT JOIN profiles ps ON us.id = ps.user_id
            JOIN users up ON c.professor_id = up.id
            LEFT JOIN profiles pp ON up.id = pp.user_id
            WHERE pay.id = :id
        ", ['id' => $id]);

        if (!$payment) {
            flash('error', 'Paiement non trouvé');
            redirect('/admin/payments');
        }

        $this->json(['payment' => $payment]);
    }
}