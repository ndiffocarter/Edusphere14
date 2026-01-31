<?php
/**
 * Service Mobile Money (Orange Money & MTN MoMo)
 * Edusphere - Plateforme E-Learning
 */

namespace App\Services;

class MobileMoneyService {
    private string $orangeApiUrl;
    private string $orangeClientId;
    private string $orangeClientSecret;
    private string $mtnApiUrl;
    private string $mtnSubscriptionKey;
    private string $mtnApiUser;
    private string $mtnApiKey;

    public function __construct() {
        // Configuration Orange Money
        $this->orangeApiUrl = ORANGE_MONEY_API_URL ?? 'https://api.orange.com/orange-money-webpay/dev/v1';
        $this->orangeClientId = ORANGE_MONEY_CLIENT_ID ?? '';
        $this->orangeClientSecret = ORANGE_MONEY_CLIENT_SECRET ?? '';

        // Configuration MTN MoMo
        $this->mtnApiUrl = MTN_MOMO_API_URL ?? 'https://sandbox.momodeveloper.mtn.com';
        $this->mtnSubscriptionKey = MTN_MOMO_SUBSCRIPTION_KEY ?? '';
        $this->mtnApiUser = MTN_MOMO_API_USER ?? '';
        $this->mtnApiKey = MTN_MOMO_API_KEY ?? '';
    }

    // ==================== ORANGE MONEY ====================

    /**
     * Obtenir un token d'accès Orange Money
     */
    public function getOrangeAccessToken(): ?string {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => 'https://api.orange.com/oauth/v3/token',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => 'grant_type=client_credentials',
            CURLOPT_HTTPHEADER => [
                'Authorization: Basic ' . base64_encode($this->orangeClientId . ':' . $this->orangeClientSecret),
                'Content-Type: application/x-www-form-urlencoded'
            ]
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200) {
            $data = json_decode($response, true);
            return $data['access_token'] ?? null;
        }

