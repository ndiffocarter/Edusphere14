<?php
/**
 * Vue Liste des Notifications - Design Harmonisé
 * Edusphere - Plateforme E-Learning
 */
$title = 'Notifications - Edusphere';
$pageTitle = 'Mes Notifications';
ob_start();
?>

<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Notifications</h1>
            <p class="text-gray-500">Restez informé de votre activité sur la plateforme.</p>
        </div>
        <?php if (($unreadCount ?? 0) > 0): ?>
            <form action="/api/notifications/read-all" method="POST">
                <?= csrf_field() ?>
                <button type="submit" class="text-sm font-bold text-blue-600 hover:text-blue-800 transition flex items-center gap-1.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Tout marquer comme lu
                </button>
            </form>
        <?php endif; ?>
    </div>

    <!-- Container des Notifications -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <?php if (empty($notifications)): ?>
            <div class="py-20 text-center space-y-4">
                <div class="w-20 h-20 bg-gray-50 text-gray-300 rounded-full flex items-center justify-center mx-auto">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                </div>
                <p class="text-gray-400 font-medium">Vous n'avez aucune notification pour le moment.</p>
            </div>
        <?php else: ?>
            <div class="divide-y divide-gray-50">
                <?php foreach ($notifications as $n): ?>
                    <?php 
                        // Style dynamique selon le type
                        $typeStyles = [
                            'payment' => ['bg' => 'bg-green-50', 'text' => 'text-green-600', 'icon' => '💰'],
                            'enrollment' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-600', 'icon' => '🎓'],
                            'message' => ['bg' => 'bg-purple-50', 'text' => 'text-purple-600', 'icon' => '💬'],
                            'badge' => ['bg' => 'bg-yellow-50', 'text' => 'text-yellow-600', 'icon' => '🏆'],
                            'system' => ['bg' => 'bg-gray-100', 'text' => 'text-gray-600', 'icon' => '⚙️']
                        ];
                        $style = $typeStyles[$n['type']] ?? $typeStyles['system'];
                    ?>
                    <div class="p-5 flex items-start gap-4 hover:bg-gray-50/80 transition group <?= !$n['read'] ? 'bg-blue-50/30' : '' ?>">
                        <div class="w-12 h-12 <?= $style['bg'] ?> rounded-xl flex items-center justify-center text-xl shadow-sm flex-shrink-0">
                            <?= $style['icon'] ?>
                        </div>
                        
                        <div class="flex-1 min-w-0">
                            <div class="flex justify-between items-start gap-2">
                                <h3 class="text-sm font-bold text-gray-900"><?= htmlspecialchars($n['title']) ?></h3>
                                <span class="text-[10px] font-bold text-gray-400 uppercase whitespace-nowrap"><?= date('d M, H:i', strtotime($n['created_at'])) ?></span>
                            </div>
                            <p class="text-sm text-gray-600 mt-0.5 leading-relaxed"><?= htmlspecialchars($n['message']) ?></p>
                            
                            <div class="mt-3 flex items-center gap-3">
                                <?php if(!$n['read']): ?>
                                    <form action="/api/notifications/<?= $n['id'] ?>/read" method="POST">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="text-[10px] font-bold text-blue-600 uppercase tracking-widest hover:underline">Marquer comme lu</button>
                                    </form>
                                <?php endif; ?>
                                <button onclick="deleteNotification('<?= $n['id'] ?>')" class="text-[10px] font-bold text-red-400 uppercase tracking-widest hover:text-red-600">Supprimer</button>
                            </div>
                        </div>

                        <?php if(!$n['read']): ?>
                            <div class="w-2 h-2 bg-blue-600 rounded-full mt-2 flex-shrink-0 animate-pulse"></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    async function deleteNotification(id) {
        if(!confirm('Supprimer cette notification ?')) return;
        const res = await fetch(`/api/notifications/${id}`, { 
            method: 'DELETE', 
            headers: {'X-CSRF-Token': '<?= csrf_token() ?>'} 
        });
        if(res.ok) location.reload();
    }
</script>

<?php
$content = ob_get_clean();
require_once VIEWS_PATH . '/layouts/dashboard.php';
?>