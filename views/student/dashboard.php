<?php 
$title = 'Mon Dashboard';
$pageTitle = 'Tableau de bord';
$currentPage = 'dashboard';

$navItems = [
     ['id' => 'dashboard', 'label' => 'Tableau de bord', 'icon' => '📊', 'url' => '/student/dashboard'],
                ['id' => 'courses', 'label' => 'Mes cours', 'icon' => '📚', 'url' => '/student/courses'],
                ['id' => 'live-sessions', 'label' => 'Sessions live', 'icon' => '🎥', 'url' => '/student/live-sessions'],
                ['id' => 'payments', 'label' => 'Paiements', 'icon' => '💳', 'url' => '/student/payments'],
                ['id' => 'certificates', 'label' => 'Certificats', 'icon' => '🎓', 'url' => '/certificates'],
                ['id' => 'badges', 'label' => 'Badges', 'icon' => '🏆', 'url' => '/badges'],
                ['id' => 'messages', 'label' => 'Messages', 'icon' => '💬', 'url' => '/messages'],
                ['id' => 'settings', 'label' => 'Paramètres', 'icon' => '⚙️', 'url' => '/student/settings'],
            ];

// CORRECTION: Fonction pour valider et gérer les icônes de badges
function validateBadgeIcon($icon) {
    if (empty($icon) || $icon == '?') {
        return 'fas fa-award'; // Icône par défaut
    }
    // Si c'est déjà une classe CSS FontAwesome, la retourner
    if (strpos($icon, 'fa-') !== false || strpos($icon, 'fas ') !== false) {
        return $icon;
    }
    // Sinon, retourner l'icône par défaut
    return 'fas fa-award';
}

ob_start(); 
?>

