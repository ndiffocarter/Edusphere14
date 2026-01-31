<?php
/**
 * Modèle Badge - Version Complète et Corrigée
 * Edusphere - Plateforme E-Learning
 */

namespace App\Models;

class Badge extends Model {
    protected string $table = 'badges';

    /**
     * Récupérer les badges obtenus par un utilisateur
     */
    public function getUserBadges(string $userId): array {
        return $this->db->fetchAll("
            SELECT b.*, ub.earned_at
            FROM user_badges ub
            JOIN badges b ON ub.badge_id = b.id
            WHERE ub.user_id = :user_id
            ORDER BY ub.earned_at DESC
        ", ['user_id' => $userId]);
    }

    /**
     * Calculer les points totaux d'un utilisateur
     */
    public function getUserPoints(string $userId): int {
        $result = $this->db->fetchOne("
            SELECT COALESCE(SUM(b.points), 0) as total 
            FROM user_badges ub 
            JOIN badges b ON ub.badge_id = b.id 
            WHERE ub.user_id = :user_id
        ", ['user_id' => $userId]);
        return (int)($result['total'] ?? 0);
    }

   /**
 * Vérifie TOUS les badges éligibles et les attribue
 */
public function checkAndAwardBadges(string $userId): array {
    $newBadges = [];
    
    // 1. Récupérer les statistiques réelles de l'étudiant
    $stats = [
        'enrollments'    => (int)$this->db->fetchOne("SELECT COUNT(*) as total FROM enrollments WHERE student_id = :id", ['id' => $userId])['total'],
        'completions'    => (int)$this->db->fetchOne("SELECT COUNT(*) as total FROM enrollments WHERE student_id = :id AND completed_at IS NOT NULL", ['id' => $userId])['total'],
        'quizzes_passed' => (int)$this->db->fetchOne("SELECT COUNT(*) as total FROM quiz_attempts WHERE student_id = :id AND passed = 1", ['id' => $userId])['total'],
        'reviews'        => (int)$this->db->fetchOne("SELECT COUNT(*) as total FROM reviews WHERE student_id = :id", ['id' => $userId])['total']
    ];

    // 2. Récupérer les badges que l'utilisateur n'a pas encore
    $availableBadges = $this->db->fetchAll("
        SELECT * FROM badges 
        WHERE id NOT IN (SELECT badge_id FROM user_badges WHERE user_id = :uid)
    ", ['uid' => $userId]);

    // 3. Comparer chaque badge aux statistiques
    foreach ($availableBadges as $badge) {
        $type = $badge['requirement_type'];
        $needed = (int)$badge['requirement_value'];
        $hasWon = false;

        // Logique de correspondance entre le type en BD et les stats PHP
        if ($type === 'enrollments' || $type === 'first_course') {
            if ($stats['enrollments'] >= $needed) $hasWon = true;
        } 
        elseif ($type === 'completions') {
            if ($stats['completions'] >= $needed) $hasWon = true;
        }
        elseif ($type === 'quizzes_passed') {
            if ($stats['quizzes_passed'] >= $needed) $hasWon = true;
        }
        elseif ($type === 'reviews') {
            if ($stats['reviews'] >= $needed) $hasWon = true;
        }

        // 4. Si gagné, on enregistre en base
        if ($hasWon) {
            $this->db->insert('user_badges', [
                'id' => $this->generateUUID(),
                'user_id' => $userId,
                'badge_id' => $badge['id'],
                'earned_at' => date('Y-m-d H:i:s')
            ]);
            $newBadges[] = $badge;
        }
    }

    return $newBadges;
}

    /**
     * Calculer les données de niveau
     */
    public function getLevel(int $points): array {
        $levels = [
            ['name' => 'Novice', 'min' => 0, 'color' => '#94a3b8'],
            ['name' => 'Apprenti', 'min' => 50, 'color' => '#10b981'],
            ['name' => 'Expert', 'min' => 200, 'color' => '#3b82f6'],
            ['name' => 'Maître', 'min' => 500, 'color' => '#f59e0b'],
            ['name' => 'Légende', 'min' => 1000, 'color' => '#7c3aed'],
        ];

        $current = $levels[0];
        $next = null;

        foreach ($levels as $index => $level) {
            if ($points >= $level['min']) {
                $current = $level;
                $next = $levels[$index + 1] ?? null;
            }
        }

        $progress = 0;
        if ($next) {
            $range = $next['min'] - $current['min'];
            $earned = $points - $current['min'];
            $progress = ($range > 0) ? round(($earned / $range) * 100) : 0;
        } else {
            $progress = 100;
        }

        return [
            'current' => $current,
            'next' => $next,
            'progress' => $progress
        ];
    }
}