<?php
/**
 * Retraits - Professeur
 * Edusphere - Plateforme E-Learning
 */
$title = 'Mes retraits - Professeur - Edusphere';
$pageTitle = 'Mes retraits';
$currentPage = 'payouts';
ob_start();
?>

<div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 md:mb-8 gap-4">
    <div>
        <h1 class="text-xl md:text-2xl font-bold text-gray-900">Mes retraits</h1>
        <p class="text-sm md:text-base text-gray-600">Gérez vos demandes de paiement</p>
    </div>
    <?php if (($availableBalance ?? 0) >= 10): ?>
    <button onclick="openPayoutModal()" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        Demander un retrait
    </button>
    <?php endif; ?>
</div>

<?php if (!empty($_GET['success'])): ?>
<div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm">
    <?= htmlspecialchars($_GET['success']) ?>
</div>
<?php endif; ?>

<!-- Balance Card -->
<div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl p-6 md:p-8 mb-6 md:mb-8 text-white">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
        <div>
            <p class="text-blue-100 text-xs md:text-sm mb-1">Solde disponible</p>
            <p class="text-2xl md:text-4xl font-bold"><?= number_format($availableBalance ?? 0, 2, ',', ' ') ?> €</p>
            <?php if (($availableBalance ?? 0) < 10): ?>
            <p class="text-xs md:text-sm text-blue-200 mt-2">Minimum 10 € pour retrait</p>
            <?php endif; ?>
        </div>
        <div>
            <p class="text-blue-100 text-xs md:text-sm mb-1">En attente</p>
            <p class="text-xl md:text-2xl font-bold"><?= number_format($pendingBalance ?? 0, 2, ',', ' ') ?> €</p>
        </div>
        <div>
            <p class="text-blue-100 text-xs md:text-sm mb-1">Total retiré</p>
            <p class="text-xl md:text-2xl font-bold"><?= number_format($totalWithdrawn ?? 0, 2, ',', ' ') ?> €</p>
        </div>
    </div>
</div>

<!-- Payout History -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-4 md:p-6 border-b border-gray-100">
        <h2 class="text-base md:text-lg font-semibold text-gray-900">Historique des retraits</h2>
    </div>
    
    <?php if (!empty($payouts)): ?>
    <!-- Desktop Table -->
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Date</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Montant</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Méthode</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Statut</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Notes</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($payouts as $payout): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-gray-900 text-sm"><?= date('d/m/Y H:i', strtotime($payout['created_at'])) ?></td>
                    <td class="px-6 py-4 font-medium text-gray-900 text-sm"><?= number_format($payout['amount'] ?? 0, 2, ',', ' ') ?> €</td>
                    <td class="px-6 py-4 text-gray-500 text-sm">
                        <?php
                        $methodIcons = [
                            'paypal' => '💳 PayPal',
                            'bank' => '🏦 Virement',
                            'orange_money' => '🟠 Orange Money',
                            'mtn_money' => '🟡 MTN Money'
                        ];
                        echo $methodIcons[$payout['payout_method']] ?? $payout['payout_method'];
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
                    <td class="px-6 py-4 text-gray-500 text-sm"><?= htmlspecialchars($payout['admin_notes'] ?? '-') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Mobile Cards -->
    <div class="md:hidden divide-y divide-gray-100">
        <?php foreach ($payouts as $payout): ?>
        <div class="p-4">
            <div class="flex items-center justify-between mb-2">
                <span class="font-medium text-gray-900"><?= number_format($payout['amount'] ?? 0, 2, ',', ' ') ?> €</span>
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
            </div>
            <div class="flex items-center justify-between text-sm">
                <span class="text-gray-500">
                    <?php
                    $methodIcons = [
                        'paypal' => '💳 PayPal',
                        'bank' => '🏦 Virement',
                        'orange_money' => '🟠 Orange',
                        'mtn_money' => '🟡 MTN'
                    ];
                    echo $methodIcons[$payout['payout_method']] ?? $payout['payout_method'];
                    ?>
                </span>
                <span class="text-gray-400 text-xs"><?= date('d/m/Y', strtotime($payout['created_at'])) ?></span>
            </div>
            <?php if (!empty($payout['admin_notes'])): ?>
            <p class="text-xs text-gray-500 mt-2"><?= htmlspecialchars($payout['admin_notes']) ?></p>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="p-8 md:p-12 text-center text-gray-500">
        <svg class="w-12 h-12 md:w-16 md:h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <p class="text-base md:text-lg font-medium">Aucun retrait effectué</p>
        <p class="text-xs md:text-sm mt-2">Vos demandes de retrait apparaîtront ici</p>
    </div>
    <?php endif; ?>
