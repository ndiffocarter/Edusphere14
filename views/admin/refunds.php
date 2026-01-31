<?php
/**
 * Remboursements - Admin
 * Edusphere - Plateforme E-Learning
 */
$title = 'Gestion des remboursements - Admin';
$pageTitle = 'Demandes de remboursement';
$currentPage = 'refunds';
ob_start();
?>

<div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 md:mb-8 gap-4">
    <div>
        <h1 class="text-xl md:text-2xl font-bold text-gray-900">Demandes de remboursement</h1>
        <p class="text-sm md:text-base text-gray-600">Gérez les demandes de remboursement des étudiants</p>
    </div>
</div>

<?php if (!empty($_GET['success'])): ?>
<div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm">
    <?= htmlspecialchars($_GET['success']) ?>
</div>
<?php endif; ?>

<!-- Stats -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 mb-6 md:mb-8">
    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 md:p-6">
        <p class="text-xs md:text-sm text-yellow-600 font-medium">En attente</p>
        <p class="text-2xl md:text-3xl font-bold text-yellow-700"><?= $stats['pending'] ?? 0 ?></p>
    </div>
    <div class="bg-green-50 border border-green-200 rounded-xl p-4 md:p-6">
        <p class="text-xs md:text-sm text-green-600 font-medium">Approuvés</p>
        <p class="text-2xl md:text-3xl font-bold text-green-700"><?= $stats['approved'] ?? 0 ?></p>
    </div>
    <div class="bg-red-50 border border-red-200 rounded-xl p-4 md:p-6">
        <p class="text-xs md:text-sm text-red-600 font-medium">Rejetés</p>
        <p class="text-2xl md:text-3xl font-bold text-red-700"><?= $stats['rejected'] ?? 0 ?></p>
    </div>
</div>

<!-- Filters -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-3 md:p-4 mb-6">
    <form method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 md:gap-4">
        <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
            <option value="">Tous les statuts</option>
            <option value="pending" <?= ($_GET['status'] ?? '') === 'pending' ? 'selected' : '' ?>>En attente</option>
            <option value="approved" <?= ($_GET['status'] ?? '') === 'approved' ? 'selected' : '' ?>>Approuvés</option>
            <option value="rejected" <?= ($_GET['status'] ?? '') === 'rejected' ? 'selected' : '' ?>>Rejetés</option>
        </select>
        <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-900 transition text-sm">
            Filtrer
        </button>
    </form>
</div>

<!-- Refunds Table - Desktop -->
<div class="hidden md:block bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Date</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Étudiant</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Cours</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Montant</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Raison</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Statut</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (!empty($refunds)): ?>
                    <?php foreach ($refunds as $refund): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-gray-900 text-sm"><?= date('d/m/Y', strtotime($refund['created_at'])) ?></td>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-2">
                               
                                <span class="text-gray-900 text-sm"><?= htmlspecialchars($refund['student_name'] ?? '') ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-900 text-sm"><?= htmlspecialchars($refund['course_title'] ?? '') ?></td>
                        <td class="px-6 py-4 font-medium text-gray-900 text-sm"><?= number_format($refund['amount'] ?? 0, 2, ',', ' ') ?> €</td>
                        <td class="px-6 py-4 text-gray-500 text-sm max-w-xs truncate" title="<?= htmlspecialchars($refund['reason'] ?? '') ?>">
                            <?= htmlspecialchars($refund['reason'] ?? '') ?>
                        </td>
                        <td class="px-6 py-4">
                            <?php
                            $statusClasses = [
                                'pending' => 'bg-yellow-100 text-yellow-700',
                                'approved' => 'bg-green-100 text-green-700',
                                'rejected' => 'bg-red-100 text-red-700'
                            ];
                            $statusLabels = [
                                'pending' => 'En attente',
                                'approved' => 'Approuvé',
                                'rejected' => 'Rejeté'
                            ];
                            ?>
                            <span class="px-2 py-1 text-xs font-medium rounded-full <?= $statusClasses[$refund['status']] ?? 'bg-gray-100 text-gray-700' ?>">
                                <?= $statusLabels[$refund['status']] ?? $refund['status'] ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <?php if ($refund['status'] === 'pending'): ?>
                            <div class="flex items-center space-x-2">
                                <button onclick="openProcessModal('<?= $refund['id'] ?>', 'approve')" class="px-3 py-1 bg-green-600 text-white rounded text-xs hover:bg-green-700">
                                    Approuver
                                </button>
                                <button onclick="openProcessModal('<?= $refund['id'] ?>', 'reject')" class="px-3 py-1 bg-red-600 text-white rounded text-xs hover:bg-red-700">
                                    Rejeter
                                </button>
                            </div>
                            <?php else: ?>
                            <span class="text-gray-400 text-xs">Traité</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">Aucune demande de remboursement</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Refunds Cards - Mobile -->
