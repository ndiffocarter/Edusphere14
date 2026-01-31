<?php
namespace App\Controllers;

use App\Services\EmailService;
use App\Models\User;

class PasswordResetController extends Controller {
    
    public function showForgotForm(): void {
        $this->view('auth.forgot-password');
    }

    public function sendResetLink(): void {
        $email = trim($_POST['email'] ?? '');
        $db = \Database::getInstance();

        // 1. Vérifier si l'utilisateur existe
        $user = $db->fetchOne("SELECT id FROM users WHERE email = :email", ['email' => $email]);

        if ($user) {
            // 2. Générer un token unique
            $token = bin2hex(random_bytes(32));
            $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));

            // 3. Enregistrer dans password_resets
            $db->query("INSERT INTO password_resets (id, email, token, created_at, expires_at) 
                        VALUES (:id, :email, :token, NOW(), :expires)", [
                'id' => $this->generateUUID(),
                'email' => $email,
                'token' => $token,
                'expires' => $expiresAt
            ]);

            // 4. Envoyer l'email
            $emailService = new EmailService();
            $emailService->sendPasswordReset($email, $token, $email);
        }

        flash('success', 'Si votre email existe dans notre base, un lien de réinitialisation vous a été envoyé.');
        redirect('/forgot-password');
    }

    public function showResetForm(string $token): void {
        $db = \Database::getInstance();
        $reset = $db->fetchOne("SELECT * FROM password_resets WHERE token = :token AND used_at IS NULL AND expires_at > NOW()", ['token' => $token]);

        if (!$reset) {
            flash('error', 'Lien invalide ou expiré.');
            redirect('/forgot-password');
        }

        $this->view('auth.reset-password', ['token' => $token]);
    }

    public function resetPassword(): void {
        $token = $_POST['token'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirm'] ?? '';

        if ($password !== $confirm) {
            flash('error', 'Les mots de passe ne correspondent pas.');
            redirect("/reset-password/$token");
        }

        $db = \Database::getInstance();
        $reset = $db->fetchOne("SELECT * FROM password_resets WHERE token = :token AND used_at IS NULL", ['token' => $token]);

        if ($reset) {
            // Mettre à jour le mot de passe
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $db->query("UPDATE users SET password = :p WHERE email = :e", [
                'p' => $hashedPassword,
                'e' => $reset['email']
            ]);

            // Marquer le token comme utilisé
            $db->query("UPDATE password_resets SET used_at = NOW() WHERE id = :id", ['id' => $reset['id']]);

            flash('success', 'Votre mot de passe a été modifié. Vous pouvez vous connecter.');
            redirect('/login');
        } else {
            flash('error', 'Une erreur est survenue.');
            redirect('/forgot-password');
        }
    }

    private function generateUUID(): string {
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex(random_bytes(16)), 4));
    }
}