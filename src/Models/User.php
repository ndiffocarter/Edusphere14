<?php
/**
 * Modèle User
 * Edusphere - Plateforme E-Learning
 */

namespace App\Models;

class User extends Model {
    protected string $table = 'users';

    public function findByEmail(string $email): ?array {
        return $this->findWhere(['email' => $email]);
    }

    public function createWithProfile(array $userData, array $profileData = []): string {
        $userId = $this->create($userData);
        
        $profile = new Profile();
        $profile->create(array_merge($profileData, ['user_id' => $userId]));
        
        return $userId;
    }

    public function getWithProfile(string $id): ?array {
        // Récupérer le rôle depuis user_roles OU depuis users.role (fallback)
        $sql = "SELECT u.*, p.full_name, p.avatar_url, p.bio, p.phone, p.paypal_email, p.bank_account,
                       COALESCE(ur.role, u.role) as role
                FROM users u
                LEFT JOIN profiles p ON u.id = p.user_id
                LEFT JOIN user_roles ur ON u.id = ur.user_id
                WHERE u.id = :id";
        return $this->db->fetchOne($sql, ['id' => $id]);
    }

    public function getProfessors(): array {
        // Récupérer les professeurs depuis user_roles OU users.role
        $sql = "SELECT u.*, p.full_name, p.avatar_url, p.bio,
                       COALESCE(ur.role, u.role) as role,
                       (SELECT COUNT(*) FROM courses WHERE professor_id = u.id AND status = 'published') as course_count,
                       (SELECT COUNT(*) FROM enrollments e 
                        JOIN courses c ON e.course_id = c.id 
                        WHERE c.professor_id = u.id) as student_count
                FROM users u
                LEFT JOIN profiles p ON u.id = p.user_id
                LEFT JOIN user_roles ur ON u.id = ur.user_id
                WHERE COALESCE(ur.role, u.role) = 'professor'
                ORDER BY student_count DESC";
        return $this->db->fetchAll($sql);
    }

    public function getStudents(): array {
        // Récupérer les étudiants depuis user_roles OU users.role
        $sql = "SELECT u.*, p.full_name, p.avatar_url,
                       COALESCE(ur.role, u.role) as role,
                       (SELECT COUNT(*) FROM enrollments WHERE student_id = u.id) as enrollment_count
                FROM users u
                LEFT JOIN profiles p ON u.id = p.user_id
                LEFT JOIN user_roles ur ON u.id = ur.user_id
                WHERE COALESCE(ur.role, u.role) = 'student'
                ORDER BY u.created_at DESC";
        return $this->db->fetchAll($sql);
    }

    public function verifyPassword(string $email, string $password): ?array {
        $user = $this->findByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return null;
    }

    public function updatePassword(string $userId, string $newPassword): bool {
        return $this->update($userId, [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT)
        ]);
    }

    public function getLeaderboard(int $limit = 10): array {
        // Récupérer le leaderboard depuis user_roles OU users.role
        $sql = "SELECT u.id, p.full_name, p.avatar_url,
                       COALESCE(SUM(b.points), 0) as total_points,
                       (SELECT COUNT(*) FROM enrollments WHERE student_id = u.id AND completed_at IS NOT NULL) as completed_courses
                FROM users u
                LEFT JOIN profiles p ON u.id = p.user_id
                LEFT JOIN user_roles ur ON u.id = ur.user_id
                LEFT JOIN user_badges ub ON u.id = ub.user_id
                LEFT JOIN badges b ON ub.badge_id = b.id
                WHERE COALESCE(ur.role, u.role) = 'student'
                GROUP BY u.id, p.full_name, p.avatar_url
                ORDER BY total_points DESC
                LIMIT :limit";
        return $this->db->fetchAll($sql, ['limit' => $limit]);
    }

    /**
     * Récupère le rôle d'un utilisateur
     */
    public function getUserRole(string $userId): ?string {
        // D'abord essayer user_roles, sinon fallback sur users.role
        $sql = "SELECT COALESCE(ur.role, u.role) as role
                FROM users u
                LEFT JOIN user_roles ur ON u.id = ur.user_id
                WHERE u.id = :user_id";
        $result = $this->db->fetchOne($sql, ['user_id' => $userId]);
        return $result['role'] ?? null;
    }
}
