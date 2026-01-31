<?php
/**
 * Mes cours - Étudiant
 * Edusphere - Plateforme E-Learning
 */
$title = 'Mes cours';
$pageTitle = 'Mes cours';
$currentPage = 'courses';
ob_start();
?>

<!-- Main Content -->
<div class="flex items-center justify-between mb-6 md:mb-8">
    <div>
        <h1 class="text-xl md:text-2xl font-bold text-gray-900">Mes cours</h1>
        <p class="text-sm md:text-base text-gray-600">Gérez et suivez votre progression</p>
    </div>
    <a href="/courses" class="hidden sm:inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
        </svg>
        Explorer plus de cours
    </a>
</div>

<!-- Mobile CTA -->
<a href="/courses" class="sm:hidden flex items-center justify-center w-full mb-4 px-4 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm">
    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
    </svg>
    Explorer plus de cours
</a>

<!-- Stats Cards -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-6 mb-6 md:mb-8">
    <div class="bg-white rounded-xl p-4 md:p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs md:text-sm text-gray-500">Total cours</p>
                <p class="text-xl md:text-2xl font-bold text-gray-900"><?= count($enrollments ?? []) ?></p>
            </div>
            <div class="w-10 h-10 md:w-12 md:h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 md:w-6 md:h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl p-4 md:p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs md:text-sm text-gray-500">En cours</p>
                <p class="text-xl md:text-2xl font-bold text-yellow-600"><?= $inProgressCount ?? 0 ?></p>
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
                <p class="text-xs md:text-sm text-gray-500">Terminés</p>
                <p class="text-xl md:text-2xl font-bold text-green-600"><?= $completedCount ?? 0 ?></p>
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
                <p class="text-xs md:text-sm text-gray-500">Progression moy.</p>
                <p class="text-xl md:text-2xl font-bold text-purple-600"><?= $avgProgress ?? 0 ?>%</p>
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
<div class="flex flex-wrap items-center gap-2 md:gap-4 mb-6">
    <button class="px-3 md:px-4 py-2 bg-blue-600 text-white rounded-lg text-xs md:text-sm font-medium" data-filter="all">
        Tous (<?= count($enrollments ?? []) ?>)
    </button>
    <button class="px-3 md:px-4 py-2 bg-white text-gray-600 rounded-lg text-xs md:text-sm font-medium hover:bg-gray-50 border border-gray-200" data-filter="in-progress">
        En cours (<?= $inProgressCount ?? 0 ?>)
    </button>
    <button class="px-3 md:px-4 py-2 bg-white text-gray-600 rounded-lg text-xs md:text-sm font-medium hover:bg-gray-50 border border-gray-200" data-filter="completed">
        Terminés (<?= $completedCount ?? 0 ?>)
    </button>
</div>

<!-- Courses Grid -->
<?php if (!empty($enrollments)): ?>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
    <?php foreach ($enrollments as $enrollment): ?>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition course-card" data-status="<?= $enrollment['completed_at'] ? 'completed' : 'in-progress' ?>">
        <div class="relative">
            
           
            <?php if ($enrollment['completed_at']): ?>
            <div class="absolute top-2 md:top-3 right-2 md:right-3 bg-green-500 text-white px-2 py-1 rounded-full text-xs font-medium">
                ✓ Terminé
            </div>
            <?php else: ?>
            <div class="absolute top-2 md:top-3 right-2 md:right-3 bg-yellow-500 text-white px-2 py-1 rounded-full text-xs font-medium">
                En cours
            </div>
            <?php endif; ?>
        </div>
        <div class="p-4 md:p-5">
            <span class="inline-block px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs font-medium mb-2">
                <?= htmlspecialchars($enrollment['category_name'] ?? 'Général') ?>
            </span>
            <h3 class="font-semibold text-gray-900 mb-1 md:mb-2 text-sm md:text-base line-clamp-2"><?= htmlspecialchars($enrollment['title']) ?></h3>
            <p class="text-xs md:text-sm text-gray-500 mb-3 md:mb-4"><?= htmlspecialchars($enrollment['professor_name'] ?? 'Professeur') ?></p>
            
            <div class="mb-3 md:mb-4">
                <div class="flex items-center justify-between text-xs md:text-sm mb-1">
                    <span class="text-gray-500">Progression</span>
                    <span class="font-medium text-gray-900"><?= $enrollment['progress'] ?? 0 ?>%</span>
                </div>
                <div class="bg-gray-200 rounded-full h-2">
                    <div class="bg-blue-600 rounded-full h-2 transition-all" style="width: <?= $enrollment['progress'] ?? 0 ?>%"></div>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2 text-xs md:text-sm text-gray-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span><?= $enrollment['duration_hours'] ?? 0 ?>h</span>
                </div>
                <a href="/student/courses/<?= $enrollment['course_id'] ?>" class="text-blue-600 hover:text-blue-700 font-medium text-xs md:text-sm">
                    <?= $enrollment['completed_at'] ? 'Revoir' : 'Continuer' ?> →
                </a>
                <br>
                
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php else: ?>
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 md:p-12 text-center">
    <svg class="w-16 h-16 md:w-20 md:h-20 mx-auto text-gray-300 mb-4 md:mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
    </svg>
    <h3 class="text-lg md:text-xl font-semibold text-gray-900 mb-2">Aucun cours inscrit</h3>
    <p class="text-gray-500 mb-4 md:mb-6 max-w-md mx-auto text-sm md:text-base">
        Vous n'êtes inscrit à aucun cours pour le moment. Explorez notre catalogue et commencez votre apprentissage dès aujourd'hui !
    </p>
    <a href="/courses" class="inline-flex items-center px-4 md:px-6 py-2 md:py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium text-sm md:text-base">
        <svg class="w-4 h-4 md:w-5 md:h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
        </svg>
        Explorer les cours
    </a>
</div>
<?php endif; ?>





<script>
document.querySelectorAll('[data-filter]').forEach(btn => {
    btn.addEventListener('click', function() {
        const filter = this.dataset.filter;
        
        // Update active button
        document.querySelectorAll('[data-filter]').forEach(b => {
            b.classList.remove('bg-blue-600', 'text-white');
            b.classList.add('bg-white', 'text-gray-600', 'border', 'border-gray-200');
        });
        this.classList.remove('bg-white', 'text-gray-600', 'border', 'border-gray-200');
        this.classList.add('bg-blue-600', 'text-white');
        
        // Filter cards
        document.querySelectorAll('.course-card').forEach(card => {
            if (filter === 'all' || card.dataset.status === filter) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
});
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/dashboard.php';
?>