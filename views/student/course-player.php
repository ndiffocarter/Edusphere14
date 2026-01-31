<?php
/**
 * Lecteur de cours - Étudiant 
 * Edusphere - Plateforme E-Learning
 * CORRECTION: Initialisation des variables manquantes + responsive mobile
 */

// CORRECTION: Initialiser toutes les variables pour éviter les warnings
$currentLesson = $currentLesson ?? null;
$course = $course ?? [];
$sections = $sections ?? [];
$progressMap = $progressMap ?? [];
$discussions = $discussions ?? [];
$prevLesson = $prevLesson ?? null;
$nextLesson = $nextLesson ?? null;
$notes = $notes ?? '';

$title = ($currentLesson['title'] ?? 'Leçon') . ' - ' . ($course['title'] ?? 'Cours');

// Calculer la progression
$totalLessons = 0;
$completedLessonsCount = 0;
foreach ($sections as $section) {
    $totalLessons += count($section['lessons']);
    foreach ($section['lessons'] as $l) {
        if (isset($progressMap[$l['id']]) && $progressMap[$l['id']]) {
            $completedLessonsCount++;
        }
    }
}
$progress = $totalLessons > 0 ? round(($completedLessonsCount / $totalLessons) * 100) : 0;

// Liste des leçons complétées
$completedLessons = [];
foreach ($progressMap as $lessonId => $completed) {
    if ($completed) {
        $completedLessons[] = $lessonId;
    }
}

// Utiliser $currentLesson au lieu de $lesson
$lesson = $currentLesson;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?> - Edusphere</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Animation pour le menu mobile */
        .mobile-sidebar {
            transform: translateX(-100%);
            transition: transform 0.3s ease-in-out;
        }
        .mobile-sidebar.active {
            transform: translateX(0);
        }
        /* Sur grand écran, toujours visible */
        @media (min-width: 1024px) {
            .mobile-sidebar {
                transform: translateX(0) !important;
            }
        }
    </style>
</head>
<body class="bg-gray-900">

