<?php
/**
 * Service PayPal
 * Edusphere - Plateforme E-Learning
 * Gestion des paiements et payouts PayPal
 */

namespace App\Services;

class PayPalService {
    private string $clientId;
    private string $clientSecret;
    private string $apiUrl;
    private bool $sandboxMode;

    public function __construct() {
        $this->clientId = $_ENV['PAYPAL_CLIENT_ID'] ?? '';
        $this->clientSecret = $_ENV['PAYPAL_CLIENT_SECRET'] ?? '';
        $this->sandboxMode = ($_ENV['PAYPAL_MODE'] ?? 'sandbox') === 'sandbox';
        $this->apiUrl = $this->sandboxMode 
            ? 'https://api-m.sandbox.paypal.com' 
            : 'https://api-m.paypal.com';
    }

    /**
     * Obtenir un token d'accès PayPal
     */
    private function getAccessToken(): ?string {
        $ch = curl_init($this->apiUrl . '/v1/oauth2/token');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_USERPWD => $this->clientId . ':' . $this->clientSecret,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => 'grant_type=client_credentials',
            CURLOPT_HTTPHEADER => [
                'Accept: application/json',
                'Accept-Language: en_US'
            ]
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200 && $response) {
            $data = json_decode($response, true);
            return $data['access_token'] ?? null;
        }

        return null;
    }

    /**
     * Créer un ordre de paiement PayPal
     */
    public function createOrder(float $amount, string $currency = 'USD', array $metadata = []): array {
        $token = $this->getAccessToken();
        if (!$token) {
            return ['success' => false, 'error' => 'Impossible d\'obtenir le token PayPal'];
        }

        $orderData = [
            'intent' => 'CAPTURE',
            'purchase_units' => [[
                'amount' => [
                    'currency_code' => $currency,
                    'value' => number_format($amount, 2, '.', '')
                ],
                'description' => $metadata['description'] ?? 'Achat sur Edusphere'
            ]]
        ];

        $ch = curl_init($this->apiUrl . '/v2/checkout/orders');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($orderData),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $token
            ]
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 201 && $response) {
            $data = json_decode($response, true);
            return [
                'success' => true,
                'order_id' => $data['id'] ?? null,
                'approve_url' => $data['links'][1]['href'] ?? null
            ];
        }

        return ['success' => false, 'error' => 'Erreur lors de la création de l\'ordre'];
    }

    /**
     * Capturer un paiement PayPal
     */
    public function captureOrder(string $orderId): array {
        $token = $this->getAccessToken();
        if (!$token) {
            return ['success' => false, 'error' => 'Impossible d\'obtenir le token PayPal'];
        }

        $ch = curl_init($this->apiUrl . '/v2/checkout/orders/' . $orderId . '/capture');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $token
            ]
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 201 && $response) {
            $data = json_decode($response, true);
            return [
                'success' => true,
                'transaction_id' => $data['purchase_units'][0]['payments']['captures'][0]['id'] ?? null,
                'status' => $data['status'] ?? 'UNKNOWN'
            ];
        }

        return ['success' => false, 'error' => 'Erreur lors de la capture du paiement'];
    }

    /**
     * Créer un payout (versement) PayPal
     */
    public function createPayout(string $email, float $amount, string $note = ''): array {
        $token = $this->getAccessToken();
        if (!$token) {
            return ['success' => false, 'error' => 'Impossible d\'obtenir le token PayPal'];
        }

        $payoutData = [
            'sender_batch_header' => [
                'sender_batch_id' => 'batch_' . time(),
                'email_subject' => 'Vous avez reçu un paiement d\'Edusphere',
                'email_message' => $note ?: 'Vous avez reçu un paiement pour vos cours.'
            ],
            'items' => [[
                'recipient_type' => 'EMAIL',
                'amount' => [
                    'value' => number_format($amount, 2, '.', ''),
                    'currency' => 'USD'
                ],
                'note' => $note,
                'sender_item_id' => 'item_' . time(),
                'receiver' => $email
            ]]
        ];

        $ch = curl_init($this->apiUrl . '/v1/payments/payouts');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payoutData),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $token
            ]
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 201 && $response) {
            $data = json_decode($response, true);
            return [
                'success' => true,
                'payout_batch_id' => $data['batch_header']['payout_batch_id'] ?? null,
                'batch_status' => $data['batch_header']['batch_status'] ?? 'PENDING'
            ];
        }

        $errorData = json_decode($response, true);
        return [
            'success' => false, 
            'error' => $errorData['message'] ?? 'Erreur lors du payout PayPal'
        ];
    }

    /**
     * Vérifier le statut d'un payout
     */
    public function getPayoutStatus(string $payoutBatchId): array {
        $token = $this->getAccessToken();
        if (!$token) {
            return ['success' => false, 'error' => 'Impossible d\'obtenir le token PayPal'];
        }

        $ch = curl_init($this->apiUrl . '/v1/payments/payouts/' . $payoutBatchId);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $token
            ]
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200 && $response) {
            $data = json_decode($response, true);
            return [
                'success' => true,
                'status' => $data['batch_header']['batch_status'] ?? 'UNKNOWN',
                'data' => $data
            ];
        }

        return ['success' => false, 'error' => 'Impossible de récupérer le statut'];
    }

    /**
     * Valider une adresse email PayPal
     */
    public function validateEmail(string $email): bool {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
}