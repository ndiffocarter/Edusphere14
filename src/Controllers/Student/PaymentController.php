<?php
/**
 * Contrôleur Paiements Étudiant
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers\Student;

use App\Controllers\Controller;
use App\Models\Payment;

class PaymentController extends Controller {
    private Payment $paymentModel;

    public function __construct() {
        $this->paymentModel = new Payment();
    }

    /**
     * Liste des paiements de l'étudiant
     */
    public function index(): void {
        require_role('student');

        $userId = current_user()['id'];
        $db = \Database::getInstance();
        
        $payments = $db->fetchAll(
            "SELECT p.*, c.title as course_title, c.thumbnail_url,
                    prof.full_name as professor_name
             FROM payments p
             JOIN courses c ON p.course_id = c.id
             JOIN profiles prof ON c.professor_id = prof.user_id
             WHERE p.student_id = :student_id
             ORDER BY p.created_at DESC",
            ['student_id' => $userId]
        );

        $this->view('student.payments', [
            'payments' => $payments
        ]);
    }

    /**
     * Détail d'un paiement
     */
    public function show(string $id): void {
        require_role('student');

        $userId = current_user()['id'];
        $db = \Database::getInstance();
        
        $payment = $db->fetchOne(
            "SELECT p.*, c.title as course_title, c.thumbnail_url, c.description as course_description,
                    prof.full_name as professor_name
             FROM payments p
             JOIN courses c ON p.course_id = c.id
             JOIN profiles prof ON c.professor_id = prof.user_id
             WHERE p.id = :id AND p.student_id = :student_id",
            ['id' => $id, 'student_id' => $userId]
        );

        if (!$payment) {
            $this->redirect('/student/payments', ['error' => 'Paiement non trouvé.']);
        }

        $this->view('student.payment-detail', [
            'payment' => $payment
        ]);
    }

    /**
     * Demander un remboursement
     */
    public function requestRefund(string $paymentId): void {
        require_role('student');

        $userId = current_user()['id'];
        $db = \Database::getInstance();
        
        $payment = $db->fetchOne(
            "SELECT p.*, c.title as course_title 
             FROM payments p
             JOIN courses c ON p.course_id = c.id
             WHERE p.id = :id AND p.student_id = :student_id AND p.status = 'completed'",
            ['id' => $paymentId, 'student_id' => $userId]
        );

        if (!$payment) {
            $this->redirect('/student/payments', ['error' => 'Paiement non trouvé ou non éligible au remboursement.']);
        }

        // Vérifier si une demande existe déjà
        $existingRequest = $db->fetchOne(
            "SELECT id FROM refund_requests WHERE payment_id = :payment_id AND status = 'pending'",
            ['payment_id' => $paymentId]
        );

        if ($existingRequest) {
            $this->redirect('/student/payments', ['error' => 'Une demande de remboursement est déjà en cours.']);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf($_POST['csrf_token'] ?? '')) {
                $this->redirect('/student/payments/' . $paymentId . '/refund', ['error' => 'Session expirée.']);
            }

            $reason = trim($_POST['reason'] ?? '');
            if (empty($reason)) {
                $this->redirect('/student/payments/' . $paymentId . '/refund', ['error' => 'Veuillez indiquer la raison.']);
            }

            $refundId = $this->generateUUID();
            $db->insert('refund_requests', [
                'id' => $refundId,
                'payment_id' => $paymentId,
                'student_id' => $userId,
                'reason' => $reason,
                'status' => 'pending'
            ]);

            // Mettre à jour le statut de remboursement du paiement
            $db->update('payments', 
                ['refund_status' => 'pending'],
                'id = :id',
                ['id' => $paymentId]
            );

            // Notifier l'admin
            $emailService = new \App\Services\EmailService();
            $user = current_user();
            $emailService->sendRefundRequest(
                'admin@edusphere.com',
                $user['full_name'] ?? $user['email'],
                $payment['course_title'],
                $payment['amount'],
                $reason
            );

            $this->redirect('/student/payments', ['success' => 'Votre demande de remboursement a été soumise.']);
        }

        $this->view('student.refund-request', [
            'payment' => $payment
        ]);
    }

    /**
     * Télécharger la facture
     */
    public function downloadInvoice(string $paymentId): void {
        require_role('student');

        $userId = current_user()['id'];
        $db = \Database::getInstance();
        
        $payment = $db->fetchOne(
            "SELECT p.*, c.title as course_title, 
                    prof.full_name as professor_name,
                    stud.full_name as student_name, stud.email as student_email
             FROM payments p
             JOIN courses c ON p.course_id = c.id
             JOIN profiles prof ON c.professor_id = prof.user_id
             JOIN profiles stud ON p.student_id = stud.user_id
             WHERE p.id = :id AND p.student_id = :student_id AND p.status = 'completed'",
            ['id' => $paymentId, 'student_id' => $userId]
        );

        if (!$payment) {
            $this->redirect('/student/payments', ['error' => 'Paiement non trouvé.']);
        }

        $pdfService = new \App\Services\PdfService();
        $pdfContent = $pdfService->generateInvoice([
            'invoice_number' => 'INV-' . strtoupper(substr($payment['id'], 0, 8)),
            'date' => $payment['created_at'],
            'student_name' => $payment['student_name'],
            'student_email' => $payment['student_email'],
            'course_title' => $payment['course_title'],
            'professor_name' => $payment['professor_name'],
            'amount' => $payment['amount'],
            'payment_method' => $payment['paypal_transaction_id'] ? 'PayPal' : 'Mobile Money',
            'transaction_id' => $payment['paypal_transaction_id'] ?? $payment['id']
        ]);

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="facture-' . substr($payment['id'], 0, 8) . '.pdf"');
        echo $pdfContent;
        exit;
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