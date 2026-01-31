<?php $title = 'Catalogue des cours'; ob_start(); ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- En-tête et filtres -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Catalogue des cours</h1>
        
        <form method="GET" action="/courses" class="bg-white rounded-xl shadow-sm p-6">
            <div class="grid md:grid-cols-4 gap-4">
                <div class="md:col-span-2">
                    <input type="text" name="q" placeholder="Rechercher un cours..." 
                           value="<?= htmlspecialchars($filters['query'] ?? '') ?>"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>
                <div>
                    <select name="category" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                        <option value="">Toutes catégories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= ($filters['category'] ?? '') === $cat['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <select name="level" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                        <option value="">Tous niveaux</option>
                        <option value="beginner" <?= ($filters['level'] ?? '') === 'beginner' ? 'selected' : '' ?>>Débutant</option>
                        <option value="intermediate" <?= ($filters['level'] ?? '') === 'intermediate' ? 'selected' : '' ?>>Intermédiaire</option>
                        <option value="advanced" <?= ($filters['level'] ?? '') === 'advanced' ? 'selected' : '' ?>>Avancé</option>
                    </select>
                </div>
            </div>
            <div class="mt-4 flex justify-end">
                <button type="submit" class="gradient-primary text-white px-6 py-2 rounded-lg font-semibold hover:opacity-90 transition">
                    Rechercher
                </button>
            </div>
        </form>
    </div>

    <!-- Résultats -->
    <?php if (empty($courses)): ?>
        <div class="text-center py-16">
            <div class="text-6xl mb-4">🔍</div>
            <h2 class="text-xl font-semibold text-gray-700 mb-2">Aucun cours trouvé</h2>
            <p class="text-gray-500">Essayez de modifier vos critères de recherche</p>
        </div>
    <?php else: ?>
        <p class="text-gray-600 mb-6"><?= count($courses) ?> cours trouvés</p>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php foreach ($courses as $course): ?>
                <a href="/courses/<?= $course['id'] ?>" class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-lg transition group">
                    <div class="aspect-video bg-gray-200 relative">
                        <?php if ($course['thumbnail_url']): ?>
                            <img src="<?= asset($course['thumbnail_url']) ?>" alt="" class="w-full h-full object-cover">
                        <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center text-4xl bg-gradient-to-br from-purple-100 to-purple-200">📚</div>
                        <?php endif; ?>
                        
                        <span class="absolute top-2 left-2 bg-gray-900/70 text-white text-xs px-2 py-1 rounded">
                            <?= match($course['level']) {
                                'beginner' => '🌱 Débutant',
                                'intermediate' => '🌿 Intermédiaire',
                                'advanced' => '🌳 Avancé',
                                default => $course['level']
                            } ?>
                        </span>
                        
                        <?php if ($course['price'] == 0): ?>
                            <span class="absolute top-2 right-2 bg-green-500 text-white text-xs px-2 py-1 rounded">Gratuit</span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="p-4">
                        <div class="text-xs text-purple-600 font-medium mb-1">
                            <?= htmlspecialchars($course['category_name'] ?? 'Non catégorisé') ?>
                        </div>
                        <h3 class="font-semibold text-gray-800 group-hover:text-purple-600 transition line-clamp-2 mb-2">
                            <?= htmlspecialchars($course['title']) ?>
                        </h3>
                        <p class="text-sm text-gray-500">
                            <?= htmlspecialchars($course['professor_name'] ?? 'Professeur') ?>
                        </p>
                        <div class="flex items-center justify-between mt-3 pt-3 border-t">
                            <div class="flex items-center text-sm text-gray-500">
                                <span class="text-yellow-500 mr-1">⭐</span>
                                <?= number_format($course['average_rating'] ?? 0, 1) ?>
                                <span class="mx-2">•</span>
                                <?= $course['enrollment_count'] ?? 0 ?> inscrits
                            </div>
                            <span class="font-bold text-purple-600">
                                <?= $course['price'] > 0 ? format_price($course['price']) : 'Gratuit' ?>
                            </span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php $content = ob_get_clean(); ?>
<?php include VIEWS_PATH . '/layouts/main.php'; ?>
