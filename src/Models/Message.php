<?php
/**
 * Modèle Message
 * Edusphere - Plateforme E-Learning
 */

namespace App\Models;

class Message extends Model {
    protected string $table = 'messages';

    public function getConversations(string $userId): array {
        $sql = "SELECT 
                    CASE 
                        WHEN m.sender_id = :user_id THEN m.receiver_id 
                        ELSE m.sender_id 
                    END as other_user_id,
                    p.full_name as other_user_name,
                    p.avatar_url as other_user_avatar,
                    u.role as other_user_role,
                    m.content as last_message,
                    m.created_at as last_message_at,
                    (SELECT COUNT(*) FROM messages 
                     WHERE sender_id = other_user_id AND receiver_id = :user_id2 AND `read` = 0) as unread_count
                FROM messages m
                JOIN users u ON (CASE WHEN m.sender_id = :user_id3 THEN m.receiver_id ELSE m.sender_id END) = u.id
                LEFT JOIN profiles p ON u.id = p.user_id
                WHERE m.sender_id = :user_id4 OR m.receiver_id = :user_id5
                GROUP BY other_user_id, p.full_name, p.avatar_url, u.role
                ORDER BY last_message_at DESC";
        
        return $this->db->fetchAll($sql, [
            'user_id' => $userId,
            'user_id2' => $userId,
            'user_id3' => $userId,
            'user_id4' => $userId,
            'user_id5' => $userId
        ]);
    }

    public function getConversation(string $userId, string $otherUserId): array {
        $sql = "SELECT m.*, 
                       ps.full_name as sender_name, ps.avatar_url as sender_avatar,
                       pr.full_name as receiver_name, pr.avatar_url as receiver_avatar
                FROM messages m
                LEFT JOIN profiles ps ON m.sender_id = ps.user_id
                LEFT JOIN profiles pr ON m.receiver_id = pr.user_id
                WHERE (m.sender_id = :user_id AND m.receiver_id = :other_id)
                   OR (m.sender_id = :other_id2 AND m.receiver_id = :user_id2)
                ORDER BY m.created_at ASC";
        
        return $this->db->fetchAll($sql, [
            'user_id' => $userId,
            'other_id' => $otherUserId,
            'other_id2' => $otherUserId,
            'user_id2' => $userId
        ]);
    }

    public function sendMessage(string $senderId, string $receiverId, string $content): string {
        return $this->create([
            'sender_id' => $senderId,
            'receiver_id' => $receiverId,
            'content' => $content,
            'read' => false
        ]);
    }

    public function markAsRead(string $senderId, string $receiverId): int {
        return $this->db->update(
            $this->table,
            ['read' => true],
            'sender_id = :sender_id AND receiver_id = :receiver_id AND `read` = 0',
            ['sender_id' => $senderId, 'receiver_id' => $receiverId]
        );
    }

    public function getUnreadCount(string $userId): int {
        $sql = "SELECT COUNT(*) as count FROM messages WHERE receiver_id = :user_id AND `read` = 0";
        $result = $this->db->fetchOne($sql, ['user_id' => $userId]);
        return (int) $result['count'];
    }
}
