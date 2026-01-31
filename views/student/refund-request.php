<?php
/**
 * Page Demande de Remboursement
 * Edusphere - Plateforme E-Learning
 */
$title = 'Demande de Remboursement';
ob_start();
?>

<div class="p-8 max-w-2xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
        <a href="/student/payments" class="text-purple-600 hover:text-purple-700 flex items-center gap-2 mb-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Retour aux paiements
        </a>
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Demande de Remboursement</h1>
        <p class="text-gray-600">Remplissez le formulaire ci-dessous pour demander un remboursement</p>
    </div>

    <!-- Infos du paiement -->
    <div class="bg-white rounded-2xl border p-6 mb-8">
        <div class="flex items-center gap-4">
            <img 
                src="<?= htmlspecialchars($payment['thumbnail_url'] ?? 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=100&h=75&fit=crop') ?>" 
                alt="<?= htmlspecialchars($payment['course_title']) ?>"
                class="w-20 h-15 object-cover rounded-lg"
            >
            <div class="flex-1">
                <h3 class="font-semibold text-gray-900"><?= htmlspecialchars($payment['course_title']) ?></h3>
                <p class="text-sm text-gray-600">Acheté le <?= date('d/m/Y', strtotime($payment['created_at'])) ?></p>
            </div>
            <div class="text-right">
                <p class="text-2xl font-bold text-purple-600"><?= number_format($payment['amount'], 0, ',', ' ') ?> €</p>
            </div>
        </div>
    </div>

    <!-- Conditions -->
    <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-6 mb-8">
        <div class="flex items-start gap-3">
            <svg class="w-6 h-6 text-yellow-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <div>
                <h4 class="font-semibold text-yellow-800 mb-2">Conditions de remboursement</h4>
                <ul class="text-sm text-yellow-700 space-y-1">
                    <li>• Le remboursement doit être demandé dans les 14 jours suivant l'achat</li>
                    <li>• Vous ne devez pas avoir consommé plus de 20% du contenu du cours</li>
                    <li>• La demande sera examinée par notre équipe sous 48h</li>
                    <li>• En cas d'approbation, le remboursement sera effectué sous 5 à 10 jours ouvrés</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Formulaire -->
    <form method="POST" action="/student/payments/<?= $payment['id'] ?>/refund" class="bg-white rounded-2xl border p-6">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        
        <div class="mb-6">
            <label for="reason" class="block text-sm font-medium text-gray-700 mb-2">
                Raison de la demande de remboursement <span class="text-red-500">*</span>
            </label>
            <textarea 
                id="reason" 
                name="reason" 
                rows="5" 
                required
                placeholder="Expliquez pourquoi vous souhaitez être remboursé..."
                class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent resize-none"
            ></textarea>
            <p class="text-sm text-gray-500 mt-2">
                Soyez le plus précis possible pour nous aider à traiter votre demande.
            </p>
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="gradient-primary text-white px-6 py-3 rounded-lg font-semibold hover:opacity-90 transition flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                </svg>
                Soumettre la demande
            </button>
            <a href="/student/payments" class="text-gray-600 hover:text-gray-800 font-medium">
                Annuler
            </a>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
include VIEWS_PATH . '/layouts/dashboard.php';
?>
