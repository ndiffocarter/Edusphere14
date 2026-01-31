<?php
/**
 * Étudiants - Professeur
 * Edusphere - Plateforme E-Learning
 */
$title = 'Mes étudiants - Professeur - Edusphere';
$pageTitle = 'Mes étudiants';
$currentPage = 'students';
ob_start();
?>

<div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 md:mb-8 gap-4">
    <div>
        <h1 class="text-xl md:text-2xl font-bold text-gray-900">Mes étudiants</h1>
        <p class="text-sm md:text-base text-gray-600">Gérez et suivez la progression de vos étudiants</p>
    </div>
</div>

<!-- Stats -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-6 mb-6 md:mb-8">
    <div class="bg-white rounded-xl p-4 md:p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs md:text-sm text-gray-500">Total étudiants</p>
                <p class="text-xl md:text-2xl font-bold text-gray-900"><?= $stats['total_students'] ?? 0 ?></p>
            </div>
            <div class="w-10 h-10 md:w-12 md:h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 md:w-6 md:h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl p-4 md:p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs md:text-sm text-gray-500">Cours terminés</p>
                <p class="text-xl md:text-2xl font-bold text-green-600"><?= $stats['completed'] ?? 0 ?></p>
            </div>
            <div class="w-10 h-10 md:w-12 md:h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 md:w-6 md:h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl p-4 md:p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs md:text-sm text-gray-500">En cours</p>
                <p class="text-xl md:text-2xl font-bold text-yellow-600"><?= $stats['in_progress'] ?? 0 ?></p>
            </div>
            <div class="w-10 h-10 md:w-12 md:h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 md:w-6 md:h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl p-4 md:p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs md:text-sm text-gray-500">Progression moy.</p>
                <p class="text-xl md:text-2xl font-bold text-purple-600"><?= $stats['avg_progress'] ?? 0 ?>%</p>
            </div>
            <div class="w-10 h-10 md:w-12 md:h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 md:w-6 md:h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-3 md:p-4 mb-6">
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 md:gap-4">
        <div class="flex-1">
            <input type="text" id="searchInput" placeholder="Rechercher un étudiant..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
        </div>
        <select id="courseFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
            <option value="">Tous les cours</option>
            <?php foreach ($courses ?? [] as $course): ?>
            <option value="<?= $course['id'] ?>"><?= htmlspecialchars($course['title']) ?></option>
            <?php endforeach; ?>
        </select>
        <select id="progressFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
            <option value="">Tous les statuts</option>
            <option value="completed">Terminé</option>
            <option value="in-progress">En cours</option>
            <option value="not-started">Non commencé</option>
        </select>
    </div>
</div>

<!-- Students Table - Desktop -->
<div class="hidden md:block bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Étudiant</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Cours</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Progression</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Inscrit le</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (!empty($students)): ?>
                    <?php foreach ($students as $student): ?>
                    <tr class="hover:bg-gray-50 student-row" data-name="<?= strtolower($student['full_name'] ?? '') ?>">
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                
                                <div>
                                    <p class="font-medium text-gray-900"><?= htmlspecialchars($student['full_name'] ?? 'Sans nom') ?></p>
                                    <p class="text-sm text-gray-500"><?= htmlspecialchars($student['email'] ?? '') ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-900"><?= htmlspecialchars($student['course_title'] ?? '') ?></td>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-2">
                                <div class="w-24 bg-gray-200 rounded-full h-2">
                                    <div class="bg-blue-600 rounded-full h-2" style="width: <?= $student['progress'] ?? 0 ?>%"></div>
                                </div>
                                <span class="text-sm text-gray-600"><?= $student['progress'] ?? 0 ?>%</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-500 text-sm"><?= date('d/m/Y', strtotime($student['enrolled_at'] ?? 'now')) ?></td>
                        <td class="px-6 py-4">
                            <a href="/messages?user=<?= $student['user_id'] ?? '' ?>" class="text-blue-600 hover:text-blue-700 font-medium text-sm">
                                Contacter
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            <svg class="w-12 h-12 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                            </svg>
                            <p>Aucun étudiant inscrit</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Students Cards - Mobile -->
<div class="md:hidden space-y-4">
    <?php if (!empty($students)): ?>
        <?php foreach ($students as $student): ?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 student-card" data-name="<?= strtolower($student['full_name'] ?? '') ?>">
            <div class="flex items-center space-x-3 mb-3">
                <img src="<?= htmlspecialchars($student['avatar_url'] ?? '/assets/default-avatar.png') ?>" alt="" class="w-12 h-12 rounded-full object-cover">
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-gray-900 truncate"><?= htmlspecialchars($student['full_name'] ?? 'Sans nom') ?></p>
                    <p class="text-sm text-gray-500 truncate"><?= htmlspecialchars($student['email'] ?? '') ?></p>
                </div>
            </div>
            <p class="text-sm text-gray-600 mb-2"><?= htmlspecialchars($student['course_title'] ?? '') ?></p>
            <div class="flex items-center space-x-2 mb-3">
                <div class="flex-1 bg-gray-200 rounded-full h-2">
                    <div class="bg-blue-600 rounded-full h-2" style="width: <?= $student['progress'] ?? 0 ?>%"></div>
                </div>
                <span class="text-sm text-gray-600"><?= $student['progress'] ?? 0 ?>%</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-xs text-gray-500">Inscrit le <?= date('d/m/Y', strtotime($student['enrolled_at'] ?? 'now')) ?></span>
                <a href="/messages?user=<?= $student['user_id'] ?? '' ?>" class="text-blue-600 hover:text-blue-700 font-medium text-sm">
                    Contacter
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 text-center">
            <svg class="w-12 h-12 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
            </svg>
            <p class="text-gray-500">Aucun étudiant inscrit</p>
        </div>
    <?php endif; ?>
</div>

<script>
document.getElementById('searchInput')?.addEventListener('input', function(e) {
    const query = e.target.value.toLowerCase();
    document.querySelectorAll('.student-row, .student-card').forEach(el => {
        const name = el.dataset.name || '';
        el.style.display = name.includes(query) ? '' : 'none';
    });
});
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/dashboard.php';
?>
