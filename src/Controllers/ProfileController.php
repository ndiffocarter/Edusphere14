<?php
/**
 * Contrôleur Profil
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers;

use App\Models\Profile;
use App\Models\User;

class ProfileController extends Controller {
    private Profile $profileModel;
    private User $userModel;

    public function __construct() {
        $this->profileModel = new Profile();
        $this->userModel = new User();
    }

    /**
     * Voir le profil public
     */
    public function show(string $userId): void {
        $profile = $this->profileModel->findByUserId($userId);
        if (!$profile) {
            redirect('/', ['error' => 'Profil non trouvé']);
        }

        $user = $this->userModel->find($userId);
        $stats = [];

        // Stats selon le rôle
        $db = \Database::getInstance();

        if ($user['role'] === 'professor') {
            $stats = $db->fetchOne("
                SELECT 
                    COUNT(DISTINCT c.id) as courses_count,
                    COUNT(DISTINCT e.id) as students_count,
                    COALESCE(AVG(r.rating), 0) as avg_rating
                FROM courses c
                LEFT JOIN enrollments e ON c.id = e.course_id
                LEFT JOIN reviews r ON c.id = r.course_id
                WHERE c.professor_id = :user_id AND c.status = 'published'
            ", ['user_id' => $userId]);

            // Cours publiés
            $courses = $db->fetchAll("
                SELECT c.*, cat.name as category_name,
                       COUNT(e.id) as enrollment_count
                FROM courses c
                LEFT JOIN categories cat ON c.category_id = cat.id
                LEFT JOIN enrollments e ON c.id = e.course_id
                WHERE c.professor_id = :user_id AND c.status = 'published'
                GROUP BY c.id
                ORDER BY c.created_at DESC
            ", ['user_id' => $userId]);
        } else {
            $stats = $db->fetchOne("
                SELECT 
                    COUNT(DISTINCT e.id) as enrolled_courses,
                    COUNT(DISTINCT CASE WHEN e.completed_at IS NOT NULL THEN e.id END) as completed_courses
                FROM enrollments e
                WHERE e.student_id = :user_id
            ", ['user_id' => $userId]);

            $courses = [];
        }

        // Badges
        $badges = $db->fetchAll("
            SELECT b.*, ub.earned_at
            FROM user_badges ub
            JOIN badges b ON ub.badge_id = b.id
            WHERE ub.user_id = :user_id
            ORDER BY ub.earned_at DESC
        ", ['user_id' => $userId]);

        $this->view('profile.show', [
            'profile' => $profile,
            'user' => $user,
            'stats' => $stats,
            'courses' => $courses ?? [],
            'badges' => $badges
        ]);
    }

    /**
     * Modifier son profil
     */
    public function edit(): void {
        require_auth();

        $profile = $this->profileModel->findByUserId($_SESSION['user_id']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'full_name' => trim($_POST['full_name'] ?? ''),
                'bio' => trim($_POST['bio'] ?? ''),
                'phone' => trim($_POST['phone'] ?? ''),
                'paypal_email' => trim($_POST['paypal_email'] ?? ''),
                'bank_account' => trim($_POST['bank_account'] ?? '')
            ];

            // Upload avatar
            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
                $avatarUrl = $this->uploadAvatar($_FILES['avatar']);
                if ($avatarUrl) {
                    $data['avatar_url'] = $avatarUrl;
                }
            }

            $this->profileModel->updateByUserId($_SESSION['user_id'], $data);

            // Mettre à jour la session
            $_SESSION['user']['full_name'] = $data['full_name'];

            redirect('/settings', ['success' => 'Profil mis à jour avec succès']);
        }

        $this->view('profile.edit', ['profile' => $profile]);
    }

    /**
     * Paramètres du compte
     */
    public function settings(): void {
        require_auth();

        $profile = $this->profileModel->findByUserId($_SESSION['user_id']);
        $user = $this->userModel->find($_SESSION['user_id']);

        $this->view('settings.index', [
            'profile' => $profile,
            'user' => $user
        ]);
    }

    /**
     * Changer le mot de passe
     */
    public function changePassword(): void {
        require_auth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/settings');
        }

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        $user = $this->userModel->find($_SESSION['user_id']);

        // Vérifier le mot de passe actuel
        if (!password_verify($currentPassword, $user['password_hash'])) {
            redirect('/settings', ['error' => 'Mot de passe actuel incorrect']);
        }

        // Vérifier la confirmation
        if ($newPassword !== $confirmPassword) {
            redirect('/settings', ['error' => 'Les mots de passe ne correspondent pas']);
        }

        // Vérifier la longueur
        if (strlen($newPassword) < 8) {
            redirect('/settings', ['error' => 'Le mot de passe doit contenir au moins 8 caractères']);
        }

        // Mettre à jour
        $this->userModel->update($_SESSION['user_id'], [
            'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT)
        ]);

        redirect('/settings', ['success' => 'Mot de passe modifié avec succès']);
    }

    /**
     * Upload d'avatar
     */
    private function uploadAvatar(array $file): ?string {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $maxSize = 5 * 1024 * 1024; // 5MB

        if (!in_array($file['type'], $allowedTypes)) {
            return null;
        }

        if ($file['size'] > $maxSize) {
            return null;
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'avatar-' . $_SESSION['user_id'] . '-' . time() . '.' . $extension;
        $uploadDir = UPLOADS_PATH . '/avatars/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $destination = $uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return '/uploads/avatars/' . $filename;
        }

        return null;
    }
}
