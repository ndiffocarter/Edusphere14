<?php
/**
 * Contrôleur d'authentification
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers;

use App\Services\AuthService;

class AuthController extends Controller {
    private AuthService $authService;

    public function __construct() {
        $this->authService = new AuthService();
    }

    public function loginForm(): void {
        if (is_logged_in()) {
            $this->redirectToDashboard();
        }
        $this->view('auth.login');
    }

    public function login(): void {
        if (!verify_csrf($_POST['csrf_token'] ?? '')) {
            $this->redirect('/login', ['error' => 'Session expirée, veuillez réessayer.']);
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $errors = $this->validate(
            ['email' => $email, 'password' => $password],
            ['email' => 'required|email', 'password' => 'required']
        );

        if (!empty($errors)) {
            $_SESSION['old_input'] = ['email' => $email];
            $this->redirect('/login', ['error' => 'Veuillez corriger les erreurs.']);
        }

        $result = $this->authService->login($email, $password);

        if ($result['success']) {
            $this->redirectToDashboard();
        } else {
            $_SESSION['old_input'] = ['email' => $email];
            $this->redirect('/login', ['error' => $result['error']]);
        }
    }

    public function registerForm(): void {
        if (is_logged_in()) {
            $this->redirectToDashboard();
        }
        $this->view('auth.register');
    }

    public function register(): void {
        if (!verify_csrf($_POST['csrf_token'] ?? '')) {
            $this->redirect('/register', ['error' => 'Session expirée, veuillez réessayer.']);
        }

        $data = [
            'full_name' => trim($_POST['full_name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'password_confirm' => $_POST['password_confirm'] ?? '',
            'role' => $_POST['role'] ?? 'student'
        ];

        $errors = $this->validate($data, [
            'full_name' => 'required|min:2|max:100',
            'email' => 'required|email',
            'password' => 'required|min:8'
        ]);

        if ($data['password'] !== $data['password_confirm']) {
            $errors['password_confirm'] = 'Les mots de passe ne correspondent pas.';
        }

        if (!in_array($data['role'], ['student', 'professor'])) {
            $data['role'] = 'student';
        }

        if (!empty($errors)) {
            $_SESSION['old_input'] = $data;
            $this->redirect('/register', ['error' => 'Veuillez corriger les erreurs.']);
        }

        $result = $this->authService->register($data);

        if ($result['success']) {
            $this->redirect('/', ['success' => 'Inscription réussie ! Bienvenue sur Edusphere.']);
        } else {
            $_SESSION['old_input'] = $data;
            $this->redirect('/register', ['error' => $result['error']]);
        }
    }

    public function logout(): void {
        $this->authService->logout();
        $this->redirect('/login', ['success' => 'Vous avez été déconnecté.']);
    }

    private function redirectToDashboard(): void {
        $user = current_user();
        $path = match($user['role']) {
            'admin' => '/admin/dashboard',
            'professor' => '/professor/dashboard',
            default => '/student/dashboard'
        };
        $this->redirect($path);
    }
}
