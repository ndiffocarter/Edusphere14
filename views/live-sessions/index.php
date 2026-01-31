<?php $this->layout('layouts.dashboard', ['title' => 'Sessions Live']); ?>

<div class="container mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold">Sessions Live</h1>
            <p class="text-gray-600">Participez à des sessions en direct avec vos professeurs</p>
        </div>
    </div>

    <!-- Sessions à venir -->
    <section class="mb-12">
        <h2 class="text-lg font-semibold mb-4 flex items-center">
            <span class="w-3 h-3 bg-green-500 rounded-full mr-2 animate-pulse"></span>
            Sessions à venir
        </h2>

        <?php if (empty($sessions)): ?>
            <div class="bg-white rounded-xl p-8 text-center border">
                <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                </svg>
                <h3 class="text-lg font-medium text-gray-900">Aucune session programmée</h3>
                <p class="text-gray-500 mt-1">Revenez bientôt pour découvrir les prochaines sessions live</p>
            </div>
        <?php else: ?>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($sessions as $session): ?>
                    <?php 
                        $isRegistered = in_array($session['id'], $registeredIds);
                        $scheduledTime = strtotime($session['scheduled_at']);
                        $isLive = $session['status'] === 'live';
                        $canJoin = $isLive || (time() >= $scheduledTime - 600);
                    ?>
                    <div class="bg-white rounded-xl border overflow-hidden hover:shadow-lg transition-all">
                        <div class="p-6">
                            <!-- Status badge -->
                            <?php if ($isLive): ?>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 mb-3">
                                    <span class="w-2 h-2 bg-red-500 rounded-full mr-2 animate-pulse"></span>
                                    En direct
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mb-3">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <?= date('d/m à H:i', $scheduledTime) ?>
                                </span>
                            <?php endif; ?>

                            <h3 class="font-semibold text-lg mb-2"><?= htmlspecialchars($session['title']) ?></h3>
                            
                            <?php if ($session['description']): ?>
                                <p class="text-gray-600 text-sm mb-4 line-clamp-2"><?= htmlspecialchars($session['description']) ?></p>
                            <?php endif; ?>

                            <div class="flex items-center text-sm text-gray-500 mb-4">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <?= $session['duration_minutes'] ?> minutes
                            </div>

                            <!-- Actions -->
                            <div class="flex space-x-2">
                                <?php if ($canJoin && $isRegistered): ?>
                                    <a href="/live-sessions/<?= $session['id'] ?>/join" 
                                       class="flex-1 bg-green-600 text-white py-2 rounded-lg font-medium text-center hover:bg-green-700 transition-all">
                                        Rejoindre
                                    </a>
                                <?php elseif ($isRegistered): ?>
                                    <button onclick="unregisterSession('<?= $session['id'] ?>')"
                                            class="flex-1 bg-gray-200 text-gray-700 py-2 rounded-lg font-medium hover:bg-gray-300 transition-all">
                                        Inscrit ✓
                                    </button>
                                <?php else: ?>
                                    <button onclick="registerSession('<?= $session['id'] ?>')"
                                            class="flex-1 bg-blue-600 text-white py-2 rounded-lg font-medium hover:bg-blue-700 transition-all">
                                        S'inscrire
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>

<script>
async function registerSession(sessionId) {
    try {
        const response = await fetch(`/api/live-sessions/${sessionId}/register`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': '<?= csrf_token() ?>'
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            window.location.reload();
        } else {
            alert(data.error || 'Une erreur est survenue');
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

async function unregisterSession(sessionId) {
    if (!confirm('Voulez-vous vous désinscrire de cette session ?')) return;
    
    try {
        const response = await fetch(`/api/live-sessions/${sessionId}/unregister`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': '<?= csrf_token() ?>'
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            window.location.reload();
        }
    } catch (error) {
        console.error('Error:', error);
    }
}
</script>
