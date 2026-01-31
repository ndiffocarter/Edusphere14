<?php
/**
 * Messages - Étudiant
 * Edusphere - Plateforme E-Learning
 */
$title = 'Messages - Edusphere';
ob_start();
?>

<div class="min-h-screen bg-gray-50">
    <?php include __DIR__ . '/_sidebar.php'; ?>

    <main class="ml-64 p-8">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Messages</h1>
            <p class="text-gray-600">Communiquez avec vos professeurs</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" style="height: calc(100vh - 200px);">
            <div class="flex h-full">
                <!-- Conversations List -->
                <div class="w-1/3 border-r border-gray-200 flex flex-col">
                    <div class="p-4 border-b border-gray-200">
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <input type="text" placeholder="Rechercher..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                    </div>
                    <div class="flex-1 overflow-y-auto">
                        <?php if (!empty($conversations)): ?>
                            <?php foreach ($conversations as $conv): ?>
                            <a href="/messages/<?= $conv['id'] ?>" class="block p-4 hover:bg-gray-50 border-b border-gray-100 <?= ($currentConversation ?? null) === $conv['id'] ? 'bg-blue-50' : '' ?>">
                                <div class="flex items-center space-x-3">
                                    <div class="relative">
                                        <img src="<?= htmlspecialchars($conv['avatar_url'] ?? '/assets/default-avatar.png') ?>" alt="" class="w-12 h-12 rounded-full object-cover">
                                        <?php if ($conv['unread_count'] > 0): ?>
                                        <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">
                                            <?= $conv['unread_count'] ?>
                                        </span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between">
                                            <h3 class="font-medium text-gray-900 truncate"><?= htmlspecialchars($conv['name']) ?></h3>
                                            <span class="text-xs text-gray-500"><?= time_ago($conv['last_message_at']) ?></span>
                                        </div>
                                        <p class="text-sm text-gray-500 truncate"><?= htmlspecialchars($conv['last_message'] ?? 'Aucun message') ?></p>
                                    </div>
                                </div>
                            </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="p-8 text-center text-gray-500">
                                <svg class="w-12 h-12 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                                <p>Aucune conversation</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Chat Window -->
                <div class="flex-1 flex flex-col">
                    <?php if (!empty($currentConversation)): ?>
                        <!-- Chat Header -->
                        <div class="p-4 border-b border-gray-200 flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <img src="<?= htmlspecialchars($recipient['avatar_url'] ?? '/assets/default-avatar.png') ?>" alt="" class="w-10 h-10 rounded-full object-cover">
                                <div>
                                    <h3 class="font-medium text-gray-900"><?= htmlspecialchars($recipient['full_name']) ?></h3>
                                    <p class="text-sm text-gray-500"><?= $recipient['role'] === 'professor' ? 'Professeur' : 'Étudiant' ?></p>
                                </div>
                            </div>
                        </div>

                        <!-- Messages -->
                        <div class="flex-1 overflow-y-auto p-4 space-y-4" id="messages-container">
                            <?php foreach ($messages as $message): ?>
                            <div class="flex <?= $message['sender_id'] === $user['id'] ? 'justify-end' : 'justify-start' ?>">
                                <div class="max-w-xs lg:max-w-md">
                                    <div class="<?= $message['sender_id'] === $user['id'] ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-900' ?> rounded-lg px-4 py-2">
                                        <p><?= htmlspecialchars($message['content']) ?></p>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1 <?= $message['sender_id'] === $user['id'] ? 'text-right' : '' ?>">
                                        <?= date('H:i', strtotime($message['created_at'])) ?>
                                    </p>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Message Input -->
                        <div class="p-4 border-t border-gray-200">
                            <form action="/messages/send" method="POST" class="flex items-center space-x-4">
                                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                                <input type="hidden" name="receiver_id" value="<?= $recipient['id'] ?>">
                                <input type="text" name="content" placeholder="Écrivez votre message..." class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    <?php else: ?>
                        <div class="flex-1 flex items-center justify-center text-gray-500">
                            <div class="text-center">
                                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                                <p class="text-lg font-medium">Sélectionnez une conversation</p>
                                <p class="text-sm">Choisissez une conversation pour commencer à discuter</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
document.getElementById('messages-container')?.scrollTo(0, document.getElementById('messages-container').scrollHeight);
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/dashboard.php';
?>