<?php
/**
 * Service d'envoi d'emails (Version mail() PHP)
 * Edusphere - Plateforme E-Learning
 */

namespace App\Services;

class EmailService {
    private string $fromEmail;
    private string $fromName;

    public function __construct() {
        // Utilisation des nouvelles constantes définies dans config.php
        $this->fromEmail = MAIL_FROM_EMAIL;
        $this->fromName = MAIL_FROM_NAME;
    }

    /**
     * Construire les headers pour la fonction mail()
     */
    private function getHeaders(): string {
        $headers = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=UTF-8',
            'From: ' . $this->fromName . ' <' . $this->fromEmail . '>',
            'Reply-To: ' . $this->fromEmail,
            'X-Mailer: PHP/' . phpversion()
        ];
        return implode("\r\n", $headers);
    }

    /**
     * Envoyer un email via la fonction native mail()
     */
    public function send(string $to, string $subject, string $body): bool {
        $htmlBody = $this->wrapInTemplate($subject, $body);
        // Utilisation de @ pour éviter d'afficher des erreurs si le serveur mail est mal configuré
        return @mail($to, $subject, $htmlBody, $this->getHeaders());
    }

    /**
     * Email de réinitialisation de mot de passe
     */
    public function sendPasswordReset(string $email, string $token, string $userName): bool {
        $resetLink = APP_URL . 'reset-password/' . $token; // Format d'URL corrigé pour votre routeur
        
        $subject = 'Réinitialisation de votre mot de passe - ' . APP_NAME;
        $body = "
            <h2>Bonjour {$userName},</h2>
            <p>Vous avez demandé la réinitialisation de votre mot de passe.</p>
            <p>Cliquez sur le bouton ci-dessous pour créer un nouveau mot de passe :</p>
            <p style='text-align: center; margin: 30px 0;'>
                <a href='{$resetLink}' style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px 30px; text-decoration: none; border-radius: 8px; font-weight: bold; display: inline-block;'>
                    Réinitialiser mon mot de passe
                </a>
            </p>
            <p>Ce lien expire dans 1 heure.</p>
            <p>Si vous n'avez pas demandé cette réinitialisation, ignorez cet email.</p>
        ";
        
        return $this->send($email, $subject, $body);
    }

    /**
     * Email de confirmation d'inscription
     */
    public function sendWelcome(string $email, string $userName, string $role): bool {
        $loginLink = APP_URL . 'login';
        $roleLabel = match($role) {
            'professor' => 'Professeur',
            'student' => 'Étudiant',
            default => 'Utilisateur'
        };
        
        $subject = 'Bienvenue sur ' . APP_NAME . ' !';
        $body = "
            <h2>Bienvenue {$userName} !</h2>
            <p>Votre compte <strong>{$roleLabel}</strong> a été créé avec succès sur " . APP_NAME . ".</p>
            " . ($role === 'professor' ? "
            <p>En tant que professeur, vous pouvez maintenant :</p>
            <ul>
                <li>Créer et publier vos cours</li>
                <li>Gérer vos sections et leçons</li>
                <li>Organiser des sessions en direct</li>
                <li>Suivre vos revenus et ventes</li>
            </ul>
            " : "
            <p>En tant qu'étudiant, vous pouvez maintenant :</p>
            <ul>
                <li>Parcourir notre catalogue de cours</li>
                <li>Acheter et suivre des formations</li>
                <li>Participer aux sessions en direct</li>
                <li>Obtenir des certificats</li>
            </ul>
            ") . "
            <p style='text-align: center; margin: 30px 0;'>
                <a href='{$loginLink}' style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px 30px; text-decoration: none; border-radius: 8px; font-weight: bold; display: inline-block;'>
                    Se connecter
                </a>
            </p>
        ";
        
        return $this->send($email, $subject, $body);
    }

    /**
     * Email de confirmation de paiement
     */
    public function sendPaymentConfirmation(
        string $email, 
        string $userName, 
        string $courseTitle, 
        float $amount, 
        string $paymentMethod,
        string $transactionId
    ): bool {
        $dashboardLink = APP_URL . 'student/courses';
        $methodLabel = match($paymentMethod) {
            'paypal' => 'PayPal',
            'stripe' => 'Carte Bancaire (Stripe)',
            'orange_money' => 'Orange Money',
            'mtn_momo' => 'MTN Mobile Money',
            default => $paymentMethod
        };
        
        $subject = 'Confirmation de paiement - ' . $courseTitle;
        $body = "
            <h2>Merci pour votre achat, {$userName} !</h2>
            <p>Votre paiement a été confirmé avec succès.</p>
            
            <div style='background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0; border: 1px solid #eee;'>
                <h3 style='margin-top: 0; color: #333;'>Détails de la transaction</h3>
                <table style='width: 100%; border-collapse: collapse;'>
                    <tr>
                        <td style='padding: 8px 0; color: #666;'><strong>Cours :</strong></td>
                        <td style='padding: 8px 0;'>{$courseTitle}</td>
                    </tr>
                    <tr>
                        <td style='padding: 8px 0; color: #666;'><strong>Montant :</strong></td>
                        <td style='padding: 8px 0;'><strong>" . format_price($amount) . "</strong></td>
                    </tr>
                    <tr>
                        <td style='padding: 8px 0; color: #666;'><strong>Méthode :</strong></td>
                        <td style='padding: 8px 0;'>{$methodLabel}</td>
                    </tr>
                    <tr>
                        <td style='padding: 8px 0; color: #666;'><strong>Transaction :</strong></td>
                        <td style='padding: 8px 0; font-family: monospace;'>{$transactionId}</td>
                    </tr>
                    <tr>
                        <td style='padding: 8px 0; color: #666;'><strong>Date :</strong></td>
                        <td style='padding: 8px 0;'>" . date('d/m/Y à H:i') . "</td>
                    </tr>
                </table>
            </div>
            
            <p>Vous pouvez maintenant accéder à votre cours :</p>
            <p style='text-align: center; margin: 30px 0;'>
                <a href='{$dashboardLink}' style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px 30px; text-decoration: none; border-radius: 8px; font-weight: bold; display: inline-block;'>
                    Accéder à mes cours
                </a>
            </p>
        ";
        
        return $this->send($email, $subject, $body);
    }

    /**
     * Email de rappel de session en direct
     */
    public function sendSessionReminder(
        string $email, 
        string $userName, 
        string $sessionTitle, 
        string $scheduledAt,
        string $professorName,
        int $minutesBefore = 30
    ): bool {
        $sessionsLink = APP_URL . 'live-sessions';
        $formattedDate = date('d/m/Y à H:i', strtotime($scheduledAt));
        
        $subject = "Rappel : Session en direct dans {$minutesBefore} minutes";
        $body = "
            <h2>Bonjour {$userName},</h2>
            <p>La session en direct <strong>\"{$sessionTitle}\"</strong> commence bientôt !</p>
            
            <div style='background: #fff3cd; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #ffc107;'>
                <p style='margin: 0; font-size: 18px; color: #856404;'>
                    <strong>🕐 Début dans {$minutesBefore} minutes</strong>
                </p>
            </div>
            
            <div style='background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0;'>
                <table style='width: 100%;'>
                    <tr>
                        <td style='padding: 8px 0;'><strong>Session :</strong></td>
                        <td>{$sessionTitle}</td>
                    </tr>
                    <tr>
                        <td style='padding: 8px 0;'><strong>Professeur :</strong></td>
                        <td>{$professorName}</td>
                    </tr>
                    <tr>
                        <td style='padding: 8px 0;'><strong>Date :</strong></td>
                        <td>{$formattedDate}</td>
                    </tr>
                </table>
            </div>
            
            <p style='text-align: center; margin: 30px 0;'>
                <a href='{$sessionsLink}' style='background: #10b981; color: white; padding: 15px 30px; text-decoration: none; border-radius: 8px; font-weight: bold; display: inline-block;'>
                    Rejoindre la session
                </a>
            </p>
        ";
        
        return $this->send($email, $subject, $body);
    }

    /**
     * Email de notification générale
     */
    public function sendNotification(
        string $email, 
        string $userName, 
        string $title, 
        string $message,
        ?string $actionUrl = null,
        ?string $actionLabel = null
    ): bool {
        $subject = $title . ' - ' . APP_NAME;
        $body = "
            <h2>Bonjour {$userName},</h2>
            <p>{$message}</p>
        ";
        
        if ($actionUrl && $actionLabel) {
            $body .= "
                <p style='text-align: center; margin: 30px 0;'>
                    <a href='{$actionUrl}' style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px 30px; text-decoration: none; border-radius: 8px; font-weight: bold; display: inline-block;'>
                        {$actionLabel}
                    </a>
                </p>
            ";
        }
        
        return $this->send($email, $subject, $body);
    }

    /**
     * Email de certificat disponible
     */
    public function sendCertificateReady(string $email, string $userName, string $courseTitle, string $certificateUrl): bool {
        $subject = 'Votre certificat est prêt ! - ' . $courseTitle;
        $body = "
            <h2>Félicitations {$userName} ! 🎓</h2>
            <p>Vous avez terminé le cours <strong>\"{$courseTitle}\"</strong> avec succès !</p>
            <p>Votre certificat de réussite est maintenant disponible.</p>
            
            <p style='text-align: center; margin: 30px 0;'>
                <a href='{$certificateUrl}' style='background: #f59e0b; color: white; padding: 15px 30px; text-decoration: none; border-radius: 8px; font-weight: bold; display: inline-block;'>
                    📜 Télécharger mon certificat
                </a>
            </p>
            
            <p>Partagez votre réussite sur les réseaux sociaux !</p>
        ";
        
        return $this->send($email, $subject, $body);
    }

    /**
     * Template HTML de base pour les emails
     */
    private function wrapInTemplate(string $title, string $content): string {
        return "
        <!DOCTYPE html>
        <html lang='fr'>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { margin: 0; padding: 0; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #f3f4f6; color: #4b5563; }
                .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 12px; overflow: hidden; margin-top: 40px; margin-bottom: 40px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
                .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; text-align: center; color: white; }
                .content { padding: 40px 30px; line-height: 1.6; }
                .footer { background: #f9fafb; padding: 20px; text-align: center; font-size: 12px; color: #9ca3af; border-top: 1px solid #eee; }
                h2 { color: #1f2937; margin-top: 0; }
                a { color: #667eea; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1 style='margin:0; font-size: 24px;'>" . APP_NAME . "</h1>
                </div>
                <div class='content'>
                    {$content}
                </div>
                <div class='footer'>
                    <p>© " . date('Y') . " " . APP_NAME . ". Tous droits réservés.</p>
                    <p>Cet email a été envoyé automatiquement, merci de ne pas y répondre.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
}