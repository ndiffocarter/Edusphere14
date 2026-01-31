<?php 
$title = 'Dashboard Admin';
$pageTitle = 'Administration';
$currentPage = 'dashboard';

$navItems = [
   ['id' => 'dashboard', 'label' => 'Tableau de bord', 'icon' => '📊', 'url' => '/admin/dashboard'],
                ['id' => 'users', 'label' => 'Utilisateurs', 'icon' => '👥', 'url' => '/admin/users'],
                ['id' => 'courses', 'label' => 'Cours', 'icon' => '📚', 'url' => '/admin/courses'],
                ['id' => 'payments', 'label' => 'Paiements', 'icon' => '💳', 'url' => '/admin/payments'],
                ['id' => 'payouts', 'label' => 'Retraits', 'icon' => '💸', 'url' => '/admin/payouts'],
                ['id' => 'refunds', 'label' => 'Remboursements', 'icon' => '↩️', 'url' => '/admin/refunds'],
                ['id' => 'badges', 'label' => 'Badges', 'icon' => '🏆', 'url' => '/admin/badges'],
                ['id' => 'settings', 'label' => 'Paramètres', 'icon' => '⚙️', 'url' => '/admin/settings'],
               ];
ob_start(); 
?>

<!-- Stats principales -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-6 md:mb-8">
    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl shadow-sm p-6 border border-blue-200">
        <div class="flex items-center justify-between mb-3">
            <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center text-white text-2xl shadow-lg">
                👥
            </div>
            <span class="text-xs font-semibold text-blue-700 bg-blue-200 px-2 py-1 rounded-full">Total</span>
        </div>
        <p class="text-sm text-blue-600 font-medium mb-1">Utilisateurs</p>
        <p class="text-3xl font-bold text-blue-900"><?= $stats['totalUsers'] ?></p>
        <p class="text-xs text-blue-600 mt-2">
            <?= $stats['totalStudents'] ?> étudiants • <?= $stats['totalProfessors'] ?> professeurs
        </p>
    </div>

    <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl shadow-sm p-6 border border-purple-200">
        <div class="flex items-center justify-between mb-3">
            <div class="w-12 h-12 bg-purple-600 rounded-lg flex items-center justify-center text-white text-2xl shadow-lg">
                📚
            </div>
            <span class="text-xs font-semibold text-purple-700 bg-purple-200 px-2 py-1 rounded-full"><?= $stats['publishedCourses'] ?> publiés</span>
        </div>
        <p class="text-sm text-purple-600 font-medium mb-1">Cours</p>
        <p class="text-3xl font-bold text-purple-900"><?= $stats['totalCourses'] ?></p>
        <div class="mt-2 flex items-center text-xs text-purple-600">
            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z" clip-rule="evenodd"/>
            </svg>
            +<?= $stats['publishedCourses'] ?> actifs
        </div>
    </div>

    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl shadow-sm p-6 border border-green-200">
        <div class="flex items-center justify-between mb-3">
            <div class="w-12 h-12 bg-green-600 rounded-lg flex items-center justify-center text-white text-2xl shadow-lg">
                💰
            </div>
            <span class="text-xs font-semibold text-green-700 bg-green-200 px-2 py-1 rounded-full">Revenus</span>
        </div>
        <p class="text-sm text-green-600 font-medium mb-1">Revenus totaux</p>
        <p class="text-3xl font-bold text-green-900"><?= format_price($stats['totalRevenue']) ?></p>
        <div class="mt-2 flex items-center text-xs text-green-600">
            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M3.293 9.707a1 1 0 010-1.414l6-6a1 1 0 011.414 0l6 6a1 1 0 01-1.414 1.414L11 5.414V17a1 1 0 11-2 0V5.414L4.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
            Performance stable
        </div>
    </div>

    <div class="bg-gradient-to-br from-amber-50 to-amber-100 rounded-xl shadow-sm p-6 border border-amber-200">
        <div class="flex items-center justify-between mb-3">
            <div class="w-12 h-12 bg-amber-600 rounded-lg flex items-center justify-center text-white text-2xl shadow-lg">
                📈
            </div>
            <span class="text-xs font-semibold text-amber-700 bg-amber-200 px-2 py-1 rounded-full">15%</span>
        </div>
        <p class="text-sm text-amber-600 font-medium mb-1">Commissions</p>
        <p class="text-3xl font-bold text-amber-900"><?= format_price($stats['totalCommission']) ?></p>
        <p class="text-xs text-amber-600 mt-2">
            Ce mois: <?= format_price($stats['monthlyCommission']) ?>
        </p>
    </div>
</div>

<!-- Alertes -->
<?php if ($stats['pendingPayoutsCount'] > 0): ?>
<div class="bg-gradient-to-r from-yellow-50 to-orange-50 border-l-4 border-yellow-500 rounded-xl p-4 md:p-6 mb-6 md:mb-8 shadow-sm">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-start">
            <div class="flex-shrink-0 w-10 h-10 bg-yellow-500 rounded-lg flex items-center justify-center text-white text-xl mr-4">
                ⚠️
            </div>
            <div>
                <p class="font-bold text-yellow-900 text-base md:text-lg">
                    <?= $stats['pendingPayoutsCount'] ?> demande(s) de versement en attente
                </p>
                <p class="text-sm text-yellow-700 mt-1">
                    Montant total: <span class="font-semibold"><?= format_price($stats['pendingPayoutsAmount']) ?></span>
                </p>
            </div>
        </div>
        <a href="/admin/payouts" class="inline-flex items-center justify-center px-6 py-3 bg-yellow-500 text-white rounded-lg font-medium hover:bg-yellow-600 transition shadow-md hover:shadow-lg text-sm md:text-base whitespace-nowrap">
            Traiter maintenant
            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
            </svg>
        </a>
    </div>
