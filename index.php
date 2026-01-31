<?php
/**
 * Point d'entrée principal - Routeur
 * Edusphere - Plateforme E-Learning
 * CORRECTION: Utilisation correcte des paramètres positionnels au lieu des paramètres nommés
 */

require_once __DIR__ . '/config/config.php';

// Récupérer l'URL demandée
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '';
$basePath = dirname($_SERVER['SCRIPT_NAME'] ?? '');
// Éviter l'erreur str_replace avec null
if ($basePath && $basePath !== '/' && $basePath !== '\\') {
    $route = str_replace($basePath, '', $requestUri);
} else {
    $route = $requestUri;
}
$route = trim($route ?? '', '/') ?: 'home';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Routes de l'application
$routes = [
    // ==================== PAGES PUBLIQUES ====================
    'GET:home' => 'HomeController@index',
    'GET:courses' => 'CourseController@index',
    'GET:courses/{id}' => 'CourseController@show',
    'GET:teachers' => 'TeacherController@index',
    'GET:about' => 'HomeController@about',
    'GET:pricing' => 'HomeController@pricing',
    'GET:help' => 'HomeController@help',
    'GET:faq' => 'HomeController@faq',
    'GET:terms' => 'HomeController@terms',
    'GET:privacy' => 'HomeController@privacy',

    // ==================== AUTHENTIFICATION ====================
    'GET:login' => 'AuthController@loginForm',
    'POST:login' => 'AuthController@login',
    'GET:register' => 'AuthController@registerForm',
    'POST:register' => 'AuthController@register',
    'GET:logout' => 'AuthController@logout',
    'GET:forgot-password' => 'PasswordResetController@showForm',
    'POST:forgot-password' => 'PasswordResetController@sendLink',
    'GET:reset-password/{token}' => 'PasswordResetController@showResetForm',
    'POST:reset-password' => 'PasswordResetController@reset',

    // ==================== PROFIL & PARAMÈTRES ====================
    'GET:profile/{id}' => 'ProfileController@show',
    'GET:settings' => 'ProfileController@settings',
    'POST:profile/update' => 'ProfileController@edit',
    'POST:settings/password' => 'ProfileController@changePassword',

    // ==================== PAIEMENTS ====================
    'GET:checkout/{courseId}' => 'PaymentController@checkout',
    'POST:api/payment/initiate' => 'PaymentController@initiate',
    'GET:payment/success' => 'PaymentController@success',
    'GET:payment/cancel' => 'PaymentController@cancel',
    'GET:payment/stripe/success' => 'PaymentController@stripeSuccess',
    'POST:api/payment/stripe/webhook' => 'PaymentController@stripeWebhook',
    'GET:payment/orange/callback' => 'PaymentController@orangeCallback',
    'POST:api/webhook/orange-money' => 'PaymentController@orangeWebhook',
    'POST:api/webhook/mtn-momo' => 'PaymentController@mtnWebhook',
    'GET:api/payment/status/{id}' => 'PaymentController@checkStatus',

    // ==================== MESSAGERIE ====================
    'GET:messages' => 'MessageController@index',
    'GET:messages/new' => 'MessageController@create',
    'GET:messages/{userId}' => 'MessageController@show',
    'POST:messages/send' => 'MessageController@send',
    'GET:api/messages/{userId}' => 'MessageController@getMessages',
    'POST:api/messages/read' => 'MessageController@markRead',
    'GET:api/messages/unread-count' => 'MessageController@unreadCount',

    // ==================== NOTIFICATIONS ====================
    'GET:notifications' => 'NotificationController@index',
    'GET:api/notifications/latest' => 'NotificationController@latest',
    'GET:api/notifications/unread-count' => 'NotificationController@unreadCount',
    'POST:api/notifications/{id}/read' => 'NotificationController@markAsRead',
    'POST:api/notifications/read-all' => 'NotificationController@markAllAsRead',
    'DELETE:api/notifications/{id}' => 'NotificationController@delete',

    // ==================== WISHLIST ====================
    'GET:wishlist' => 'WishlistController@index',
    'POST:api/wishlist/{courseId}' => 'WishlistController@add',
    'DELETE:api/wishlist/{courseId}' => 'WishlistController@remove',
    'POST:api/wishlist/{courseId}/toggle' => 'WishlistController@toggle',
    'GET:api/wishlist/{courseId}/check' => 'WishlistController@check',

    // ==================== REVIEWS ====================
    'POST:api/reviews' => 'ReviewController@store',
    'DELETE:api/reviews/{id}' => 'ReviewController@delete',
    'GET:api/courses/{courseId}/reviews' => 'ReviewController@getByCourse',

    // ==================== QUIZ ====================
    'GET:quiz/{id}' => 'QuizController@show',
    'POST:api/quiz/{id}/submit' => 'QuizController@submit',
    'GET:quiz/results/{attemptId}' => 'QuizController@results',

    // ==================== SESSIONS LIVE ====================
    'GET:live-sessions' => 'LiveSessionController@index',
    'GET:live-sessions/{id}/join' => 'LiveSessionController@join',
    'POST:api/live-sessions/{id}/register' => 'LiveSessionController@register',
    'POST:api/live-sessions/{id}/unregister' => 'LiveSessionController@unregister',

    // ==================== CERTIFICATS ====================
    'GET:certificates' => 'CertificateController@index',
    'GET:certificates/{enrollmentId}/download' => 'CertificateController@download',
    'GET:certificates/verify/{number}' => 'CertificateController@verify',

    // ==================== DASHBOARD ÉTUDIANT ====================
    'GET:student/dashboard' => 'Student\\DashboardController@index',
    'GET:student/courses' => 'Student\\CourseController@index',
    'GET:student/courses/{id}' => 'Student\\CourseController@show',
    'GET:student/course/{id}' => 'Student\\CourseController@show',
    
    // ROUTES CORRIGÉES - Apprentissage des cours (avec et sans lessonId)
    'GET:student/courses/{courseId}/learn' => 'Student\\CourseController@learn',
    'GET:student/courses/{courseId}/learn/{lessonId}' => 'Student\\CourseController@learn',
    'GET:student/course/{courseId}/learn' => 'Student\\CourseController@learn',
    'GET:student/course/{courseId}/learn/{lessonId}' => 'Student\\CourseController@learn',
    
    // Paiements étudiant
    'GET:student/payments' => 'Student\\PaymentController@index',
    'GET:student/payments/{id}' => 'Student\\PaymentController@show',
    'GET:student/payments/{id}/refund' => 'Student\\PaymentController@requestRefund',
    'POST:student/payments/{id}/refund' => 'Student\\PaymentController@requestRefund',
    'GET:student/payments/{id}/invoice' => 'Student\\PaymentController@downloadInvoice',
    
    // Quiz étudiant
    'GET:student/quiz/{id}' => 'Student\\QuizController@show',
    'POST:student/quiz/{id}/submit' => 'Student\\QuizController@submit',
    'GET:student/quiz/results/{attemptId}' => 'Student\\QuizController@results',
    'GET:student/quiz-history' => 'Student\\QuizController@history',
    
    // Notes étudiant
    'GET:student/notes' => 'Student\\NoteController@index',
    'POST:api/student/notes' => 'Student\\NoteController@store',
    'PUT:api/student/notes/{id}' => 'Student\\NoteController@update',
    'DELETE:api/student/notes/{id}' => 'Student\\NoteController@delete',
    'GET:api/student/lessons/{lessonId}/notes' => 'Student\\NoteController@getByLesson',
    'POST:api/student/lessons/{lessonId}/notes' => 'Student\\NoteController@saveForLesson',
    'GET:student/notes/export/{courseId}' => 'Student\\NoteController@exportCourse',
    
    // Progression étudiant
    'POST:api/student/progress/lesson/{id}/complete' => 'Student\\ProgressController@markLessonComplete',
    'GET:api/student/progress/course/{id}' => 'Student\\ProgressController@getCourseProgress',
    'GET:student/progress' => 'Student\\ProgressController@index',
    
    // Sessions live étudiant
    'GET:student/live-sessions' => 'Student\\LiveSessionController@index',
    'POST:api/student/live-sessions/{id}/register' => 'Student\\LiveSessionController@register',
    'POST:api/student/live-sessions/{id}/unregister' => 'Student\\LiveSessionController@unregister',
    'GET:student/live-sessions/{id}/join' => 'Student\\LiveSessionController@join',
    
    // Discussions étudiant
    'GET:api/lessons/{lessonId}/discussions' => 'Student\\DiscussionController@index',
    'POST:api/lessons/{lessonId}/discussions' => 'Student\\DiscussionController@store',
    'PUT:api/discussions/{id}' => 'Student\\DiscussionController@update',
    'DELETE:api/discussions/{id}' => 'Student\\DiscussionController@delete',
    'POST:api/discussions/{id}/reply' => 'Student\\DiscussionController@reply',
    
    // Leçons étudiant
    'POST:api/lesson/{id}/complete' => 'Student\\ProgressController@markLessonComplete',
    'POST:api/lesson/{id}/notes' => 'Student\\NoteController@store',

    // ==================== DASHBOARD PROFESSEUR ====================
    'GET:professor/dashboard' => 'Professor\\DashboardController@index',
    
    // Gestion des cours
    'GET:professor/courses' => 'Professor\\CourseController@index',
    'GET:professor/courses/create' => 'Professor\\CourseController@create',
    'POST:professor/courses' => 'Professor\\CourseController@store',
    'GET:professor/courses/{id}' => 'Professor\\CourseController@show',
    'GET:professor/courses/{id}/edit' => 'Professor\\CourseController@edit',
    'POST:professor/courses/{id}' => 'Professor\\CourseController@update',
    'DELETE:professor/courses/{id}' => 'Professor\\CourseController@delete',
    'POST:professor/courses/{id}/publish' => 'Professor\\CourseController@publish',
    
    // Gestion des sections
    'POST:professor/courses/{courseId}/sections' => 'Professor\\SectionController@store',
    'PUT:professor/sections/{id}' => 'Professor\\SectionController@update',
    'POST:professor/sections/{id}/update' => 'Professor\\SectionController@update',
    'DELETE:professor/sections/{id}' => 'Professor\\SectionController@delete',
    'POST:professor/sections/reorder' => 'Professor\\SectionController@reorder',
    
    // Gestion des leçons
    'POST:professor/sections/{sectionId}/lessons' => 'Professor\\LessonController@store',
    'POST:professor/lessons/{id}/update' => 'Professor\\LessonController@update',
    'PUT:professor/lessons/{id}' => 'Professor\\LessonController@update',
    'DELETE:professor/lessons/{id}' => 'Professor\\LessonController@delete',
    'POST:professor/lessons/reorder' => 'Professor\\LessonController@reorder',
    
    // Gestion des quiz
    'GET:professor/courses/{courseId}/quiz' => 'Professor\\QuizController@index',
    'GET:professor/sections/{sectionId}/quiz/create' => 'Professor\\QuizController@create',
    'POST:professor/sections/{sectionId}/quiz' => 'Professor\\QuizController@store',
    'GET:professor/quiz/{id}/edit' => 'Professor\\QuizController@edit',
    'POST:professor/quiz/{id}' => 'Professor\\QuizController@update',
    'DELETE:professor/quiz/{id}' => 'Professor\\QuizController@delete',
    'POST:professor/quiz/{quizId}/questions' => 'Professor\\QuizController@addQuestion',
    'PUT:professor/questions/{id}' => 'Professor\\QuizController@updateQuestion',
    'DELETE:professor/questions/{id}' => 'Professor\\QuizController@deleteQuestion',
    
    // Gestion des étudiants
    'GET:professor/students' => 'Professor\\StudentController@index',
    'GET:professor/students/{id}' => 'Professor\\StudentController@show',
    'GET:professor/courses/{courseId}/students' => 'Professor\\StudentController@byCourse',
    
    // Gestion des revenus
    'GET:professor/earnings' => 'Professor\\EarningsController@index',
    'GET:professor/earnings/withdraw' => 'Professor\\EarningsController@withdrawForm',
    'POST:professor/earnings/withdraw' => 'Professor\\EarningsController@withdraw',
    
    // Paiements & Ventes
    'GET:professor/payouts' => 'Professor\\PayoutController@index',
    'POST:professor/payouts/request' => 'Professor\\PayoutController@request',
    'GET:professor/sales' => 'Professor\\SalesController@index',
    
    // Sessions live professeur
    'GET:professor/live-sessions' => 'Professor\\LiveSessionController@index',
    'GET:professor/live-sessions/create' => 'Professor\\LiveSessionController@create',
    'POST:professor/live-sessions' => 'Professor\\LiveSessionController@store',
    'GET:professor/live-sessions/{id}' => 'Professor\\LiveSessionController@show',
    'GET:professor/live-sessions/{id}/edit' => 'Professor\\LiveSessionController@edit',
    'POST:professor/live-sessions/{id}' => 'Professor\\LiveSessionController@update',
    'DELETE:professor/live-sessions/{id}' => 'Professor\\LiveSessionController@delete',
    'GET:professor/live-sessions/{id}/start' => 'Professor\\LiveSessionController@start',
    
    // Analytics professeur
    'GET:professor/analytics' => 'Professor\\AnalyticsController@index',
    'GET:api/professor/analytics/overview' => 'Professor\\AnalyticsController@overview',
    'GET:api/professor/courses/{courseId}/analytics' => 'Professor\\AnalyticsController@courseDetails',
    
    // Messages professeur
    'GET:professor/messages' => 'Professor\\MessageController@index',
    'GET:professor/messages/{userId}' => 'Professor\\MessageController@show',
    
    // Discussions et notes professeur (NOUVELLES ROUTES)
    'GET:professor/discussions' => 'Professor\\DiscussionController@index',
    'GET:professor/discussions/{courseId}' => 'Professor\\DiscussionController@byCourse',
    'GET:api/professor/discussions/latest' => 'Professor\\DiscussionController@latest',
    'POST:api/professor/discussions/{id}/reply' => 'Professor\\DiscussionController@reply',
    'DELETE:api/professor/discussions/{id}' => 'Professor\\DiscussionController@delete',
    
    'GET:professor/notes' => 'Professor\\NoteController@index',
    'GET:professor/notes/{courseId}' => 'Professor\\NoteController@byCourse',
    'GET:api/professor/notes/latest' => 'Professor\\NoteController@latest',
    
    // Paramètres professeur
    'GET:professor/settings' => 'Professor\SettingsController@index',
    'POST:professor/settings/profile' => 'Professor\SettingsController@updateProfile',
    'POST:professor/settings/password' => 'Professor\SettingsController@updatePassword',
    'POST:professor/settings/payment' => 'Professor\SettingsController@updatePayment',

    // ==================== DASHBOARD ADMIN ====================
    'GET:admin/dashboard' => 'Admin\\DashboardController@index',
    
    // Gestion utilisateurs
    'GET:admin/users' => 'Admin\\UserController@index',
    'GET:admin/users/{id}' => 'Admin\\UserController@show',
    'POST:admin/users/{id}/ban' => 'Admin\\UserController@ban',
    'POST:admin/users/{id}/unban' => 'Admin\\UserController@unban',
    'POST:admin/users/{id}/verify' => 'Admin\\UserController@verify',
    'DELETE:admin/users/{id}' => 'Admin\\UserController@delete',
    
    // Gestion cours
    'GET:admin/courses' => 'Admin\\CourseController@index',
    'GET:admin/courses/{id}' => 'Admin\\CourseController@show',
    'POST:admin/courses/{id}/approve' => 'Admin\\CourseController@approve',
    'POST:admin/courses/{id}/reject' => 'Admin\\CourseController@reject',
    'DELETE:admin/courses/{id}' => 'Admin\\CourseController@delete',
    
    // Gestion paiements
    'GET:admin/payments' => 'Admin\\PaymentController@index',
    'GET:admin/payments/{id}' => 'Admin\\PaymentController@show',
    'POST:admin/payments/{id}/refund' => 'Admin\\PaymentController@processRefund',
    
    // Payouts admin
    'GET:admin/payouts' => 'Admin\\PayoutController@index',
    'POST:admin/payouts/{id}/process' => 'Admin\\PayoutController@process',
    
    // Remboursements
    'GET:admin/refunds' => 'Admin\\RefundController@index',
    'POST:admin/refunds/{id}/process' => 'Admin\\RefundController@process',
    
    // Gestion catégories
    'GET:admin/categories' => 'Admin\\CategoryController@index',
    'POST:admin/categories' => 'Admin\\CategoryController@store',
    'GET:admin/categories/{id}/edit' => 'Admin\\CategoryController@edit',
    'POST:admin/categories/{id}' => 'Admin\\CategoryController@update',
    'DELETE:admin/categories/{id}' => 'Admin\\CategoryController@delete',
    
    // Analytics admin
    'GET:admin/analytics' => 'Admin\\AnalyticsController@index',
    'GET:api/admin/analytics/overview' => 'Admin\\AnalyticsController@overview',
    
    // Paramètres admin
    'GET:admin/settings' => 'Admin\\SettingsController@index',
    'POST:admin/settings' => 'Admin\\SettingsController@update',
    
    // Student settings
    'GET:student/settings' => 'Student\\SettingsController@index',
    'POST:student/settings/update-profile' => 'Student\\SettingsController@updateProfile',
    'POST:student/settings/update-password' => 'Student\\SettingsController@updatePassword',
    'POST:student/settings/update-notifications' => 'Student\\SettingsController@updateNotifications',
    
    // Badges admin
    'GET:admin/badges' => 'Admin\\BadgeController@index',
    'POST:admin/badges' => 'Admin\\BadgeController@store',
    'GET:admin/badges/{id}/edit' => 'Admin\\BadgeController@edit',
    'POST:admin/badges/{id}' => 'Admin\\BadgeController@update',
    'POST:admin/badges/{id}/delete' => 'Admin\\BadgeController@delete',
    
    // Admin settings actions
    'POST:admin/settings/update-platform' => 'Admin\\SettingsController@updatePlatform',
    'POST:admin/settings/update-payments' => 'Admin\\SettingsController@updatePayments',
    'POST:admin/settings/update-profile' => 'Admin\\SettingsController@updateProfile',
    
    // Commissions admin
    'POST:admin/payouts/withdraw' => 'Admin\\PayoutController@withdrawCommissions',
    'GET:api/admin/withdrawals' => 'Admin\\PayoutController@withdrawalHistory',

    // ==================== BADGES UTILISATEUR ====================
    'GET:badges' => 'BadgeController@index',
    'GET:api/badges' => 'BadgeController@getAllBadges',
    'GET:api/user/badges' => 'BadgeController@getUserBadges',
    'GET:api/leaderboard' => 'BadgeController@leaderboard',
    'GET:api/user/stats' => 'BadgeController@userStats',
    
    // Student settings delete account
    'GET:student/settings/delete-account' => 'Student\\SettingsController@deleteAccount',
    
    // Reset password
    'GET:forgot-password' => 'PasswordResetController@showForgotForm',
    'POST:forgot-password' => 'PasswordResetController@sendResetLink',
    'GET:reset-password/{token}' => 'PasswordResetController@showResetForm',
     'POST:reset-password' => 'PasswordResetController@resetPassword',
];

