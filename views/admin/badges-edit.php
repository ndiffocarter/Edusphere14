<?php
/**
 * Édition de badge - Admin
 * Edusphere - Plateforme E-Learning
 */
$title = 'Modifier le badge - Admin - Edusphere';
ob_start();
?>

<div class="min-h-screen bg-gray-50">
    <?php include __DIR__ . '/_sidebar.php'; ?>

    <main class="lg:ml-64 p-4 lg:p-8">
        <div class="max-w-2xl mx-auto">
            <!-- En-tête -->
            <div class="mb-8">
                <a href="/admin/badges" class="inline-flex items-center text-gray-600 hover:text-gray-900 mb-4">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Retour aux badges
                </a>
                <h1 class="text-2xl font-bold text-gray-900">Modifier le badge</h1>
                <p class="text-gray-600">Modifiez les informations du badge</p>
            </div>

            <!-- Formulaire -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <form action="/admin/badges/<?= htmlspecialchars($badge['id']) ?>" method="POST" class="space-y-6">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    
                    <!-- Aperçu -->
                    <div class="flex items-center justify-center p-6 bg-gray-50 rounded-xl">
                        <div class="text-center">
                            <div class="w-20 h-20 mx-auto mb-3 rounded-full flex items-center justify-center text-4xl <?php
                                $category = $badge['category'] ?? 'bronze';
                                echo match($category) {
                                    'or', 'gold' => 'bg-yellow-100 ring-4 ring-yellow-300',
                                    'argent', 'silver' => 'bg-gray-100 ring-4 ring-gray-300',
                                    'platine', 'platinum' => 'bg-purple-100 ring-4 ring-purple-300',
                                    default => 'bg-orange-100 ring-4 ring-orange-300'
                                };
                            ?>" id="badgePreview">
                                <?= htmlspecialchars($badge['icon'] ?? '🏆') ?>
                            </div>
                            <p class="font-semibold text-gray-900" id="badgeNamePreview"><?= htmlspecialchars($badge['name']) ?></p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nom du badge *</label>
                            <input type="text" name="name" value="<?= htmlspecialchars($badge['name']) ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" id="badgeName">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Icône (emoji)</label>
                            <input type="text" name="icon" value="<?= htmlspecialchars($badge['icon'] ?? '🏆') ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-2xl text-center" maxlength="4" id="badgeIcon">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea name="description" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"><?= htmlspecialchars($badge['description'] ?? '') ?></textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Catégorie</label>
                            <select name="category" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="bronze" <?= ($badge['category'] ?? '') === 'bronze' ? 'selected' : '' ?>>🥉 Bronze</option>
                                <option value="argent" <?= ($badge['category'] ?? '') === 'argent' ? 'selected' : '' ?>>🥈 Argent</option>
                                <option value="or" <?= ($badge['category'] ?? '') === 'or' ? 'selected' : '' ?>>🥇 Or</option>
                                <option value="platine" <?= ($badge['category'] ?? '') === 'platine' ? 'selected' : '' ?>>💎 Platine</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Points</label>
                            <input type="number" name="points" value="<?= (int)($badge['points'] ?? 10) ?>" min="1" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Type d'exigence</label>
                            <select name="requirement_type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="enrollments" <?= ($badge['requirement_type'] ?? '') === 'enrollments' ? 'selected' : '' ?>>Inscriptions aux cours</option>
                                <option value="completions" <?= ($badge['requirement_type'] ?? '') === 'completions' ? 'selected' : '' ?>>Cours terminés</option>
                                <option value="lessons" <?= ($badge['requirement_type'] ?? '') === 'lessons' ? 'selected' : '' ?>>Leçons complétées</option>
                                <option value="quizzes" <?= ($badge['requirement_type'] ?? '') === 'quizzes' ? 'selected' : '' ?>>Quiz réussis</option>
                                <option value="reviews" <?= ($badge['requirement_type'] ?? '') === 'reviews' ? 'selected' : '' ?>>Avis laissés</option>
                                <option value="streak" <?= ($badge['requirement_type'] ?? '') === 'streak' ? 'selected' : '' ?>>Jours consécutifs</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Valeur requise</label>
                            <input type="number" name="requirement_value" value="<?= (int)($badge['requirement_value'] ?? 1) ?>" min="1" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <a href="/admin/badges" class="px-6 py-2 text-gray-700 hover:text-gray-900">
                            Annuler
                        </a>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">
                            Mettre à jour
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>

<script>
// Live preview
document.getElementById('badgeName')?.addEventListener('input', function() {
    document.getElementById('badgeNamePreview').textContent = this.value || 'Nouveau badge';
});
document.getElementById('badgeIcon')?.addEventListener('input', function() {
    document.getElementById('badgePreview').textContent = this.value || '🏆';
});
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/dashboard.php';
?>
