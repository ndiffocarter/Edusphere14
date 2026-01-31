<?php
/**
 * Contrôleur Paramètres Admin
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers\Admin;

use App\Controllers\Controller;

class SettingsController extends Controller {
    
    public function __construct() {
        require_role('admin');
    }

    public function index(): void {
        $db = \Database::getInstance();

        // Récupérer les paramètres de la plateforme
        $settings = $db->fetchOne("SELECT * FROM platform_settings LIMIT 1");
        
        if (!$settings) {
            // Créer les paramètres par défaut
            $db->query("
                INSERT INTO platform_settings (id, commission_rate, admin_paypal_email, created_at)
                VALUES (:id, :commission_rate, :email, NOW())
            ", [
                'id' => $this->generateUUID(),
                'commission_rate' => 15,
                'email' => 'admin@edusphere.com'
            ]);
            $settings = $db->fetchOne("SELECT * FROM platform_settings LIMIT 1");
        }

        // Récupérer le profil admin
        $userId = $_SESSION['user_id'];
        $profile = $db->fetchOne("SELECT * FROM profiles WHERE user_id = :id", ['id' => $userId]);
        $user = $db->fetchOne("SELECT * FROM users WHERE id = :id", ['id' => $userId]);

        $this->view('admin.settings', [
            'settings' => $settings,
            'profile' => $profile ?: [],
            'user' => $user ?: []
        ]);
    }

    public function update(): void {
        $db = \Database::getInstance();

        $commissionRate = (float)($_POST['commission_rate'] ?? 15);
        $paypalEmail = trim($_POST['admin_paypal_email'] ?? '');

        if ($commissionRate < 0 || $commissionRate > 100) {
            flash('error', 'Le taux de commission doit être entre 0 et 100%');
            redirect('/admin/settings');
        }

        $db->query("
            UPDATE platform_settings SET 
                commission_rate = :commission_rate,
                admin_paypal_email = :email,
                updated_at = NOW()
        ", [
            'commission_rate' => $commissionRate,
            'email' => $paypalEmail
        ]);

        flash('success', 'Paramètres mis à jour avec succès');
        redirect('/admin/settings');
    }

    public function updatePlatform(): void {
        $db = \Database::getInstance();

        $commissionRate = (float)($_POST['commission_rate'] ?? 15);
        $adminPaypalEmail = trim($_POST['admin_paypal_email'] ?? '');

        if ($commissionRate < 0 || $commissionRate > 100) {
            redirect('/admin/settings?error=' . urlencode('Le taux de commission doit être entre 0 et 100%'));
            return;
        }

        $db->query("
            UPDATE platform_settings SET 
                commission_rate = :commission_rate,
                admin_paypal_email = :email,
                updated_at = NOW()
        ", [
            'commission_rate' => $commissionRate,
            'email' => $adminPaypalEmail
        ]);

        redirect('/admin/settings?success=' . urlencode('Paramètres de la plateforme mis à jour'));
    }

    public function updatePayments(): void {
        $db = \Database::getInstance();

        $paypalEnabled = isset($_POST['paypal_enabled']) ? 1 : 0;
        $orangeMoneyEnabled = isset($_POST['orange_money_enabled']) ? 1 : 0;
        $mtnMoneyEnabled = isset($_POST['mtn_money_enabled']) ? 1 : 0;

        // Mise à jour des paramètres de paiement
        $db->query("
            UPDATE platform_settings SET 
                paypal_enabled = :paypal,
                orange_money_enabled = :orange,
                mtn_money_enabled = :mtn,
                updated_at = NOW()
        ", [
            'paypal' => $paypalEnabled,
            'orange' => $orangeMoneyEnabled,
            'mtn' => $mtnMoneyEnabled
        ]);

        redirect('/admin/settings?success=' . urlencode('Paramètres de paiement mis à jour'));
    }

    public function updateProfile(): void {
        $db = \Database::getInstance();
        $userId = $_SESSION['user_id'];

        $fullName = trim($_POST['full_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');

        if (empty($fullName)) {
            redirect('/admin/settings?error=' . urlencode('Le nom complet est requis'));
            return;
        }

        // Vérifier si le profil existe déjà
        $existingProfile = $db->fetchOne("SELECT id FROM profiles WHERE user_id = :user_id", ['user_id' => $userId]);

        // Upload avatar si présent
        $avatarUrl = null;
        if (!empty($_FILES['avatar']['tmp_name']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $avatarUrl = $this->uploadFile($_FILES['avatar'], 'avatars');
        }

        if ($existingProfile) {
            // Mise à jour du profil existant
            $updateData = [
                'full_name' => $fullName,
                'phone' => $phone,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            if ($avatarUrl) {
                $updateData['avatar_url'] = $avatarUrl;
            }

            // Construire la requête UPDATE
            $setParts = [];
            $params = ['user_id' => $userId];
            foreach ($updateData as $key => $value) {
                $setParts[] = "$key = :$key";
                $params[$key] = $value;
            }

            $db->query("UPDATE profiles SET " . implode(', ', $setParts) . " WHERE user_id = :user_id", $params);
        } else {
            // Créer un nouveau profil
            $profileId = $this->generateUUID();
            $db->query("
                INSERT INTO profiles (id, user_id, full_name, phone, avatar_url, created_at, updated_at)
                VALUES (:id, :user_id, :full_name, :phone, :avatar_url, NOW(), NOW())
            ", [
                'id' => $profileId,
                'user_id' => $userId,
                'full_name' => $fullName,
                'phone' => $phone,
                'avatar_url' => $avatarUrl
            ]);
        }

        // Mettre à jour la session
        if (!isset($_SESSION['user'])) {
            $_SESSION['user'] = [];
        }
        $_SESSION['user']['full_name'] = $fullName;
        if ($avatarUrl) {
            $_SESSION['user']['avatar_url'] = $avatarUrl;
        }

        redirect('/admin/settings?success=' . urlencode('Profil mis à jour avec succès'));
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