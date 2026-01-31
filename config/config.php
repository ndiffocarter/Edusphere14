<?php
/**
 * Configuration générale
 * Edusphere - Plateforme E-Learning
 */

// ==========================
// Session
// ==========================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ==========================
// Constantes application
// ==========================
defined('APP_NAME')        || define('APP_NAME', 'Edusphere');
defined('APP_URL')         || define('APP_URL', 'https://edusphere.climax-tech.com/');
defined('APP_VERSION')     || define('APP_VERSION', '1.0.0');

// ==========================
// Chemins
// ==========================
defined('ROOT_PATH')        || define('ROOT_PATH', dirname(__DIR__));
defined('CONFIG_PATH')      || define('CONFIG_PATH', ROOT_PATH . '/config');
defined('CONTROLLERS_PATH') || define('CONTROLLERS_PATH', ROOT_PATH . '/src/Controllers');
defined('MODELS_PATH')      || define('MODELS_PATH', ROOT_PATH . '/src/Models');
defined('SERVICES_PATH')    || define('SERVICES_PATH', ROOT_PATH . '/src/Services');
defined('VIEWS_PATH')       || define('VIEWS_PATH', ROOT_PATH . '/views');
defined('PUBLIC_PATH')      || define('PUBLIC_PATH', ROOT_PATH . '/public');
defined('UPLOADS_PATH')     || define('UPLOADS_PATH', PUBLIC_PATH . '/uploads');

// ==========================
// PayPal
// ==========================
defined('PAYPAL_CLIENT_ID') || define('PAYPAL_CLIENT_ID', getenv('PAYPAL_CLIENT_ID') ?: 'JsnCZF6en7MIUQEDtXE7zEqDdKujk5t6P2x6zbRp');
defined('PAYPAL_SECRET')   || define('PAYPAL_SECRET', getenv('PAYPAL_SECRET') ?: 'ENCWT8keVMpFBwURFxHYW39P-NelVx_28brtbePr-2ZVwX5eKiIbOm95PVsVSfZyckj7Km-ec09kk0wz');
defined('PAYPAL_MODE')     || define('PAYPAL_MODE', getenv('PAYPAL_MODE') ?: 'sandbox');

// ==========================
// Orange Money
// ==========================
defined('ORANGE_MONEY_API_URL')       || define('ORANGE_MONEY_API_URL', 'https://api.orange.com/orange-money-webpay/dev/v1');
defined('ORANGE_MONEY_CLIENT_ID')     || define('ORANGE_MONEY_CLIENT_ID', 'votre_orange_client_id');
defined('ORANGE_MONEY_CLIENT_SECRET') || define('ORANGE_MONEY_CLIENT_SECRET', 'votre_orange_client_secret');
defined('ORANGE_MONEY_MERCHANT_KEY')  || define('ORANGE_MONEY_MERCHANT_KEY', 'votre_orange_merchant_key');

// ==========================
// MTN MoMo
// ==========================
defined('MTN_MOMO_API_URL')          || define('MTN_MOMO_API_URL', 'https://sandbox.momodeveloper.mtn.com');
defined('MTN_MOMO_SUBSCRIPTION_KEY') || define('MTN_MOMO_SUBSCRIPTION_KEY', 'votre_mtn_subscription_key');
defined('MTN_MOMO_API_USER')         || define('MTN_MOMO_API_USER', '9ae0bc4f689f4cafad848acc9ae083fd');
defined('MTN_MOMO_API_KEY')          || define('MTN_MOMO_API_KEY', 'bc744760d8da4231b20da6c664da7666');
defined('MTN_MOMO_ENVIRONMENT')      || define('MTN_MOMO_ENVIRONMENT', 'sandbox');

// ==========================
// Stripe
// ==========================
// Vérifier d'abord si les variables d'environnement sont définies via getenv()
$stripePublishableKey = getenv('STRIPE_PUBLISHABLE_KEY') ?: getenv('STRIPE_PUBLIC_KEY');
$stripeSecretKey = getenv('STRIPE_SECRET_KEY');

// Si pas trouvé via getenv(), utiliser les valeurs par défaut
defined('STRIPE_PUBLISHABLE_KEY') || define('STRIPE_PUBLISHABLE_KEY', $stripePublishableKey ?: 'pk_test_51SuDs9DA87gUjHQjmtYtknjvkcRlaNBlKINEH2D5MqAdjrZxXayQvdPRwHaJIy2SG9zdow6bCbmTqlsMx7zdAnSX00JkOkZjFu');
defined('STRIPE_SECRET_KEY')      || define('STRIPE_SECRET_KEY', $stripeSecretKey ?: 'sk_test_51SuDs9DA87gUjHQjeX67poRQnLTmKlldqzjMLpBjIwHcznqkHpiYDmUTb0erMObRF2gLjlQZ8Y5M2gt4fJXJbzGQ00wGfyimph');
defined('STRIPE_WEBHOOK_SECRET')  || define('STRIPE_WEBHOOK_SECRET', getenv('STRIPE_WEBHOOK_SECRET') ?: '');
defined('STRIPE_MODE')            || define('STRIPE_MODE', getenv('STRIPE_MODE') ?: 'test');