</div>
<?php endif; ?>


<!-- Top Professeurs et Étudiants -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">
    <!-- Top Professeurs -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-900 flex items-center">
                <svg class="w-6 h-6 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                Top Professeurs
            </h2>
            <span class="text-sm text-gray-500">Par nombre de cours</span>
        </div>

        <div class="space-y-4">
            <?php if (!empty($topProfessors)): ?>
                <?php foreach ($topProfessors as $index => $professor): ?>
                    <div class="flex items-center p-4 bg-gradient-to-r from-purple-50 to-blue-50 rounded-lg hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-center w-8 h-8 rounded-full bg-purple-600 text-white font-bold text-sm mr-4">
                            <?= $index + 1 ?>
                        </div>
                        <img src="/assets/default-avatar.jpg" 
                             alt="<?= htmlspecialchars($professor['full_name']) ?>" 
                             class="w-12 h-12 rounded-full object-cover border-2 border-white shadow-md mr-4">
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900 truncate"><?= htmlspecialchars($professor['full_name']) ?></h3>
                            <p class="text-sm text-gray-600 truncate"><?= htmlspecialchars($professor['email']) ?></p>
                        </div>
                        <div class="flex flex-col items-end ml-4">
                            <div class="flex items-center text-purple-600 font-bold text-lg">
                                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                                <?= $professor['course_count'] ?>
                            </div>
                            <p class="text-xs text-gray-500"><?= $professor['total_students'] ?? 0 ?> étudiants</p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-8 text-gray-500">
                    <p>Aucun professeur n'a encore publié de cours</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Top Étudiants -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-900 flex items-center">
                <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                Top Étudiants
            </h2>
            <span class="text-sm text-gray-500">Par nombre de cours</span>
        </div>

        <div class="space-y-4">
            <?php if (!empty($topStudents)): ?>
                <?php foreach ($topStudents as $index => $student): ?>
                    <div class="flex items-center p-4 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-center w-8 h-8 rounded-full bg-blue-600 text-white font-bold text-sm mr-4">
                            <?= $index + 1 ?>
                        </div>
                        <img src="/assets/default-avatar.jpg" 
                             alt="<?= htmlspecialchars($student['full_name']) ?>" 
                             class="w-12 h-12 rounded-full object-cover border-2 border-white shadow-md mr-4">
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900 truncate"><?= htmlspecialchars($student['full_name']) ?></h3>
                            <p class="text-sm text-gray-600 truncate"><?= htmlspecialchars($student['email']) ?></p>
                        </div>
                        <div class="flex flex-col items-end ml-4">
                            <div class="flex items-center text-blue-600 font-bold text-lg">
                                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <?= $student['enrolled_count'] ?>
                            </div>
                            <div class="flex items-center text-xs mt-1">
                                <span class="text-gray-500 mr-2">Progression:</span>
                                <span class="font-medium text-blue-600"><?= round($student['avg_progress'] ?? 0) ?>%</span>
                            </div>
                            <p class="text-xs text-green-600 mt-1"><?= $student['completed_count'] ?> terminés</p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-8 text-gray-500">
                    <p>Aucun étudiant inscrit pour le moment</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>



<!-- Liens rapides avec design amélioré -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6">
    <a href="/admin/users" class="group bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl shadow-sm p-6 hover:shadow-xl transition-all duration-300 border border-blue-200 hover:border-blue-300">
        <div class="flex items-center">
            <div class="w-14 h-14 rounded-xl bg-blue-600 flex items-center justify-center text-2xl shadow-lg group-hover:scale-110 transition-transform duration-300">
                👥
            </div>
            <div class="ml-4 flex-1">
                <h3 class="font-bold text-gray-900 group-hover:text-blue-600 transition text-base md:text-lg">Gérer les utilisateurs</h3>
                <p class="text-sm text-gray-600 mt-1">Rôles, permissions, suppressions</p>
            </div>
            <svg class="w-6 h-6 text-gray-400 group-hover:text-blue-600 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </div>
    </a>

    <a href="/admin/courses" class="group bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl shadow-sm p-6 hover:shadow-xl transition-all duration-300 border border-purple-200 hover:border-purple-300">
        <div class="flex items-center">
            <div class="w-14 h-14 rounded-xl bg-purple-600 flex items-center justify-center text-2xl shadow-lg group-hover:scale-110 transition-transform duration-300">
                📚
            </div>
            <div class="ml-4 flex-1">
                <h3 class="font-bold text-gray-900 group-hover:text-purple-600 transition text-base md:text-lg">Gérer les cours</h3>
                <p class="text-sm text-gray-600 mt-1">Modération, statuts, catégories</p>
            </div>
            <svg class="w-6 h-6 text-gray-400 group-hover:text-purple-600 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </div>
    </a>

    <a href="/admin/settings" class="group bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl shadow-sm p-6 hover:shadow-xl transition-all duration-300 border border-gray-200 hover:border-gray-300">
        <div class="flex items-center">
            <div class="w-14 h-14 rounded-xl bg-gray-700 flex items-center justify-center text-2xl shadow-lg group-hover:scale-110 transition-transform duration-300">
                ⚙️
            </div>
            <div class="ml-4 flex-1">
                <h3 class="font-bold text-gray-900 group-hover:text-gray-700 transition text-base md:text-lg">Paramètres</h3>
                <p class="text-sm text-gray-600 mt-1">Commission, PayPal, configuration</p>
            </div>
            <svg class="w-6 h-6 text-gray-400 group-hover:text-gray-700 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </div>
    </a>
</div>




<?php $content = ob_get_clean(); ?>
<?php include VIEWS_PATH . '/layouts/dashboard.php'; ?>
