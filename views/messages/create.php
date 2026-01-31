<?php
$title = 'Nouvelle conversation - Edusphere';
$pageTitle = 'Messagerie';
$currentPage = 'messages';
ob_start();
?>

<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <a href="/messages" class="inline-flex items-center text-sm text-blue-600 font-bold mb-2 hover:text-blue-800 transition">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Retour aux messages
            </a>
            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Nouvelle conversation</h1>
            <p class="text-gray-500">Sélectionnez un membre pour démarrer un échange</p>
        </div>
    </div>

    <!-- Barre de recherche locale -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <div class="relative">
            <input type="text" id="user-search" placeholder="Rechercher par nom..." 
                   class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
    </div>

    <!-- Liste des utilisateurs -->
    <div class="grid sm:grid-cols-2 gap-4" id="users-grid">
        <?php if (empty($users)): ?>
            <div class="col-span-full py-12 text-center bg-white rounded-2xl border border-dashed">
                <p class="text-gray-400 font-medium">Aucun utilisateur disponible pour le moment.</p>
            </div>
        <?php else: ?>
            <?php foreach ($users as $user): ?>
                <a href="/messages/<?= $user['user_id'] ?>" class="user-card bg-white p-4 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md hover:border-blue-200 transition-all group">
                    <div class="flex items-center gap-4">
                        <div class="relative">
                            <img src="<?= asset($user['avatar_url'] ?: 'assets/default-avatar.png') ?>" 
                                 class="w-14 h-14 rounded-full object-cover border-2 border-white shadow-sm group-hover:border-blue-100 transition-all">
                            <span class="absolute bottom-0 right-0 w-3.5 h-3.5 bg-green-500 border-2 border-white rounded-full"></span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-bold text-gray-900 group-hover:text-blue-600 transition truncate"><?= htmlspecialchars($user['full_name']) ?></h3>
                            <span class="inline-block px-2 py-0.5 rounded bg-gray-100 text-[10px] font-bold text-gray-500 uppercase tracking-wider">
                                <?= $user['role'] === 'professor' ? 'Professeur' : 'Étudiant' ?>
                            </span>
                        </div>
                        <div class="text-blue-600 opacity-0 group-hover:opacity-100 transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script>
    document.getElementById('user-search').addEventListener('input', function(e) {
        const query = e.target.value.toLowerCase();
        document.querySelectorAll('.user-card').forEach(card => {
            const name = card.querySelector('h3').innerText.toLowerCase();
            card.style.display = name.includes(query) ? 'block' : 'none';
        });
    });
</script>

<?php
$content = ob_get_clean();
require_once VIEWS_PATH . '/layouts/dashboard.php';
?>