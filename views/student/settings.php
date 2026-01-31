<?php
/**
 * Paramètres - Étudiant
 * Edusphere - Plateforme E-Learning
 */
$title = 'Paramètres';
$pageTitle = 'Paramètres';
$currentPage = 'settings';
ob_start();
?>

<div class="mb-6 md:mb-8">
    <h1 class="text-xl md:text-2xl font-bold text-gray-900">Paramètres</h1>
    <p class="text-sm md:text-base text-gray-600">Gérez votre profil et vos préférences</p>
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

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 md:gap-8">
    <!-- Profile Section -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 md:p-6">
            <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-4 md:mb-6">Informations personnelles</h2>
            <form action="/student/settings/update-profile" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                
                <div class="flex flex-col sm:flex-row items-center sm:space-x-6 mb-6">
                    <div class="relative mb-4 sm:mb-0">
                        <img src="<?= htmlspecialchars($profile['avatar_url'] ?? '/assets/default-avatar.png') ?>" alt="Avatar" class="w-20 h-20 md:w-24 md:h-24 rounded-full object-cover border-4 border-gray-100" id="avatar-preview">
                        <label class="absolute bottom-0 right-0 w-7 h-7 md:w-8 md:h-8 bg-blue-600 rounded-full flex items-center justify-center cursor-pointer hover:bg-blue-700 transition">
                            <svg class="w-3 h-3 md:w-4 md:h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <input type="file" name="avatar" class="hidden" accept="image/*" id="avatar-input">
                        </label>
                    </div>
                    <div class="text-center sm:text-left">
                        <h3 class="font-medium text-gray-900"><?= htmlspecialchars($profile['full_name'] ?? '') ?></h3>
                        <p class="text-sm text-gray-500"><?= htmlspecialchars($user['email'] ?? '') ?></p>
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
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bio</label>
                    <textarea name="bio" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm"><?= htmlspecialchars($profile['bio'] ?? '') ?></textarea>
                </div>

                <div class="mt-6 flex justify-end">
                    <button type="submit" class="px-4 md:px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium text-sm">
                        Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>

        <!-- Password Section -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 md:p-6">
            <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-4 md:mb-6">Changer le mot de passe</h2>
            <form action="/student/settings/update-password" method="POST">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Mot de passe actuel</label>
                        <input type="password" name="current_password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nouveau mot de passe</label>
                        <input type="password" name="new_password" required minlength="8" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Confirmer le mot de passe</label>
                        <input type="password" name="confirm_password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <button type="submit" class="px-4 md:px-6 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-900 transition font-medium text-sm">
                        Mettre à jour le mot de passe
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 md:p-6">
            <h3 class="font-semibold text-gray-900 mb-4">Statistiques du compte</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-gray-500 text-sm">Membre depuis</span>
                    <span class="font-medium text-gray-900 text-sm"><?= date('M Y', strtotime($user['created_at'] ?? 'now')) ?></span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-500 text-sm">Cours suivis</span>
                    <span class="font-medium text-gray-900 text-sm"><?= $stats['total_courses'] ?? 0 ?></span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-500 text-sm">Cours terminés</span>
                    <span class="font-medium text-gray-900 text-sm"><?= $stats['completed_courses'] ?? 0 ?></span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-500 text-sm">Badges gagnés</span>
                    <span class="font-medium text-gray-900 text-sm"><?= $stats['badges_count'] ?? 0 ?></span>
                </div>
            </div>
        </div>

        <div class="bg-red-50 rounded-xl border border-red-200 p-4 md:p-6">
            <h3 class="font-semibold text-red-800 mb-2 text-sm">Zone de danger</h3>
            <p class="text-xs md:text-sm text-red-600 mb-4">Supprimer votre compte est irréversible.</p>
            <button onclick="confirmDeleteAccount()" class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium text-sm">
                Supprimer mon compte
            </button>
        </div>
    </div>
</div>

<script>
function confirmDeleteAccount() {
    if (confirm('Êtes-vous sûr de vouloir supprimer votre compte ? Cette action est irréversible.')) {
        if (confirm('Toutes vos données seront perdues. Confirmez-vous la suppression ?')) {
            window.location.href = '/student/settings/delete-account';
        }
    }
}

// Avatar preview
document.getElementById('avatar-input')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('avatar-preview').src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
});
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/dashboard.php';
?>
