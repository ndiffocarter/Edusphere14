<?php $this->layout('layouts.dashboard', ['title' => 'Conversation avec ' . ($otherUser['full_name'] ?? 'Utilisateur')]); ?>

<div class="flex h-[calc(100vh-64px)]">
    <!-- Liste des conversations (sidebar) -->
    <div class="w-80 border-r bg-white flex-shrink-0 hidden lg:flex lg:flex-col">
        <div class="p-4 border-b">
            <a href="/messages/new" class="w-full flex items-center justify-center py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-all">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Nouveau message
            </a>
        </div>
        <div class="flex-1 overflow-y-auto">
            <!-- Les conversations seraient chargées ici -->
        </div>
    </div>

    <!-- Zone de chat -->
    <div class="flex-1 flex flex-col bg-white">
        <!-- En-tête -->
        <div class="flex items-center p-4 border-b bg-white">
            <a href="/messages" class="lg:hidden mr-3 p-2 hover:bg-gray-100 rounded-full">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <img src="<?= $otherUser['avatar_url'] ?? '/assets/images/default-avatar.png' ?>" 
                 alt="Avatar"
                 class="w-10 h-10 rounded-full object-cover">
            <div class="ml-3">
                <h2 class="font-semibold"><?= htmlspecialchars($otherUser['full_name'] ?? 'Utilisateur') ?></h2>
                <p class="text-sm text-gray-500">En ligne</p>
            </div>
        </div>

        <!-- Messages -->
        <div id="messages-container" class="flex-1 overflow-y-auto p-4 space-y-4">
            <?php foreach ($messages as $message): ?>
                <?php $isOwn = $message['sender_id'] === $_SESSION['user_id']; ?>
                <div class="flex <?= $isOwn ? 'justify-end' : 'justify-start' ?>">
                    <div class="max-w-[70%] <?= $isOwn ? 'order-2' : '' ?>">
                        <div class="<?= $isOwn ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-900' ?> px-4 py-2 rounded-2xl <?= $isOwn ? 'rounded-br-md' : 'rounded-bl-md' ?>">
                            <p><?= nl2br(htmlspecialchars($message['content'])) ?></p>
                        </div>
                        <p class="text-xs text-gray-500 mt-1 <?= $isOwn ? 'text-right' : '' ?>">
                            <?= date('H:i', strtotime($message['created_at'])) ?>
                            <?php if ($isOwn && $message['read']): ?>
                                <svg class="inline w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            <?php endif; ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Zone de saisie -->
        <div class="p-4 border-t bg-white">
            <form id="message-form" action="/messages/send" method="POST" class="flex items-center space-x-3">
                <?= csrf_field() ?>
                <input type="hidden" name="receiver_id" value="<?= $otherUser['user_id'] ?>">
                
                <button type="button" class="p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-full">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                    </svg>
                </button>
                
                <div class="flex-1 relative">
                    <input type="text" 
                           name="content" 
                           id="message-input"
                           placeholder="Écrivez votre message..."
                           autocomplete="off"
                           class="w-full px-4 py-3 bg-gray-100 rounded-full focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all">
                </div>
                
                <button type="submit" class="p-3 bg-blue-600 text-white rounded-full hover:bg-blue-700 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('message-form');
    const input = document.getElementById('message-input');
    const container = document.getElementById('messages-container');

    // Scroll to bottom
    container.scrollTop = container.scrollHeight;

    // Submit form via AJAX
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const content = input.value.trim();
        if (!content) return;

        const formData = new FormData(form);
        
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json();

            if (data.success) {
                // Add message to UI
                const messageHtml = `
                    <div class="flex justify-end">
                        <div class="max-w-[70%]">
                            <div class="bg-blue-600 text-white px-4 py-2 rounded-2xl rounded-br-md">
                                <p>${escapeHtml(content)}</p>
                            </div>
                            <p class="text-xs text-gray-500 mt-1 text-right">À l'instant</p>
                        </div>
                    </div>
                `;
                container.insertAdjacentHTML('beforeend', messageHtml);
                container.scrollTop = container.scrollHeight;
                input.value = '';
            }
        } catch (error) {
            console.error('Error:', error);
        }
    });

    // Poll for new messages
    setInterval(async () => {
        try {
            const response = await fetch('/api/messages/<?= $otherUser['user_id'] ?>?since=' + getLastMessageTime());
            const data = await response.json();
            
            if (data.messages && data.messages.length > 0) {
                data.messages.forEach(msg => {
                    if (msg.sender_id !== '<?= $_SESSION['user_id'] ?>') {
                        const messageHtml = `
                            <div class="flex justify-start">
                                <div class="max-w-[70%]">
                                    <div class="bg-gray-100 text-gray-900 px-4 py-2 rounded-2xl rounded-bl-md">
                                        <p>${escapeHtml(msg.content)}</p>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">${new Date(msg.created_at).toLocaleTimeString('fr-FR', {hour: '2-digit', minute: '2-digit'})}</p>
                                </div>
                            </div>
                        `;
                        container.insertAdjacentHTML('beforeend', messageHtml);
                        container.scrollTop = container.scrollHeight;
                    }
                });
            }
        } catch (error) {
            console.error('Polling error:', error);
        }
    }, 5000);

    function getLastMessageTime() {
        return new Date().toISOString();
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
});
</script>
