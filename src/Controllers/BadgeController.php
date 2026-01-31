<?php
/**
 * Contrôleur Badges - Version Finale Corrigée
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers;

use App\Models\Badge;

class BadgeController extends Controller {

    public function index(): void {
        require_auth();
        $userId = $_SESSION['user_id'];
        $db = \Database::getInstance();
        $badgeModel = new Badge();

        // 1. FORCER LA VÉRIFICATION DES BADGES (Attribution automatique)
        // Cela traite les types 'enrollments', 'first_course', 'completions', etc.
        $badgeModel->checkAndAwardBadges($userId);

        // 2. Récupérer tous les badges définis en base
        $allBadges = $db->fetchAll("SELECT * FROM badges ORDER BY points ASC");

        // 3. Récupérer les badges déjà obtenus par l'utilisateur
        $userBadgesRaw = $db->fetchAll("SELECT badge_id, earned_at FROM user_badges WHERE user_id = :user_id", [
            'user_id' => $userId
        ]);
        
        $earnedIds = array_column($userBadgesRaw, 'badge_id');
        $earnedDates = array_combine(array_column($userBadgesRaw, 'badge_id'), array_column($userBadgesRaw, 'earned_at'));

        // 4. Fusionner les données pour la vue
        foreach ($allBadges as &$badge) {
            $badge['is_earned'] = in_array($badge['id'], $earnedIds);
            $badge['earned_at'] = $badge['is_earned'] ? $earnedDates[$badge['id']] : null;
        }

        // 5. Calculer le total réel des points (Somme des points des badges acquis)
        $points = $badgeModel->getUserPoints($userId);

        // 6. Leaderboard (Top 5)
        $leaderboard = $db->fetchAll("
            SELECT p.full_name, p.avatar_url, COALESCE(SUM(b.points), 0) as total_points
            FROM user_badges ub
            JOIN badges b ON ub.badge_id = b.id
            JOIN profiles p ON ub.user_id = p.user_id
            GROUP BY ub.user_id
            ORDER BY total_points DESC
            LIMIT 5
        ");

        $this->view('badges.index', [
            'badges' => $allBadges,
            'totalPoints' => $points,
            'earnedCount' => count($earnedIds),
            'leaderboard' => $leaderboard
        ]);
    }
}