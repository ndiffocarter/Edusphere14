<?php
$title = 'Messagerie';
$pageTitle = 'Messages';
$currentPage = 'messages';
ob_start();
?>

<div class="bg-white rounded-xl shadow-sm border overflow-hidden" style="height: calc(100vh - 200px); min-height: 500px;">
    <div class="flex h-full">
        <!-- Liste des conversations -->
        <div class="w-full md:w-80 border-r bg-white flex flex-col">
            <div class="p-4 border-b">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-gray-900">Messages</h2>
                    <a href="/messages/new" class="p-2 bg-blue-100 text-blue-600 rounded-full hover:bg-blue-200 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </a>
                </div>
                <div class="relative">
                    <input type="text" 
                           id="search-conversations"
                           placeholder="Rechercher..." 
                           class="w-full pl-10 pr-4 py-2.5 bg-gray-100 rounded-lg focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all border-0">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto">
                <?php if (empty($conversations)): ?>
                    <div class="p-8 text-center">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                        </div>
                        <p class="text-gray-500 mb-3">Aucune conversation</p>
                        <a href="/messages/new" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Nouvelle conversation
                        </a>
                    </div>
                <?php else: ?>
                    <?php foreach ($conversations as $conv): ?>
                        <a href="/messages/<?= $conv['user_id'] ?>" 
                           class="conversation-item flex items-center p-4 hover:bg-gray-50 border-b transition-all <?= ($conv['unread'] ?? 0) > 0 ? 'bg-blue-50' : '' ?>"
                           data-name="<?= strtolower(htmlspecialchars($conv['full_name'] ?? '')) ?>">
                            <div class="relative flex-shrink-0">
                                <?php if (!empty($conv['avatar_url'])): ?>
                                    <img src="<?= $conv['avatar_url'] ?>" 
                                         alt="Avatar"
                                         class="w-12 h-12 rounded-full object-cover">
                                <?php else: ?>
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-purple-500 flex items-center justify-center text-white font-bold">
                                        <?= strtoupper(substr($conv['full_name'] ?? 'U', 0, 1)) ?>
                                    </div>
                                <?php endif; ?>
                                <?php if (($conv['unread'] ?? 0) > 0): ?>
                                    <span class="absolute -top-1 -right-1 bg-blue-600 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center font-medium">
                                        <?= $conv['unread'] ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <div class="ml-3 flex-1 min-w-0">
                                <div class="flex items-center justify-between">
                                    <h3 class="font-medium text-gray-900 truncate"><?= htmlspecialchars($conv['full_name'] ?? 'Utilisateur') ?></h3>
                                    <span class="text-xs text-gray-500 flex-shrink-0 ml-2"><?= date('H:i', strtotime($conv['last_message_at'] ?? 'now')) ?></span>
                                </div>
                                <p class="text-sm text-gray-500 truncate"><?= htmlspecialchars($conv['last_message'] ?? '') ?></p>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Zone de chat (placeholder) -->
        <div class="hidden md:flex flex-1 items-center justify-center bg-gray-50">
            <div class="text-center p-8">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Sélectionnez une conversation</h3>
                <p class="text-gray-500 mb-6">Choisissez une conversation existante ou démarrez-en une nouvelle</p>
                <a href="/messages/new" class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg font-medium hover:from-blue-700 hover:to-purple-700 transition-all">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Nouvelle conversation
                </a>
            </div>
        </div>
    </div>
</div>

<script>
// Search conversations
document.getElementById('search-conversations')?.addEventListener('input', function(e) {
    const query = e.target.value.toLowerCase();
    document.querySelectorAll('.conversation-item').forEach(item => {
        const name = item.dataset.name;
        item.style.display = name.includes(query) ? 'flex' : 'none';
    });
});
</script>

<?php
$content = ob_get_clean();
require_once VIEWS_PATH . '/layouts/dashboard.php';
?>