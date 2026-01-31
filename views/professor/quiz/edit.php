<?php
/**
 * Vue Modification de Quiz - Edusphere
 */
$title = 'Modifier le Quiz - ' . htmlspecialchars($quiz['title']);
$pageTitle = 'Modifier Quiz';
$currentPage = 'courses';
ob_start();
?>

<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="mb-6">
        <a href="/professor/courses/<?= $course['id'] ?>/edit#tab-quizzes" class="inline-flex items-center text-sm text-blue-600 font-bold mb-2 hover:text-blue-800 transition">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Retour au programme
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Modifier le Quiz : <?= htmlspecialchars($quiz['title']) ?></h1>
        <p class="text-gray-500">Section : <?= htmlspecialchars($section['title']) ?></p>
    </div>

    <form action="/professor/quiz/<?= $quiz['id'] ?>/update" method="POST" class="space-y-6">
        <?= csrf_field() ?>

        <!-- Paramètres Généraux -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-6">
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Titre du Quiz</label>
                    <input type="text" name="title" value="<?= htmlspecialchars($quiz['title']) ?>" required 
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Score de réussite (%)</label>
                    <input type="number" name="passing_score" value="<?= $quiz['passing_score'] ?>" min="0" max="100" 
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Instructions</label>
                <textarea name="description" rows="2" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition"><?= htmlspecialchars($quiz['description'] ?? '') ?></textarea>
            </div>
        </div>

        <!-- Section Questions Dynamiques -->
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-gray-800">Questions du Quiz</h2>
                <button type="button" onclick="addQuestion()" class="px-4 py-2 bg-blue-100 text-blue-700 rounded-lg font-bold hover:bg-blue-200 transition">
                    + Ajouter une Question
                </button>
            </div>

            <div id="questions-container" class="space-y-6">
                <?php foreach ($questions as $qIdx => $question): ?>
                    <div class="question-card bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden" data-index="<?= $qIdx ?>">
                        <div class="p-4 bg-gray-50 border-b border-gray-100 flex justify-between items-center">
                            <span class="text-sm font-bold text-blue-600 uppercase tracking-wider">Question n°<span class="q-number"><?= $qIdx + 1 ?></span></span>
                            <button type="button" onclick="removeQuestion(this)" class="text-red-400 hover:text-red-600 transition text-sm font-bold">Supprimer</button>
                        </div>
                        <div class="p-6 space-y-4">
                            <input type="text" name="questions[<?= $qIdx ?>][question]" value="<?= htmlspecialchars($question['question']) ?>" required 
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition">
                            
                            <div class="space-y-3">
                                <label class="block text-xs font-bold text-gray-500 uppercase">Réponses</label>
                                <div class="answers-list space-y-2">
                                    <?php foreach ($question['answers'] as $aIdx => $answer): ?>
                                        <div class="flex items-center gap-3">
                                            <input type="radio" name="questions[<?= $qIdx ?>][correct]" value="<?= $aIdx ?>" <?= $answer['is_correct'] ? 'checked' : '' ?> class="w-5 h-5 text-blue-600">
                                            <input type="text" name="questions[<?= $qIdx ?>][answers][<?= $aIdx ?>]" value="<?= htmlspecialchars($answer['answer_text']) ?>" required 
                                                   class="flex-1 px-4 py-2 border border-gray-200 rounded-lg text-sm outline-none focus:border-blue-400">
                                            <button type="button" onclick="this.parentElement.remove()" class="text-gray-300 hover:text-red-500">&times;</button>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <button type="button" onclick="addAnswer(this)" class="text-xs font-bold text-blue-600 hover:underline">+ Ajouter une option</button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="flex justify-end gap-4 pt-6">
            <a href="/professor/courses/<?= $course['id'] ?>/edit#tab-quizzes" class="px-8 py-3 border border-gray-200 rounded-xl font-bold text-gray-600 hover:bg-gray-50 transition">Annuler</a>
            <button type="submit" class="px-8 py-3 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 shadow-lg transition-all">Mettre à jour le Quiz</button>
        </div>
    </form>
</div>

<template id="question-template">
    <div class="question-card bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden animate-fade-in-up" data-index="{idx}">
        <div class="p-4 bg-gray-50 border-b border-gray-100 flex justify-between items-center">
            <span class="text-sm font-bold text-blue-600 uppercase tracking-wider">Question n°<span class="q-number">{num}</span></span>
            <button type="button" onclick="removeQuestion(this)" class="text-red-400 hover:text-red-600 transition">Supprimer</button>
        </div>
        <div class="p-6 space-y-4">
            <input type="text" name="questions[{idx}][question]" required placeholder="Libellé de la question..." class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition">
            <div class="answers-list space-y-2"></div>
            <button type="button" onclick="addAnswer(this)" class="text-xs font-bold text-blue-600 hover:underline">+ Ajouter une option</button>
        </div>
    </div>
</template>

<script>
    let questionCount = <?= count($questions) ?>;

    function addQuestion() {
        const container = document.getElementById('questions-container');
        const template = document.getElementById('question-template').innerHTML;
        const idx = questionCount;
        questionCount++;
        
        let html = template.replace(/{idx}/g, idx).replace(/{num}/g, questionCount);
        const div = document.createElement('div');
        div.innerHTML = html;
        container.appendChild(div.firstElementChild);
        
        const card = container.lastElementChild;
        addAnswer(card.querySelector('button[onclick="addAnswer(this)"]'));
        addAnswer(card.querySelector('button[onclick="addAnswer(this)"]'));
    }

    function addAnswer(btn) {
        const card = btn.closest('.question-card');
        const qIdx = card.dataset.index;
        const list = card.querySelector('.answers-list');
        const aIdx = list.children.length;

        const div = document.createElement('div');
        div.className = "flex items-center gap-3";
        div.innerHTML = `
            <input type="radio" name="questions[${qIdx}][correct]" value="${aIdx}" ${aIdx === 0 ? 'checked' : ''} class="w-5 h-5 text-blue-600">
            <input type="text" name="questions[${qIdx}][answers][${aIdx}]" required placeholder="Option ${aIdx + 1}" 
                   class="flex-1 px-4 py-2 border border-gray-200 rounded-lg text-sm outline-none focus:border-blue-400">
            <button type="button" onclick="this.parentElement.remove()" class="text-gray-300 hover:text-red-500">&times;</button>
        `;
        list.appendChild(div);
    }

    function removeQuestion(btn) {
        if(confirm('Supprimer cette question ?')) {
            btn.closest('.question-card').remove();
            updateNumbers();
        }
    }

    function updateNumbers() {
        document.querySelectorAll('.q-number').forEach((span, i) => { span.innerText = i + 1; });
    }
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/dashboard.php';
?>