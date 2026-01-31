<?php
/**
 * Page Catalogue des Cours
 * Edusphere - Plateforme E-Learning
 */
$title = 'Explorer les Cours';

// Mapping des icônes par nom de catégorie (contourne le problème d'encodage MySQL)
$categoryIcons = [
    'développement web' => '💻',
    'web development' => '💻',
    'développement' => '💻',
    'development' => '💻',
    'programmation' => '💻',
    'programming' => '💻',
    'design' => '🎨',
    'graphisme' => '🎨',
    'ui/ux' => '🎨',
    'marketing' => '📈',
    'digital marketing' => '📈',
    'business' => '💼',
    'entreprise' => '💼',
    'gestion' => '💼',
    'management' => '💼',
    'musique' => '🎵',
    'music' => '🎵',
    'audio' => '🎵',
    'photographie' => '📷',
    'photography' => '📷',
    'photo' => '📷',
    'vidéo' => '🎬',
    'video' => '🎬',
    'santé' => '🏥',
    'health' => '🏥',
    'fitness' => '💪',
    'sport' => '⚽',
    'langue' => '🌍',
    'language' => '🌍',
    'langues' => '🌍',
    'sciences' => '🔬',
    'science' => '🔬',
    'data' => '📊',
    'données' => '📊',
    'analytics' => '📊',
    'finance' => '💰',
    'comptabilité' => '💰',
    'accounting' => '💰',
    'éducation' => '🎓',
    'education' => '🎓',
    'enseignement' => '🎓',
    'art' => '🖼️',
    'arts' => '🖼️',
    'cuisine' => '🍳',
    'cooking' => '🍳',
    'gastronomie' => '🍳',
];

function getCategoryIconCatalog($categoryName, $iconMap) {
    $nameLower = mb_strtolower(trim($categoryName));
    foreach ($iconMap as $keyword => $icon) {
        if (strpos($nameLower, $keyword) !== false) {
            return $icon;
        }
    }
    return '📚';
}

ob_start();
?>

