<?php 
$title = 'Paiement réussi'; 
ob_start(); 
?>

<div class="min-h-screen bg-gradient-to-br from-green-50 to-blue-50 flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl p-8 text-center">
        <!-- Icône de succès animée -->
        <div class="relative mx-auto w-24 h-24 mb-6">
            <div class="absolute inset-0 bg-green-100 rounded-full animate-ping opacity-25"></div>
            <div class="relative bg-green-100 rounded-full w-24 h-24 flex items-center justify-center">
                <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
        </div>

        <h1 class="text-2xl font-bold text-gray-900 mb-2">Paiement réussi !</h1>
        <p class="text-gray-600 mb-8">
            Votre paiement a été traité avec succès. Vous pouvez maintenant accéder à votre cours.
        </p>

        <!-- Détails -->
        <?php if (isset($payment)): ?>
        <div class="bg-gray-50 rounded-xl p-4 mb-8 text-left">
            <div class="flex justify-between mb-2">
                <span class="text-gray-600">Transaction ID</span>
                <span class="font-mono text-sm text-xs break-all"><?= substr($payment['transaction_id'] ?? $payment['stripe_session_id'] ?? 'N/A', 0, 20) ?>...</span>
            </div>
            <div class="flex justify-between mb-2">
                <span class="text-gray-600">Montant</span>
                <span class="font-semibold"><?= format_price($payment['amount']) ?></span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Date</span>
                <span><?= date('d/m/Y H:i') ?></span>
            </div>
        </div>
        <?php endif; ?>

        <!-- Actions -->
        <div class="space-y-3">
            <a href="/student/courses" 
               class="block w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 rounded-xl font-semibold hover:from-blue-700 hover:to-purple-700 transition-all shadow-md hover:shadow-lg">
                <span class="flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    Accéder à mes cours
                </span>
            </a>
            <a href="/courses" 
               class="block w-full border border-gray-300 text-gray-700 py-3 rounded-xl font-semibold hover:bg-gray-50 transition-all">
                Découvrir d'autres cours
            </a>
        </div>

        <!-- Confirmation email -->
        <div class="mt-8 p-4 bg-blue-50 rounded-xl">
            <p class="text-sm text-blue-800 flex items-center justify-center">
                <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <span>Un email de confirmation vous a été envoyé</span>
            </p>
        </div>

        <!-- Note de sécurité -->
        <p class="mt-6 text-xs text-gray-400">
            🔒 Transaction sécurisée par Stripe
        </p>
    </div>
</div>

<?php $content = ob_get_clean(); ?>
<?php include VIEWS_PATH . '/layouts/main.php'; ?>