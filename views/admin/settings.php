<?php
/**
 * Paramètres - Admin
 * Edusphere - Plateforme E-Learning
 */
$title = 'Paramètres - Admin';
$pageTitle = 'Paramètres de la plateforme';
$currentPage = 'settings';
ob_start();
?>

<div class="mb-6 md:mb-8">
    <h1 class="text-xl md:text-2xl font-bold text-gray-900">Paramètres de la plateforme</h1>
    <p class="text-sm md:text-base text-gray-600">Configurez les paramètres généraux d'Edusphere</p>
</div>

<?php if (!empty($_GET['success'])): ?>
<div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm">
    <?= htmlspecialchars($_GET['success']) ?>
</div>
<?php endif; ?>

<?php if (!empty($_GET['error'])): ?>
<div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm">
    <?= htmlspecialchars($_GET['error']) ?>
</div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 md:gap-8">
    <!-- Platform Settings -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 md:p-6">
        <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-4 md:mb-6 flex items-center">
            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
            Paramètres généraux
        </h2>
        <form action="/admin/settings/update-platform" method="POST">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Taux de commission (%)</label>
                    <input type="number" name="commission_rate" value="<?= $settings['commission_rate'] ?? 15 ?>" min="0" max="50" step="1" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                    <p class="text-xs text-gray-500 mt-1">Pourcentage prélevé sur chaque vente</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email PayPal admin</label>
                    <input type="email" name="admin_paypal_email" value="<?= htmlspecialchars($settings['admin_paypal_email'] ?? '') ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" placeholder="admin@edusphere.com">
                    <p class="text-xs text-gray-500 mt-1">Email pour recevoir les commissions</p>
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" class="px-4 md:px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium text-sm">
                    Enregistrer
                </button>
            </div>
        </form>
    </div>

    <!-- Payment Methods -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 md:p-6">
        <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-4 md:mb-6 flex items-center">
            <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
            </svg>
            Méthodes de paiement
        </h2>
        <form action="/admin/settings/update-payments" method="POST">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            
            <div class="space-y-3">
                <label class="flex items-center justify-between p-3 md:p-4 bg-gray-50 rounded-lg cursor-pointer hover:bg-gray-100 transition">
                    <div class="flex items-center space-x-3">
                        <span class="text-xl md:text-2xl">💳</span>
                        <div>
                            <p class="font-medium text-gray-900 text-sm">PayPal</p>
                            <p class="text-xs text-gray-500">Paiement par carte et PayPal</p>
                        </div>
                    </div>
                    <input type="checkbox" name="paypal_enabled" class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500" <?= ($settings['paypal_enabled'] ?? true) ? 'checked' : '' ?>>
                </label>
                
                <label class="flex items-center justify-between p-3 md:p-4 bg-gray-50 rounded-lg cursor-pointer hover:bg-gray-100 transition">
                    <div class="flex items-center space-x-3">
                        <span class="text-xl md:text-2xl">🟠</span>
                        <div>
                            <p class="font-medium text-gray-900 text-sm">Orange Money</p>
                            <p class="text-xs text-gray-500">Mobile Money Orange</p>
                        </div>
                    </div>
                    <input type="checkbox" name="orange_money_enabled" class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500" <?= ($settings['orange_money_enabled'] ?? true) ? 'checked' : '' ?>>
                </label>
                
                <label class="flex items-center justify-between p-3 md:p-4 bg-gray-50 rounded-lg cursor-pointer hover:bg-gray-100 transition">
                    <div class="flex items-center space-x-3">
                        <span class="text-xl md:text-2xl">🟡</span>
                        <div>
                            <p class="font-medium text-gray-900 text-sm">MTN Money</p>
                            <p class="text-xs text-gray-500">Mobile Money MTN</p>
                        </div>
                    </div>
                    <input type="checkbox" name="mtn_money_enabled" class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500" <?= ($settings['mtn_money_enabled'] ?? true) ? 'checked' : '' ?>>
                </label>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" class="px-4 md:px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium text-sm">
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>

    <!-- Admin Profile -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 md:p-6 lg:col-span-2">
        <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-4 md:mb-6 flex items-center">
            <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            Mon profil admin
        </h2>
        <form action="/admin/settings/update-profile" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            
            <!-- Avatar upload -->
            <div class="flex items-center space-x-6 mb-6">
                <div class="relative">
                    <img src="<?= htmlspecialchars($profile['avatar_url'] ?? '/assets/default-avatar.png') ?>" alt="Avatar" class="w-20 h-20 md:w-24 md:h-24 rounded-full object-cover border-4 border-gray-100" id="avatarPreview">
                    <label class="absolute bottom-0 right-0 w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center cursor-pointer hover:bg-blue-700 transition">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <input type="file" name="avatar" class="hidden" accept="image/*" id="avatarInput">
                    </label>
                </div>
                <div>
                    <h3 class="font-medium text-gray-900"><?= htmlspecialchars($profile['full_name'] ?? 'Admin') ?></h3>
                    <p class="text-sm text-gray-500">Administrateur</p>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nom complet</label>
                    <input type="text" name="full_name" value="<?= htmlspecialchars($profile['full_name'] ?? '') ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Téléphone</label>
                    <input type="tel" name="phone" value="<?= htmlspecialchars($profile['phone'] ?? '') ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                </div>
            </div>
            
            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                <input type="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 text-sm" disabled>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" class="px-4 md:px-6 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-900 transition font-medium text-sm">
                    Mettre à jour le profil
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Avatar preview
document.getElementById('avatarInput')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('avatarPreview').src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
});
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/dashboard.php';
?>
