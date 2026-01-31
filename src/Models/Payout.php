<?php
/**
 * Modèle Payout
 * Edusphere - Plateforme E-Learning
 */

namespace App\Models;

class Payout extends Model {
    protected string $table = 'payouts';

    public function getByProfessor(string $professorId): array {
        $sql = "SELECT * FROM payouts WHERE professor_id = :professor_id ORDER BY created_at DESC";
        return $this->db->fetchAll($sql, ['professor_id' => $professorId]);
    }

    public function getPending(): array {
        $sql = "SELECT p.*, pr.full_name as professor_name, pr.paypal_email, pr.bank_account, u.email
                FROM payouts p
                JOIN users u ON p.professor_id = u.id
                LEFT JOIN profiles pr ON u.id = pr.user_id
                WHERE p.status = 'pending'
                ORDER BY p.created_at ASC";
        return $this->db->fetchAll($sql);
    }

    public function getAllWithProfessor(): array {
        $sql = "SELECT p.*, pr.full_name as professor_name, pr.paypal_email
                FROM payouts p
                JOIN profiles pr ON p.professor_id = pr.user_id
                ORDER BY p.created_at DESC";
        return $this->db->fetchAll($sql);
    }

    public function requestPayout(string $professorId, float $amount, string $method, ?string $details = null): string {
        return $this->create([
            'professor_id' => $professorId,
            'amount' => $amount,
            'payout_method' => $method,
            'payout_details' => $details,
            'status' => 'pending'
        ]);
    }

    public function approve(string $payoutId, ?string $notes = null): bool {
        return $this->update($payoutId, [
            'status' => 'approved',
            'admin_notes' => $notes
        ]);
    }

    public function markAsPaid(string $payoutId, ?string $notes = null): bool {
        return $this->update($payoutId, [
            'status' => 'paid',
            'admin_notes' => $notes,
            'processed_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function reject(string $payoutId, ?string $notes = null): bool {
        return $this->update($payoutId, [
            'status' => 'rejected',
            'admin_notes' => $notes,
            'processed_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function getAvailableBalance(string $professorId): float {
        // Total gagné
        $sqlEarned = "SELECT COALESCE(SUM(pay.professor_amount), 0) as earned
                      FROM payments pay
                      JOIN courses c ON pay.course_id = c.id
                      WHERE c.professor_id = :professor_id AND pay.status = 'completed'";
        $earned = $this->db->fetchOne($sqlEarned, ['professor_id' => $professorId]);

        // Total des demandes de paiement (non rejetées)
        $sqlPaidOut = "SELECT COALESCE(SUM(amount), 0) as paid_out
                       FROM payouts
                       WHERE professor_id = :professor_id AND status IN ('pending', 'approved', 'paid')";
        $paidOut = $this->db->fetchOne($sqlPaidOut, ['professor_id' => $professorId]);

        return (float)$earned['earned'] - (float)$paidOut['paid_out'];
    }

    public function getPendingStats(): array {
        $sql = "SELECT 
                    COUNT(*) as pending_count,
                    COALESCE(SUM(amount), 0) as pending_amount
                FROM payouts
                WHERE status = 'pending'";
        return $this->db->fetchOne($sql);
    }
}
