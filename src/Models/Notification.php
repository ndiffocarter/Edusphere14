<?php
/**
 * Modèle Notification
 * Edusphere - Plateforme E-Learning
 */

namespace App\Models;

class Notification extends Model {
    protected string $table = 'notifications';

    public function getByUser(string $userId, int $limit = 20): array {
        $sql = "SELECT * FROM notifications WHERE user_id = :user_id ORDER BY created_at DESC LIMIT :limit";
        return $this->db->fetchAll($sql, ['user_id' => $userId, 'limit' => $limit]);
    }

    public function getUnread(string $userId): array {
        $sql = "SELECT * FROM notifications WHERE user_id = :user_id AND `read` = 0 ORDER BY created_at DESC";
        return $this->db->fetchAll($sql, ['user_id' => $userId]);
    }

    public function getUnreadCount(string $userId): int {
        $sql = "SELECT COUNT(*) as count FROM notifications WHERE user_id = :user_id AND `read` = 0";
        $result = $this->db->fetchOne($sql, ['user_id' => $userId]);
        return (int) $result['count'];
    }

    public function getLatest(string $userId, int $limit = 5): array {
        $sql = "SELECT * FROM notifications WHERE user_id = :user_id ORDER BY created_at DESC LIMIT :limit";
        return $this->db->fetchAll($sql, ['user_id' => $userId, 'limit' => $limit]);
    }

    public function createNotification(string $userId, string $title, string $message, string $type = 'info', ?array $data = null): string {
        return $this->create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'data' => $data ? json_encode($data) : null,
            'read' => false
        ]);
    }

    public function markAsRead(string $notificationId): bool {
        return $this->update($notificationId, ['read' => true]);
    }

    public function markAllAsRead(string $userId): int {
        return $this->db->update(
            $this->table,
            ['read' => true],
            'user_id = :user_id AND `read` = 0',
            ['user_id' => $userId]
        );
    }

    public function notifyEnrollment(string $professorId, string $studentName, string $courseTitle): string {
        return $this->createNotification(
            $professorId,
            'Nouvelle inscription',
            "{$studentName} s'est inscrit à votre cours \"{$courseTitle}\"",
            'enrollment'
        );
    }

    public function notifyPayment(string $professorId, float $amount, string $courseTitle): string {
        return $this->createNotification(
            $professorId,
            'Paiement reçu',
            "Vous avez reçu " . format_price($amount) . " pour le cours \"{$courseTitle}\"",
            'payment'
        );
    }

    public function notifyNewContent(string $studentId, string $courseTitle, string $lessonTitle): string {
        return $this->createNotification(
            $studentId,
            'Nouveau contenu disponible',
            "Une nouvelle leçon \"{$lessonTitle}\" a été ajoutée au cours \"{$courseTitle}\"",
            'new_content'
        );
    }

    public function notifyPayoutUpdate(string $professorId, float $amount, string $status): string {
        $statusText = match($status) {
            'approved' => 'approuvée',
            'paid' => 'effectuée',
            'rejected' => 'rejetée',
            default => 'mise à jour'
        };

        return $this->createNotification(
            $professorId,
            'Demande de paiement ' . $statusText,
            "Votre demande de paiement de " . format_price($amount) . " a été {$statusText}.",
            'payout'
        );
    }

    public function notifyBadgeEarned(string $userId, string $badgeName, string $badgeIcon): string {
        return $this->createNotification(
            $userId,
            'Nouveau badge obtenu ! ' . $badgeIcon,
            "Félicitations ! Vous avez obtenu le badge \"{$badgeName}\"",
            'badge'
        );
    }
}