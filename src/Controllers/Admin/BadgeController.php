<?php
/**
 * Contrôleur Admin Badges
 * Edusphere - Plateforme E-Learning
 * Gestion CRUD des badges et statistiques d'attribution
 */

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Models\Badge;

class BadgeController extends Controller {
    private Badge $badgeModel;

    public function __construct() {
        $this->badgeModel = new Badge();
    }

    /**
     * Liste des badges avec statistiques
     */
    public function index(): void {
        require_role('admin');

        $db = \Database::getInstance();
        
        // Récupérer tous les badges avec statistiques
        $badges = $db->fetchAll("
            SELECT b.*, 
                   COUNT(ub.id) as awarded_count
            FROM badges b
            LEFT JOIN user_badges ub ON b.id = ub.badge_id
            GROUP BY b.id
            ORDER BY b.category, b.requirement_value
        ");

        // Statistiques globales
        $totalAwarded = $db->fetchOne("SELECT COUNT(*) as cnt FROM user_badges")['cnt'] ?? 0;
        $usersWithBadges = $db->fetchOne("SELECT COUNT(DISTINCT user_id) as cnt FROM user_badges")['cnt'] ?? 0;
        $totalPoints = $db->fetchOne("
            SELECT COALESCE(SUM(b.points), 0) as total 
            FROM user_badges ub 
            JOIN badges b ON ub.badge_id = b.id
        ")['total'] ?? 0;

        $this->view('admin.badges', [
            'badges' => $badges,
            'totalAwarded' => $totalAwarded,
            'usersWithBadges' => $usersWithBadges,
            'totalPoints' => $totalPoints
        ]);
    }

    /**
     * Créer un badge
     */
    public function store(): void {
        require_role('admin');

        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $icon = trim($_POST['icon'] ?? '🏆');
        $points = (int)($_POST['points'] ?? 10);
        $category = $_POST['category'] ?? 'bronze';
        $requirementType = $_POST['requirement_type'] ?? 'enrollments';
        $requirementValue = (int)($_POST['requirement_value'] ?? 1);

        if (empty($name)) {
            flash('error', 'Le nom du badge est requis');
            redirect('/admin/badges');
            return;
        }

        $db = \Database::getInstance();
        
        try {
            $badgeId = $this->generateUUID();
            
            $db->query("
                INSERT INTO badges (id, name, description, icon, points, category, requirement_type, requirement_value, created_at)
                VALUES (:id, :name, :description, :icon, :points, :category, :requirement_type, :requirement_value, NOW())
            ", [
                'id' => $badgeId,
                'name' => $name,
                'description' => $description,
                'icon' => $icon,
                'points' => $points,
                'category' => $category,
                'requirement_type' => $requirementType,
                'requirement_value' => $requirementValue
            ]);

            flash('success', 'Badge créé avec succès');
        } catch (\Exception $e) {
            flash('error', 'Erreur lors de la création: ' . $e->getMessage());
        }
        
        redirect('/admin/badges');
    }

    /**
     * Page d'édition d'un badge
     */
    public function edit(string $badgeId): void {
        require_role('admin');

        $db = \Database::getInstance();
        
        $badge = $db->fetchOne("SELECT * FROM badges WHERE id = :id", ['id' => $badgeId]);
        
        if (!$badge) {
            flash('error', 'Badge non trouvé');
            redirect('/admin/badges');
            return;
        }

        $this->view('admin.badges-edit', [
            'badge' => $badge
        ]);
    }

    /**
     * Mettre à jour un badge
     */
    public function update(string $badgeId): void {
        require_role('admin');

        $db = \Database::getInstance();
        
        $badge = $db->fetchOne("SELECT * FROM badges WHERE id = :id", ['id' => $badgeId]);
        
        if (!$badge) {
            flash('error', 'Badge non trouvé');
            redirect('/admin/badges');
            return;
        }

        $name = trim($_POST['name'] ?? $badge['name']);
        $description = trim($_POST['description'] ?? $badge['description']);
        $icon = trim($_POST['icon'] ?? $badge['icon']);
        $points = (int)($_POST['points'] ?? $badge['points']);
        $category = $_POST['category'] ?? $badge['category'];
        $requirementType = $_POST['requirement_type'] ?? $badge['requirement_type'];
        $requirementValue = (int)($_POST['requirement_value'] ?? $badge['requirement_value']);

        try {
            $db->query("
                UPDATE badges SET
                    name = :name,
                    description = :description,
                    icon = :icon,
                    points = :points,
                    category = :category,
                    requirement_type = :requirement_type,
                    requirement_value = :requirement_value
                WHERE id = :id
            ", [
                'id' => $badgeId,
                'name' => $name,
                'description' => $description,
                'icon' => $icon,
                'points' => $points,
                'category' => $category,
                'requirement_type' => $requirementType,
                'requirement_value' => $requirementValue
            ]);

            flash('success', 'Badge mis à jour avec succès');
        } catch (\Exception $e) {
            flash('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
        
        redirect('/admin/badges');
    }

    /**
     * Supprimer un badge
     */
    public function delete(string $badgeId): void {
        require_role('admin');

        $db = \Database::getInstance();
        
        // Vérifier si le badge existe
        $badge = $db->fetchOne("SELECT * FROM badges WHERE id = :id", ['id' => $badgeId]);
        
        if (!$badge) {
            flash('error', 'Badge non trouvé');
            redirect('/admin/badges');
            return;
        }

        try {
            // Supprimer les attributions d'abord
            $db->query("DELETE FROM user_badges WHERE badge_id = :id", ['id' => $badgeId]);
            
            // Supprimer le badge
            $db->query("DELETE FROM badges WHERE id = :id", ['id' => $badgeId]);

            flash('success', 'Badge supprimé avec succès');
        } catch (\Exception $e) {
            flash('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
        
        redirect('/admin/badges');
    }

    private function generateUUID(): string {
        return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );
    }
}
