<?php
/**
 * Page Paiements Étudiant - RESPONSIVE
 * Edusphere - Plateforme E-Learning
 */
$title = 'Mes Paiements';
$pageTitle = 'Mes Paiements';
$currentPage = 'payments';
ob_start();
?>

<div class="p-4 sm:p-6 lg:p-8">
    <!-- Header -->
    <div class="mb-6 lg:mb-8">
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2">Mes Paiements</h1>
        <p class="text-sm sm:text-base text-gray-600">Historique de vos achats et factures</p>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-6 mb-6 lg:mb-8">
        <div class="bg-white rounded-2xl border p-4 sm:p-6">
            <div class="flex items-center gap-3 sm:gap-4">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-purple-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-xs sm:text-sm text-gray-600">Total dépensé</p>
                    <p class="text-lg sm:text-2xl font-bold text-gray-900 truncate">
                        <?= number_format(array_sum(array_column($payments ?? [], 'amount')), 0, ',', ' ') ?> €
                    </p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl border p-4 sm:p-6">
            <div class="flex items-center gap-3 sm:gap-4">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-green-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-xs sm:text-sm text-gray-600">Achats réussis</p>
                    <p class="text-lg sm:text-2xl font-bold text-gray-900">
                        <?= count(array_filter($payments ?? [], fn($p) => $p['status'] === 'completed')) ?>
                    </p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl border p-4 sm:p-6 sm:col-span-2 lg:col-span-1">
            <div class="flex items-center gap-3 sm:gap-4">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-blue-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-xs sm:text-sm text-gray-600">Cours achetés</p>
                    <p class="text-lg sm:text-2xl font-bold text-gray-900"><?= count($payments ?? []) ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des paiements -->
    <?php if (empty($payments)): ?>
        <div class="bg-white rounded-2xl border p-8 sm:p-12 text-center">
            <div class="w-16 h-16 sm:w-20 sm:h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 sm:w-10 sm:h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
            </div>
            <h3 class="text-lg sm:text-xl font-semibold text-gray-900 mb-2">Aucun paiement</h3>
            <p class="text-sm sm:text-base text-gray-600 mb-6">Vous n'avez pas encore acheté de cours</p>
            <a href="/courses" class="gradient-primary text-white px-4 sm:px-6 py-2 sm:py-3 rounded-lg inline-flex items-center gap-2 hover:opacity-90 transition text-sm sm:text-base">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                Explorer les cours
            </a>
        </div>
    <?php else: ?>
        <!-- Version Desktop (Table) -->
        <div class="hidden lg:block bg-white rounded-2xl border overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="text-left px-6 py-4 text-sm font-medium text-gray-600">Cours</th>
                        <th class="text-left px-6 py-4 text-sm font-medium text-gray-600">Date</th>
                        <th class="text-left px-6 py-4 text-sm font-medium text-gray-600">Montant</th>
                        <th class="text-left px-6 py-4 text-sm font-medium text-gray-600">Statut</th>
                        <th class="text-right px-6 py-4 text-sm font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php foreach ($payments as $payment): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="min-w-0">
                                        <p class="font-medium text-gray-900 truncate"><?= htmlspecialchars($payment['course_title']) ?></p>
                                        <p class="text-sm text-gray-600 truncate">Par <?= htmlspecialchars($payment['professor_name'] ?? 'Professeur') ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-600">
                                <?= date('d/m/Y', strtotime($payment['created_at'])) ?>
                            </td>
                            <td class="px-6 py-4 font-semibold text-gray-900">
                                <?= number_format($payment['amount'], 0, ',', ' ') ?> €
                            </td>
                            <td class="px-6 py-4">
                                <?php
                                $statusClasses = [
                                    'completed' => 'bg-green-100 text-green-700',
                                    'pending' => 'bg-yellow-100 text-yellow-700',
                                    'failed' => 'bg-red-100 text-red-700',
                                    'refunded' => 'bg-gray-100 text-gray-700',
                                ];
                                $statusLabels = [
                                    'completed' => 'Complété',
                                    'pending' => 'En attente',
                                    'failed' => 'Échoué',
                                    'refunded' => 'Remboursé',
                                ];
                                $status = $payment['status'] ?? 'pending';
                                ?>
                                <span class="px-3 py-1 rounded-full text-xs font-medium <?= $statusClasses[$status] ?? 'bg-gray-100 text-gray-700' ?>">
                                    <?= $statusLabels[$status] ?? $status ?>
                                </span>
                                <?php if (!empty($payment['refund_status']) && $payment['refund_status'] === 'pending'): ?>
                                    <span class="ml-2 px-3 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-700">
                                        Remboursement en cours
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <?php if ($status === 'completed'): ?>
                                        <a 
                                            href="/student/payments/<?= $payment['id'] ?>/invoice" 
                                            class="text-purple-600 hover:text-purple-700 text-sm font-medium"
                                            title="Télécharger la facture"
                                        >
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                        </a>
                                        <?php if (empty($payment['refund_status'])): ?>
                                            <a 
                                                href="/student/payments/<?= $payment['id'] ?>/refund" 
                                                class="text-orange-600 hover:text-orange-700 text-sm font-medium"
                                                title="Demander un remboursement"
                                            >
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                                                </svg>
                                            </a>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Version Mobile (Cards) -->
        <div class="lg:hidden space-y-4">
            <?php foreach ($payments as $payment): ?>
                <?php
                $statusClasses = [
                    'completed' => 'bg-green-100 text-green-700',
                    'pending' => 'bg-yellow-100 text-yellow-700',
                    'failed' => 'bg-red-100 text-red-700',
                    'refunded' => 'bg-gray-100 text-gray-700',
                ];
                $statusLabels = [
                    'completed' => 'Complété',
                    'pending' => 'En attente',
                    'failed' => 'Échoué',
                    'refunded' => 'Remboursé',
                ];
                $status = $payment['status'] ?? 'pending';
                ?>
                <div class="bg-white rounded-2xl border p-4">
                    <!-- En-tête -->
                    <div class="flex items-start justify-between mb-3">
                        <div class="flex-1 min-w-0 mr-3">
                            <h3 class="font-semibold text-gray-900 mb-1 line-clamp-2"><?= htmlspecialchars($payment['course_title']) ?></h3>
                            <p class="text-sm text-gray-600">Par <?= htmlspecialchars($payment['professor_name'] ?? 'Professeur') ?></p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-medium flex-shrink-0 <?= $statusClasses[$status] ?? 'bg-gray-100 text-gray-700' ?>">
                            <?= $statusLabels[$status] ?? $status ?>
                        </span>
                    </div>

                    <!-- Info supplémentaire -->
                    <?php if (!empty($payment['refund_status']) && $payment['refund_status'] === 'pending'): ?>
                        <div class="mb-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-700">
                                Remboursement en cours
                            </span>
                        </div>
                    <?php endif; ?>

                    <!-- Détails -->
                    <div class="flex items-center justify-between text-sm mb-3 pb-3 border-b">
                        <span class="text-gray-600">Date:</span>
                        <span class="font-medium text-gray-900"><?= date('d/m/Y', strtotime($payment['created_at'])) ?></span>
                    </div>
                    
                    <!-- Montant et actions -->
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs text-gray-600 mb-1">Montant</p>
                            <p class="text-xl font-bold text-gray-900"><?= number_format($payment['amount'], 0, ',', ' ') ?> €</p>
                        </div>
                        
                        <?php if ($status === 'completed'): ?>
                            <div class="flex items-center gap-3">
                                <a 
                                    href="/student/payments/<?= $payment['id'] ?>/invoice" 
                                    class="flex flex-col items-center text-purple-600 hover:text-purple-700"
                                    title="Facture"
                                >
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <span class="text-xs mt-1">Facture</span>
                                </a>
                                <?php if (empty($payment['refund_status'])): ?>
                                    <a 
                                        href="/student/payments/<?= $payment['id'] ?>/refund" 
                                        class="flex flex-col items-center text-orange-600 hover:text-orange-700"
                                        title="Remboursement"
                                    >
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                                        </svg>
                                        <span class="text-xs mt-1">Rembourser</span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
include VIEWS_PATH . '/layouts/dashboard.php';
?>