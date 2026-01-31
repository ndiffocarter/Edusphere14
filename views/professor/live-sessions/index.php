<?php
$title = 'Sessions Live - Edusphere';
$pageTitle = 'Gestion des Directs';
$currentPage = 'live-sessions';
ob_start();
?>

<div class="max-w-6xl mx-auto space-y-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Sessions en direct</h1>
            <p class="text-gray-500">Interagissez avec vos étudiants en temps réel</p>
        </div>
        <a href="/professor/live-sessions/create" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-xl font-bold hover:shadow-lg transition-all">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Planifier un Live
        </a>
    </div>

    <!-- Sessions à venir (Cards Grid) -->
    <div class="space-y-4">
        <h2 class="text-lg font-bold text-gray-800">🚀 Prochaines sessions</h2>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php 
            $upcoming = array_filter($sessions ?? [], fn($s) => $s['status'] !== 'ended');
            if (empty($upcoming)): 
            ?>
                <div class="col-span-full py-12 text-center bg-white rounded-2xl border-2 border-dashed">
                    <p class="text-gray-400">Aucun live de prévu. Lancez-vous !</p>
                </div>
            <?php else: ?>
                <?php foreach ($upcoming as $session): ?>
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden hover:shadow-md transition-all">
                        <div class="p-5 space-y-4">
                            <div class="flex justify-between items-start">
                                <?php if($session['status'] === 'live'): ?>
                                    <span class="flex items-center gap-1.5 px-3 py-1 bg-red-100 text-red-600 rounded-full text-[10px] font-bold uppercase">
                                        <span class="w-2 h-2 bg-red-600 rounded-full animate-pulse"></span> En direct
                                    </span>
                                <?php else: ?>
                                    <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-full text-[10px] font-bold uppercase">Programmé</span>
                                <?php endif; ?>
                                <span class="text-xs font-bold text-gray-400"><?= date('d M, H:i', strtotime($session['scheduled_at'])) ?></span>
                            </div>
                            
                            <div>
                                <h3 class="font-bold text-gray-900 line-clamp-1"><?= htmlspecialchars($session['title']) ?></h3>
                                <p class="text-xs text-gray-500 italic mt-1"><?= htmlspecialchars($session['course_title'] ?? 'Session ouverte') ?></p>
                            </div>

                            <div class="flex items-center justify-between pt-4 border-t border-gray-50">
                                <div class="flex items-center text-xs text-gray-500 font-bold">
                                    👤 <?= $session['participant_count'] ?> / <?= $session['max_participants'] ?>
                                </div>
                                <div class="flex gap-2">
                                    <a href="/live-sessions/<?= $session['id'] ?>/join" class="p-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </a>
                                    <button onclick="deleteSession('<?= $session['id'] ?>')" class="p-2 bg-red-50 text-red-500 rounded-lg hover:bg-red-500 hover:text-white transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Sessions Passées (Table) -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-5 border-b border-gray-50 bg-gray-50/50">
            <h2 class="text-sm font-bold uppercase tracking-wider text-gray-500">📜 Historique des sessions</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="text-[10px] font-bold text-gray-400 uppercase bg-gray-50/30">
                    <tr>
                        <th class="px-6 py-4">Titre</th>
                        <th class="px-6 py-4">Date</th>
                        <th class="px-6 py-4">Participants</th>
                        <th class="px-6 py-4">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php 
                    $past = array_filter($sessions ?? [], fn($s) => $s['status'] === 'ended');
                    foreach ($past as $s): 
                    ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-bold text-gray-800"><?= htmlspecialchars($s['title']) ?></td>
                            <td class="px-6 py-4 text-xs text-gray-500"><?= date('d/m/Y', strtotime($s['scheduled_at'])) ?></td>
                            <td class="px-6 py-4 text-xs font-bold text-gray-700"><?= $s['participant_count'] ?></td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 bg-gray-100 text-gray-400 rounded text-[10px] font-bold uppercase">Terminé</span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    async function deleteSession(id) {
        if(!confirm('Supprimer cette session live ?')) return;
        const res = await fetch(`/professor/live-sessions/${id}`, { method: 'DELETE', headers: {'X-CSRF-Token': '<?= csrf_token() ?>'} });
        if(res.ok) location.reload();
    }
</script>

<?php
$content = ob_get_clean();
require_once VIEWS_PATH . '/layouts/dashboard.php';
?>