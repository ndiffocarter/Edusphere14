<?php
/**
 * Modèle Payment
 * Edusphere - Plateforme E-Learning
 */

namespace App\Models;

class Payment extends Model {
    protected string $table = 'payments';

    public function getByStudent(string $studentId): array {
        $sql = "SELECT pay.*, c.title as course_title, c.thumbnail_url
                FROM payments pay
                JOIN courses c ON pay.course_id = c.id
                WHERE pay.student_id = :student_id
                ORDER BY pay.created_at DESC";
        return $this->db->fetchAll($sql, ['student_id' => $studentId]);
    }

    public function getByProfessor(string $professorId): array {
        $sql = "SELECT pay.*, c.title as course_title, p.full_name as student_name
                FROM payments pay
                JOIN courses c ON pay.course_id = c.id
                LEFT JOIN profiles p ON pay.student_id = p.user_id
                WHERE c.professor_id = :professor_id AND pay.status = 'completed'
                ORDER BY pay.created_at DESC";
        return $this->db->fetchAll($sql, ['professor_id' => $professorId]);
    }

    public function createPayment(string $studentId, string $courseId, float $amount): string {
        $commissionRate = PLATFORM_COMMISSION / 100;
        $commissionAmount = $amount * $commissionRate;
        $professorAmount = $amount - $commissionAmount;

        return $this->create([
            'student_id' => $studentId,
            'course_id' => $courseId,
            'amount' => $amount,
            'commission_amount' => $commissionAmount,
            'professor_amount' => $professorAmount,
            'status' => 'pending'
        ]);
    }

    public function markAsCompleted(string $paymentId, string $transactionId): bool {
        return $this->update($paymentId, [
            'status' => 'completed',
            'transaction_id' => $transactionId
        ]);
    }

    public function markAsRefunded(string $paymentId): bool {
        return $this->update($paymentId, [
            'status' => 'refunded',
            'refund_status' => 'completed'
        ]);
    }

    public function getProfessorRevenue(string $professorId): array {
        $sql = "SELECT 
                    COALESCE(SUM(pay.professor_amount), 0) as total_revenue,
                    COALESCE(SUM(CASE WHEN MONTH(pay.created_at) = MONTH(CURRENT_DATE) 
                                      AND YEAR(pay.created_at) = YEAR(CURRENT_DATE) 
                                 THEN pay.professor_amount ELSE 0 END), 0) as monthly_revenue,
                    COUNT(*) as total_sales
                FROM payments pay
                JOIN courses c ON pay.course_id = c.id
                WHERE c.professor_id = :professor_id AND pay.status = 'completed'";
        return $this->db->fetchOne($sql, ['professor_id' => $professorId]);
    }

    public function getPlatformRevenue(): array {
        $sql = "SELECT 
                    COALESCE(SUM(commission_amount), 0) as total_commission,
                    COALESCE(SUM(CASE WHEN MONTH(created_at) = MONTH(CURRENT_DATE) 
                                      AND YEAR(created_at) = YEAR(CURRENT_DATE) 
                                 THEN commission_amount ELSE 0 END), 0) as monthly_commission,
                    COALESCE(SUM(amount), 0) as total_revenue,
                    COUNT(*) as total_transactions
                FROM payments
                WHERE status = 'completed'";
        return $this->db->fetchOne($sql);
    }

    public function getMonthlyStats(int $months = 6): array {
        $sql = "SELECT 
                    DATE_FORMAT(created_at, '%Y-%m') as month,
                    SUM(amount) as revenue,
                    SUM(commission_amount) as commission,
                    COUNT(*) as transactions
                FROM payments
                WHERE status = 'completed' 
                      AND created_at >= DATE_SUB(CURRENT_DATE, INTERVAL :months MONTH)
                GROUP BY DATE_FORMAT(created_at, '%Y-%m')
                ORDER BY month ASC";
        return $this->db->fetchAll($sql, ['months' => $months]);
    }
}