// Fonction pour faire correspondre les routes avec paramètres
function matchRoute($route, $routes, $method) {
    $key = "{$method}:{$route}";
    if (isset($routes[$key])) {
        return ['handler' => $routes[$key], 'params' => []];
    }
    
    foreach ($routes as $pattern => $handler) {
        if (strpos($pattern, '{') === false) continue;
        
        [$routeMethod, $routePath] = explode(':', $pattern, 2);
        if ($routeMethod !== $method) continue;
        
        $regex = preg_replace('/\{(\w+)\}/', '([^/]+)', $routePath);
        $regex = "#^{$regex}$#";
        
        if (preg_match($regex, $route, $matches)) {
            array_shift($matches);
            preg_match_all('/\{(\w+)\}/', $routePath, $paramNames);
            $params = array_combine($paramNames[1], $matches);
            return ['handler' => $handler, 'params' => $params];
        }
    }
    
    return null;
}

// Trouver et exécuter le contrôleur
$match = matchRoute($route, $routes, $method);

if ($match) {
    [$controllerName, $action] = explode('@', $match['handler']);
    $controllerClass = "App\\Controllers\\{$controllerName}";
    
    if (class_exists($controllerClass)) {
        $controller = new $controllerClass();
        if (method_exists($controller, $action)) {
            // CORRECTION: Utilisation de array_values pour éviter l'erreur de paramètres nommés
            call_user_func_array([$controller, $action], array_values($match['params']));
            exit;
        }
    }
}

// Page 404
http_response_code(404);
include VIEWS_PATH . '/errors/404.php';