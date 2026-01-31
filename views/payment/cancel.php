<?php 
$title = 'Paiement annulé'; 
ob_start(); 
?>

<div class="min-h-screen bg-gradient-to-br from-gray-50 to-red-50 flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl p-8 text-center">
        <!-- Icône -->
        <div class="mx-auto w-24 h-24 mb-6 bg-red-100 rounded-full flex items-center justify-center">
            <svg class="w-12 h-12 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </div>

        <h1 class="text-2xl font-bold text-gray-900 mb-2">Paiement annulé</h1>
        <p class="text-gray-600 mb-8">
            Votre paiement a été annulé. Aucun montant n'a été débité de votre compte.
        </p>

        <!-- Information rassurante -->
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-8 text-left">
            <div class="flex items-start">
                <svg class="w-5 h-5 text-blue-600 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div class="text-sm text-blue-800">
                    <p class="font-semibold mb-1">Que s'est-il passé ?</p>
                    <p>Vous avez annulé le processus de paiement. Vous pouvez réessayer à tout moment.</p>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="space-y-3">
            <a href="/courses" 
               class="block w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 rounded-xl font-semibold hover:from-blue-700 hover:to-purple-700 transition-all shadow-md hover:shadow-lg">
                <span class="flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    Retour aux cours
                </span>
            </a>
            <a href="/" 
               class="block w-full border border-gray-300 text-gray-700 py-3 rounded-xl font-semibold hover:bg-gray-50 transition-all">
                Page d'accueil
            </a>
        </div>

        <!-- Aide -->
        <div class="mt-8 p-4 bg-gray-50 rounded-xl">
            <p class="text-sm text-gray-600">
                Besoin d'aide avec votre paiement ?
            </p>
            <a href="/help" class="inline-block mt-2 text-blue-600 hover:text-blue-700 font-semibold text-sm">
                Contactez notre support →
            </a>
        </div>

        <!-- Moyens de paiement acceptés -->
        <div class="mt-6 flex items-center justify-center space-x-4 opacity-60">
            <span class="text-2xl">💳</span>
            <span class="text-xs text-gray-500">Nous acceptons : Carte bancaire, Orange Money, MTN MoMo</span>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); ?>
<?php include VIEWS_PATH . '/layouts/main.php'; ?>