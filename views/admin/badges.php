<?php
/**
 * Vue Admin Badges - AVEC FONTAWESOME
 * Edusphere - Plateforme E-Learning
 */

$title = 'Gestion des Badges - Admin - Edusphere';
$pageTitle = 'Gestion des Badges';
$currentPage = 'badges';

function getRequirementLabel($type) {
    $labels = [
        'enrollments' => 'Inscriptions',
        'completions' => 'Cours complétés',
        'quizzes_passed' => 'Quiz réussis',
        'reviews' => 'Avis',
        'points' => 'Points',
        'streak' => 'Jours consécutifs',
        'first_course' => 'Premier cours',
        'first_completion' => 'Première complétion',
        'first_quiz' => 'Premier quiz',
        'live_sessions' => 'Sessions live'
    ];
    return $labels[$type] ?? $type;
}

// Fonction pour valider et afficher les icônes FontAwesome
function displayBadgeIcon($icon) {
    if (empty($icon)) {
        return 'fas fa-award';
    }
    // Si c'est déjà une classe FontAwesome, la retourner
    if (strpos($icon, 'fa-') !== false || strpos($icon, 'fas ') !== false || strpos($icon, 'far ') !== false) {
        return $icon;
    }
    // Sinon, retourner l'icône par défaut
    return 'fas fa-award';
}

ob_start();
?>

<!-- Import FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 md:mb-8 gap-4">
    <div>
        <h1 class="text-xl md:text-2xl font-bold text-gray-900">🏆 Gestion des Badges</h1>
        <p class="text-sm md:text-base text-gray-600">Créez et gérez les badges de gamification</p>
    </div>
    <button onclick="openModal('create')" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Nouveau badge
    </button>
</div>

<?php if ($success = flash('success')): ?>
<div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 text-sm">
    <?= htmlspecialchars($success) ?>
</div>
<?php endif; ?>

<?php if ($error = flash('error')): ?>
<div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 text-sm">
    <?= htmlspecialchars($error) ?>
</div>
<?php endif; ?>

<!-- Statistiques -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-6 mb-6 md:mb-8">
    <div class="bg-white rounded-xl shadow-sm p-4 md:p-6 border border-gray-100">
        <div class="text-xs md:text-sm text-gray-500 mb-1">Total badges</div>
        <div class="text-2xl md:text-3xl font-bold text-gray-900"><?= count($badges ?? []) ?></div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-4 md:p-6 border border-gray-100">
        <div class="text-xs md:text-sm text-gray-500 mb-1">Badges attribués</div>
        <div class="text-2xl md:text-3xl font-bold text-green-600"><?= $totalAwarded ?? 0 ?></div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-4 md:p-6 border border-gray-100">
        <div class="text-xs md:text-sm text-gray-500 mb-1">Utilisateurs</div>
        <div class="text-2xl md:text-3xl font-bold text-blue-600"><?= $usersWithBadges ?? 0 ?></div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-4 md:p-6 border border-gray-100">
        <div class="text-xs md:text-sm text-gray-500 mb-1">Points distribués</div>
        <div class="text-2xl md:text-3xl font-bold text-purple-600"><?= number_format($totalPoints ?? 0) ?></div>
    </div>
</div>

<!-- Liste des badges par catégorie -->
<?php 
$categories = [
    'bronze' => ['name' => 'Bronze', 'color' => 'amber', 'bg' => 'bg-amber-100', 'text' => 'text-amber-700'],
    'silver' => ['name' => 'Argent', 'color' => 'gray', 'bg' => 'bg-gray-200', 'text' => 'text-gray-700'],
    'gold' => ['name' => 'Or', 'color' => 'yellow', 'bg' => 'bg-yellow-100', 'text' => 'text-yellow-700'],
    'platinum' => ['name' => 'Platine', 'color' => 'purple', 'bg' => 'bg-purple-100', 'text' => 'text-purple-700'],
    'engagement' => ['name' => 'Engagement', 'color' => 'blue', 'bg' => 'bg-blue-100', 'text' => 'text-blue-700'],
    'achievement' => ['name' => 'Accomplissement', 'color' => 'green', 'bg' => 'bg-green-100', 'text' => 'text-green-700'],
    'special' => ['name' => 'Spécial', 'color' => 'pink', 'bg' => 'bg-pink-100', 'text' => 'text-pink-700']
];

