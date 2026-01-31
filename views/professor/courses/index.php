<?php
$title = 'Mes cours';
$pageTitle = 'Mes cours';
$currentPage = 'courses';
ob_start();
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Mes cours</h1>
            <p class="text-gray-600 mt-1">Gérez vos cours et leur contenu</p>
        </div>
        <a href="/professor/courses/create" 
           class="inline-flex items-center justify-center px-5 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg font-medium hover:from-blue-700 hover:to-purple-700 transition-all shadow-sm">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nouveau cours
        </a>
    </div>

    <?php if (flash('success')): ?>
        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded-r-lg flex items-center">
            <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <?= flash('success') ?>
        </div>
    <?php endif; ?>

    <!-- Filtres -->
    <div class="bg-white rounded-xl shadow-sm border p-4">
        <div class="flex flex-col sm:flex-row gap-4">
            <select onchange="filterCourses(this.value)" class="px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 bg-white">
                <option value="">Tous les statuts</option>
                <option value="draft" <?= (($_GET['status'] ?? '') === 'draft') ? 'selected' : '' ?>>Brouillon</option>
                <option value="published" <?= (($_GET['status'] ?? '') === 'published') ? 'selected' : '' ?>>Publié</option>
                <option value="archived" <?= (($_GET['status'] ?? '') === 'archived') ? 'selected' : '' ?>>Archivé</option>
            </select>
            <div class="relative flex-1">
                <input type="text" 
                       id="search-input"
                       placeholder="Rechercher un cours..." 
                       class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Liste des cours -->
    <?php if (empty($courses)): ?>
        <div class="bg-white rounded-xl shadow-sm border p-12 text-center">
            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Aucun cours créé</h3>
            <p class="text-gray-500 mb-6">Commencez par créer votre premier cours pour partager vos connaissances</p>
            <a href="/professor/courses/create" class="inline-flex items-center px-5 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg font-medium hover:from-blue-700 hover:to-purple-700 transition-all">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Créer mon premier cours
            </a>
        </div>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($courses as $course): ?>
                <div class="bg-white rounded-xl shadow-sm border overflow-hidden hover:shadow-md transition-all course-card" data-title="<?= strtolower(htmlspecialchars($course['title'])) ?>">
                    <div class="flex flex-col lg:flex-row">
                        <!-- Thumbnail -->
                        <div class="lg:w-48 h-40 lg:h-auto flex-shrink-0">
                            <?php if ($course['thumbnail_url']): ?>
                                <img src="<?= asset($course['thumbnail_url']) ?>" 
                                     alt="<?= htmlspecialchars($course['title']) ?>"
                                     class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="w-full h-full bg-gradient-to-br from-purple-100 to-purple-200 flex items-center justify-center text-4xl">📚</div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Infos -->
                        <div class="flex-1 p-5">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                                <div class="flex-1">
                                    <div class="flex flex-wrap items-center gap-2 mb-2">
                                        <?php
                                            $statusColors = [
                                                'draft' => 'bg-gray-100 text-gray-700',
                                                'published' => 'bg-green-100 text-green-700',
                                                'archived' => 'bg-red-100 text-red-700'
                                            ];
                                            $statusLabels = [
                                                'draft' => 'Brouillon',
                                                'published' => 'Publié',
                                                'archived' => 'Archivé'
                                            ];
                                        ?>
                                        <span class="px-2.5 py-1 rounded-full text-xs font-medium <?= $statusColors[$course['status'] ?? 'draft'] ?>">
                                            <?= $statusLabels[$course['status'] ?? 'draft'] ?>
                                        </span>
                                        <?php if (!empty($course['category_name'])): ?>
                                            <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded"><?= htmlspecialchars($course['category_name']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <h3 class="font-semibold text-lg text-gray-900 mb-1">
                                        <a href="/courses/<?= $course['id'] ?>" class="hover:text-blue-600 transition">
                                            <?= htmlspecialchars($course['title']) ?>
                                        </a>
                                    </h3>
                                    <p class="text-gray-600 text-sm line-clamp-2"><?= htmlspecialchars($course['short_description'] ?? '') ?></p>
                                </div>
                                <p class="text-xl font-bold text-blue-600"><?= format_price($course['price']) ?></p>
                            </div>
                            
                            <!-- Stats -->
                            <div class="flex flex-wrap items-center gap-4 mt-4 text-sm text-gray-500">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                    </svg>
                                    <?= $course['enrollment_count'] ?? 0 ?> étudiants
                                </span>
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                    </svg>
                                    <?= $course['section_count'] ?? 0 ?> sections
                                </span>
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <?= $course['lesson_count'] ?? 0 ?> leçons
                                </span>
                                <?php if (($course['avg_rating'] ?? 0) > 0): ?>
                                    <span class="flex items-center">
                                        <svg class="w-4 h-4 mr-1 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                        <?= number_format($course['avg_rating'], 1) ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Actions -->
                        <div class="flex lg:flex-col justify-center gap-2 p-4 lg:border-l bg-gray-50 border-t lg:border-t-0">
                            <a href="/professor/courses/<?= $course['id'] ?>/edit" 
                               class="flex-1 lg:flex-none px-4 py-2 text-sm bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-all text-center font-medium">
                                Modifier
                            </a>
                            <?php if (($course['status'] ?? 'draft') === 'draft'): ?>
                                <button onclick="publishCourse('<?= $course['id'] ?>')" 
                                        class="flex-1 lg:flex-none px-4 py-2 text-sm bg-green-600 text-white rounded-lg hover:bg-green-700 transition-all font-medium">
                                    Publier
                                </button>
                            <?php endif; ?>
                            <button onclick="deleteCourse('<?= $course['id'] ?>')" 
                                    class="flex-1 lg:flex-none px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg transition-all font-medium">
                                Supprimer
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
function filterCourses(status) {
    const url = new URL(window.location.href);
    if (status) {
        url.searchParams.set('status', status);
    } else {
        url.searchParams.delete('status');
    }
    window.location.href = url.toString();
}

function publishCourse(courseId) {
    if (!confirm('Voulez-vous publier ce cours ?')) return;
    
    fetch(`/professor/courses/${courseId}/publish`, {
        method: 'POST',
        headers: { 'X-CSRF-Token': '<?= csrf_token() ?>' }
    }).then(() => window.location.reload());
}

function deleteCourse(courseId) {
    if (!confirm('Êtes-vous sûr de vouloir supprimer ce cours ? Cette action est irréversible.')) return;
    
    fetch(`/professor/courses/${courseId}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-Token': '<?= csrf_token() ?>' }
    }).then(() => window.location.reload());
}

// Search filter
document.getElementById('search-input')?.addEventListener('input', function(e) {
    const query = e.target.value.toLowerCase();
    document.querySelectorAll('.course-card').forEach(card => {
        const title = card.dataset.title;
        card.style.display = title.includes(query) ? 'block' : 'none';
    });
});
</script>

<?php
$content = ob_get_clean();
require_once VIEWS_PATH . '/layouts/dashboard.php';
?>