</div>

<!-- Payout Modal -->
<div id="payoutModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center">
    <div class="bg-white rounded-xl p-6 w-full max-w-md mx-4 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-900">Demander un retrait</h3>
            <button onclick="closePayoutModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        <form action="/professor/payouts/request" method="POST">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Montant (€)</label>
                    <input type="number" name="amount" min="10" step="0.01" max="<?= $availableBalance ?? 0 ?>" value="<?= $availableBalance ?? 0 ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" required>
                    <p class="text-xs text-gray-500 mt-1">Disponible: <?= number_format($availableBalance ?? 0, 2, ',', ' ') ?> €</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Méthode de paiement</label>
                    <div class="space-y-2">
                        <label class="flex items-center p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50">
                            <input type="radio" name="payout_method" value="paypal" class="text-blue-600" checked onchange="togglePayoutDetails(this.value)">
                            <span class="ml-3 flex items-center text-sm">
                                <span class="mr-2">💳</span> PayPal
                            </span>
                        </label>
                        <label class="flex items-center p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50">
                            <input type="radio" name="payout_method" value="orange_money" onchange="togglePayoutDetails(this.value)">
                            <span class="ml-3 flex items-center text-sm">
                                <span class="mr-2">🟠</span> Orange Money
                            </span>
                        </label>
                        <label class="flex items-center p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50">
                            <input type="radio" name="payout_method" value="mtn_momo" onchange="togglePayoutDetails(this.value)">
                            <span class="ml-3 flex items-center text-sm">
                                <span class="mr-2">🟡</span> MTN Mobile Money
                            </span>
                        </label>
                        <label class="flex items-center p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50">
                            <input type="radio" name="payout_method" value="bank_transfer" onchange="togglePayoutDetails(this.value)">
                            <span class="ml-3 flex items-center text-sm">
                                <span class="mr-2">🏦</span> Virement bancaire
                            </span>
                        </label>
                    </div>
                </div>
                
                <div id="paypal-details">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email PayPal</label>
                    <input type="email" name="paypal_email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm" placeholder="votre@email.paypal.com">
                </div>
                
                <div id="mobile-money-details" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Numéro de téléphone</label>
                    <input type="tel" name="phone_number" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm" placeholder="+225 07 XX XX XX XX">
                </div>
                
                <div id="bank-details" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-1">IBAN / Numéro de compte</label>
                    <input type="text" name="bank_account" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm" placeholder="FRXX XXXX XXXX XXXX">
                </div>
            </div>

            <div class="mt-6 flex space-x-3">
                <button type="button" onclick="closePayoutModal()" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition text-sm">
                    Annuler
                </button>
                <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm">
                    Envoyer la demande
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openPayoutModal() {
    document.getElementById('payoutModal').classList.remove('hidden');
    document.getElementById('payoutModal').classList.add('flex');
}

function closePayoutModal() {
    document.getElementById('payoutModal').classList.add('hidden');
    document.getElementById('payoutModal').classList.remove('flex');
}

function togglePayoutDetails(method) {
    document.getElementById('paypal-details').classList.add('hidden');
    document.getElementById('mobile-money-details').classList.add('hidden');
    document.getElementById('bank-details').classList.add('hidden');
    
    switch(method) {
        case 'paypal':
            document.getElementById('paypal-details').classList.remove('hidden');
            break;
        case 'orange_money':
        case 'mtn_momo':
            document.getElementById('mobile-money-details').classList.remove('hidden');
            break;
        case 'bank_transfer':
            document.getElementById('bank-details').classList.remove('hidden');
            break;
    }
}
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/dashboard.php';
?>
