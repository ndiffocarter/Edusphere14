<?php
/**
 * Contrôleur Dashboard Étudiant - Version Finale Corrigée
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers\Student;

use App\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Badge;
use App\Models\User;

class DashboardController extends Controller {
    
    public function index(): void {
        require_role('student');
        $userId = $_SESSION['user_id'];
        
        $enrollmentModel = new Enrollment();
        $badgeModel = new Badge();
        $userModel = new User();

        // 1. DÉCLENCHEMENT DU SYSTÈME DE POINTS
        // On vérifie si l'étudiant a droit à de nouveaux badges avant de charger la page
        $newBadges = $badgeModel->checkAndAwardBadges($userId);
        if (!empty($newBadges)) {
            flash('success', "Félicitations ! Vous avez gagné " . count($newBadges) . " nouveau(x) badge(s) !");
        }

        // 2. RÉCUPÉRATION DES DONNÉES SYNCHRONISÉES
        $points = $badgeModel->getUserPoints($userId);
        $badges = $badgeModel->getUserBadges($userId);
        $levelData = $badgeModel->getLevel($points); // Calcul du grade (Bronze, Or...)
        $enrollments = $enrollmentModel->getByStudent($userId);
        $leaderboard = $userModel->getLeaderboard(10);

        // 3. CALCUL DES COMPTEURS STATISTIQUES
        $completedCount = 0;
        $inProgressCount = 0;
        foreach ($enrollments as $e) {
            if ($e['completed_at'] !== null) {
                $completedCount++;
            } else {
                $inProgressCount++;
            }
        }

        // 4. AFFICHAGE DE LA VUE
        $this->view('student.dashboard', [
            'enrollments' => array_slice($enrollments, 0, 5), // 5 derniers cours
            'totalEnrollments' => count($enrollments),
            'completedCount' => $completedCount,
            'inProgressCount' => $inProgressCount,
            'badges' => $badges,
            'points' => $points,
            'level' => $levelData,
            'leaderboard' => $leaderboard,
            'newBadges' => $newBadges
        ]);
    }
}