<div class="min-h-screen bg-gray-900">
    <div class="flex">
        <!-- Overlay pour mobile -->
        <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden lg:hidden"></div>

        <!-- Sidebar: Liste des leçons -->
        <aside id="lesson-sidebar" class="mobile-sidebar fixed lg:relative w-80 bg-gray-800 min-h-screen overflow-y-auto z-50 lg:block">
            <!-- Bouton fermer pour mobile -->
            <div class="lg:hidden flex justify-end p-4">
                <button id="close-sidebar" class="text-gray-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="p-4 border-b border-gray-700">
                <a href="/student/courses" class="flex items-center text-gray-400 hover:text-white mb-3 transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Retour aux cours
                </a>
                <h2 class="text-white font-semibold truncate"><?= htmlspecialchars($course['title'] ?? 'Cours') ?></h2>
                <div class="mt-2">
                    <div class="bg-gray-700 rounded-full h-2">
                        <div class="bg-blue-500 h-2 rounded-full transition-all" style="width: <?= $progress ?>%"></div>
                    </div>
                    <p class="text-xs text-gray-400 mt-1"><?= $progress ?>% terminé</p>
                </div>
            </div>

            <nav class="p-4 space-y-4">
                <?php foreach ($sections as $section): ?>
                    <div>
                        <h3 class="text-gray-400 text-sm font-medium mb-2"><?= htmlspecialchars($section['title']) ?></h3>
                        <ul class="space-y-1">
                            <?php foreach ($section['lessons'] as $l): ?>
                                <?php $isActive = isset($lesson['id']) && $l['id'] === $lesson['id']; ?>
                                <?php $isCompleted = in_array($l['id'], $completedLessons); ?>
                                <li>
                                    <a href="/student/courses/<?= $course['id'] ?>/learn/<?= $l['id'] ?>" 
                                       class="flex items-center p-2 rounded-lg transition-all <?= $isActive ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-700' ?>">
                                        <?php if ($isCompleted): ?>
                                            <svg class="w-5 h-5 mr-2 text-green-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                        <?php else: ?>
                                            <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        <?php endif; ?>
                                        <span class="text-sm truncate flex-1"><?= htmlspecialchars($l['title']) ?></span>
                                        <?php if ($l['duration_minutes']): ?>
                                            <span class="ml-auto text-xs text-gray-500 flex-shrink-0"><?= $l['duration_minutes'] ?>min</span>
                                        <?php endif; ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        
                        <?php if (isset($section['quiz'])): ?>
                            <a href="/quiz/<?= $section['quiz']['id'] ?>" 
                               class="flex items-center p-2 mt-2 rounded-lg text-yellow-400 hover:bg-gray-700 transition-all">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                <span class="text-sm">Quiz de section</span>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </nav>
        </aside>

        <!-- Contenu principal -->
        <main class="flex-1 min-w-0">
            <!-- Barre de navigation mobile -->
            <div class="lg:hidden flex items-center justify-between p-4 bg-gray-800 border-b border-gray-700">
                <button id="open-sidebar" class="text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h2 class="text-white font-semibold text-sm truncate flex-1 mx-4"><?= htmlspecialchars($lesson['title'] ?? 'Leçon') ?></h2>
                <div class="text-xs text-gray-400"><?= $progress ?>%</div>
            </div>

            <!-- Vidéo -->
            <?php if (!empty($lesson['video_url'])): ?>
                <div class="aspect-video bg-black">
                    <video id="lesson-video" 
                           class="w-full h-full"
                           controls
                           controlsList="nodownload">
                        <source src="<?= htmlspecialchars($lesson['video_url']) ?>" type="video/mp4">
                        Votre navigateur ne supporte pas la lecture vidéo.
                    </video>
                </div>
            <?php endif; ?>

            <!-- Contenu de la leçon -->
            <div class="max-w-4xl mx-auto p-4 lg:p-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-4">
                    <h1 class="text-xl lg:text-2xl font-bold text-white"><?= htmlspecialchars($lesson['title'] ?? 'Leçon') ?></h1>
                    
                    <button onclick="markAsComplete()" 
                            id="complete-btn"
                            class="px-4 py-2 rounded-lg font-medium transition-all text-sm sm:text-base <?= isset($lesson['id']) && in_array($lesson['id'], $completedLessons) ? 'bg-green-600 text-white' : 'bg-gray-700 text-gray-300 hover:bg-gray-600' ?>">
                        <span class="flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <?= isset($lesson['id']) && in_array($lesson['id'], $completedLessons) ? 'Terminé' : 'Marquer comme terminé' ?>
                        </span>
                    </button>
                </div>

                <!-- Tabs -->
                <div class="border-b border-gray-700 mb-6 overflow-x-auto">
                    <nav class="flex space-x-4 sm:space-x-8 min-w-max">
                        <button class="tab-btn active py-3 px-2 text-white border-b-2 border-blue-500 font-medium text-sm sm:text-base whitespace-nowrap" data-tab="content">
                            Contenu
                        </button>
                        <button class="tab-btn py-3 px-2 text-gray-400 hover:text-white border-b-2 border-transparent text-sm sm:text-base whitespace-nowrap" data-tab="notes">
                            Mes notes
                        </button>
                        <button class="tab-btn py-3 px-2 text-gray-400 hover:text-white border-b-2 border-transparent text-sm sm:text-base whitespace-nowrap" data-tab="discussions">
                            Discussions
                        </button>
                    </nav>
                </div>

                <!-- Tab Content -->
                <div id="tab-content" class="tab-content text-gray-300 prose prose-invert max-w-none text-sm sm:text-base">
                    <?= $lesson['content'] ?? '<p>Contenu non disponible</p>' ?>
                </div>

                <div id="tab-notes" class="tab-content hidden">
                    <div class="space-y-4">
                        <textarea id="notes-editor" 
                                  class="w-full bg-gray-800 text-white rounded-lg p-4 focus:ring-2 focus:ring-blue-500 focus:outline-none text-sm sm:text-base"
                                  rows="10"
                                  placeholder="Prenez vos notes ici..."><?= htmlspecialchars($notes) ?></textarea>
                        <button onclick="saveNotes()" 
                                class="px-6 py-2 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-all text-sm sm:text-base w-full sm:w-auto">
                            Sauvegarder
                        </button>
                        <div id="notes-message" class="hidden text-sm"></div>
                    </div>
                </div>

                <div id="tab-discussions" class="tab-content hidden">
                    <div class="space-y-4">
                        <!-- Formulaire nouveau commentaire -->
                        <div class="bg-gray-800 rounded-xl p-4">
                            <h3 class="text-white font-medium mb-3 text-sm sm:text-base">Poser une question</h3>
                            <textarea id="discussion-content" 
                                      class="w-full bg-gray-700 text-white rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none text-sm sm:text-base" 
                                      rows="4"
                                      placeholder="Écrivez votre question ou commentaire..."></textarea>
                            <button onclick="postDiscussion()" 
                                    class="mt-3 px-6 py-2 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-all text-sm sm:text-base w-full sm:w-auto">
                                Publier
                            </button>
                            <div id="discussion-message" class="hidden mt-2 text-sm"></div>
                        </div>

                        <!-- Liste des discussions -->
                        <div id="discussions-list" class="space-y-4">
                            <?php if (!empty($discussions)): ?>
                                <?php foreach ($discussions as $disc): ?>
                                    <div class="bg-gray-800 rounded-xl p-4">
                                        <div class="flex items-start gap-3">
                                            <img src="<?= $disc['avatar_url'] ?? '/assets/default-avatar.png' ?>" 
                                                 alt="<?= htmlspecialchars($disc['student_name']) ?>" 
                                                 class="w-10 h-10 rounded-full">
                                            <div class="flex-1 min-w-0">
                                                <div class="flex items-center gap-2 mb-1">
                                                    <span class="text-white font-medium text-sm sm:text-base"><?= htmlspecialchars($disc['student_name']) ?></span>
                                                    <span class="text-xs text-gray-400"><?= date('d/m/Y H:i', strtotime($disc['created_at'])) ?></span>
                                                </div>
                                                <p class="text-gray-300 text-sm sm:text-base break-words"><?= nl2br(htmlspecialchars($disc['content'])) ?></p>
                                                
                                                <?php if (!empty($disc['replies'])): ?>
                                                    <div class="mt-4 pl-4 border-l-2 border-gray-700 space-y-3">
                                                        <?php foreach ($disc['replies'] as $reply): ?>
                                                            <div class="flex items-start gap-3">
                                                                <img src="<?= $reply['avatar_url'] ?? '/assets/default-avatar.png' ?>" 
                                                                     alt="<?= htmlspecialchars($reply['author_name']) ?>" 
                                                                     class="w-8 h-8 rounded-full">
                                                                <div class="flex-1 min-w-0">
                                                                    <div class="flex items-center gap-2 mb-1">
                                                                        <span class="text-white font-medium text-sm"><?= htmlspecialchars($reply['author_name']) ?></span>
                                                                        <?php if ($reply['is_professor']): ?>
                                                                            <span class="px-2 py-0.5 bg-purple-600 text-white text-xs rounded-full">Professeur</span>
                                                                        <?php endif; ?>
                                                                        <span class="text-xs text-gray-400"><?= date('d/m/Y H:i', strtotime($reply['created_at'])) ?></span>
                                                                    </div>
                                                                    <p class="text-gray-300 text-sm break-words"><?= nl2br(htmlspecialchars($reply['content'])) ?></p>
                                                                </div>
                                                            </div>
                                                        <?php endforeach; ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-center py-8 text-gray-400 text-sm sm:text-base">
                                    <p>Aucune discussion pour le moment.</p>
                                    <p class="text-sm mt-2">Soyez le premier à poser une question !</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Navigation leçons -->
                <div class="flex flex-col sm:flex-row items-center justify-between mt-8 pt-6 border-t border-gray-700 gap-4">
                    <?php if ($prevLesson): ?>
                        <a href="/student/courses/<?= $course['id'] ?>/learn/<?= $prevLesson['id'] ?>" 
                           class="flex items-center text-blue-500 hover:text-blue-400 transition w-full sm:w-auto justify-center sm:justify-start">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                            <span class="text-sm sm:text-base">Leçon précédente</span>
                        </a>
                    <?php else: ?>
                        <div></div>
                    <?php endif; ?>

                    <?php if ($nextLesson): ?>
                        <a href="/student/courses/<?= $course['id'] ?>/learn/<?= $nextLesson['id'] ?>" 
                           class="flex items-center text-blue-500 hover:text-blue-400 transition w-full sm:w-auto justify-center sm:justify-end">
                            <span class="text-sm sm:text-base">Leçon suivante</span>
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
// Gestion du sidebar mobile
const sidebar = document.getElementById('lesson-sidebar');
const overlay = document.getElementById('sidebar-overlay');
const openBtn = document.getElementById('open-sidebar');
const closeBtn = document.getElementById('close-sidebar');