        return null;
    }

    /**
     * Initier un paiement Orange Money
     */
    public function initiateOrangePayment(array $params): array {
        $accessToken = $this->getOrangeAccessToken();
        if (!$accessToken) {
            return ['success' => false, 'error' => 'Impossible d\'obtenir le token Orange Money'];
        }

        $orderId = 'EDU-' . uniqid() . '-' . time();
        
        $payload = [
            'merchant_key' => ORANGE_MONEY_MERCHANT_KEY ?? '',
            'currency' => $params['currency'] ?? 'XOF',
            'order_id' => $orderId,
            'amount' => $params['amount'],
            'return_url' => APP_URL . '/payment/orange/callback',
            'cancel_url' => APP_URL . '/payment/cancel',
            'notif_url' => APP_URL . '/api/webhook/orange-money',
            'lang' => 'fr',
            'reference' => $params['reference'] ?? $orderId
        ];

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $this->orangeApiUrl . '/webpayment',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $accessToken,
                'Content-Type: application/json',
                'Accept: application/json'
            ]
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $data = json_decode($response, true);

        if ($httpCode === 201 && isset($data['payment_url'])) {
            return [
                'success' => true,
                'payment_url' => $data['payment_url'],
                'pay_token' => $data['pay_token'] ?? null,
                'order_id' => $orderId,
                'notif_token' => $data['notif_token'] ?? null
            ];
        }

        return [
            'success' => false,
            'error' => $data['message'] ?? 'Erreur lors de l\'initiation du paiement Orange Money',
            'details' => $data
        ];
    }

    /**
     * Vérifier le statut d'un paiement Orange Money
     */
    public function checkOrangePaymentStatus(string $orderId, string $payToken): array {
        $accessToken = $this->getOrangeAccessToken();
        if (!$accessToken) {
            return ['success' => false, 'error' => 'Impossible d\'obtenir le token'];
        }

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $this->orangeApiUrl . '/transactionstatus/' . $orderId . '/' . $payToken,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $accessToken,
                'Accept: application/json'
            ]
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $data = json_decode($response, true);

        if ($httpCode === 200) {
            return [
                'success' => true,
                'status' => $data['status'] ?? 'unknown',
                'transaction_id' => $data['txnid'] ?? null,
                'data' => $data
            ];
        }

        return ['success' => false, 'error' => 'Erreur lors de la vérification'];
    }

    // ==================== MTN MOBILE MONEY ====================

    /**
     * Obtenir un token d'accès MTN MoMo
     */
    public function getMtnAccessToken(): ?string {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $this->mtnApiUrl . '/collection/token/',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Basic ' . base64_encode($this->mtnApiUser . ':' . $this->mtnApiKey),
                'Ocp-Apim-Subscription-Key: ' . $this->mtnSubscriptionKey
            ]
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200) {
            $data = json_decode($response, true);
            return $data['access_token'] ?? null;
        }

        return null;
    }

    /**
     * Initier un paiement MTN MoMo (Request to Pay)
     */
    public function initiateMtnPayment(array $params): array {
        $accessToken = $this->getMtnAccessToken();
        if (!$accessToken) {
            return ['success' => false, 'error' => 'Impossible d\'obtenir le token MTN MoMo'];
        }

        $referenceId = $this->generateUUID();
        
        $payload = [
            'amount' => (string) $params['amount'],
            'currency' => $params['currency'] ?? 'XAF',
            'externalId' => $params['external_id'] ?? uniqid('EDU-'),
            'payer' => [
                'partyIdType' => 'MSISDN',
                'partyId' => $this->formatPhoneNumber($params['phone_number'])
            ],
            'payerMessage' => $params['message'] ?? 'Paiement cours Edusphere',
            'payeeNote' => $params['note'] ?? 'Achat de cours en ligne'
        ];

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $this->mtnApiUrl . '/collection/v1_0/requesttopay',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $accessToken,
                'X-Reference-Id: ' . $referenceId,
                'X-Target-Environment: ' . (MTN_MOMO_ENVIRONMENT ?? 'sandbox'),
                'Ocp-Apim-Subscription-Key: ' . $this->mtnSubscriptionKey,
                'Content-Type: application/json',
                'X-Callback-Url: ' . APP_URL . '/api/webhook/mtn-momo'
            ]
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 202) {
            return [
                'success' => true,
                'reference_id' => $referenceId,
                'status' => 'pending',
                'message' => 'Demande de paiement envoyée. Veuillez confirmer sur votre téléphone.'
            ];
        }

        $data = json_decode($response, true);
        return [
            'success' => false,
            'error' => $data['message'] ?? 'Erreur lors de l\'initiation du paiement MTN',
            'details' => $data
        ];
    }

    /**
     * Vérifier le statut d'un paiement MTN MoMo
     */
    public function checkMtnPaymentStatus(string $referenceId): array {
        $accessToken = $this->getMtnAccessToken();
        if (!$accessToken) {
            return ['success' => false, 'error' => 'Impossible d\'obtenir le token'];
        }

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $this->mtnApiUrl . '/collection/v1_0/requesttopay/' . $referenceId,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $accessToken,
                'X-Target-Environment: ' . (MTN_MOMO_ENVIRONMENT ?? 'sandbox'),
                'Ocp-Apim-Subscription-Key: ' . $this->mtnSubscriptionKey
            ]
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $data = json_decode($response, true);

        if ($httpCode === 200) {
            return [
                'success' => true,
                'status' => strtolower($data['status'] ?? 'unknown'),
                'financial_transaction_id' => $data['financialTransactionId'] ?? null,
                'data' => $data
            ];
        }

        return ['success' => false, 'error' => 'Erreur lors de la vérification'];
    }

    // ==================== PAYOUT (CASHOUT) ====================

    /**
     * Effectuer un payout Orange Money (vers professeur ou admin)
     */
    public function createOrangePayout(array $params): array {
        $accessToken = $this->getOrangeAccessToken();
        if (!$accessToken) {
            return ['success' => false, 'error' => 'Impossible d\'obtenir le token Orange Money'];
        }

        $payload = [
            'merchant_key' => ORANGE_MONEY_MERCHANT_KEY ?? '',
            'currency' => $params['currency'] ?? 'XOF',
            'amount' => $params['amount'],
            'receiver_msisdn' => $this->formatPhoneNumber($params['phone_number']),
            'reference' => $params['reference'] ?? 'PAYOUT-' . uniqid(),
            'message' => $params['message'] ?? 'Paiement Edusphere'
        ];

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $this->orangeApiUrl . '/cashout',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $accessToken,
                'Content-Type: application/json'
            ]
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $data = json_decode($response, true);

        if ($httpCode === 200 || $httpCode === 201) {
            return [
                'success' => true,
                'transaction_id' => $data['txnid'] ?? null,
                'status' => $data['status'] ?? 'PENDING',
                'data' => $data
            ];
        }

        return ['success' => false, 'error' => $data['message'] ?? 'Erreur lors du payout Orange Money'];
    }

    /**
     * Effectuer un payout MTN MoMo (Disbursement/Transfer)
     */
    public function createMtnPayout(array $params): array {
        $accessToken = $this->getMtnDisbursementToken();
        if (!$accessToken) {
            return ['success' => false, 'error' => 'Impossible d\'obtenir le token MTN Disbursement'];
        }

        $referenceId = $this->generateUUID();
        
        $payload = [
            'amount' => (string)$params['amount'],
            'currency' => $params['currency'] ?? 'XAF',
            'externalId' => $params['reference'] ?? 'PAYOUT-' . uniqid(),
            'payee' => [
                'partyIdType' => 'MSISDN',
                'partyId' => $this->formatPhoneNumber($params['phone_number'])
            ],
            'payerMessage' => $params['message'] ?? 'Paiement Edusphere',
            'payeeNote' => $params['note'] ?? 'Revenus de cours'
        ];

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $this->mtnApiUrl . '/disbursement/v1_0/transfer',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $accessToken,
                'X-Reference-Id: ' . $referenceId,
                'X-Target-Environment: ' . (MTN_MOMO_ENVIRONMENT ?? 'sandbox'),
                'Ocp-Apim-Subscription-Key: ' . $this->mtnSubscriptionKey,
                'Content-Type: application/json'
            ]
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 202) {
            return [
                'success' => true,
                'reference_id' => $referenceId,
                'status' => 'PENDING'
            ];
        }

        $data = json_decode($response, true);
        return ['success' => false, 'error' => $data['message'] ?? 'Erreur lors du payout MTN'];
    }

    /**
     * Obtenir un token MTN pour les disbursements
     */
    private function getMtnDisbursementToken(): ?string {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $this->mtnApiUrl . '/disbursement/token/',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Basic ' . base64_encode($this->mtnApiUser . ':' . $this->mtnApiKey),
                'Ocp-Apim-Subscription-Key: ' . $this->mtnSubscriptionKey
            ]
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200) {
            $data = json_decode($response, true);
            return $data['access_token'] ?? null;
        }

        return null;
    }

    /**
     * Effectuer un payout générique (détecte le provider)
     */
    public function createPayout(array $params): array {
        $phoneNumber = $params['phone_number'];
        $provider = $this->detectProvider($phoneNumber);
        
        switch ($provider) {
            case 'orange':
                return $this->createOrangePayout($params);
            case 'mtn':
                return $this->createMtnPayout($params);
            default:
                return ['success' => false, 'error' => 'Opérateur non supporté pour ce numéro'];
        }
    }

    /**
     * Détecter le fournisseur à partir du numéro de téléphone
     */
    public function detectProvider(string $phoneNumber): string {
        $phone = preg_replace('/[^0-9]/', '', $phoneNumber);
        $prefix = substr($phone, -9, 2); // Les 2 premiers chiffres du numéro local
        
        // Préfixes Orange (exemples pour Afrique de l'Ouest/Centrale)
        $orangePrefixes = ['07', '08', '77', '78', '70', '76', '69'];
        
        // Préfixes MTN
        $mtnPrefixes = ['05', '06', '65', '66', '67', '68', '50', '51', '52', '53', '54', '55', '56', '57', '58', '59'];
        
        if (in_array($prefix, $orangePrefixes)) {
            return 'orange';
        }
        
        if (in_array($prefix, $mtnPrefixes)) {
            return 'mtn';
        }
        
        return 'unknown';
    }

    // ==================== UTILITAIRES ====================

    /**
     * Générer un UUID v4
     */
    private function generateUUID(): string {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    /**
     * Formater le numéro de téléphone (format international)
     */
    public function formatPhoneNumber(string $phone, string $countryCode = '237'): string {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Si commence par 0, ajouter l'indicatif pays
        if (str_starts_with($phone, '0')) {
            $phone = $countryCode . substr($phone, 1);
        }
        
        // Si ne commence pas par un indicatif, ajouter le code pays
        if (strlen($phone) === 9) {
            $phone = $countryCode . $phone;
        }

        return $phone;
    }

    /**
     * Valider un numéro de téléphone
     */
    public function validatePhoneNumber(string $phoneNumber): bool {
        $phone = preg_replace('/[^0-9]/', '', $phoneNumber);
        return strlen($phone) >= 9 && strlen($phone) <= 15;
    }

    /**
     * Traiter un paiement générique Mobile Money
     */
    public function processPayment(string $provider, array $params): array {
        return match(strtolower($provider)) {
            'orange', 'orange_money' => $this->initiateOrangePayment($params),
            'mtn', 'mtn_momo' => $this->initiateMtnPayment($params),
            default => ['success' => false, 'error' => 'Fournisseur de paiement non supporté']
        };
    }

    /**
     * Vérifier un paiement générique
     */
    public function checkPaymentStatus(string $provider, string $referenceId, ?string $payToken = null): array {
        return match(strtolower($provider)) {
            'orange', 'orange_money' => $this->checkOrangePaymentStatus($referenceId, $payToken ?? ''),
            'mtn', 'mtn_momo' => $this->checkMtnPaymentStatus($referenceId),
            default => ['success' => false, 'error' => 'Fournisseur non supporté']
        };
    }
}
