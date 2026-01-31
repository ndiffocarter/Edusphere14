<?php
/**
 * Retraits - Admin
 * Edusphere - Plateforme E-Learning
 */
$title = 'Gestion des retraits - Admin';
$pageTitle = 'Gestion des retraits';
$currentPage = 'payouts';
ob_start();
?>

<div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 md:mb-8 gap-4">
    <div>
        <h1 class="text-xl md:text-2xl font-bold text-gray-900">Gestion des retraits</h1>
        <p class="text-sm md:text-base text-gray-600">Approuvez et traitez les demandes de retrait des professeurs</p>
    </div>
</div>

<?php if (!empty($_GET['success'])): ?>
<div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm">
    <?= htmlspecialchars($_GET['success']) ?>
</div>
<?php endif; ?>

<!-- Stats -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 mb-6 md:mb-8">
    <div class="bg-orange-50 border border-orange-200 rounded-xl p-4 md:p-6">
        <p class="text-xs md:text-sm text-orange-600 font-medium">En attente</p>
        <p class="text-2xl md:text-3xl font-bold text-orange-700"><?= $pendingStats['pending_count'] ?? 0 ?></p>
        <p class="text-xs md:text-sm text-orange-600 mt-1"><?= number_format(($pendingStats['pending_amount'] ?? 0), 2, ',', ' ') ?> €</p>
    </div>
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 md:p-6">
        <p class="text-xs md:text-sm text-blue-600 font-medium">Approuvés</p>
        <p class="text-2xl md:text-3xl font-bold text-blue-700"><?= $pendingStats['approved_count'] ?? 0 ?></p>
        <p class="text-xs md:text-sm text-blue-600 mt-1">À payer</p>
    </div>
    <div class="bg-green-50 border border-green-200 rounded-xl p-4 md:p-6">
        <p class="text-xs md:text-sm text-green-600 font-medium">Payés ce mois</p>
        <p class="text-2xl md:text-3xl font-bold text-green-700"><?= number_format(($pendingStats['monthly_paid'] ?? 0), 2, ',', ' ') ?> €</p>
    </div>
</div>

<!-- Filters -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-3 md:p-4 mb-6">
    <form method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 md:gap-4">
        <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
            <option value="">Tous les statuts</option>
            <option value="pending" <?= ($_GET['status'] ?? '') === 'pending' ? 'selected' : '' ?>>En attente</option>
            <option value="approved" <?= ($_GET['status'] ?? '') === 'approved' ? 'selected' : '' ?>>Approuvés</option>
            <option value="paid" <?= ($_GET['status'] ?? '') === 'paid' ? 'selected' : '' ?>>Payés</option>
            <option value="rejected" <?= ($_GET['status'] ?? '') === 'rejected' ? 'selected' : '' ?>>Rejetés</option>
        </select>
        <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-900 transition text-sm">
            Filtrer
        </button>
    </form>
</div>

<!-- Payouts Table - Desktop -->
<div class="hidden md:block bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Date</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Professeur</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Montant</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Méthode</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Statut</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (!empty($payouts)): ?>
                    <?php foreach ($payouts as $payout): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-gray-900 text-sm"><?= date('d/m/Y H:i', strtotime($payout['created_at'])) ?></td>
                        <td class="px-6 py-4">
                            <div>
                                <p class="font-medium text-gray-900 text-sm"><?= htmlspecialchars($payout['professor_name'] ?? 'N/A') ?></p>
                                <p class="text-xs text-gray-500"><?= htmlspecialchars($payout['email'] ?? '') ?></p>
                            </div>
                        </td>
                        <td class="px-6 py-4 font-bold text-gray-900 text-sm"><?= number_format($payout['amount'] ?? 0, 2, ',', ' ') ?> €</td>
                        <td class="px-6 py-4 text-gray-500 text-sm">
                            <?php
                            $methods = [
                                'paypal' => '💳 PayPal',
                                'bank' => '🏦 Virement',
                                'orange_money' => '🟠 Orange Money',
                                'mtn_money' => '🟡 MTN Money'
                            ];
                            echo $methods[$payout['payout_method']] ?? $payout['payout_method'];
                            ?>
                        </td>
                        <td class="px-6 py-4">
                            <?php
                            $statusClasses = [
                                'pending' => 'bg-yellow-100 text-yellow-700',
                                'approved' => 'bg-blue-100 text-blue-700',
                                'paid' => 'bg-green-100 text-green-700',
                                'rejected' => 'bg-red-100 text-red-700'
                            ];
                            $statusLabels = [
                                'pending' => 'En attente',
                                'approved' => 'Approuvé',
                                'paid' => 'Payé',
                                'rejected' => 'Rejeté'
                            ];
                            ?>
                            <span class="px-2 py-1 text-xs font-medium rounded-full <?= $statusClasses[$payout['status']] ?? 'bg-gray-100 text-gray-700' ?>">
                                <?= $statusLabels[$payout['status']] ?? $payout['status'] ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <?php if ($payout['status'] === 'pending'): ?>
                            <div class="flex items-center space-x-2">
                                <form action="/admin/payouts/process" method="POST" class="inline">
                                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                                    <input type="hidden" name="payout_id" value="<?= $payout['id'] ?>">
                                    <input type="hidden" name="action" value="approve">
                                    <button type="submit" class="px-3 py-1 bg-blue-600 text-white rounded text-xs hover:bg-blue-700">
                                        Approuver
                                    </button>
                                </form>
                                <button onclick="openRejectModal('<?= $payout['id'] ?>')" class="px-3 py-1 bg-red-600 text-white rounded text-xs hover:bg-red-700">
                                    Rejeter
                                </button>
                            </div>
                            <?php elseif ($payout['status'] === 'approved'): ?>
                            <form action="/admin/payouts/process" method="POST" class="inline">
                                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                                <input type="hidden" name="payout_id" value="<?= $payout['id'] ?>">
                                <input type="hidden" name="action" value="pay">
                                <button type="submit" class="px-3 py-1 bg-green-600 text-white rounded text-xs hover:bg-green-700">
                                    Marquer payé
                                </button>
                            </form>
                            <?php else: ?>
                            <span class="text-gray-400 text-xs">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">Aucune demande de retrait</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Payouts Cards - Mobile -->