function openSidebar() {
    sidebar.classList.add('active');
    overlay.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeSidebar() {
    sidebar.classList.remove('active');
    overlay.classList.add('hidden');
    document.body.style.overflow = '';
}

if (openBtn) openBtn.addEventListener('click', openSidebar);
if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
if (overlay) overlay.addEventListener('click', closeSidebar);

// Fermer le sidebar lors du clic sur un lien (mobile uniquement)
document.querySelectorAll('#lesson-sidebar a').forEach(link => {
    link.addEventListener('click', () => {
        if (window.innerWidth < 1024) {
            closeSidebar();
        }
    });
});

// Gestion des tabs
const tabs = document.querySelectorAll('.tab-btn');
const tabContents = document.querySelectorAll('.tab-content');

tabs.forEach(tab => {
    tab.addEventListener('click', () => {
        const targetTab = tab.dataset.tab;
        
        tabs.forEach(t => {
            t.classList.remove('active', 'border-blue-500', 'text-white');
            t.classList.add('text-gray-400', 'border-transparent');
        });
        
        tab.classList.add('active', 'border-blue-500', 'text-white');
        tab.classList.remove('text-gray-400', 'border-transparent');
        
        tabContents.forEach(content => {
            content.classList.add('hidden');
        });
        
        document.getElementById(`tab-${targetTab}`).classList.remove('hidden');
    });
});

// Marquer comme terminé
function markAsComplete() {
    const lessonId = '<?= $lesson['id'] ?? '' ?>';
    if (!lessonId) {
        alert('Erreur: ID de leçon non trouvé');
        return;
    }
    
    fetch('/api/student/progress/lesson/' + lessonId + '/complete', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const btn = document.getElementById('complete-btn');
            btn.classList.remove('bg-gray-700', 'text-gray-300', 'hover:bg-gray-600');
            btn.classList.add('bg-green-600', 'text-white');
            btn.querySelector('span').innerHTML = '<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Terminé';
            
            // Recharger la page pour mettre à jour la sidebar
            setTimeout(() => location.reload(), 500);
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        alert('Erreur lors de la sauvegarde');
    });
}

