<?php
/**
 * Gestion des cours - Admin
 * Edusphere - Plateforme E-Learning
 */
$title = 'Gestion des cours - Admin';
$pageTitle = 'Gestion des cours';
$currentPage = 'courses';
ob_start();
?>

<div class="mb-6 md:mb-8">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-gray-900">Gestion des cours</h1>
            <p class="text-sm md:text-base text-gray-600 mt-1">Gérez tous les cours de la plateforme</p>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
    <form method="GET" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="w-full">
                <label class="text-xs font-medium text-gray-700 mb-1 block">Rechercher</label>
                <input type="text" 
                       name="search" 
                       value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" 
                       placeholder="Nom du cours..." 
                       class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <div class="w-full">
                <label class="text-xs font-medium text-gray-700 mb-1 block">Statut</label>
                <select name="status" 
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Tous les statuts</option>
                    <option value="published" <?= ($_GET['status'] ?? '') === 'published' ? 'selected' : '' ?>>Publiés</option>
                    <option value="draft" <?= ($_GET['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Brouillons</option>
                    <option value="archived" <?= ($_GET['status'] ?? '') === 'archived' ? 'selected' : '' ?>>Archivés</option>
                </select>
            </div>

            <div class="w-full">
                <label class="text-xs font-medium text-gray-700 mb-1 block">Catégorie</label>
                <select name="category" 
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Toutes</option>
                    <?php foreach ($categories ?? [] as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= (isset($_GET['category']) && $_GET['category'] == $cat['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="w-full flex items-end">
                <button type="submit" 
                        class="w-full px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
                    Filtrer
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Stats -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4 mb-6">
    <div class="bg-white rounded-lg p-4 border border-gray-100 shadow-sm">
        <p class="text-xs md:text-sm text-gray-500 mb-1">Total</p>
        <p class="text-xl md:text-2xl font-bold text-gray-900"><?= $stats['total'] ?? 0 ?></p>
    </div>
    <div class="bg-white rounded-lg p-4 border border-gray-100 shadow-sm">
        <p class="text-xs md:text-sm text-gray-500 mb-1">Publiés</p>
        <p class="text-xl md:text-2xl font-bold text-green-600"><?= $stats['published'] ?? 0 ?></p>
    </div>
    <div class="bg-white rounded-lg p-4 border border-gray-100 shadow-sm">
        <p class="text-xs md:text-sm text-gray-500 mb-1">Brouillons</p>
        <p class="text-xl md:text-2xl font-bold text-yellow-600"><?= $stats['draft'] ?? 0 ?></p>
    </div>
    <div class="bg-white rounded-lg p-4 border border-gray-100 shadow-sm">
        <p class="text-xs md:text-sm text-gray-500 mb-1">Revenus</p>
        <p class="text-base md:text-xl font-bold text-blue-600">
            <?= number_format($stats['total_revenue'] ?? 0, 0, ',', ' ') ?> €
        </p>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <?php if (!empty($courses)): ?>
        <!-- Version Desktop -->
        <div class="hidden lg:block overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left px-4 py-3 text-xs font-medium text-gray-500 uppercase">Cours</th>
                        <th class="text-left px-4 py-3 text-xs font-medium text-gray-500 uppercase">Professeur</th>
                        <th class="text-left px-4 py-3 text-xs font-medium text-gray-500 uppercase">Prix</th>
                        <th class="text-left px-4 py-3 text-xs font-medium text-gray-500 uppercase">Étudiants</th>
                        <th class="text-left px-4 py-3 text-xs font-medium text-gray-500 uppercase">Statut</th>
                        <th class="text-left px-4 py-3 text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($courses as $course): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-4">
                            <div class="flex items-center space-x-3">
                                <img src="<?= htmlspecialchars($course['thumbnail_url'] ?? '/assets/default-course.jpg') ?>" 
                                     alt="" 
                                     class="w-16 h-10 rounded object-cover flex-shrink-0"
                                     onerror="this.src='/assets/default-course.jpg'">
                                <div class="min-w-0">
                                    <p class="font-medium text-gray-900 text-sm truncate"><?= htmlspecialchars($course['title']) ?></p>
                                    <p class="text-xs text-gray-500 truncate"><?= htmlspecialchars($course['category_name'] ?? 'N/A') ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-4">
                            <p class="text-sm text-gray-900 truncate max-w-[150px]">
                                <?= htmlspecialchars($course['professor_name'] ?? 'N/A') ?>
                            </p>
                        </td>
                        <td class="px-4 py-4">
                            <p class="font-medium text-gray-900 text-sm whitespace-nowrap">
                                <?= number_format($course['price'], 0, ',', ' ') ?> €
                            </p>
                        </td>
                        <td class="px-4 py-4">
                            <p class="text-sm text-gray-500"><?= $course['enrollment_count'] ?? 0 ?></p>
                        </td>
                        <td class="px-4 py-4">
                            <?php
                            $statusClasses = [
                                'published' => 'bg-green-100 text-green-700',
                                'draft' => 'bg-yellow-100 text-yellow-700',
                                'archived' => 'bg-gray-100 text-gray-700'
                            ];
                            $statusLabels = [
                                'published' => 'Publié',
                                'draft' => 'Brouillon',
                                'archived' => 'Archivé'
                            ];
                            ?>
                            <span class="px-2 py-1 text-xs font-medium rounded-full whitespace-nowrap <?= $statusClasses[$course['status']] ?? 'bg-gray-100 text-gray-700' ?>">
                                <?= $statusLabels[$course['status']] ?? $course['status'] ?>
                            </span>
                        </td>
                        <td class="px-4 py-4">
                            <div class="flex items-center space-x-2">
                                <a href="/course/<?= $course['id'] ?>" target="_blank" class="text-blue-600 hover:text-blue-700 p-1">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </a>
                                <?php if ($course['status'] === 'published'): ?>
                                <form action="/admin/courses/<?= $course['id'] ?>/unpublish" method="POST" class="inline">
                                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                                    <button type="submit" class="text-yellow-600 hover:text-yellow-700 p-1" title="Dépublier">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                        </svg>
                                    </button>
                                </form>
                                <?php else: ?>
                                <form action="/admin/courses/<?= $course['id'] ?>/publish" method="POST" class="inline">
                                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                                    <button type="submit" class="text-green-600 hover:text-green-700 p-1" title="Publier">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </button>
                                </form>
                                <?php endif; ?>
                                <button onclick="confirmDelete('<?= $course['id'] ?>')" class="text-red-600 hover:text-red-700 p-1">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Version Mobile/Tablet -->
        <div class="lg:hidden divide-y divide-gray-100">
            <?php foreach ($courses as $course): ?>
                <div class="p-4 hover:bg-gray-50 transition">
                    <div class="flex items-start space-x-3 mb-3">
                        <img src="<?= htmlspecialchars($course['thumbnail_url'] ?? '/assets/default-course.jpg') ?>" 
                             alt="" 
                             class="w-20 h-14 rounded object-cover flex-shrink-0"
                             onerror="this.src='/assets/default-course.jpg'">
                        <div class="flex-1 min-w-0">
                            <h3 class="font-medium text-gray-900 text-sm mb-1"><?= htmlspecialchars($course['title']) ?></h3>
                            <p class="text-xs text-gray-500 mb-1"><?= htmlspecialchars($course['professor_name'] ?? 'N/A') ?></p>
                            <div>
                                <span class="px-2 py-0.5 text-[10px] font-medium rounded-full <?= $statusClasses[$course['status']] ?? 'bg-gray-100 text-gray-700' ?>">
                                    <?= $statusLabels[$course['status']] ?? $course['status'] ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between text-xs text-gray-500 mb-3">
                        <span class="font-medium text-gray-900"><?= number_format($course['price'], 0, ',', ' ') ?> €</span>
                        <span><?= $course['enrollment_count'] ?? 0 ?> étudiant(s)</span>
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <a href="/course/<?= $course['id'] ?>" target="_blank" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </a>
                        <button onclick="confirmDelete('<?= $course['id'] ?>')" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="px-6 py-12 text-center text-gray-500">Aucun cours trouvé</div>
    <?php endif; ?>
</div>

<script>
function confirmDelete(courseId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce cours ? Cette action est irréversible.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/admin/courses/' + courseId + '/delete';
        form.innerHTML = '<input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">';
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/dashboard.php';
?>