// ==========================
// Autres
// ==========================
defined('PLATFORM_COMMISSION') || define('PLATFORM_COMMISSION', 15);

defined('MAIL_FROM_EMAIL') || define('MAIL_FROM_EMAIL', 'noreply@edusphere.climax-tech.com');
defined('MAIL_FROM_NAME')  || define('MAIL_FROM_NAME', 'Edusphere');
defined('MAIL_IS_SMTP')    || define('MAIL_IS_SMTP', false);

defined('JITSI_DOMAIN') || define('JITSI_DOMAIN', 'meet.jit.si');

// ==========================
// Timezone & erreurs
// ==========================
date_default_timezone_set('Europe/Paris');

if (PAYPAL_MODE === 'sandbox') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// ==========================
// Autoload
// ==========================
$vendorAutoload = ROOT_PATH . '/vendor/autoload.php';
if (file_exists($vendorAutoload)) {
    require_once $vendorAutoload;
} else {
    spl_autoload_register(function ($class) {
        $prefix = 'App\\';
        $baseDir = ROOT_PATH . '/src/';
        if (strncmp($prefix, $class, strlen($prefix)) !== 0) return;
        $file = $baseDir . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
        if (file_exists($file)) require $file;
    });
}

require_once CONFIG_PATH . '/database.php';

// ==========================
// Helpers
// ==========================
if (!function_exists('redirect')) {
    function redirect(string $url): void {
        header('Location: ' . rtrim(APP_URL, '/') . '/' . ltrim($url, '/'));
        exit;
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string {
        if (!$path) return '';
        if (strpos($path, 'http') === 0) return $path;
        
        // Si le chemin commence par 'uploads/', on ajoute 'public/' car les fichiers sont dans public/uploads/
        if (strpos(ltrim($path, '/'), 'uploads/') === 0) {
            $path = 'public/' . ltrim($path, '/');
        }
        
        return rtrim(APP_URL, '/') . '/' . ltrim($path, '/');
    }
}

if (!function_exists('old')) {
    function old(string $key, $default = '') {
        return $_SESSION['old'][$key] ?? $default;
    }
}

if (!function_exists('flash')) {
    function flash(string $key, string $message = null) {
        if ($message !== null) {
            $_SESSION['flash'][$key] = $message;
            return;
        }
        if (isset($_SESSION['flash'][$key])) {
            $msg = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $msg;
        }
        return null;
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string {
        return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
    }
}

if (!function_exists('verify_csrf')) {
    function verify_csrf(string $token): bool {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
}

if (!function_exists('is_logged_in')) {
    function is_logged_in(): bool {
        return isset($_SESSION['user_id']);
    }
}

if (!function_exists('current_user')) {
    function current_user(): ?array {
        return $_SESSION['user'] ?? null;
    }
}

if (!function_exists('has_role')) {
    function has_role(string $role): bool {
        $user = current_user();
        return $user && strtolower($user['role'] ?? '') === strtolower($role);
    }
}

if (!function_exists('require_auth')) {
    function require_auth(): void {
        if (!is_logged_in()) {
            flash('error', 'Connexion requise.');
            redirect('/login');
        }
    }
}

if (!function_exists('require_role')) {
    function require_role(string $role): void {
        require_auth();
        if (!has_role($role)) {
            flash('error', 'Accès refusé.');
            redirect('/');
        }
    }
}

if (!function_exists('require_admin')) {
    function require_admin(): void { require_role('admin'); }
}

if (!function_exists('require_professor')) {
    function require_professor(): void { require_role('professor'); }
}

if (!function_exists('require_student')) {
    function require_student(): void { require_role('student'); }
}

if (!function_exists('format_price')) {
    function format_price($price): string {
        return number_format($price, 0, ',', ' ') . ' €';
    }
}

if (!function_exists('format_date')) {
    function format_date($date): string {
        return date('d/m/Y', strtotime($date));
    }
}

if (!function_exists('get_unread_notifications_count')) {
    function get_unread_notifications_count(): int {
        if (!is_logged_in()) {
            return 0;
        }
        
        try {
            $db = Database::getInstance();
            $result = $db->fetchOne(
                "SELECT COUNT(*) as count FROM notifications WHERE user_id = :user_id AND is_read = 0",
                ['user_id' => current_user()['id']]
            );
            return (int)($result['count'] ?? 0);
        } catch (Exception $e) {
            error_log("Error getting unread notifications count: " . $e->getMessage());
            return 0;
        }
    }
}

if (!function_exists('get_unread_messages_count')) {
    function get_unread_messages_count(): int {
        if (!is_logged_in()) {
            return 0;
        }
        
        try {
            $db = Database::getInstance();
            $result = $db->fetchOne(
                "SELECT COUNT(*) as count FROM messages WHERE receiver_id = :user_id AND is_read = 0",
                ['user_id' => current_user()['id']]
            );
            return (int)($result['count'] ?? 0);
        } catch (Exception $e) {
            error_log("Error getting unread messages count: " . $e->getMessage());
            return 0;
        }
    }
}
