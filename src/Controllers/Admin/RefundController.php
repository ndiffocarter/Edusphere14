<?php
/**
 * Contrôleur Remboursements Admin
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Models\Payment;

class RefundController extends Controller {
    
    public function index(): void {
        require_role('admin');

        $status = $_GET['status'] ?? null;
        $db = \Database::getInstance();

        $sql = "SELECT rr.*, p.full_name as student_name, p.avatar_url as student_avatar,
                       pay.amount, pay.course_id,
                       c.title as course_title
                FROM refund_requests rr
                JOIN profiles p ON rr.student_id = p.user_id
                JOIN payments pay ON rr.payment_id = pay.id
                JOIN courses c ON pay.course_id = c.id";
        $params = [];

        if ($status) {
            $sql .= " WHERE rr.status = :status";
            $params['status'] = $status;
        }

        $sql .= " ORDER BY rr.created_at DESC";

        $refunds = $db->fetchAll($sql, $params);

        // Stats
        $stats = [
            'pending' => $db->fetchOne("SELECT COUNT(*) as count FROM refund_requests WHERE status = 'pending'")['count'],
            'approved' => $db->fetchOne("SELECT COUNT(*) as count FROM refund_requests WHERE status = 'approved'")['count'],
            'rejected' => $db->fetchOne("SELECT COUNT(*) as count FROM refund_requests WHERE status = 'rejected'")['count']
        ];

        $this->view('admin.refunds', [
            'refunds' => $refunds,
            'stats' => $stats,
            'filters' => ['status' => $status]
        ]);
    }

    public function process(): void {
        require_role('admin');

        $refundId = $_POST['refund_id'] ?? null;
        $action = $_POST['action'] ?? null;
        $response = $_POST['admin_response'] ?? null;

        if (!$refundId || !in_array($action, ['approve', 'reject'])) {
            $this->redirect('/admin/refunds', ['error' => 'Données invalides.']);
        }

        $db = \Database::getInstance();
        
        $refund = $db->fetchOne("SELECT * FROM refund_requests WHERE id = :id", ['id' => $refundId]);
        if (!$refund) {
            $this->redirect('/admin/refunds', ['error' => 'Demande non trouvée.']);
        }

        $newStatus = $action === 'approve' ? 'approved' : 'rejected';

        $db->update('refund_requests', [
            'status' => $newStatus,
            'admin_response' => $response,
            'processed_at' => date('Y-m-d H:i:s'),
            'processed_by' => current_user()['id']
        ], 'id = :id', ['id' => $refundId]);

        if ($action === 'approve') {
            // Marquer le paiement comme remboursé
            $paymentModel = new Payment();
            $paymentModel->markAsRefunded($refund['payment_id']);

            // Supprimer l'inscription
            $payment = $db->fetchOne("SELECT * FROM payments WHERE id = :id", ['id' => $refund['payment_id']]);
            if ($payment) {
                $db->delete('enrollments', 'student_id = :student_id AND course_id = :course_id', [
                    'student_id' => $refund['student_id'],
                    'course_id' => $payment['course_id']
                ]);
            }
        }

        $message = $action === 'approve' ? 'Remboursement approuvé.' : 'Demande rejetée.';
        $this->redirect('/admin/refunds', ['success' => $message]);
    }
}
