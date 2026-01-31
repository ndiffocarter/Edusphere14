<?php
/**
 * Vue Badges - Edusphere
 * Correction Encodage et Icônes CSS
 */
$title = 'Mes Badges & Récompenses';
$currentPage = 'badges';

// Fonction de secours si l'icône en BD est vide ou corrompue
function validateIcon($icon) {
    if (empty($icon) || $icon == '?') {
        return 'fas fa-award'; // Icône par défaut
    }
    return $icon;
}

ob_start();
?>

<!-- Import FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="max-w-6xl mx-auto space-y-8">
    <!-- Header de Statistiques -->
    <div class="bg-gradient-to-r from-blue-700 to-indigo-800 rounded-3xl p-8 text-white shadow-xl">
        <div class="flex flex-col md:flex-row justify-between items-center gap-6">
            <div>
                <h1 class="text-3xl font-bold mb-2">
    <i class="fas fa-trophy text-yellow-400 mr-2"></i> Mes Récompenses
</h1>
<p class="text-blue-100 font-medium">Accumulez des points et débloquez des badges exclusifs!</p>
            </div>
            <div class="flex gap-10">
                <div class="text-center">
                    <p class="text-4xl font-black text-yellow-400"><?= number_format($totalPoints) ?></p>
                    <p class="text-[10px] font-bold uppercase tracking-widest text-blue-200">Points Total</p>
                </div>
                <div class="text-center">
                    <p class="text-4xl font-black"><?= $earnedCount ?></p>
                    <p class="text-[10px] font-bold uppercase tracking-widest text-blue-200">Badges Acquis</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-8">
        <!-- Liste des Badges -->
        <div class="lg:col-span-2 space-y-6">
            <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                <i class="fas fa-shield-alt text-blue-600"></i> Ma Collection
            </h2>
            
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-6">
                <?php foreach ($badges as $badge): ?>
                    <?php $isEarned = $badge['is_earned']; ?>
                    <div class="relative bg-white p-6 rounded-2xl border-2 transition-all duration-300 group <?= $isEarned ? 'border-blue-500 shadow-md scale-105' : 'border-gray-100 opacity-60 grayscale' ?>">
                        
                        <!-- L'icône CSS -->
                        <div class="flex justify-center mb-4">
                            <div class="w-16 h-16 <?= $isEarned ? 'bg-blue-50 text-blue-600' : 'bg-gray-50 text-gray-400' ?> rounded-2xl flex items-center justify-center text-3xl shadow-inner transition-transform group-hover:rotate-12">
                                <i class="<?= validateIcon($badge['icon']) ?>"></i>
                            </div>
                        </div>

                        <h3 class="font-bold text-gray-900 text-sm text-center mb-1"><?= htmlspecialchars($badge['name']) ?></h3>
                        <p class="text-[10px] text-gray-500 text-center leading-relaxed mb-4 h-8 overflow-hidden"><?= htmlspecialchars($badge['description']) ?></p>
                        
                        <div class="flex justify-center">
                            <span class="text-[10px] font-black px-3 py-1 rounded-full <?= $isEarned ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-400' ?>">
                                + <?= $badge['points'] ?> PTS
                            </span>
                        </div>

                        <?php if ($isEarned): ?>
                            <!-- Badge de validation -->
                            <div class="absolute -top-3 -right-3 bg-green-500 text-white w-8 h-8 rounded-full shadow-lg border-4 border-white flex items-center justify-center">
                                <i class="fas fa-check text-xs"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Sidebar Leaderboard -->
        <div class="space-y-6">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 bg-gray-50 border-b border-gray-100">
                    <h3 class="font-bold text-gray-800 uppercase text-xs tracking-widest flex items-center gap-2">
                        <i class="fas fa-crown text-yellow-500"></i> Top Apprenants
                    </h3>
                </div>
                <div class="p-4 space-y-4">
                    <?php foreach ($leaderboard as $index => $user): ?>
                        <div class="flex items-center gap-4">
                            <span class="font-black text-gray-300 w-4">#<?= $index + 1 ?></span>
                            <img src="<?= asset($user['avatar_url'] ?: 'assets/default-avatar.png') ?>" class="w-10 h-10 rounded-full object-cover border border-gray-100">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-bold text-gray-800 truncate"><?= htmlspecialchars($user['full_name']) ?></p>
                                <p class="text-[10px] text-blue-600 font-bold uppercase"><?= number_format($user['total_points']) ?> pts</p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once VIEWS_PATH . '/layouts/dashboard.php';
?>