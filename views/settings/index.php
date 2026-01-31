<?php $this->layout('layouts.dashboard', ['title' => 'Paramètres']); ?>

<div class="container mx-auto px-4 py-8 max-w-4xl">
    <h1 class="text-2xl font-bold mb-8">Paramètres du compte</h1>

    <?php if (flash('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
            <?= flash('success') ?>
        </div>
    <?php endif; ?>

    <?php if (flash('error')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
            <?= flash('error') ?>
        </div>
    <?php endif; ?>

    <div class="space-y-8">
        <!-- Profil -->
        <section class="bg-white rounded-xl shadow-sm border p-6">
            <h2 class="text-lg font-semibold mb-6 flex items-center">
                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                Informations du profil
            </h2>

            <form action="/profile/update" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                
                <!-- Avatar -->
                <div class="flex items-center mb-6">
                    <div class="relative">
                        <img src="<?= $profile['avatar_url'] ?? '/assets/images/default-avatar.png' ?>" 
                             alt="Avatar"
                             id="avatar-preview"
                             class="w-20 h-20 rounded-full object-cover border-4 border-gray-100">
                        <label for="avatar-input" 
                               class="absolute bottom-0 right-0 bg-blue-600 text-white p-1.5 rounded-full cursor-pointer hover:bg-blue-700 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </label>
                        <input type="file" name="avatar" id="avatar-input" accept="image/*" class="hidden">
                    </div>
                    <div class="ml-4">
                        <p class="font-medium"><?= htmlspecialchars($profile['full_name'] ?? 'Non défini') ?></p>
                        <p class="text-sm text-gray-500"><?= htmlspecialchars($user['email']) ?></p>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="full_name" class="block text-sm font-medium text-gray-700 mb-2">Nom complet</label>
                        <input type="text" 
                               name="full_name" 
                               id="full_name"
                               value="<?= htmlspecialchars($profile['full_name'] ?? '') ?>"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Téléphone</label>
                        <input type="tel" 
                               name="phone" 
                               id="phone"
                               value="<?= htmlspecialchars($profile['phone'] ?? '') ?>"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <div class="mt-6">
                    <label for="bio" class="block text-sm font-medium text-gray-700 mb-2">Biographie</label>
                    <textarea name="bio" 
                              id="bio"
                              rows="4"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"><?= htmlspecialchars($profile['bio'] ?? '') ?></textarea>
                </div>

                <?php if ($_SESSION['user']['role'] === 'professor'): ?>
                    <div class="grid md:grid-cols-2 gap-6 mt-6">
                        <div>
                            <label for="paypal_email" class="block text-sm font-medium text-gray-700 mb-2">Email PayPal</label>
                            <input type="email" 
                                   name="paypal_email" 
                                   id="paypal_email"
                                   value="<?= htmlspecialchars($profile['paypal_email'] ?? '') ?>"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <p class="text-sm text-gray-500 mt-1">Pour recevoir vos paiements</p>
                        </div>

                        <div>
                            <label for="bank_account" class="block text-sm font-medium text-gray-700 mb-2">IBAN / Compte bancaire</label>
                            <input type="text" 
                                   name="bank_account" 
                                   id="bank_account"
                                   value="<?= htmlspecialchars($profile['bank_account'] ?? '') ?>"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                <?php endif; ?>

                <div class="mt-6">
                    <button type="submit" 
                            class="px-6 py-2 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-all">
                        Enregistrer les modifications
                    </button>
                </div>
            </form>
        </section>

        <!-- Sécurité -->
        <section class="bg-white rounded-xl shadow-sm border p-6">
            <h2 class="text-lg font-semibold mb-6 flex items-center">
                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
                Sécurité
            </h2>

            <form action="/settings/password" method="POST">
                <?= csrf_field() ?>
                
                <div class="space-y-4 max-w-md">
                    <div>
                        <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">Mot de passe actuel</label>
                        <input type="password" 
                               name="current_password" 
                               id="current_password"
                               required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label for="new_password" class="block text-sm font-medium text-gray-700 mb-2">Nouveau mot de passe</label>
                        <input type="password" 
                               name="new_password" 
                               id="new_password"
                               required
                               minlength="8"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <p class="text-sm text-gray-500 mt-1">Minimum 8 caractères</p>
                    </div>

                    <div>
                        <label for="confirm_password" class="block text-sm font-medium text-gray-700 mb-2">Confirmer le mot de passe</label>
                        <input type="password" 
                               name="confirm_password" 
                               id="confirm_password"
                               required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <div class="mt-6">
                    <button type="submit" 
                            class="px-6 py-2 bg-gray-800 text-white rounded-lg font-medium hover:bg-gray-900 transition-all">
                        Changer le mot de passe
                    </button>
                </div>
            </form>
        </section>

        <!-- Notifications -->
        <section class="bg-white rounded-xl shadow-sm border p-6">
            <h2 class="text-lg font-semibold mb-6 flex items-center">
                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                Préférences de notifications
            </h2>

            <div class="space-y-4">
                <label class="flex items-center justify-between py-3 border-b">
                    <div>
                        <p class="font-medium">Nouveaux messages</p>
                        <p class="text-sm text-gray-500">Recevoir une notification pour chaque nouveau message</p>
                    </div>
                    <input type="checkbox" checked class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500">
                </label>

                <label class="flex items-center justify-between py-3 border-b">
                    <div>
                        <p class="font-medium">Sessions live</p>
                        <p class="text-sm text-gray-500">Rappels avant le début des sessions</p>
                    </div>
                    <input type="checkbox" checked class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500">
                </label>

                <label class="flex items-center justify-between py-3">
                    <div>
                        <p class="font-medium">Newsletter</p>
                        <p class="text-sm text-gray-500">Recevoir des emails sur les nouveaux cours</p>
                    </div>
                    <input type="checkbox" class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500">
                </label>
            </div>
        </section>
    </div>
</div>

<script>
document.getElementById('avatar-input').addEventListener('change', function(e) {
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