$badgesByCategory = [];
foreach (($badges ?? []) as $badge) {
    $cat = $badge['category'] ?? 'bronze';
    $badgesByCategory[$cat][] = $badge;
}
?>

<?php foreach ($categories as $catKey => $catInfo): ?>
    <?php if (!empty($badgesByCategory[$catKey])): ?>
        <div class="mb-6 md:mb-8">
            <h2 class="text-base md:text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                <span class="w-3 h-3 rounded-full <?= $catInfo['bg'] ?>"></span>
                <?= $catInfo['name'] ?>
                <span class="text-xs md:text-sm font-normal text-gray-500">(<?= count($badgesByCategory[$catKey]) ?>)</span>
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php foreach ($badgesByCategory[$catKey] as $badge): ?>
                    <div class="bg-white rounded-xl shadow-sm p-4 hover:shadow-md transition border border-gray-100">
                        <div class="flex items-start justify-between">
                            <div class="flex items-center gap-3 flex-1 min-w-0">
                                <!-- ICÔNE FONTAWESOME -->
                                <div class="w-12 h-12 rounded-xl <?= $catInfo['bg'] ?> flex items-center justify-center flex-shrink-0 shadow-sm text-2xl <?= $catInfo['text'] ?>">
                                    <i class="<?= displayBadgeIcon($badge['icon']) ?>"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-semibold text-gray-900 text-sm truncate"><?= htmlspecialchars($badge['name']) ?></h3>
                                    <p class="text-xs text-gray-500 truncate"><?= htmlspecialchars($badge['description'] ?? '') ?></p>
                                </div>
                            </div>
                            <div class="flex gap-1 ml-2 flex-shrink-0">
                                <button onclick='openModal("edit", <?= json_encode($badge, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)' 
                                        class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </button>
                                <button onclick="deleteBadge('<?= htmlspecialchars($badge['id']) ?>')" 
                                        class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="mt-3 flex items-center justify-between text-xs">
                            <span class="text-gray-500">
                                <?= getRequirementLabel($badge['requirement_type'] ?? '') ?>: 
                                <strong><?= $badge['requirement_value'] ?? 0 ?></strong>
                            </span>
                            <span class="bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full font-medium">
                                +<?= $badge['points'] ?? 0 ?> pts
                            </span>
                        </div>
                        <div class="mt-2 text-xs text-gray-400">
                            <?= $badge['awarded_count'] ?? 0 ?> utilisateur(s)
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
<?php endforeach; ?>

<?php if (empty($badges)): ?>
    <div class="bg-white rounded-xl shadow-sm p-8 md:p-12 text-center border border-gray-100">
        <div class="text-5xl md:text-6xl mb-4">🏆</div>
        <h3 class="text-base md:text-lg font-medium text-gray-900 mb-2">Aucun badge créé</h3>
        <p class="text-sm text-gray-500 mb-4">Créez votre premier badge pour motiver vos utilisateurs</p>
        <button onclick="openModal('create')" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm">
            Créer un badge
        </button>
    </div>
<?php endif; ?>

