<?php
/**
 * Contrôleur Paiements
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers;

use App\Models\Payment;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Notification;
use App\Services\StripeService;
use App\Services\MobileMoneyService;

class PaymentController extends Controller {
    private Payment $paymentModel;
    private Course $courseModel;
    private StripeService $stripeService;
    private MobileMoneyService $mobileMoneyService;

    public function __construct() {
        $this->paymentModel = new Payment();
        $this->courseModel = new Course();
        $this->stripeService = new StripeService();
        $this->mobileMoneyService = new MobileMoneyService();
    }

    /**
     * Afficher la page de paiement (checkout)
     */
    public function checkout(string $courseId): void {
        require_auth();

        $course = $this->courseModel->find($courseId);
        if (!$course) {
            redirect('/courses');
        }

        // Vérifier si déjà inscrit
        $enrollment = new Enrollment();
        if ($enrollment->isEnrolled($_SESSION['user_id'], $courseId)) {
            $_SESSION['flash_error'] = 'Vous êtes déjà inscrit à ce cours';
            redirect('/courses/' . $courseId);
        }

        // Si le cours est gratuit, inscription directe
        if ($course['price'] <= 0) {
            $enrollment->create([
                'student_id' => $_SESSION['user_id'],
                'course_id' => $courseId,
                'progress' => 0
            ]);
            $_SESSION['flash_success'] = 'Inscription réussie !';
            redirect('/student/courses/' . $courseId);
        }

        $this->view('payment.checkout', [
            'course' => $course
        ]);
    }

    /**
     * Initier un paiement
     */
    public function initiate(): void {
        require_auth();

        $courseId = $_POST['course_id'] ?? null;
        $paymentMethod = $_POST['payment_method'] ?? 'paypal';
        $phoneNumber = $_POST['phone_number'] ?? null;

        if (!$courseId) {
            $this->json(['error' => 'Cours non spécifié'], 400);
        }

        $course = $this->courseModel->find($courseId);
        if (!$course) {
            $this->json(['error' => 'Cours non trouvé'], 404);
        }

        // Vérifier si déjà inscrit
        $enrollment = new Enrollment();
        if ($enrollment->isEnrolled($_SESSION['user_id'], $courseId)) {
            $this->json(['error' => 'Vous êtes déjà inscrit à ce cours'], 400);
        }

        // Créer le paiement en base
        $paymentId = $this->paymentModel->createPayment(
            $_SESSION['user_id'],
            $courseId,
            $course['price']
        );

        // Traiter selon la méthode de paiement
        switch ($paymentMethod) {
            case 'stripe':
                $result = $this->processStripe($course, $paymentId);
                break;
            case 'orange_money':
                if (!$phoneNumber) {
                    $this->json(['error' => 'Numéro de téléphone requis'], 400);
                }
                $result = $this->processOrangeMoney($course, $paymentId, $phoneNumber);
                break;
            case 'mtn_momo':
                if (!$phoneNumber) {
                    $this->json(['error' => 'Numéro de téléphone requis'], 400);
                }
                $result = $this->processMtnMomo($course, $paymentId, $phoneNumber);
                break;
            default:
                $this->json(['error' => 'Méthode de paiement non supportée'], 400);
        }

        $this->json($result);
    }

    /**
     * Traiter paiement Stripe
     */
    private function processStripe(array $course, string $paymentId): array {
        // Préparer les métadonnées avec toutes les informations nécessaires
        $metadata = [
            'payment_id' => $paymentId,
            'student_id' => $_SESSION['user_id'],
            'course_id' => $course['id'],
            'course_title' => $course['title']
        ];

        $session = $this->stripeService->createCheckoutSession(
            $course['price'],
            'EUR',
            'Cours: ' . $course['title'],
            $metadata
        );

        if ($session['success']) {
            // Mettre à jour le paiement avec l'ID de session Stripe
            $this->paymentModel->update($paymentId, [
                'stripe_session_id' => $session['session_id'],
                'payment_method' => 'stripe'
            ]);

            return [
                'success' => true,
                'payment_method' => 'stripe',
                'redirect_url' => $session['url']
            ];
        }

        return ['success' => false, 'error' => $session['error'] ?? 'Erreur Stripe'];
    }

    /**
     * Traiter paiement Orange Money
     */
    private function processOrangeMoney(array $course, string $paymentId, string $phone): array {
        $result = $this->mobileMoneyService->initiateOrangePayment([
            'amount' => $course['price'],
            'currency' => 'XOF',
            'reference' => $paymentId,
            'phone_number' => $phone
        ]);

        if ($result['success']) {
            $this->paymentModel->update($paymentId, [
                'payment_method' => 'orange_money',
                'mobile_reference' => $result['order_id'],
                'pay_token' => $result['pay_token'] ?? null
            ]);

            return [
                'success' => true,
                'payment_method' => 'orange_money',
                'redirect_url' => $result['payment_url']
            ];
        }

        return $result;
    }

    /**
     * Traiter paiement MTN MoMo
     */
    private function processMtnMomo(array $course, string $paymentId, string $phone): array {
        $result = $this->mobileMoneyService->initiateMtnPayment([
            'amount' => $course['price'],
            'currency' => 'XAF',
            'external_id' => $paymentId,
            'phone_number' => $phone,
            'message' => 'Achat cours: ' . $course['title']
        ]);

        if ($result['success']) {
            $this->paymentModel->update($paymentId, [
                'payment_method' => 'mtn_momo',
                'mobile_reference' => $result['reference_id']
            ]);

            return [
                'success' => true,
                'payment_method' => 'mtn_momo',
                'reference_id' => $result['reference_id'],
                'message' => $result['message'],
                'check_status_url' => APP_URL . '/api/payment/status/' . $paymentId
            ];
        }

        return $result;
    }

    /**
     * Callback Stripe (après paiement réussi)
     */
    public function stripeSuccess(): void {
        require_auth();

        $sessionId = $_GET['session_id'] ?? null;

        if (!$sessionId) {
            redirect('/payment/cancel');
        }

        // Récupérer les informations de la session
        $result = $this->stripeService->retrieveSession($sessionId);

        if ($result['success'] && $result['payment_status'] === 'paid') {
            $paymentId = $result['metadata']['payment_id'] ?? null;

            if ($paymentId) {
                $this->completePayment($paymentId, 'stripe', $sessionId);
            }

            redirect('/payment/success');
        } else {
            redirect('/payment/cancel');
        }
    }

    /**
     * Webhook Stripe
     */
    public function stripeWebhook(): void {
        $payload = file_get_contents('php://input');
        $signature = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';

        $result = $this->stripeService->verifyWebhook($payload, $signature);

        if (!$result['success']) {
            http_response_code(400);
            echo json_encode(['error' => 'Webhook verification failed']);
            exit;
        }

        $event = $result['event'];

        // Gérer l'événement checkout.session.completed
        if ($event['type'] === 'checkout.session.completed') {
            $session = $event['data']['object'];
            $paymentId = $session['metadata']['payment_id'] ?? null;

            if ($paymentId && $session['payment_status'] === 'paid') {
                $this->completePayment($paymentId, 'stripe', $session['id']);
            }
        }

        $this->json(['received' => true]);
    }

    /**
     * Callback Orange Money
     */
    public function orangeCallback(): void {
        $orderId = $_GET['order_id'] ?? null;
        $status = $_GET['status'] ?? null;

        if ($status === 'SUCCESS') {
            $this->completePayment($orderId, 'orange_money');
            redirect('/payment/success');
        } else {
            redirect('/payment/cancel');
        }
    }

    /**
     * Webhook Orange Money
     */
    public function orangeWebhook(): void {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (isset($input['status']) && $input['status'] === 'SUCCESS') {
            $this->completePayment($input['order_id'] ?? '', 'orange_money', $input['txnid'] ?? null);
        }

        $this->json(['received' => true]);
    }

    /**
     * Webhook MTN MoMo
     */
    public function mtnWebhook(): void {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (isset($input['status']) && strtolower($input['status']) === 'successful') {
            $this->completePayment(
                $input['externalId'] ?? '', 
                'mtn_momo', 
                $input['financialTransactionId'] ?? null
            );
        }

        $this->json(['received' => true]);
    }

    /**
     * Vérifier le statut d'un paiement
     */
    public function checkStatus(string $paymentId): void {
        require_auth();

        $payment = $this->paymentModel->find($paymentId);
        if (!$payment || $payment['student_id'] !== $_SESSION['user_id']) {
            $this->json(['error' => 'Paiement non trouvé'], 404);
        }

        if ($payment['status'] === 'completed') {
            $this->json(['status' => 'completed', 'message' => 'Paiement réussi']);
            return;
        }

        $provider = $payment['payment_method'] ?? 'paypal';
        $reference = $payment['mobile_reference'] ?? $payment['paypal_transaction_id'];

        $result = $this->mobileMoneyService->checkPaymentStatus(
            $provider, 
            $reference,
            $payment['pay_token'] ?? null
        );

        if ($result['success'] && in_array($result['status'], ['successful', 'success', 'completed'])) {
            $this->completePayment($paymentId, $provider, $result['financial_transaction_id'] ?? null);
            $this->json(['status' => 'completed', 'message' => 'Paiement confirmé']);
        } else {
            $this->json([
                'status' => $result['status'] ?? 'pending',
                'message' => 'Paiement en cours de traitement'
            ]);
        }
    }

    /**
     * Finaliser un paiement réussi
     */
    private function completePayment(string $paymentId, string $method, ?string $transactionId = null): void {
        $payment = $this->paymentModel->find($paymentId);
        if (!$payment || $payment['status'] === 'completed') {
            return;
        }

        // Marquer comme complété
        $this->paymentModel->markAsCompleted($paymentId, $transactionId ?? $method . '-' . time());

        // Créer l'inscription
        $enrollment = new Enrollment();
        $enrollment->create([
            'student_id' => $payment['student_id'],
            'course_id' => $payment['course_id'],
            'progress' => 0
        ]);

        // Notification à l'étudiant
        $notification = new Notification();
        $notification->create([
            'user_id' => $payment['student_id'],
            'type' => 'payment_success',
            'title' => 'Paiement réussi',
            'message' => 'Votre paiement a été confirmé. Vous pouvez maintenant accéder au cours.'
        ]);
    }

    /**
     * Page de succès
     */
    public function success(): void {
        $this->view('payment.success');
    }

    /**
     * Page d'annulation
     */
    public function cancel(): void {
        $this->view('payment.cancel');
    }
}