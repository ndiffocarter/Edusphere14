<?php
/**
 * Contrôleur Paramètres du Professeur
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers\Professor;

use App\Controllers\Controller;

class SettingsController extends Controller {
    
    public function __construct() {
        require_role('professor');
    }

    public function index(): void {
        $db = \Database::getInstance();
        $userId = $_SESSION['user_id'];

        $profile = $db->fetchOne("SELECT * FROM profiles WHERE user_id = :id", ['id' => $userId]);
        $user = $db->fetchOne("SELECT * FROM users WHERE id = :id", ['id' => $userId]);

        // Statistiques du professeur
        $stats = $db->fetchOne("
            SELECT 
                COUNT(DISTINCT c.id) as total_courses,
                COUNT(DISTINCT e.student_id) as total_students,
                COALESCE(SUM(CASE WHEN pay.status = 'completed' THEN pay.professor_amount ELSE 0 END), 0) as total_revenue,
                COALESCE(AVG(r.rating), 0) as avg_rating
            FROM courses c
            LEFT JOIN enrollments e ON c.id = e.course_id
            LEFT JOIN payments pay ON c.id = pay.course_id
            LEFT JOIN reviews r ON c.id = r.course_id
            WHERE c.professor_id = :professor_id
        ", ['professor_id' => $userId]);

        $this->view('professor.settings', [
            'profile' => $profile ?: [],
            'user' => $user ?: [],
            'stats' => $stats ?: ['total_courses' => 0, 'total_students' => 0, 'total_revenue' => 0, 'avg_rating' => 0]
        ]);
    }

    public function updateProfile(): void {
        $db = \Database::getInstance();
        $userId = $_SESSION['user_id'];

        $fullName = trim($_POST['full_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $bio = trim($_POST['bio'] ?? '');

        // Upload avatar si présent
        $avatarUrl = null;
        if (!empty($_FILES['avatar']['tmp_name'])) {
            $avatarUrl = $this->uploadFile($_FILES['avatar'], 'avatars');
        }

        $updateData = [
            'full_name' => $fullName,
            'phone' => $phone,
            'bio' => $bio,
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

        // Mettre à jour la session
        $_SESSION['user']['full_name'] = $fullName;
        if ($avatarUrl) {
            $_SESSION['user']['avatar_url'] = $avatarUrl;
        }

        flash('success', 'Profil mis à jour avec succès');
        redirect('/professor/settings');
    }

    /**
 * Mettre à jour les infos de paiement
 */
public function updatePayment(): void {
    require_role('professor');
    $db = \Database::getInstance();
    $userId = $_SESSION['user_id'];

    // Récupération des données
    $paypalEmail = trim($_POST['paypal_email'] ?? '');
    $bankAccount = trim($_POST['bank_account'] ?? '');
    $mmNumber = trim($_POST['mobile_money_number'] ?? '');
    $mmProvider = trim($_POST['mobile_money_provider'] ?? '');

    // Mise à jour de la table profiles
    $db->query("
    UPDATE profiles SET 
        paypal_email = :paypal_email,
        bank_account = :bank_account,
        mobile_money_number = :mm_num,
        mobile_money_provider = :mm_prov,
        updated_at = NOW()
    WHERE user_id = :user_id
", [
    'user_id' => $userId,
    'paypal_email' => $paypalEmail,
    'bank_account' => $bankAccount,
    'mm_num' => $mmNumber,
    'mm_prov' => $mmProvider
]);

    flash('success', 'Vos informations de paiement ont été mises à jour.');
    redirect('/professor/settings');
}

    public function updatePassword(): void {
        $db = \Database::getInstance();
        $userId = $_SESSION['user_id'];

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        // Vérifier le mot de passe actuel
        $user = $db->fetchOne("SELECT password FROM users WHERE id = :id", ['id' => $userId]);
        
        if (!password_verify($currentPassword, $user['password'])) {
            flash('error', 'Mot de passe actuel incorrect');
            redirect('/professor/settings');
        }

        if (strlen($newPassword) < 8) {
            flash('error', 'Le nouveau mot de passe doit contenir au moins 8 caractères');
            redirect('/professor/settings');
        }

        if ($newPassword !== $confirmPassword) {
            flash('error', 'Les mots de passe ne correspondent pas');
            redirect('/professor/settings');
        }

        $db->query("UPDATE users SET password = :password WHERE id = :id", [
            'id' => $userId,
            'password' => password_hash($newPassword, PASSWORD_DEFAULT)
        ]);

        flash('success', 'Mot de passe mis à jour avec succès');
        redirect('/professor/settings');
    }
}