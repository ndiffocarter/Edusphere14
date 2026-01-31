<?php
/**
 * Page Sessions Live Étudiant
 * Edusphere - Plateforme E-Learning
 */
$title = 'Sessions Live';
$pageTitle = 'Sessions Live';
$currentPage = 'live-sessions';
ob_start();
?>

<div class="p-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Sessions Live</h1>
        <p class="text-gray-600">Sessions en direct et à venir pour vos cours</p>
    </div>

    <!-- Tabs -->
    <div class="flex gap-4 mb-8 border-b">
        <button class="px-4 py-2 border-b-2 border-purple-600 text-purple-600 font-medium" data-tab="upcoming">
            À venir
        </button>
        <button class="px-4 py-2 border-b-2 border-transparent text-gray-600 hover:text-gray-900" data-tab="registered">
            Mes inscriptions
        </button>
        <button class="px-4 py-2 border-b-2 border-transparent text-gray-600 hover:text-gray-900" data-tab="past">
            Passées
        </button>
    </div>

    <!-- Liste des sessions -->
    <?php if (empty($sessions)): ?>
        <div class="bg-white rounded-2xl border p-12 text-center">
            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Aucune session disponible</h3>
            <p class="text-gray-600">Les professeurs de vos cours n'ont pas encore programmé de sessions live</p>
        </div>
    <?php else: ?>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($sessions as $session): ?>
                <?php
                $scheduledAt = new DateTime($session['scheduled_at']);
                $now = new DateTime();
                $isUpcoming = $scheduledAt > $now;
                $isLive = $session['status'] === 'live';
                $isRegistered = $session['is_registered'] ?? false;
                ?>
                <div class="bg-white rounded-2xl border overflow-hidden hover:shadow-lg transition">
                    <!-- Image/Video Preview -->
                    <div class="relative h-40 bg-gradient-to-r from-purple-500 to-indigo-600">
                        <?php if ($isLive): ?>
                            <div class="absolute top-3 left-3 flex items-center gap-2 bg-red-500 text-white px-3 py-1 rounded-full text-sm font-medium">
                                <span class="w-2 h-2 bg-white rounded-full animate-pulse"></span>
                                En direct
                            </div>
                        <?php endif; ?>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <svg class="w-16 h-16 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    </div>
                    
                    <div class="p-5">
                        <h3 class="font-semibold text-lg text-gray-900 mb-2">
                            <?= htmlspecialchars($session['title']) ?>
                        </h3>
                        
                        <?php if (!empty($session['description'])): ?>
                            <p class="text-sm text-gray-600 mb-3 line-clamp-2">
                                <?= htmlspecialchars($session['description']) ?>
                            </p>
                        <?php endif; ?>
                        
                        <div class="flex items-center gap-4 text-sm text-gray-500 mb-4">
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <?= $scheduledAt->format('d/m/Y') ?>
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <?= $scheduledAt->format('H:i') ?>
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <?= $session['duration_minutes'] ?? 60 ?> min
                            </span>
                        </div>
                        
                        <div class="flex items-center justify-between pt-4 border-t">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-purple-100 flex items-center justify-center">
                                    <span class="text-sm font-medium text-purple-600">
                                        <?= strtoupper(substr($session['professor_name'] ?? 'P', 0, 1)) ?>
                                    </span>
                                </div>
                                <span class="text-sm text-gray-600"><?= htmlspecialchars($session['professor_name'] ?? 'Professeur') ?></span>
                            </div>
                            
                            <?php if ($isLive): ?>
                                <a href="/student/live-sessions/<?= $session['id'] ?>/join" class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-600 transition flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                    Rejoindre
                                </a>
                            <?php elseif ($isUpcoming): ?>
                                <?php if ($isRegistered): ?>
                                    <button 
                                        onclick="unregister('<?= $session['id'] ?>')"
                                        class="border border-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-50 transition"
                                    >
                                        Se désinscrire
                                    </button>
                                <?php else: ?>
                                    <button 
                                        onclick="register('<?= $session['id'] ?>')"
                                        class="gradient-primary text-white px-4 py-2 rounded-lg text-sm font-medium hover:opacity-90 transition"
                                    >
                                        S'inscrire
                                    </button>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="text-sm text-gray-500">Terminée</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
function register(sessionId) {
    fetch('/api/student/live-sessions/' + sessionId + '/register', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.error || 'Une erreur est survenue');
        }
    });
}

function unregister(sessionId) {
    if (confirm('Êtes-vous sûr de vouloir vous désinscrire de cette session ?')) {
        fetch('/api/student/live-sessions/' + sessionId + '/unregister', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.error || 'Une erreur est survenue');
            }
        });
    }
}
</script>

<?php
$content = ob_get_clean();
include VIEWS_PATH . '/layouts/dashboard.php';
?>
