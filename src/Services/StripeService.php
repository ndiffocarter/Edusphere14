<?php
/**
 * Service Stripe
 * Edusphere - Plateforme E-Learning
 */

namespace App\Services;

class StripeService {
    private string $secretKey;
    private string $publicKey;
    private string $apiVersion = '2023-10-16';

    public function __construct() {
        // Charger depuis les constantes définies dans config.php
        $this->secretKey = defined('STRIPE_SECRET_KEY') ? STRIPE_SECRET_KEY : '';
        $this->publicKey = defined('STRIPE_PUBLISHABLE_KEY') ? STRIPE_PUBLISHABLE_KEY : '';
        
        // Vérifier que les clés sont définies
        if (empty($this->secretKey) || $this->secretKey === 'sk_test_xxx') {
            error_log('STRIPE ERROR: Secret key not configured. Check config.php or .env file.');
        }
    }

    /**
     * Créer une session de paiement Stripe Checkout
     */
    public function createCheckoutSession(float $amount, string $currency, string $description, array $metadata = []): array {
        try {
            // Convertir le montant en centimes (Stripe utilise les plus petites unités de devise)
            $amountInCents = (int)($amount * 100);

            $data = [
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => strtolower($currency),
                        'product_data' => [
                            'name' => $description,
                            'description' => 'Accès complet au cours en ligne',
                        ],
                        'unit_amount' => $amountInCents,
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => APP_URL . 'payment/stripe/success?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => APP_URL . 'payment/cancel',
            ];

            // Ajouter les métadonnées si fournies
            if (!empty($metadata)) {
                $data['metadata'] = $metadata;
            }

            $response = $this->makeRequest('POST', '/v1/checkout/sessions', $data);

            if (isset($response['id'])) {
                return [
                    'success' => true,
                    'session_id' => $response['id'],
                    'url' => $response['url']
                ];
            }

            return [
                'success' => false,
                'error' => $response['error']['message'] ?? 'Erreur lors de la création de la session'
            ];
        } catch (\Exception $e) {
            error_log('Stripe Error: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => 'Erreur de connexion avec Stripe'
            ];
        }
    }

    /**
     * Créer un PaymentIntent (pour une intégration personnalisée)
     */
    public function createPaymentIntent(float $amount, string $currency, string $description, array $metadata = []): array {
        try {
            $amountInCents = (int)($amount * 100);

            $data = [
                'amount' => $amountInCents,
                'currency' => strtolower($currency),
                'description' => $description,
                'metadata' => $metadata,
                'automatic_payment_methods' => [
                    'enabled' => true,
                ],
            ];

            $response = $this->makeRequest('POST', '/v1/payment_intents', $data);

            if (isset($response['id'])) {
                return [
                    'success' => true,
                    'client_secret' => $response['client_secret'],
                    'payment_intent_id' => $response['id']
                ];
            }

            return [
                'success' => false,
                'error' => $response['error']['message'] ?? 'Erreur lors de la création du paiement'
            ];
        } catch (\Exception $e) {
            error_log('Stripe Error: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => 'Erreur de connexion avec Stripe'
            ];
        }
    }

    /**
     * Récupérer les informations d'une session de paiement
     */
    public function retrieveSession(string $sessionId): array {
        try {
            $response = $this->makeRequest('GET', '/v1/checkout/sessions/' . $sessionId);

            if (isset($response['id'])) {
                return [
                    'success' => true,
                    'session' => $response,
                    'payment_status' => $response['payment_status'] ?? 'unknown',
                    'metadata' => $response['metadata'] ?? []
                ];
            }

            return [
                'success' => false,
                'error' => 'Session non trouvée'
            ];
        } catch (\Exception $e) {
            error_log('Stripe Error: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => 'Erreur lors de la récupération de la session'
            ];
        }
    }

    /**
     * Récupérer les informations d'un PaymentIntent
     */
    public function retrievePaymentIntent(string $paymentIntentId): array {
        try {
            $response = $this->makeRequest('GET', '/v1/payment_intents/' . $paymentIntentId);

            if (isset($response['id'])) {
                return [
                    'success' => true,
                    'payment_intent' => $response,
                    'status' => $response['status'] ?? 'unknown',
                    'metadata' => $response['metadata'] ?? []
                ];
            }

            return [
                'success' => false,
                'error' => 'PaymentIntent non trouvé'
            ];
        } catch (\Exception $e) {
            error_log('Stripe Error: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => 'Erreur lors de la récupération du paiement'
            ];
        }
    }

    /**
     * Vérifier le webhook Stripe
     */
    public function verifyWebhook(string $payload, string $signature): array {
        $webhookSecret = $_ENV['STRIPE_WEBHOOK_SECRET'] ?? '';

        if (empty($webhookSecret)) {
            return [
                'success' => false,
                'error' => 'Webhook secret non configuré'
            ];
        }

        try {
            // Calcul de la signature
            $signedPayload = $payload;
            $expectedSignature = hash_hmac('sha256', $signedPayload, $webhookSecret);

            // Vérification de la signature
            $signatures = explode(',', $signature);
            $signatureValid = false;

            foreach ($signatures as $sig) {
                $parts = explode('=', trim($sig));
                if (count($parts) === 2 && $parts[0] === 'v1') {
                    if (hash_equals($expectedSignature, $parts[1])) {
                        $signatureValid = true;
                        break;
                    }
                }
            }

            if (!$signatureValid) {
                return [
                    'success' => false,
                    'error' => 'Signature invalide'
                ];
            }

            $event = json_decode($payload, true);

            return [
                'success' => true,
                'event' => $event
            ];
        } catch (\Exception $e) {
            error_log('Stripe Webhook Error: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => 'Erreur de vérification du webhook'
            ];
        }
    }

    /**
     * Effectuer une requête à l'API Stripe
     */
    private function makeRequest(string $method, string $endpoint, array $data = []): array {
        $url = 'https://api.stripe.com' . $endpoint;

        $ch = curl_init();

        // Headers avec authentification Bearer
        $headers = [
            'Authorization: Bearer ' . $this->secretKey,
            'Stripe-Version: ' . $this->apiVersion
        ];

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            // Encoder les données en application/x-www-form-urlencoded pour Stripe
            curl_setopt($ch, CURLOPT_POSTFIELDS, $this->buildQueryString($data));
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            curl_close($ch);
            throw new \Exception('Erreur cURL: ' . $error);
        }

        curl_close($ch);

        $decoded = json_decode($response, true);

        if ($httpCode >= 400) {
            return [
                'error' => [
                    'message' => $decoded['error']['message'] ?? 'Erreur inconnue',
                    'type' => $decoded['error']['type'] ?? 'api_error',
                    'code' => $httpCode
                ]
            ];
        }

        return $decoded;
    }

    /**
     * Construire une query string pour les paramètres imbriqués de Stripe
     */
    private function buildQueryString(array $data, string $prefix = ''): string {
        $query = [];
        
        foreach ($data as $key => $value) {
            $k = $prefix ? "{$prefix}[{$key}]" : $key;
            
            if (is_array($value)) {
                $query[] = $this->buildQueryString($value, $k);
            } else {
                $query[] = urlencode($k) . '=' . urlencode($value);
            }
        }
        
        return implode('&', $query);
    }

    /**
     * Obtenir la clé publique pour le frontend
     */
    public function getPublicKey(): string {
        return $this->publicKey;
    }
}