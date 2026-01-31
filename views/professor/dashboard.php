<?php 
$title = 'Dashboard Professeur';
$pageTitle = 'Tableau de bord';
$currentPage = 'dashboard';

$navItems = [
    ['id' => 'dashboard', 'label' => 'Tableau de bord', 'icon' => '📊', 'url' => '/professor/dashboard'],
    ['id' => 'courses', 'label' => 'Mes cours', 'icon' => '📚', 'url' => '/professor/courses'],
    ['id' => 'students', 'label' => 'Mes Étudiants', 'icon' => '👥', 'url' => '/professor/students'],
    ['id' => 'sales', 'label' => 'Ventes', 'icon' => '💰', 'url' => '/professor/sales'],
    ['id' => 'payouts', 'label' => 'Retraits', 'icon' => '💸', 'url' => '/professor/payouts'],
    ['id' => 'live-sessions', 'label' => 'Sessions live', 'icon' => '🎥', 'url' => '/professor/live-sessions'],
    ['id' => 'messages', 'label' => 'Messages', 'icon' => '💬', 'url' => '/messages'],
    ['id' => 'settings', 'label' => 'Paramètres', 'icon' => '⚙️', 'url' => '/professor/settings'],
];

ob_start(); 
?>

<!-- Stats -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Total Cours</p>
                <p class="text-3xl font-bold text-gray-800"><?= $stats['totalCourses'] ?></p>
            </div>
            <div class="text-3xl">📚</div>
        </div>
        <p class="text-sm text-green-600 mt-2"><?= $stats['publishedCourses'] ?> publiés</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Étudiants</p>
                <p class="text-3xl font-bold text-purple-600"><?= $stats['totalStudents'] ?></p>
            </div>
            <div class="text-3xl">👥</div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Revenus Total</p>
                <p class="text-3xl font-bold text-green-600"><?= format_price($stats['totalRevenue']) ?></p>
            </div>
            <div class="text-3xl">💰</div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Ce mois</p>
                <p class="text-3xl font-bold text-blue-600"><?= format_price($stats['monthlyRevenue']) ?></p>
            </div>
            <div class="text-3xl">📈</div>
        </div>
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-8">
    <!-- Mes cours -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-sm">
            <div class="p-6 border-b flex justify-between items-center">
                <h2 class="text-lg font-semibold">Mes cours</h2>
                <a href="/professor/courses/create" class="gradient-primary text-white px-4 py-2 rounded-lg text-sm font-medium hover:opacity-90 transition">
                    + Nouveau cours
                </a>
            </div>
            <div class="divide-y">
                <?php if (empty($courses)): ?>
                    <div class="p-8 text-center">
                        <div class="text-4xl mb-4">📝</div>
                        <p class="text-gray-500 mb-4">Vous n'avez pas encore créé de cours</p>
                        <a href="/professor/courses/create" class="gradient-primary text-white px-6 py-2 rounded-lg inline-block hover:opacity-90 transition">
                            Créer mon premier cours
                        </a>
                    </div>
                <?php else: ?>
                    <?php foreach (array_slice($courses, 0, 5) as $course): ?>
                        <div class="p-4 flex items-center justify-between hover:bg-gray-50 transition">
                            <div class="flex items-center">
                                <div class="w-16 h-16 rounded-lg bg-purple-100 flex items-center justify-center overflow-hidden">
                                    <?php if ($course['thumbnail_url']): ?>
                                        <img src="<?= asset($course['thumbnail_url']) ?>" alt="" class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <span class="text-2xl">📚</span>
                                    <?php endif; ?>
                                </div>
                                <div class="ml-4">
                                    <h3 class="font-semibold text-gray-800"><?= htmlspecialchars($course['title']) ?></h3>
                                    <div class="flex items-center text-sm text-gray-500 mt-1">
                                        <span class="<?= $course['status'] === 'published' ? 'text-green-600' : 'text-yellow-600' ?>">
                                            <?= $course['status'] === 'published' ? '✅ Publié' : '📝 Brouillon' ?>
                                        </span>
                                        <span class="mx-2">•</span>
                                        <span><?= $course['enrollment_count'] ?? 0 ?> inscrits</span>
                                    </div>
                                </div>
                            </div>
                            <a href="/professor/courses/<?= $course['id'] ?>/edit" class="text-purple-600 hover:text-purple-700">
                                Modifier →
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Inscriptions récentes -->
    <div>
        <div class="bg-white rounded-xl shadow-sm">
            <div class="p-6 border-b">
                <h2 class="text-lg font-semibold">Inscriptions récentes</h2>
            </div>
            <div class="divide-y max-h-96 overflow-y-auto">
                <?php if (empty($recentEnrollments)): ?>
                    <div class="p-6 text-center text-gray-500">
                        <p>Aucune inscription récente</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($recentEnrollments as $enrollment): ?>
                        <div class="p-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center overflow-hidden">
                                    <?php if ($enrollment['student_avatar'] ?? null): ?>
                                        <img src="<?= asset($enrollment['student_avatar']) ?>" alt="" class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <span>👤</span>
                                    <?php endif; ?>
                                </div>
                                <div class="ml-3">
                                    <p class="font-medium text-gray-800"><?= htmlspecialchars($enrollment['student_name'] ?? 'Étudiant') ?></p>
                                    <p class="text-sm text-gray-500"><?= htmlspecialchars($enrollment['course_title']) ?></p>
                                </div>
                            </div>
                            <p class="text-xs text-gray-400 mt-2"><?= format_date($enrollment['enrolled_at']) ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); ?>
<?php include VIEWS_PATH . '/layouts/dashboard.php'; ?>
