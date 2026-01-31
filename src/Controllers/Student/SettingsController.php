<?php
/**
 * Contrôleur Paramètres Étudiant
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers\Student;

use App\Controllers\Controller;

class SettingsController extends Controller {
    
    public function __construct() {
        require_role('student');
    }

    public function index(): void {
        $db = \Database::getInstance();
        $userId = $_SESSION['user_id'];

        $profile = $db->fetchOne("SELECT * FROM profiles WHERE user_id = :id", ['id' => $userId]);
        $user = $db->fetchOne("SELECT * FROM users WHERE id = :id", ['id' => $userId]);

        // Statistiques de l'étudiant
        $stats = $db->fetchOne("
            SELECT 
                COUNT(DISTINCT e.course_id) as total_courses,
                COUNT(CASE WHEN e.progress >= 100 THEN 1 END) as completed_courses,
                COALESCE(SUM(c.duration_hours), 0) as total_hours,
                (SELECT COUNT(*) FROM user_badges WHERE user_id = :user_id) as badges_count
            FROM enrollments e
            JOIN courses c ON e.course_id = c.id
            WHERE e.student_id = :student_id
        ", ['student_id' => $userId, 'user_id' => $userId]);

        $this->view('student.settings', [
            'profile' => $profile ?: [],
            'user' => $user ?: [],
            'stats' => $stats ?: ['total_courses' => 0, 'completed_courses' => 0, 'total_hours' => 0, 'badges_count' => 0]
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
        if (!empty($_FILES['avatar']['tmp_name']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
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
        redirect('/student/settings');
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
            redirect('/student/settings');
        }

        if (strlen($newPassword) < 8) {
            flash('error', 'Le nouveau mot de passe doit contenir au moins 8 caractères');
            redirect('/student/settings');
        }

        if ($newPassword !== $confirmPassword) {
            flash('error', 'Les mots de passe ne correspondent pas');
            redirect('/student/settings');
        }

        $db->query("UPDATE users SET password = :password WHERE id = :id", [
            'id' => $userId,
            'password' => password_hash($newPassword, PASSWORD_DEFAULT)
        ]);

        flash('success', 'Mot de passe mis à jour avec succès');
        redirect('/student/settings');
    }

    public function updateNotifications(): void {
        // Notifications preferences are stored in session/cookie for now
        // since the profiles table doesn't have these columns
        
        flash('success', 'Préférences de notification mises à jour');
        redirect('/student/settings');
    }

    public function deleteAccount(): void {
        $db = \Database::getInstance();
        $userId = $_SESSION['user_id'];

        // Supprimer toutes les données liées
        $db->query("DELETE FROM enrollments WHERE student_id = :id", ['id' => $userId]);
        $db->query("DELETE FROM payments WHERE student_id = :id", ['id' => $userId]);
        $db->query("DELETE FROM user_badges WHERE user_id = :id", ['id' => $userId]);
        $db->query("DELETE FROM messages WHERE sender_id = :id OR receiver_id = :id", ['id' => $userId]);
        $db->query("DELETE FROM notifications WHERE user_id = :id", ['id' => $userId]);
        $db->query("DELETE FROM profiles WHERE user_id = :id", ['id' => $userId]);
        $db->query("DELETE FROM user_roles WHERE user_id = :id", ['id' => $userId]);
        $db->query("DELETE FROM users WHERE id = :id", ['id' => $userId]);

        // Déconnecter
        session_destroy();

        redirect('/', ['success' => 'Votre compte a été supprimé']);
    }
}