<div class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <section class="bg-gradient-to-r from-purple-600 to-indigo-600 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">
                Explorez Nos <span class="text-yellow-300">Cours</span>
            </h1>
            <p class="text-xl text-purple-100 max-w-2xl mx-auto">
                Découvrez notre catalogue de cours créés par des experts passionnés
            </p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Filtres -->
        <div class="bg-white rounded-2xl shadow-sm border p-6 mb-8">
            <form method="GET" action="/courses" class="flex flex-col lg:flex-row gap-4">
                <!-- Recherche -->
                <div class="relative flex-1">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input 
                        type="text" 
                        name="search" 
                        value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                        placeholder="Rechercher un cours ou un professeur..."
                        class="w-full pl-10 pr-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                    >
                </div>

                <!-- Catégorie -->
                <select name="category" class="px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500 min-w-[180px]">
                    <option value="">Toutes catégories</option>
                    <?php foreach ($categories ?? [] as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= ($_GET['category'] ?? '') === $cat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <!-- Niveau -->
                <select name="level" class="px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500 min-w-[150px]">
                    <option value="">Tous niveaux</option>
                    <option value="beginner" <?= ($_GET['level'] ?? '') === 'beginner' ? 'selected' : '' ?>>Débutant</option>
                    <option value="intermediate" <?= ($_GET['level'] ?? '') === 'intermediate' ? 'selected' : '' ?>>Intermédiaire</option>
                    <option value="advanced" <?= ($_GET['level'] ?? '') === 'advanced' ? 'selected' : '' ?>>Avancé</option>
                </select>

                <!-- Tri -->
                <select name="sort" class="px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500 min-w-[180px]">
                    <option value="popular" <?= ($_GET['sort'] ?? '') === 'popular' ? 'selected' : '' ?>>Plus populaires</option>
                    <option value="newest" <?= ($_GET['sort'] ?? '') === 'newest' ? 'selected' : '' ?>>Plus récents</option>
                    <option value="price-low" <?= ($_GET['sort'] ?? '') === 'price-low' ? 'selected' : '' ?>>Prix croissant</option>
                    <option value="price-high" <?= ($_GET['sort'] ?? '') === 'price-high' ? 'selected' : '' ?>>Prix décroissant</option>
                </select>

                <button type="submit" class="gradient-primary text-white px-6 py-3 rounded-lg hover:opacity-90 transition flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    Filtrer
                </button>
            </form>
        </div>

        <!-- Résultats -->
        <div class="flex items-center justify-between mb-6">
            <p class="text-gray-600">
                <span class="font-semibold text-gray-900"><?= count($courses ?? []) ?></span> cours trouvés
            </p>
            <a href="/wishlist" class="text-purple-600 hover:text-purple-700 flex items-center gap-2">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                </svg>
                Mes favoris
            </a>
        </div>

        <!-- Grille de cours -->
        <?php if (empty($courses)): ?>
            <div class="text-center py-16">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Aucun cours trouvé</h3>
                <p class="text-gray-600">Modifiez vos critères de recherche</p>
            </div>
        <?php else: ?>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <?php foreach ($courses as $course): ?>
                    <div class="bg-white rounded-2xl border overflow-hidden hover:shadow-lg transition group">
                        <div class="relative overflow-hidden">
                            <a href="/courses/<?= $course['id'] ?>">
                                <img 
                                    src="<?= htmlspecialchars($course['thumbnail_url'] ?? 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=400&h=250&fit=crop') ?>" 
                                    alt="<?= htmlspecialchars($course['title']) ?>"
                                    class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-500"
                                >
                            </a>
                            <div class="absolute top-3 left-3">
                                <span class="bg-purple-600 text-white text-xs font-medium px-2.5 py-1 rounded-full">
                                    <?= getCategoryIconCatalog($course['category_name'] ?? 'Général', $categoryIcons) ?> <?= htmlspecialchars($course['category_name'] ?? 'Général') ?>
                                </span>
                            </div>
                            <button 
                                onclick="toggleWishlist('<?= $course['id'] ?>')"
                                class="absolute top-3 right-3 w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-md hover:bg-gray-100 transition wishlist-btn"
                                data-course-id="<?= $course['id'] ?>"
                            >
                                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                            </button>
                        </div>
                        <div class="p-4">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-xs px-2 py-0.5 rounded-full <?= match($course['level'] ?? 'beginner') {
                                    'beginner' => 'bg-green-100 text-green-700',
                                    'intermediate' => 'bg-yellow-100 text-yellow-700',
                                    'advanced' => 'bg-red-100 text-red-700',
                                    default => 'bg-gray-100 text-gray-700'
                                } ?>">
                                    <?= match($course['level'] ?? 'beginner') {
                                        'beginner' => 'Débutant',
                                        'intermediate' => 'Intermédiaire',
                                        'advanced' => 'Avancé',
                                        default => 'Débutant'
                                    } ?>
                                </span>
                            </div>
                            <a href="/courses/<?= $course['id'] ?>">
                                <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2 group-hover:text-purple-600 transition">
                                    <?= htmlspecialchars($course['title']) ?>
                                </h3>
                            </a>
                            <p class="text-sm text-gray-600 mb-3">
                                Par <?= htmlspecialchars($course['professor_name'] ?? 'Professeur') ?>
                            </p>
                            <div class="flex items-center gap-4 text-sm text-gray-500 mb-4">
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <?= $course['duration_hours'] ?? 0 ?>h
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                    </svg>
                                    <?= $course['enrollment_count'] ?? 0 ?>
                                </span>
                            </div>
                            <div class="flex items-center justify-between pt-4 border-t">
                                <span class="text-xl font-bold text-purple-600">
                                    <?= number_format($course['price'], 0, ',', ' ') ?> €
                                </span>
                                <a href="/courses/<?= $course['id'] ?>" class="text-purple-600 hover:text-purple-700 font-medium text-sm">
                                    Voir le cours →
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function toggleWishlist(courseId) {
    fetch('/api/wishlist/' + courseId + '/toggle', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' }
    })
    .then(response => response.json())
    .then(data => {
        const btn = document.querySelector(`.wishlist-btn[data-course-id="${courseId}"] svg`);
        if (data.added) {
            btn.setAttribute('fill', 'currentColor');
            btn.classList.add('text-red-500');
        } else {
            btn.setAttribute('fill', 'none');
            btn.classList.remove('text-red-500');
        }
    });
}
</script>

<?php
$content = ob_get_clean();
include VIEWS_PATH . '/layouts/main.php';
?>
