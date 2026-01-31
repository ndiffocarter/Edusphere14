<?php
/**
 * Contrôleur Payouts Professeur
 * Edusphere - Plateforme E-Learning
 * Demande de retrait des revenus via PayPal ou Mobile Money
 */

namespace App\Controllers\Professor;

use App\Controllers\Controller;
use App\Models\Notification;

class PayoutController extends Controller {
    
    public function __construct() {
        require_role('professor');
    }

    /**
     * Page des payouts du professeur
     */
    public function index(): void {
        $db = \Database::getInstance();
        $professorId = $_SESSION['user_id'];

        // Calculer les revenus
        $totalEarnings = $db->fetchOne("
            SELECT COALESCE(SUM(professor_amount), 0) as total 
            FROM payments 
            WHERE course_id IN (SELECT id FROM courses WHERE professor_id = :professor_id)
            AND status = 'completed'
        ", ['professor_id' => $professorId]);

        // Montants déjà retirés ou en attente
        $payoutStats = $db->fetchOne("
            SELECT 
                COALESCE(SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END), 0) as withdrawn,
                COALESCE(SUM(CASE WHEN status IN ('pending', 'approved') THEN amount ELSE 0 END), 0) as pending
            FROM payouts 
            WHERE professor_id = :professor_id
        ", ['professor_id' => $professorId]);

        $availableBalance = ($totalEarnings['total'] ?? 0) - ($payoutStats['withdrawn'] ?? 0) - ($payoutStats['pending'] ?? 0);

        // Historique des payouts
        $payouts = $db->fetchAll("
            SELECT * FROM payouts 
            WHERE professor_id = :professor_id 
            ORDER BY created_at DESC
        ", ['professor_id' => $professorId]);

        // Profil pour les infos de paiement
        $profile = $db->fetchOne("
            SELECT paypal_email, phone, bank_account FROM profiles WHERE id = :id
        ", ['id' => $professorId]);

        $this->view('professor.payouts', [
            'totalEarnings' => $totalEarnings['total'] ?? 0,
            'withdrawn' => $payoutStats['withdrawn'] ?? 0,
            'pending' => $payoutStats['pending'] ?? 0,
            'availableBalance' => $availableBalance,
            'payouts' => $payouts,
            'profile' => $profile
        ]);
    }

    /**
     * Demander un retrait
     */
    public function request(): void {
        $db = \Database::getInstance();
        $professorId = $_SESSION['user_id'];

        $amount = (float)($_POST['amount'] ?? 0);
        $method = $_POST['method'] ?? 'paypal';
        $phoneNumber = trim($_POST['phone_number'] ?? '');
        $paypalEmail = trim($_POST['paypal_email'] ?? '');

        // Validation du montant minimum
        $minPayout = 50; // Montant minimum de retrait
        if ($amount < $minPayout) {
            redirect('/professor/payouts', ['error' => "Le montant minimum de retrait est de {$minPayout} €"]);
        }

        // Calculer le solde disponible
        $totalEarnings = $db->fetchOne("
            SELECT COALESCE(SUM(professor_amount), 0) as total 
            FROM payments 
            WHERE course_id IN (SELECT id FROM courses WHERE professor_id = :professor_id)
            AND status = 'completed'
        ", ['professor_id' => $professorId]);

        $payoutStats = $db->fetchOne("
            SELECT COALESCE(SUM(amount), 0) as total
            FROM payouts 
            WHERE professor_id = :professor_id AND status IN ('pending', 'approved', 'paid')
        ", ['professor_id' => $professorId]);

        $availableBalance = ($totalEarnings['total'] ?? 0) - ($payoutStats['total'] ?? 0);

        if ($amount > $availableBalance) {
            redirect('/professor/payouts', ['error' => 'Solde insuffisant']);
        }

        // Vérifier les informations de paiement
        $payoutDetails = [];
        
        switch ($method) {
            case 'paypal':
                if (empty($paypalEmail) || !filter_var($paypalEmail, FILTER_VALIDATE_EMAIL)) {
                    redirect('/professor/payouts', ['error' => 'Email PayPal invalide']);
                }
                $payoutDetails['paypal_email'] = $paypalEmail;
                
                // Sauvegarder l'email PayPal dans le profil
                $db->update('profiles', ['paypal_email' => $paypalEmail], 'id = :id', ['id' => $professorId]);
                break;
                
            case 'orange_money':
            case 'mtn_momo':
            case 'mobile_money':
                if (empty($phoneNumber)) {
                    redirect('/professor/payouts', ['error' => 'Numéro de téléphone requis']);
                }
                $payoutDetails['phone_number'] = $phoneNumber;
                $payoutDetails['provider'] = $method;
                
                // Sauvegarder le numéro dans le profil
                $db->update('profiles', ['phone' => $phoneNumber], 'id = :id', ['id' => $professorId]);
                break;
                
            case 'bank_transfer':
                $bankAccount = trim($_POST['bank_account'] ?? '');
                if (empty($bankAccount)) {
                    redirect('/professor/payouts', ['error' => 'Informations bancaires requises']);
                }
                $payoutDetails['bank_account'] = $bankAccount;
                
                $db->update('profiles', ['bank_account' => $bankAccount], 'id = :id', ['id' => $professorId]);
                break;
                
            default:
                redirect('/professor/payouts', ['error' => 'Méthode de paiement invalide']);
        }

        // Créer la demande de payout
        $payoutId = $this->generateUUID();
        $db->insert('payouts', [
            'id' => $payoutId,
            'professor_id' => $professorId,
            'amount' => $amount,
            'payout_method' => $method,
            'payout_details' => json_encode($payoutDetails),
            'status' => 'pending'
        ]);

        // Notifier les admins
        $this->notifyAdmins($amount, $method);

        redirect('/professor/payouts', ['success' => 'Demande de retrait soumise avec succès']);
    }

    /**
     * Annuler une demande de payout en attente
     */
    public function cancel(string $payoutId): void {
        $db = \Database::getInstance();
        
        $payout = $db->fetchOne("
            SELECT * FROM payouts 
            WHERE id = :id AND professor_id = :professor_id AND status = 'pending'
        ", ['id' => $payoutId, 'professor_id' => $_SESSION['user_id']]);

        if (!$payout) {
            redirect('/professor/payouts', ['error' => 'Demande non trouvée ou non annulable']);
        }

        $db->delete('payouts', 'id = :id', ['id' => $payoutId]);

        redirect('/professor/payouts', ['success' => 'Demande annulée']);
    }

    /**
     * Détails d'un payout
     */
    public function show(string $payoutId): void {
        $db = \Database::getInstance();
        
        $payout = $db->fetchOne("
            SELECT * FROM payouts 
            WHERE id = :id AND professor_id = :professor_id
        ", ['id' => $payoutId, 'professor_id' => $_SESSION['user_id']]);

        if (!$payout) {
            $this->json(['error' => 'Demande non trouvée'], 404);
            return;
        }

        $this->json(['success' => true, 'payout' => $payout]);
    }

    /**
     * Statistiques des revenus
     */
    public function stats(): void {
        $db = \Database::getInstance();
        $professorId = $_SESSION['user_id'];

        // Revenus par mois (12 derniers mois)
        $monthlyEarnings = $db->fetchAll("
            SELECT 
                DATE_FORMAT(p.created_at, '%Y-%m') as month,
                COALESCE(SUM(p.professor_amount), 0) as earnings,
                COUNT(*) as sales
            FROM payments p
            JOIN courses c ON p.course_id = c.id
            WHERE c.professor_id = :professor_id 
            AND p.status = 'completed'
            AND p.created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
            GROUP BY DATE_FORMAT(p.created_at, '%Y-%m')
            ORDER BY month ASC
        ", ['professor_id' => $professorId]);

        // Revenus par cours
        $courseEarnings = $db->fetchAll("
            SELECT 
                c.id,
                c.title,
                c.thumbnail_url,
                COALESCE(SUM(p.professor_amount), 0) as earnings,
                COUNT(p.id) as sales
            FROM courses c
            LEFT JOIN payments p ON c.id = p.course_id AND p.status = 'completed'
            WHERE c.professor_id = :professor_id
            GROUP BY c.id, c.title, c.thumbnail_url
            ORDER BY earnings DESC
        ", ['professor_id' => $professorId]);

        $this->json([
            'success' => true,
            'monthly' => $monthlyEarnings,
            'by_course' => $courseEarnings
        ]);
    }

    private function notifyAdmins(float $amount, string $method): void {
        $db = \Database::getInstance();
        $notification = new Notification();

        // Récupérer tous les admins
        $admins = $db->fetchAll("
            SELECT u.id FROM users u
            JOIN user_roles ur ON u.id = ur.user_id
            WHERE ur.role = 'admin'
        ");

        $professorProfile = $db->fetchOne("
            SELECT full_name FROM profiles WHERE id = :id
        ", ['id' => $_SESSION['user_id']]);

        $methodLabels = [
            'paypal' => 'PayPal',
            'orange_money' => 'Orange Money',
            'mtn_momo' => 'MTN MoMo',
            'mobile_money' => 'Mobile Money',
            'bank_transfer' => 'Virement bancaire'
        ];

        foreach ($admins as $admin) {
            $notification->createNotification(
                $admin['id'],
                'Nouvelle demande de retrait',
                ($professorProfile['full_name'] ?? 'Un professeur') . ' a demandé un retrait de ' . 
                format_price($amount) . ' via ' . ($methodLabels[$method] ?? $method),
                'payout',
                ['professor_id' => $_SESSION['user_id'], 'amount' => $amount]
            );
        }
    }

    private function generateUUID(): string {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}