<!-- Modal Création/Édition -->
<div id="badgeModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
        <div class="p-4 md:p-6 border-b border-gray-200 sticky top-0 bg-white z-10">
            <h2 id="modalTitle" class="text-lg md:text-xl font-bold text-gray-900">Nouveau badge</h2>
        </div>
        <form id="badgeForm" method="POST" class="p-4 md:p-6 space-y-4">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="badge_id" id="badge_id">
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom *</label>
                    <input type="text" name="name" id="badge_name" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Icône FontAwesome</label>
                    <input type="text" name="icon" id="badge_icon" placeholder="fas fa-trophy" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm"
                           title="Exemple: fas fa-trophy, fas fa-star, fas fa-medal">
                    <p class="text-xs text-gray-500 mt-1">
                        <a href="https://fontawesome.com/icons" target="_blank" class="text-blue-600 hover:underline">
                            Voir les icônes →
                        </a>
                    </p>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea name="description" id="badge_description" rows="2"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie *</label>
                    <select name="category" id="badge_category" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                        <option value="bronze">Bronze</option>
                        <option value="silver">Argent</option>
                        <option value="gold">Or</option>
                        <option value="platinum">Platine</option>
                        <option value="engagement">Engagement</option>
                        <option value="achievement">Accomplissement</option>
                        <option value="special">Spécial</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Points *</label>
                    <input type="number" name="points" id="badge_points" min="0" value="10" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Type d'objectif *</label>
                    <select name="requirement_type" id="badge_requirement_type" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                        <option value="enrollments">Inscriptions à des cours</option>
                        <option value="completions">Cours complétés</option>
                        <option value="quizzes_passed">Quiz réussis</option>
                        <option value="reviews">Avis écrits</option>
                        <option value="points">Points accumulés</option>
                        <option value="streak">Jours consécutifs</option>
                        <option value="first_course">Premier cours</option>
                        <option value="first_completion">Première complétion</option>
                        <option value="first_quiz">Premier quiz réussi</option>
                        <option value="live_sessions">Sessions live</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Valeur requise *</label>
                    <input type="number" name="requirement_value" id="badge_requirement_value" min="1" value="1" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                </div>
            </div>

            <!-- Prévisualisation de l'icône -->
            <div class="bg-gray-50 rounded-lg p-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Prévisualisation</label>
                <div class="flex items-center justify-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-xl flex items-center justify-center text-3xl text-blue-600">
                        <i id="iconPreview" class="fas fa-award"></i>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                <button type="button" onclick="closeModal()" 
                        class="px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg text-sm transition">
                    Annuler
                </button>
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm transition">
                    Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Prévisualisation de l'icône
document.getElementById('badge_icon')?.addEventListener('input', function(e) {
    const iconClass = e.target.value || 'fas fa-award';
    document.getElementById('iconPreview').className = iconClass;
});

function openModal(mode, badge = null) {
    const modal = document.getElementById('badgeModal');
    const form = document.getElementById('badgeForm');
    const title = document.getElementById('modalTitle');
    
    if (mode === 'edit' && badge) {
        title.textContent = 'Modifier le badge';
        form.action = '/admin/badges/' + badge.id;
        document.getElementById('badge_id').value = badge.id;
        document.getElementById('badge_name').value = badge.name || '';
        document.getElementById('badge_icon').value = badge.icon || 'fas fa-award';
        document.getElementById('badge_description').value = badge.description || '';
        document.getElementById('badge_category').value = badge.category || 'bronze';
        document.getElementById('badge_points').value = badge.points || 10;
        document.getElementById('badge_requirement_type').value = badge.requirement_type || 'enrollments';
        document.getElementById('badge_requirement_value').value = badge.requirement_value || 1;
        
        // Mettre à jour la prévisualisation
        document.getElementById('iconPreview').className = badge.icon || 'fas fa-award';
    } else {
        title.textContent = 'Nouveau badge';
        form.action = '/admin/badges';
        form.reset();
        document.getElementById('badge_id').value = '';
        document.getElementById('badge_icon').value = 'fas fa-award';
        document.getElementById('badge_points').value = 10;
        document.getElementById('badge_requirement_value').value = 1;
        document.getElementById('iconPreview').className = 'fas fa-award';
    }
    
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeModal() {
    const modal = document.getElementById('badgeModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function deleteBadge(id) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce badge ? Cette action est irréversible.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/admin/badges/' + id + '/delete';
        form.innerHTML = '<input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">';
        document.body.appendChild(form);
        form.submit();
    }
}

// Fermer le modal avec Escape
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeModal();
});

// Fermer le modal en cliquant à l'extérieur
document.getElementById('badgeModal')?.addEventListener('click', e => {
    if (e.target === e.currentTarget) closeModal();
});
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/dashboard.php';
?>