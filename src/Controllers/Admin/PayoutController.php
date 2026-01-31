<?php
/**
 * Contrôleur Payouts Admin
 * Edusphere - Plateforme E-Learning
 * Gestion des payouts professeurs et commissions admin via Mobile Money
 */

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Models\Payout;
use App\Models\Notification;
use App\Services\PayPalService;
use App\Services\MobileMoneyService;

class PayoutController extends Controller {
    private Payout $payoutModel;
    private MobileMoneyService $mobileMoneyService;
    private PayPalService $paypalService;

    public function __construct() {
        $this->payoutModel = new Payout();
        $this->mobileMoneyService = new MobileMoneyService();
        $this->paypalService = new PayPalService();
    }

    public function index(): void {
        require_role('admin');

        $status = $_GET['status'] ?? null;
        $db = \Database::getInstance();
        
        // Statistiques
        $stats = [
            'pending' => $db->fetchOne("SELECT COUNT(*) as count, COALESCE(SUM(amount), 0) as total FROM payouts WHERE status = 'pending'"),
            'approved' => $db->fetchOne("SELECT COUNT(*) as count, COALESCE(SUM(amount), 0) as total FROM payouts WHERE status = 'approved'"),
            'paid' => $db->fetchOne("SELECT COUNT(*) as count, COALESCE(SUM(amount), 0) as total FROM payouts WHERE status = 'paid'"),
        ];

        // Commissions admin disponibles
        $adminCommissions = $db->fetchOne("
            SELECT COALESCE(SUM(commission_amount), 0) as total 
            FROM payments WHERE status = 'completed'
        ");
        $adminWithdrawn = $db->fetchOne("
            SELECT COALESCE(SUM(amount), 0) as total 
            FROM admin_withdrawals WHERE status = 'completed'
        ");
        $adminBalance = ($adminCommissions['total'] ?? 0) - ($adminWithdrawn['total'] ?? 0);

        // Liste des payouts
        $sql = "SELECT p.*, pr.full_name as professor_name, pr.paypal_email, pr.phone, u.email
                FROM payouts p
                JOIN users u ON p.professor_id = u.id
                LEFT JOIN profiles pr ON u.id = pr.id";
        $params = [];

        if ($status) {
            $sql .= " WHERE p.status = :status";
            $params['status'] = $status;
        }

        $sql .= " ORDER BY p.created_at DESC";
        $payouts = $db->fetchAll($sql, $params);

        $this->view('admin.payouts', [
            'payouts' => $payouts,
            'stats' => $stats,
            'adminBalance' => $adminBalance,
            'filters' => ['status' => $status]
        ]);
    }

    public function process(string $payoutId = null): void {
        require_role('admin');

        $payoutId = $payoutId ?? $_POST['payout_id'] ?? null;
        $action = $_POST['action'] ?? null;
        $notes = $_POST['notes'] ?? $_POST['admin_notes'] ?? null;

        if (!$payoutId || !in_array($action, ['approve', 'reject', 'pay'])) {
            redirect('/admin/payouts', ['error' => 'Données invalides.']);
        }

        $db = \Database::getInstance();
        $payout = $db->fetchOne("
            SELECT p.*, pr.full_name, pr.paypal_email, pr.phone
            FROM payouts p
            LEFT JOIN profiles pr ON p.professor_id = pr.id
            WHERE p.id = :id
        ", ['id' => $payoutId]);

        if (!$payout) {
            redirect('/admin/payouts', ['error' => 'Demande non trouvée.']);
        }

        $notificationModel = new Notification();

        switch ($action) {
            case 'approve':
                $this->payoutModel->approve($payoutId, $notes);
                $notificationModel->notifyPayoutUpdate($payout['professor_id'], $payout['amount'], 'approved');
                redirect('/admin/payouts', ['success' => 'Demande approuvée.']);
                break;

            case 'reject':
                if (empty($notes)) {
                    redirect('/admin/payouts', ['error' => 'La raison du rejet est requise.']);
                }
                $this->payoutModel->reject($payoutId, $notes);
                $notificationModel->notifyPayoutUpdate($payout['professor_id'], $payout['amount'], 'rejected');
                redirect('/admin/payouts', ['success' => 'Demande rejetée.']);
                break;

            case 'pay':
                $this->executePayout($payout, $notes);
                break;
        }
    }

    /**
     * Exécuter le paiement selon la méthode choisie
     */
    private function executePayout(array $payout, ?string $notes): void {
        $method = $payout['payout_method'];
        $details = json_decode($payout['payout_details'] ?? '{}', true);
        $result = null;

        switch ($method) {
            case 'paypal':
                if (empty($payout['paypal_email'])) {
                    redirect('/admin/payouts', ['error' => 'Email PayPal non configuré']);
                }
                $result = $this->paypalService->createPayout(
                    $payout['paypal_email'],
                    $payout['amount'],
                    'Revenus de cours Edusphere - ' . ($payout['full_name'] ?? 'Professeur')
                );
                break;
                
            case 'orange_money':
            case 'mtn_momo':
            case 'mobile_money':
                $phoneNumber = $details['phone_number'] ?? $payout['phone'] ?? null;
                if (empty($phoneNumber)) {
                    redirect('/admin/payouts', ['error' => 'Numéro de téléphone non configuré']);
                }
                $result = $this->mobileMoneyService->createPayout([
                    'phone_number' => $phoneNumber,
                    'amount' => $payout['amount'],
                    'reference' => 'PAYOUT_' . $payout['id'],
                    'message' => 'Revenus Edusphere - ' . ($payout['full_name'] ?? 'Professeur')
                ]);
                break;
                
            case 'bank_transfer':
                // Traitement manuel
                $result = ['success' => true, 'transaction_id' => 'BANK_' . time()];
                break;
                
            default:
                redirect('/admin/payouts', ['error' => 'Méthode de paiement non supportée']);
                return;
        }

        $db = \Database::getInstance();

        if ($result && $result['success']) {
            $db->update('payouts', [
                'status' => 'paid',
                'admin_notes' => $notes,
                'payout_details' => json_encode(array_merge($details, $result)),
                'processed_at' => date('Y-m-d H:i:s')
            ], 'id = :id', ['id' => $payout['id']]);

            $notification = new Notification();
            $notification->notifyPayoutUpdate($payout['professor_id'], $payout['amount'], 'paid');

            redirect('/admin/payouts', ['success' => 'Paiement effectué avec succès']);
        } else {
            redirect('/admin/payouts', ['error' => 'Erreur: ' . ($result['error'] ?? 'Paiement échoué')]);
        }
    }

    // ==================== COMMISSIONS ADMIN ====================

    /**
     * Retrait des commissions admin via Mobile Money ou PayPal
     */
    public function withdrawCommissions(): void {
        require_role('admin');

        $db = \Database::getInstance();
        
        $method = $_POST['method'] ?? 'mobile_money';
        $amount = (float)($_POST['amount'] ?? 0);
        $phoneNumber = trim($_POST['phone_number'] ?? '');
        $paypalEmail = trim($_POST['paypal_email'] ?? '');

        // Calculer le solde disponible
        $commissions = $db->fetchOne("SELECT COALESCE(SUM(commission_amount), 0) as total FROM payments WHERE status = 'completed'");
        $withdrawn = $db->fetchOne("SELECT COALESCE(SUM(amount), 0) as total FROM admin_withdrawals WHERE status = 'completed'");
        $balance = ($commissions['total'] ?? 0) - ($withdrawn['total'] ?? 0);

        if ($amount <= 0) {
            redirect('/admin/payouts', ['error' => 'Montant invalide']);
        }

        if ($amount > $balance) {
            redirect('/admin/payouts', ['error' => 'Solde insuffisant. Disponible: ' . format_price($balance)]);
        }

        // Créer la demande de retrait
        $withdrawalId = $this->generateUUID();
        $db->insert('admin_withdrawals', [
            'id' => $withdrawalId,
            'admin_id' => $_SESSION['user_id'],
            'amount' => $amount,
            'method' => $method,
            'details' => json_encode([
                'phone_number' => $phoneNumber,
                'paypal_email' => $paypalEmail
            ]),
            'status' => 'pending'
        ]);

        // Exécuter le paiement
        $result = null;

        if ($method === 'mobile_money' && !empty($phoneNumber)) {
            if (!$this->mobileMoneyService->validatePhoneNumber($phoneNumber)) {
                $db->update('admin_withdrawals', ['status' => 'failed', 'error_message' => 'Numéro invalide'], 'id = :id', ['id' => $withdrawalId]);
                redirect('/admin/payouts', ['error' => 'Numéro de téléphone invalide']);
                return;
            }
            $result = $this->mobileMoneyService->createPayout([
                'phone_number' => $this->mobileMoneyService->formatPhoneNumber($phoneNumber),
                'amount' => $amount,
                'reference' => 'ADMIN_' . $withdrawalId,
                'message' => 'Commission plateforme Edusphere'
            ]);
        } elseif ($method === 'paypal' && !empty($paypalEmail)) {
            if (!filter_var($paypalEmail, FILTER_VALIDATE_EMAIL)) {
                $db->update('admin_withdrawals', ['status' => 'failed', 'error_message' => 'Email invalide'], 'id = :id', ['id' => $withdrawalId]);
                redirect('/admin/payouts', ['error' => 'Email PayPal invalide']);
                return;
            }
            $result = $this->paypalService->createPayout($paypalEmail, $amount, 'Commission plateforme Edusphere');
        } else {
            $db->update('admin_withdrawals', ['status' => 'failed', 'error_message' => 'Informations manquantes'], 'id = :id', ['id' => $withdrawalId]);
            redirect('/admin/payouts', ['error' => 'Informations de paiement manquantes']);
            return;
        }

        if ($result && $result['success']) {
            $db->update('admin_withdrawals', [
                'status' => 'completed',
                'transaction_id' => $result['transaction_id'] ?? $result['reference_id'] ?? null,
                'processed_at' => date('Y-m-d H:i:s')
            ], 'id = :id', ['id' => $withdrawalId]);

            redirect('/admin/payouts', ['success' => 'Retrait de ' . format_price($amount) . ' effectué avec succès']);
        } else {
            $db->update('admin_withdrawals', [
                'status' => 'failed',
                'error_message' => $result['error'] ?? 'Erreur inconnue'
            ], 'id = :id', ['id' => $withdrawalId]);

            redirect('/admin/payouts', ['error' => 'Erreur: ' . ($result['error'] ?? 'Paiement échoué')]);
        }
    }

    /**
     * Historique des retraits admin
     */
    public function withdrawalHistory(): void {
        require_role('admin');

        $db = \Database::getInstance();
        $withdrawals = $db->fetchAll("SELECT * FROM admin_withdrawals ORDER BY created_at DESC LIMIT 50");

        $this->json(['success' => true, 'withdrawals' => $withdrawals]);
    }

    private function generateUUID(): string {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}