<!-- Import FontAwesome pour les icônes de badges -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Nouveaux badges -->
<?php if (!empty($newBadges)): ?>
    <div class="mb-6 bg-yellow-50 border border-yellow-200 rounded-xl p-4">
        <div class="flex items-center">
            <span class="text-2xl mr-3">🎉</span>
            <div>
                <p class="font-semibold text-yellow-800">Félicitations ! Vous avez gagné des badges :</p>
                <div class="flex gap-2 mt-2 flex-wrap">
                    <?php foreach ($newBadges as $badge): ?>
                        <span class="bg-yellow-100 px-3 py-1 rounded-full text-sm flex items-center gap-2">
                            <i class="<?= validateBadgeIcon($badge['icon']) ?>"></i>
                            <?= htmlspecialchars($badge['name']) ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Stats -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Cours inscrits</p>
                <p class="text-3xl font-bold text-gray-800"><?= $totalEnrollments ?></p>
            </div>
            <div class="text-3xl">📚</div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">En cours</p>
                <p class="text-3xl font-bold text-purple-600"><?= $inProgressCount ?></p>
            </div>
            <div class="text-3xl">📖</div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Terminés</p>
                <p class="text-3xl font-bold text-green-600"><?= $completedCount ?></p>
            </div>
            <div class="text-3xl">✅</div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Points</p>
                <p class="text-3xl font-bold text-yellow-600"><?= $points ?></p>
            </div>
            <div class="text-3xl">⭐</div>
        </div>
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-8">
    <!-- Cours en cours -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-sm">
            <div class="p-6 border-b flex justify-between items-center">
                <h2 class="text-lg font-semibold">Mes cours récents</h2>
                <a href="/student/courses" class="text-purple-600 hover:text-purple-700 text-sm font-medium">Voir tout →</a>
            </div>
            <div class="divide-y">
                <?php if (empty($enrollments)): ?>
                    <div class="p-8 text-center">
                        <div class="text-4xl mb-4">📚</div>
                        <p class="text-gray-500 mb-4">Vous n'êtes inscrit à aucun cours</p>
                        <a href="/courses" class="gradient-primary text-white px-6 py-2 rounded-lg inline-block hover:opacity-90 transition">
                            Explorer les cours
                        </a>
                    </div>
                <?php else: ?>
                    <?php foreach ($enrollments as $enrollment): ?>
                        <a href="/student/courses/<?= $enrollment['course_id'] ?>/learn" class="block p-4 hover:bg-gray-50 transition">
                            <div class="flex items-center">
                                <div class="w-16 h-16 rounded-lg bg-purple-100 flex items-center justify-center overflow-hidden flex-shrink-0">
                                    <?php if (!empty($enrollment['thumbnail_url'])): ?>
                                        <?php
                                        // CORRECTION: Gestion correcte du chemin d'image
                                        $thumbnailUrl = $enrollment['thumbnail_url'];
                                        if (strpos($thumbnailUrl, 'uploads/') === 0) {
                                            $thumbnailUrl = '/' . $thumbnailUrl;
                                        } elseif (strpos($thumbnailUrl, '/') !== 0 && strpos($thumbnailUrl, 'http') !== 0) {
                                            $thumbnailUrl = '/uploads/' . $thumbnailUrl;
                                        }
                                        ?>
                                        <img src="<?= htmlspecialchars($thumbnailUrl) ?>" 
                                             alt="<?= htmlspecialchars($enrollment['title']) ?>" 
                                             class="w-full h-full object-cover"
                                             onerror="this.onerror=null; this.parentElement.innerHTML='<span class=\'text-2xl\'>📚</span>';">
                                    <?php else: ?>
                                        <span class="text-2xl">📚</span>
                                    <?php endif; ?>
                                </div>
                                <div class="ml-4 flex-1">
                                    <h3 class="font-semibold text-gray-800"><?= htmlspecialchars($enrollment['title']) ?></h3>
                                    <p class="text-sm text-gray-500"><?= htmlspecialchars($enrollment['professor_name'] ?? 'Professeur') ?></p>
                                    <div class="mt-2">
                                        <div class="flex items-center justify-between text-sm mb-1">
                                            <span class="text-gray-500"><?= $enrollment['completed_lessons'] ?? 0 ?>/<?= $enrollment['total_lessons'] ?? 0 ?> leçons</span>
                                            <span class="font-semibold text-purple-600"><?= $enrollment['progress'] ?? 0 ?>%</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="gradient-primary h-2 rounded-full" style="width: <?= $enrollment['progress'] ?? 0 ?>%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Niveau et progression -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold mb-4">Votre niveau</h3>
            <div class="text-center mb-4">
                <div class="inline-block px-4 py-2 rounded-full text-white font-semibold" style="background-color: <?= $level['current']['color'] ?>">
                    <?= $level['current']['name'] ?>
                </div>
            </div>
            <?php if ($level['next']): ?>
                <div class="text-sm text-gray-500 text-center mb-2">
                    Prochain niveau: <?= $level['next']['name'] ?>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-3">
                    <div class="h-3 rounded-full transition-all" style="width: <?= $level['progress'] ?>%; background-color: <?= $level['next']['color'] ?>"></div>
                </div>
                <div class="text-xs text-gray-500 text-center mt-1"><?= $level['progress'] ?>%</div>
            <?php else: ?>
                <p class="text-center text-gray-500 text-sm">Niveau maximum atteint ! 🏆</p>
            <?php endif; ?>
        </div>

        <!-- CORRECTION: Badges avec icônes CSS FontAwesome -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold mb-4">Mes badges (<?= count($badges) ?>)</h3>
            <?php if (empty($badges)): ?>
                <p class="text-gray-500 text-sm">Aucun badge pour le moment. Continuez à apprendre !</p>
            <?php else: ?>
                <div class="flex flex-wrap gap-2">
                    <?php foreach ($badges as $badge): ?>
                        <div class="w-12 h-12 rounded-full bg-gradient-to-br from-purple-100 to-blue-100 flex items-center justify-center text-xl shadow-sm hover:shadow-md transition-all" 
                             title="<?= htmlspecialchars($badge['name']) ?>">
                            <i class="<?= validateBadgeIcon($badge['icon']) ?> text-purple-600"></i>
                        </div>
                    <?php endforeach; ?>
                </div>
                <a href="/badges" class="block mt-4 text-center text-purple-600 hover:text-purple-700 text-sm font-medium">
                    Voir tous mes badges →
                </a>
            <?php endif; ?>
        </div>

        <!-- Classement -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold mb-4">Classement 🏆</h3>
            <div class="space-y-3">
                <?php foreach (array_slice($leaderboard, 0, 5) as $index => $user): ?>
                    <div class="flex items-center <?= $user['id'] === current_user()['id'] ? 'bg-purple-50 -mx-2 px-2 py-1 rounded' : '' ?>">
                        <span class="w-6 text-center font-bold text-gray-400"><?= $index + 1 ?></span>
                        <div class="w-8 h-8 rounded-full bg-purple-100 flex items-center justify-center ml-2 overflow-hidden">
                            <?php if ($user['avatar_url']): ?>
                                <img src="<?= asset($user['avatar_url']) ?>" alt="" class="w-full h-full object-cover">
                            <?php else: ?>
                                <span class="text-sm">👤</span>
                            <?php endif; ?>
                        </div>
                        <span class="ml-2 flex-1 text-sm truncate"><?= htmlspecialchars($user['full_name'] ?? 'Utilisateur') ?></span>
                        <span class="text-sm font-semibold text-purple-600"><?= $user['total_points'] ?> pts</span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); ?>
<?php include VIEWS_PATH . '/layouts/dashboard.php'; ?>