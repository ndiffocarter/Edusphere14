<?php
/**
 * Page Discussions - Professeur
 * Edusphere - Plateforme E-Learning
 */
$title = 'Discussions des étudiants';
$pageTitle = 'Discussions';
$currentPage = 'discussions';
ob_start();
?>

<div class="p-4 sm:p-6 lg:p-8">
    <!-- Header -->
    <div class="mb-6 lg:mb-8">
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2">Discussions des étudiants</h1>
        <p class="text-sm sm:text-base text-gray-600">Répondez aux questions de vos étudiants</p>
    </div>

    <!-- Filtres -->
    <div class="bg-white rounded-xl border p-4 mb-6">
        <div class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-2">Filtrer par cours</label>
                <select class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Tous les cours</option>
                    <!-- Dynamiquement rempli avec les cours du professeur -->
                </select>
            </div>
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
                <select class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="all">Toutes</option>
                    <option value="answered">Répondues</option>
                    <option value="unanswered">Non répondues</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Liste des discussions -->
    <?php if (empty($discussions)): ?>
        <div class="bg-white rounded-xl border p-8 sm:p-12 text-center">
            <div class="w-16 h-16 sm:w-20 sm:h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 sm:w-10 sm:h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
            </div>
            <h3 class="text-lg sm:text-xl font-semibold text-gray-900 mb-2">Aucune discussion</h3>
            <p class="text-sm sm:text-base text-gray-600">Vos étudiants n'ont pas encore posé de questions</p>
        </div>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($discussions as $discussion): ?>
                <div class="bg-white rounded-xl border p-4 sm:p-6 hover:shadow-md transition">
                    <!-- En-tête -->
                    <div class="flex items-start gap-3 sm:gap-4 mb-4">
                        <img src="<?= $discussion['student_avatar'] ?? '/assets/default-avatar.png' ?>" 
                             alt="<?= htmlspecialchars($discussion['student_name']) ?>" 
                             class="w-10 h-10 sm:w-12 sm:h-12 rounded-full flex-shrink-0">
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2 mb-1">
                                <span class="font-semibold text-gray-900"><?= htmlspecialchars($discussion['student_name']) ?></span>
                                <span class="text-xs text-gray-500"><?= date('d/m/Y à H:i', strtotime($discussion['created_at'])) ?></span>
                            </div>
                            <div class="flex flex-wrap gap-2 text-xs">
                                <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-full">
                                    <?= htmlspecialchars($discussion['course_title']) ?>
                                </span>
                                <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded-full">
                                    <?= htmlspecialchars($discussion['lesson_title']) ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Contenu -->
                    <div class="bg-gray-50 rounded-lg p-3 sm:p-4 mb-4">
                        <p class="text-gray-700 text-sm sm:text-base break-words"><?= nl2br(htmlspecialchars($discussion['content'])) ?></p>
                    </div>

                    <!-- Actions -->
                    <div class="flex flex-col sm:flex-row gap-2 sm:gap-3">
                        <button onclick="openReplyModal('<?= $discussion['id'] ?>')" 
                                class="flex-1 sm:flex-none px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm font-medium">
                            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                            </svg>
                            Répondre
                        </button>
                        <button onclick="deleteDiscussion('<?= $discussion['id'] ?>')" 
                                class="flex-1 sm:flex-none px-4 py-2 border border-red-300 text-red-600 rounded-lg hover:bg-red-50 transition text-sm font-medium">
                            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Supprimer
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Modal pour répondre -->
<div id="reply-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-2xl w-full p-6">
        <h3 class="text-xl font-bold text-gray-900 mb-4">Répondre à la discussion</h3>
        <textarea id="reply-content" 
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  rows="6"
                  placeholder="Écrivez votre réponse..."></textarea>
        <div class="flex gap-3 mt-4">
            <button onclick="submitReply()" 
                    class="flex-1 px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">
                Envoyer
            </button>
            <button onclick="closeReplyModal()" 
                    class="flex-1 px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-medium">
                Annuler
            </button>
        </div>
        <div id="reply-message" class="hidden mt-3 text-sm"></div>
    </div>
</div>

<script>
let currentDiscussionId = null;

function openReplyModal(discussionId) {
    currentDiscussionId = discussionId;
    document.getElementById('reply-modal').classList.remove('hidden');
    document.getElementById('reply-content').value = '';
}

function closeReplyModal() {
    document.getElementById('reply-modal').classList.add('hidden');
    currentDiscussionId = null;
}

function submitReply() {
    const content = document.getElementById('reply-content').value.trim();
    
    if (!content) {
        showMessage('reply-message', 'Veuillez écrire une réponse', 'error');
        return;
    }
    
    fetch('/api/professor/discussions/' + currentDiscussionId + '/reply', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'content=' + encodeURIComponent(content)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage('reply-message', 'Réponse envoyée avec succès', 'success');
            setTimeout(() => {
                closeReplyModal();
                location.reload();
            }, 1000);
        } else {
            showMessage('reply-message', data.error || 'Erreur lors de l\'envoi', 'error');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        showMessage('reply-message', 'Erreur lors de l\'envoi', 'error');
    });
}

function deleteDiscussion(discussionId) {
    if (!confirm('Êtes-vous sûr de vouloir supprimer cette discussion ?')) {
        return;
    }
    
    fetch('/api/professor/discussions/' + discussionId, {
        method: 'DELETE'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.error || 'Erreur lors de la suppression');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors de la suppression');
    });
}

function showMessage(elementId, message, type) {
    const messageEl = document.getElementById(elementId);
    messageEl.textContent = message;
    messageEl.className = type === 'success' ? 'text-green-600' : 'text-red-600';
    messageEl.classList.remove('hidden');
    setTimeout(() => messageEl.classList.add('hidden'), 5000);
}
</script>

<?php
$content = ob_get_clean();
include VIEWS_PATH . '/layouts/dashboard.php';
?>