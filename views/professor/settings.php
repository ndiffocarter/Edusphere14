<?php
/**
 * Paramètres du Professeur - Design Premium
 * Edusphere - Plateforme E-Learning
 */
$title = 'Paramètres - Edusphere';
$pageTitle = 'Mon Compte';
$currentPage = 'settings';
ob_start();
?>

<div class="max-w-6xl mx-auto space-y-8">
    <?php if ($success = flash('success')): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg shadow-sm animate-fade-in"><?= $success ?></div>
    <?php endif; ?>
    <?php if ($error = flash('error')): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-sm animate-fade-in"><?= $error ?></div>
    <?php endif; ?>

    <div class="grid lg:grid-cols-3 gap-8">
        
        <!-- FORMULAIRES -->
        <div class="lg:col-span-2 space-y-8">
            
            <!-- Profil -->
            <form action="/professor/settings/update-profile" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <?= csrf_field() ?>
                <div class="p-6 border-b border-gray-50 bg-gray-50/50">
                    <h2 class="text-lg font-bold text-gray-900">📝 Informations du Profil</h2>
                </div>
                <div class="p-6 space-y-6">
                    <div class="flex flex-col sm:flex-row items-center gap-6">
                        <div class="relative group">
                            <img id="avatar-preview" src="<?= asset($profile['avatar_url'] ?: 'assets/default-avatar.png') ?>" 
                                 class="w-28 h-28 rounded-full object-cover border-4 border-white shadow-lg">
                            <label for="avatar" class="absolute inset-0 bg-black/40 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 cursor-pointer transition">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <input type="file" name="avatar" id="avatar" class="hidden" onchange="previewAvatar(this)">
                            </label>
                        </div>
                        <div class="flex-1 space-y-4 w-full">
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Nom complet</label>
                                <input type="text" name="full_name" value="<?= htmlspecialchars($profile['full_name']) ?>" 
                                       class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Téléphone de contact</label>
                                <input type="tel" name="phone" value="<?= htmlspecialchars($profile['phone'] ?? '') ?>" 
                                       class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition">
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Biographie professionnelle</label>
                        <textarea name="bio" rows="4" class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="Parlez de votre expertise..."><?= htmlspecialchars($profile['bio'] ?? '') ?></textarea>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="px-8 py-3 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition shadow-md">Enregistrer le profil</button>
                    </div>
                </div>
            </form>

            <!-- Paramètres de Paiement -->
            <form action="/professor/settings/update-payment" method="POST" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <?= csrf_field() ?>
                <div class="p-6 border-b border-gray-50 bg-gray-50/50">
                    <h2 class="text-lg font-bold text-gray-900">💸 Paramètres de Retrait</h2>
                </div>
                <div class="p-6 space-y-6">
                    <div class="grid md:grid-cols-2 gap-6">
                        <!-- PayPal -->
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-gray-500 uppercase">Email PayPal</label>
                            <input type="email" name="paypal_email" value="<?= htmlspecialchars($profile['paypal_email'] ?? '') ?>" 
                                   placeholder="paypal@exemple.com"
                                   class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition">
                        </div>
                        
                        <!-- IBAN -->
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-gray-500 uppercase">IBAN / Virement Bancaire</label>
                            <input type="text" name="bank_account" value="<?= htmlspecialchars($profile['bank_account'] ?? '') ?>" 
                                   placeholder="FR76..."
                                   class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition">
                        </div>

                        <!-- Mobile Money Numéro -->
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-gray-500 uppercase">Numéro Mobile Money</label>
                            <input type="tel" name="mobile_money_number" value="<?= htmlspecialchars($profile['mobile_money_number'] ?? '') ?>" 
                                   placeholder="6xx xxx xxx"
                                   class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 outline-none transition">
                        </div>

                        <!-- Mobile Money Opérateur -->
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-gray-500 uppercase">Opérateur Mobile</label>
                            <select name="mobile_money_provider" class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 bg-white outline-none transition">
                                <option value="">-- Sélectionner --</option>
                                <option value="orange" <?= ($profile['mobile_money_provider'] ?? '') === 'orange' ? 'selected' : '' ?>>Orange Money</option>
                                <option value="mtn" <?= ($profile['mobile_money_provider'] ?? '') === 'mtn' ? 'selected' : '' ?>>MTN MoMo</option>
                            </select>
                        </div>
                    </div>

                    <div class="p-4 bg-blue-50 rounded-2xl flex items-start gap-3 border border-blue-100">
                        <span class="text-blue-600 text-lg">💡</span>
                        <p class="text-xs text-blue-800 leading-relaxed">
                            Renseignez vos comptes avec précision. Edusphere prélève une commission fixe de <strong>15%</strong> sur vos ventes pour couvrir les frais de service et d'hébergement.
                        </p>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="px-8 py-3 bg-gray-900 text-white rounded-xl font-bold hover:bg-black transition shadow-md">Mettre à jour les comptes</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- SIDEBAR STATS -->
        <div class="space-y-6">
            <div class="bg-gradient-to-br from-blue-600 to-purple-700 rounded-2xl p-6 text-white shadow-xl">
                <p class="text-blue-100 font-bold uppercase text-[10px] tracking-widest mb-1">Revenus cumulés (Net)</p>
                <h3 class="text-4xl font-bold mb-4"><?= format_price($stats['total_revenue'] ?? 0) ?></h3>
                <a href="/professor/payouts" class="block w-full text-center py-3 bg-white/20 hover:bg-white/30 rounded-xl font-bold transition-all">Demander un retrait</a>
            </div>
            
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm space-y-4">
                <h3 class="font-bold text-gray-900 uppercase text-xs tracking-widest border-b pb-2">Résumé d'activité</h3>
                <div class="flex justify-between items-center">
                    <span class="text-gray-500 text-sm font-medium">Cours créés</span>
                    <span class="px-2.5 py-1 bg-blue-50 text-blue-600 rounded-lg font-bold text-sm"><?= $stats['total_courses'] ?></span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-500 text-sm font-medium">Total Étudiants</span>
                    <span class="px-2.5 py-1 bg-purple-50 text-purple-600 rounded-lg font-bold text-sm"><?= $stats['total_students'] ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function previewAvatar(i) { if(i.files && i.files[0]) { const r = new FileReader(); r.onload = e => document.getElementById('avatar-preview').src = e.target.result; r.readAsDataURL(i.files[0]); } }
</script>

<?php
$content = ob_get_clean();
require_once VIEWS_PATH . '/layouts/dashboard.php';
?>