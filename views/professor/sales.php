<?php
/**
 * Ventes - Professeur
 * Edusphere - Plateforme E-Learning
 */
$title = 'Mes ventes - Professeur - Edusphere';
$pageTitle = 'Mes ventes';
$currentPage = 'sales';
ob_start();
?>

<div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 md:mb-8 gap-4">
    <div>
        <h1 class="text-xl md:text-2xl font-bold text-gray-900">Mes ventes</h1>
        <p class="text-sm md:text-base text-gray-600">Suivez vos revenus et transactions</p>
    </div>
    <a href="/professor/payouts" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        Demander un retrait
    </a>
</div>

<!-- Stats -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-6 mb-6 md:mb-8">
    <div class="bg-white rounded-xl p-4 md:p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs md:text-sm text-gray-500">Revenu total</p>
                <p class="text-lg md:text-2xl font-bold text-gray-900"><?= number_format($stats['total_revenue'] ?? 0, 2, ',', ' ') ?> €</p>
            </div>
            <div class="w-10 h-10 md:w-12 md:h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 md:w-6 md:h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl p-4 md:p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs md:text-sm text-gray-500">Ce mois</p>
                <p class="text-lg md:text-2xl font-bold text-blue-600"><?= number_format($stats['monthly_revenue'] ?? 0, 2, ',', ' ') ?> €</p>
            </div>
            <div class="w-10 h-10 md:w-12 md:h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 md:w-6 md:h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl p-4 md:p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs md:text-sm text-gray-500">Total ventes</p>
                <p class="text-lg md:text-2xl font-bold text-purple-600"><?= $stats['total_sales'] ?? 0 ?></p>
            </div>
            <div class="w-10 h-10 md:w-12 md:h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 md:w-6 md:h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl p-4 md:p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs md:text-sm text-gray-500">Solde disponible</p>
                <p class="text-lg md:text-2xl font-bold text-orange-600"><?= number_format($availableBalance ?? 0, 2, ',', ' ') ?> €</p>
            </div>
            <div class="w-10 h-10 md:w-12 md:h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 md:w-6 md:h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-3 md:p-4 mb-6">
    <form method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 md:gap-4">
        <input type="date" name="from" value="<?= $_GET['from'] ?? '' ?>" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
        <input type="date" name="to" value="<?= $_GET['to'] ?? '' ?>" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
        <select name="course" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
            <option value="">Tous les cours</option>
            <?php foreach ($courses ?? [] as $course): ?>
            <option value="<?= $course['id'] ?>" <?= ($_GET['course'] ?? '') == $course['id'] ? 'selected' : '' ?>><?= htmlspecialchars($course['title']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-900 transition text-sm">
            Filtrer
        </button>
    </form>
</div>

<!-- Sales Table - Desktop -->
<div class="hidden md:block bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Date</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Étudiant</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Cours</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Montant</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Commission</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Net</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Statut</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (!empty($sales)): ?>
                    <?php foreach ($sales as $sale): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-gray-900 text-sm"><?= date('d/m/Y', strtotime($sale['created_at'])) ?></td>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-2">
                                
                                <span class="text-gray-900 text-sm"><?= htmlspecialchars($sale['student_name'] ?? 'N/A') ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-900 text-sm"><?= htmlspecialchars($sale['course_title'] ?? 'N/A') ?></td>
                        <td class="px-6 py-4 font-medium text-gray-900 text-sm"><?= number_format($sale['amount'] ?? 0, 2, ',', ' ') ?> €</td>
                        <td class="px-6 py-4 text-red-600 text-sm">-<?= number_format($sale['commission_amount'] ?? 0, 2, ',', ' ') ?> €</td>
                        <td class="px-6 py-4 font-bold text-green-600 text-sm"><?= number_format($sale['professor_amount'] ?? 0, 2, ',', ' ') ?> €</td>
                        <td class="px-6 py-4">
                            <?php
                            $statusClasses = [
                                'completed' => 'bg-green-100 text-green-700',
                                'pending' => 'bg-yellow-100 text-yellow-700',
                                'refunded' => 'bg-red-100 text-red-700'
                            ];
                            $statusLabels = [
                                'completed' => 'Complété',
                                'pending' => 'En attente',
                                'refunded' => 'Remboursé'
                            ];
                            ?>
                            <span class="px-2 py-1 text-xs font-medium rounded-full <?= $statusClasses[$sale['status'] ?? 'pending'] ?? 'bg-gray-100 text-gray-700' ?>">
                                <?= $statusLabels[$sale['status'] ?? 'pending'] ?? $sale['status'] ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                            <svg class="w-12 h-12 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                            <p>Aucune vente pour le moment</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Sales Cards - Mobile -->
<div class="md:hidden space-y-4">
    <?php if (!empty($sales)): ?>
        <?php foreach ($sales as $sale): ?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center space-x-2">
                    <img src="<?= htmlspecialchars($sale['student_avatar'] ?? '/assets/default-avatar.png') ?>" alt="" class="w-8 h-8 rounded-full object-cover">
                    <span class="font-medium text-gray-900 text-sm"><?= htmlspecialchars($sale['student_name'] ?? 'N/A') ?></span>
                </div>
                <span class="text-xs text-gray-500"><?= date('d/m/Y', strtotime($sale['created_at'])) ?></span>
            </div>
            <p class="text-sm text-gray-600 mb-2"><?= htmlspecialchars($sale['course_title'] ?? 'N/A') ?></p>
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-lg font-bold text-green-600"><?= number_format($sale['professor_amount'] ?? 0, 2, ',', ' ') ?> €</span>
                    <span class="text-xs text-gray-500 ml-1">(net)</span>
                </div>
                <?php
                $statusClasses = [
                    'completed' => 'bg-green-100 text-green-700',
                    'pending' => 'bg-yellow-100 text-yellow-700',
                    'refunded' => 'bg-red-100 text-red-700'
                ];
                $statusLabels = [
                    'completed' => 'Complété',
                    'pending' => 'En attente',
                    'refunded' => 'Remboursé'
                ];
                ?>
                <span class="px-2 py-1 text-xs font-medium rounded-full <?= $statusClasses[$sale['status'] ?? 'pending'] ?? 'bg-gray-100 text-gray-700' ?>">
                    <?= $statusLabels[$sale['status'] ?? 'pending'] ?? $sale['status'] ?>
                </span>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 text-center">
            <svg class="w-12 h-12 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
            </svg>
            <p class="text-gray-500">Aucune vente pour le moment</p>
        </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/dashboard.php';
?>