// Sauvegarder les notes
function saveNotes() {
    const content = document.getElementById('notes-editor').value;
    const lessonId = '<?= $lesson['id'] ?? '' ?>';
    
    if (!lessonId) {
        showMessage('notes-message', 'Erreur: ID de leçon non trouvé', 'error');
        return;
    }
    
    fetch('/api/student/lessons/' + lessonId + '/notes', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ content: content })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage('notes-message', 'Notes sauvegardées avec succès', 'success');
        } else {
            showMessage('notes-message', data.error || 'Erreur lors de la sauvegarde', 'error');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        showMessage('notes-message', 'Erreur lors de la sauvegarde', 'error');
    });
}

// Publier une discussion
function postDiscussion() {
    const content = document.getElementById('discussion-content').value.trim();
    const lessonId = '<?= $lesson['id'] ?? '' ?>';
    
    if (!content) {
        showMessage('discussion-message', 'Veuillez écrire un message', 'error');
        return;
    }
    
    if (!lessonId) {
        showMessage('discussion-message', 'Erreur: ID de leçon non trouvé', 'error');
        return;
    }
    
    fetch('/api/lessons/' + lessonId + '/discussions', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ content: content })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage('discussion-message', 'Discussion publiée avec succès', 'success');
            document.getElementById('discussion-content').value = '';
            // Recharger la page pour afficher la nouvelle discussion
            setTimeout(() => location.reload(), 1000);
        } else {
            showMessage('discussion-message', data.error || 'Erreur lors de la publication', 'error');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        showMessage('discussion-message', 'Erreur lors de la publication', 'error');
    });
}

function showMessage(elementId, message, type) {
    const messageEl = document.getElementById(elementId);
    messageEl.textContent = message;
    messageEl.className = type === 'success' ? 'text-green-500' : 'text-red-500';
    messageEl.classList.remove('hidden');
    setTimeout(() => messageEl.classList.add('hidden'), 5000);
}
</script>

</body>
</html>