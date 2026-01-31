<?php
/**
 * Service d'authentification
 * Edusphere - Plateforme E-Learning
 */

namespace App\Services;

use App\Models\User;
use App\Models\Profile;

class AuthService {
    private User $userModel;
    private Profile $profileModel;

    public function __construct() {
        $this->userModel = new User();
        $this->profileModel = new Profile();
    }

    public function register(array $data): array {
        // Vérifier si l'email existe déjà
        if ($this->userModel->findByEmail($data['email'])) {
            return ['success' => false, 'error' => 'Cet email est déjà utilisé.'];
        }

        // Créer l'utilisateur
        $userId = $this->userModel->createWithProfile([
            'email' => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role' => $data['role'] ?? 'student'
        ], [
            'full_name' => $data['full_name'] ?? null
        ]);

        // Connecter automatiquement
        $this->loginById($userId);

        return ['success' => true, 'user_id' => $userId];
    }

    public function login(string $email, string $password): array {
        $user = $this->userModel->verifyPassword($email, $password);
        
        if (!$user) {
            return ['success' => false, 'error' => 'Email ou mot de passe incorrect.'];
        }

        $this->loginById($user['id']);
        return ['success' => true, 'user' => $user];
    }

    public function loginById(string $userId): void {
        $user = $this->userModel->getWithProfile($userId);
        
        // S'assurer que le rôle est bien défini - vérifier plusieurs sources
        if (empty($user['role'])) {
            // Essayer d'abord getUserRole qui vérifie user_roles + fallback
            $role = $this->userModel->getUserRole($userId);
            if (empty($role)) {
                // Si toujours vide, chercher directement dans la table users
                $directUser = $this->userModel->find($userId);
                $role = $directUser['role'] ?? 'student';
            }
            $user['role'] = $role;
        }
        
        // Nettoyer le rôle (enlever les espaces, minuscules)
        $user['role'] = strtolower(trim($user['role']));
        
        // Log pour debug
        error_log("Login successful for user $userId with role: " . $user['role']);
        
        $_SESSION['user_id'] = $userId;
        $_SESSION['user'] = $user;
        
        // Forcer l'écriture de la session
        session_write_close();
        session_start();
    }

    public function logout(): void {
        unset($_SESSION['user_id'], $_SESSION['user']);
        session_destroy();
    }

    public function updateProfile(string $userId, array $data): bool {
        return $this->profileModel->updateByUserId($userId, $data);
    }

    public function changePassword(string $userId, string $currentPassword, string $newPassword): array {
        $user = $this->userModel->find($userId);
        
        if (!password_verify($currentPassword, $user['password'])) {
            return ['success' => false, 'error' => 'Mot de passe actuel incorrect.'];
        }

        $this->userModel->updatePassword($userId, $newPassword);
        return ['success' => true];
    }
}