<div class="md:hidden space-y-4">
    <?php if (!empty($payouts)): ?>
        <?php foreach ($payouts as $payout): ?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <p class="font-medium text-gray-900 text-sm"><?= htmlspecialchars($payout['professor_name'] ?? 'N/A') ?></p>
                    <p class="text-xs text-gray-500"><?= htmlspecialchars($payout['email'] ?? '') ?></p>
                </div>
                <span class="text-xs text-gray-500"><?= date('d/m/Y', strtotime($payout['created_at'])) ?></span>
            </div>
            <div class="flex items-center justify-between mb-3">
                <span class="text-lg font-bold text-gray-900"><?= number_format($payout['amount'] ?? 0, 2, ',', ' ') ?> €</span>
                <?php
                $methods = [
                    'paypal' => '💳 PayPal',
                    'bank' => '🏦 Virement',
                    'orange_money' => '🟠 Orange',
                    'mtn_money' => '🟡 MTN'
                ];
                ?>
                <span class="text-sm text-gray-500"><?= $methods[$payout['payout_method']] ?? $payout['payout_method'] ?></span>
            </div>
            <div class="flex items-center justify-between">
                <?php
                $statusClasses = [
                    'pending' => 'bg-yellow-100 text-yellow-700',
                    'approved' => 'bg-blue-100 text-blue-700',
                    'paid' => 'bg-green-100 text-green-700',
                    'rejected' => 'bg-red-100 text-red-700'
                ];
                $statusLabels = [
                    'pending' => 'En attente',
                    'approved' => 'Approuvé',
                    'paid' => 'Payé',
                    'rejected' => 'Rejeté'
                ];
                ?>
                <span class="px-2 py-1 text-xs font-medium rounded-full <?= $statusClasses[$payout['status']] ?? 'bg-gray-100 text-gray-700' ?>">
                    <?= $statusLabels[$payout['status']] ?? $payout['status'] ?>
                </span>
                <?php if ($payout['status'] === 'pending'): ?>
                <div class="flex space-x-2">
                    <form action="/admin/payouts/process" method="POST" class="inline">
                        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                        <input type="hidden" name="payout_id" value="<?= $payout['id'] ?>">
                        <input type="hidden" name="action" value="approve">
                        <button type="submit" class="px-3 py-1 bg-blue-600 text-white rounded text-xs">Approuver</button>
                    </form>
                    <button onclick="openRejectModal('<?= $payout['id'] ?>')" class="px-3 py-1 bg-red-600 text-white rounded text-xs">Rejeter</button>
                </div>
                <?php elseif ($payout['status'] === 'approved'): ?>
                <form action="/admin/payouts/process" method="POST" class="inline">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <input type="hidden" name="payout_id" value="<?= $payout['id'] ?>">
                    <input type="hidden" name="action" value="pay">
                    <button type="submit" class="px-3 py-1 bg-green-600 text-white rounded text-xs">Payer</button>
                </form>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 text-center">
            <p class="text-gray-500">Aucune demande de retrait</p>
        </div>
    <?php endif; ?>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center">
    <div class="bg-white rounded-xl p-6 w-full max-w-md mx-4">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Rejeter la demande</h3>
        <form action="/admin/payouts/process" method="POST">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="payout_id" id="rejectPayoutId" value="">
            <input type="hidden" name="action" value="reject">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Raison du rejet</label>
                <textarea name="notes" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" placeholder="Expliquez la raison du rejet..."></textarea>
            </div>
            <div class="flex space-x-3">
                <button type="button" onclick="closeRejectModal()" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm">
                    Annuler
                </button>
                <button type="submit" class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm">
                    Rejeter
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openRejectModal(payoutId) {
    document.getElementById('rejectPayoutId').value = payoutId;
    document.getElementById('rejectModal').classList.remove('hidden');
    document.getElementById('rejectModal').classList.add('flex');
}

function closeRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
    document.getElementById('rejectModal').classList.remove('flex');
}
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/dashboard.php';
?>