<div class="md:hidden space-y-4">
    <?php if (!empty($refunds)): ?>
        <?php foreach ($refunds as $refund): ?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center space-x-2">
                
                    <span class="font-medium text-gray-900 text-sm"><?= htmlspecialchars($refund['student_name'] ?? '') ?></span>
                </div>
                <span class="text-xs text-gray-500"><?= date('d/m/Y', strtotime($refund['created_at'])) ?></span>
            </div>
            <p class="text-sm text-gray-600 mb-1"><?= htmlspecialchars($refund['course_title'] ?? '') ?></p>
            <p class="text-xs text-gray-500 mb-3 line-clamp-2"><?= htmlspecialchars($refund['reason'] ?? '') ?></p>
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-lg font-bold text-gray-900"><?= number_format($refund['amount'] ?? 0, 2, ',', ' ') ?> €</span>
                </div>
                <?php
                $statusClasses = [
                    'pending' => 'bg-yellow-100 text-yellow-700',
                    'approved' => 'bg-green-100 text-green-700',
                    'rejected' => 'bg-red-100 text-red-700'
                ];
                $statusLabels = [
                    'pending' => 'En attente',
                    'approved' => 'Approuvé',
                    'rejected' => 'Rejeté'
                ];
                ?>
                <span class="px-2 py-1 text-xs font-medium rounded-full <?= $statusClasses[$refund['status']] ?? 'bg-gray-100 text-gray-700' ?>">
                    <?= $statusLabels[$refund['status']] ?? $refund['status'] ?>
                </span>
            </div>
            <?php if ($refund['status'] === 'pending'): ?>
            <div class="flex space-x-2 mt-3">
                <button onclick="openProcessModal('<?= $refund['id'] ?>', 'approve')" class="flex-1 px-3 py-2 bg-green-600 text-white rounded text-xs">Approuver</button>
                <button onclick="openProcessModal('<?= $refund['id'] ?>', 'reject')" class="flex-1 px-3 py-2 bg-red-600 text-white rounded text-xs">Rejeter</button>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 text-center">
            <p class="text-gray-500">Aucune demande de remboursement</p>
        </div>
    <?php endif; ?>
</div>

<!-- Process Modal -->
<div id="processModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center">
    <div class="bg-white rounded-xl p-6 w-full max-w-md mx-4">
        <h3 id="modalTitle" class="text-lg font-semibold text-gray-900 mb-4">Traiter la demande</h3>
        <form action="/admin/refunds/process" method="POST">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="refund_id" id="processRefundId" value="">
            <input type="hidden" name="action" id="processAction" value="">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Réponse</label>
                <textarea name="admin_response" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" placeholder="Ajoutez un commentaire..."></textarea>
            </div>
            <div class="flex space-x-3">
                <button type="button" onclick="closeProcessModal()" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 text-sm">
                    Annuler
                </button>
                <button type="submit" id="processSubmitBtn" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm">
                    Confirmer
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openProcessModal(refundId, action) {
    document.getElementById('processRefundId').value = refundId;
    document.getElementById('processAction').value = action;
    
    if (action === 'approve') {
        document.getElementById('modalTitle').textContent = 'Approuver le remboursement';
        document.getElementById('processSubmitBtn').className = 'flex-1 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm';
    } else {
        document.getElementById('modalTitle').textContent = 'Rejeter la demande';
        document.getElementById('processSubmitBtn').className = 'flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm';
    }
    
    document.getElementById('processModal').classList.remove('hidden');
    document.getElementById('processModal').classList.add('flex');
}

function closeProcessModal() {
    document.getElementById('processModal').classList.add('hidden');
    document.getElementById('processModal').classList.remove('flex');
}
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/dashboard.php';
?>
