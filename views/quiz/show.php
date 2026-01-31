<?php
/**
 * Vue Quiz Étudiant
 * Edusphere - Plateforme E-Learning
 */
$pageTitle = $quiz['title'] ?? 'Quiz';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - <?= APP_NAME ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .question-card { transition: all 0.3s ease; }
        .question-card:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .answer-option { transition: all 0.2s ease; }
        .answer-option:hover { background-color: #f0f9ff; border-color: #3b82f6; }
        .answer-option.selected, .answer-option:has(input:checked) { background-color: #dbeafe; border-color: #3b82f6; }
        .progress-bar { transition: width 0.5s ease; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b">
        <div class="max-w-4xl mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <a href="<?= APP_URL ?>student/courses" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <div>
                        <h1 class="text-xl font-bold text-gray-900"><?= htmlspecialchars($quiz['title']) ?></h1>
                        <?php if (!empty($quiz['description'])): ?>
                        <p class="text-sm text-gray-500"><?= htmlspecialchars($quiz['description']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-right">
                        <p class="text-sm text-gray-500">Score minimum</p>
                        <p class="font-semibold text-blue-600"><?= $quiz['passing_score'] ?? 70 ?>%</p>
                    </div>
                    <div class="bg-blue-100 text-blue-800 px-3 py-1 rounded-lg text-sm">
                        <i class="fas fa-list-check mr-1"></i>
                        <?= count($quiz['questions'] ?? []) ?> questions
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 py-8">
        <?php if (!empty($attempts)): ?>
        <!-- Tentatives précédentes -->
        <div class="bg-white rounded-xl shadow-sm border p-6 mb-6">
            <h3 class="font-semibold text-gray-900 mb-4">
                <i class="fas fa-history text-blue-600 mr-2"></i>
                Vos tentatives précédentes
            </h3>
            <div class="space-y-3">
                <?php foreach (array_slice($attempts, 0, 3) as $attempt): ?>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center gap-3">
                        <?php if ($attempt['passed']): ?>
                            <span class="w-8 h-8 bg-green-100 text-green-600 rounded-full flex items-center justify-center">
                                <i class="fas fa-check"></i>
                            </span>
                        <?php else: ?>
                            <span class="w-8 h-8 bg-red-100 text-red-600 rounded-full flex items-center justify-center">
                                <i class="fas fa-times"></i>
                            </span>
                        <?php endif; ?>
                        <div>
                            <p class="font-medium"><?= $attempt['score'] ?>/<?= $attempt['max_score'] ?> points</p>
                            <p class="text-sm text-gray-500"><?= date('d/m/Y à H:i', strtotime($attempt['completed_at'])) ?></p>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="text-lg font-bold <?= $attempt['passed'] ? 'text-green-600' : 'text-red-600' ?>">
                            <?= round(($attempt['score'] / max($attempt['max_score'], 1)) * 100) ?>%
                        </span>
                        <a href="<?= APP_URL ?>/student/quiz/results/<?= $attempt['id'] ?>" 
                           class="block text-sm text-blue-600 hover:underline">
                            Voir détails
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Formulaire Quiz -->
        <form id="quiz-form" method="POST" action="<?= APP_URL ?>/api/quiz/<?= $quiz['id'] ?>/submit">
            <?= csrf_field() ?>
            
            <!-- Progress Bar -->
            <div class="bg-white rounded-xl shadow-sm border p-4 mb-6 sticky top-4 z-10">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm text-gray-600">Progression</span>
                    <span id="progress-text" class="text-sm font-medium text-blue-600">0 / <?= count($quiz['questions'] ?? []) ?> questions</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div id="progress-bar" class="progress-bar bg-blue-600 h-2 rounded-full" style="width: 0%"></div>
                </div>
            </div>

            <!-- Questions -->
            <div class="space-y-6">
                <?php foreach (($quiz['questions'] ?? []) as $index => $question): ?>
                <div class="question-card bg-white rounded-xl shadow-sm border p-6" data-question="<?= $index ?>">
                    <div class="flex items-start gap-4 mb-4">
                        <span class="flex-shrink-0 w-10 h-10 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold">
                            <?= $index + 1 ?>
                        </span>
                        <div class="flex-1">
                            <h3 class="text-lg font-medium text-gray-900 mb-1">
                                <?= htmlspecialchars($question['question']) ?>
                            </h3>
                            <p class="text-sm text-gray-500">
                                <i class="fas fa-star text-yellow-500 mr-1"></i>
                                <?= $question['points'] ?> point<?= $question['points'] > 1 ? 's' : '' ?>
                            </p>
                        </div>
                    </div>

                    <div class="space-y-3 ml-14">
                        <?php foreach (($question['answers'] ?? []) as $answer): ?>
                        <label class="answer-option block p-4 border-2 rounded-lg cursor-pointer">
                            <div class="flex items-center gap-3">
                                <?php if (($question['question_type'] ?? 'single') === 'multiple_choice'): ?>
                                <input type="checkbox" 
                                       name="answers[<?= $question['id'] ?>][]" 
                                       value="<?= $answer['id'] ?>"
                                       class="w-5 h-5 text-blue-600 rounded focus:ring-blue-500"
                                       onchange="updateProgress()">
                                <?php else: ?>
                                <input type="radio" 
                                       name="answers[<?= $question['id'] ?>]" 
                                       value="<?= $answer['id'] ?>"
                                       class="w-5 h-5 text-blue-600 focus:ring-blue-500"
                                       onchange="updateProgress()">
                                <?php endif; ?>
                                <span class="text-gray-700"><?= htmlspecialchars($answer['answer_text']) ?></span>
                            </div>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Submit Button -->
            <div class="mt-8 flex justify-between items-center">
                <a href="<?= APP_URL ?>student/courses" class="text-gray-600 hover:text-gray-800">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Retour au cours
                </a>
                <button type="submit" 
                        id="submit-btn"
                        class="bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                    <i class="fas fa-paper-plane mr-2"></i>
                    Soumettre le quiz
                </button>
            </div>
        </form>
    </main>

    <!-- Modal Résultats -->
    <div id="results-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-2xl shadow-xl max-w-md w-full mx-4 overflow-hidden">
            <div id="results-header" class="p-8 text-center">
                <div id="results-icon" class="w-20 h-20 mx-auto rounded-full flex items-center justify-center text-4xl mb-4"></div>
                <h2 id="results-title" class="text-2xl font-bold mb-2"></h2>
                <p id="results-message" class="text-gray-600"></p>
            </div>
            <div class="px-8 pb-8">
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="bg-gray-50 rounded-lg p-4 text-center">
                        <p class="text-sm text-gray-500 mb-1">Score</p>
                        <p id="results-score" class="text-2xl font-bold text-gray-900"></p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-4 text-center">
                        <p class="text-sm text-gray-500 mb-1">Pourcentage</p>
                        <p id="results-percentage" class="text-2xl font-bold"></p>
                    </div>
                </div>
                <div class="flex gap-3">
                    <a id="results-details-link" href="#" class="flex-1 bg-gray-100 text-gray-700 py-3 rounded-lg text-center font-medium hover:bg-gray-200 transition-colors">
                        Voir les détails
                    </a>
                    <button onclick="location.reload()" class="flex-1 bg-blue-600 text-white py-3 rounded-lg font-medium hover:bg-blue-700 transition-colors">
                        Réessayer
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const totalQuestions = <?= count($quiz['questions'] ?? []) ?>;
        
        function updateProgress() {
            let answeredCount = 0;
            
            document.querySelectorAll('.question-card').forEach(card => {
                const inputs = card.querySelectorAll('input[type="radio"]:checked, input[type="checkbox"]:checked');
                if (inputs.length > 0) answeredCount++;
            });
            
            const percentage = totalQuestions > 0 ? (answeredCount / totalQuestions) * 100 : 0;
            document.getElementById('progress-bar').style.width = percentage + '%';
            document.getElementById('progress-text').textContent = answeredCount + ' / ' + totalQuestions + ' questions';
        }

        // Style des options sélectionnées
        document.querySelectorAll('.answer-option input').forEach(input => {
            input.addEventListener('change', function() {
                const card = this.closest('.question-card');
                const type = this.type;
                
                if (type === 'radio') {
                    card.querySelectorAll('.answer-option').forEach(opt => opt.classList.remove('selected'));
                }
                
                if (this.checked) {
                    this.closest('.answer-option').classList.add('selected');
                } else {
                    this.closest('.answer-option').classList.remove('selected');
                }
            });
        });

        // Soumission AJAX
        document.getElementById('quiz-form').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const btn = document.getElementById('submit-btn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Envoi en cours...';
            
            const formData = new FormData(this);
            
            try {
                const response = await fetch(this.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                
                const result = await response.json();
                
                if (result.success) {
                    showResults(result);
                } else {
                    alert(result.error || 'Une erreur est survenue');
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-paper-plane mr-2"></i>Soumettre le quiz';
                }
            } catch (error) {
                console.error('Erreur:', error);
                alert('Une erreur est survenue. Veuillez réessayer.');
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-paper-plane mr-2"></i>Soumettre le quiz';
            }
        });

        function showResults(result) {
            const modal = document.getElementById('results-modal');
            const header = document.getElementById('results-header');
            const icon = document.getElementById('results-icon');
            const title = document.getElementById('results-title');
            const message = document.getElementById('results-message');
            const score = document.getElementById('results-score');
            const percentage = document.getElementById('results-percentage');
            const detailsLink = document.getElementById('results-details-link');
            
            if (result.passed) {
                header.className = 'p-8 text-center bg-gradient-to-br from-green-50 to-green-100';
                icon.className = 'w-20 h-20 mx-auto rounded-full flex items-center justify-center text-4xl mb-4 bg-green-500 text-white';
                icon.innerHTML = '<i class="fas fa-trophy"></i>';
                title.textContent = 'Félicitations !';
                title.className = 'text-2xl font-bold mb-2 text-green-800';
                message.textContent = 'Vous avez réussi ce quiz avec succès.';
                percentage.className = 'text-2xl font-bold text-green-600';
            } else {
                header.className = 'p-8 text-center bg-gradient-to-br from-orange-50 to-orange-100';
                icon.className = 'w-20 h-20 mx-auto rounded-full flex items-center justify-center text-4xl mb-4 bg-orange-500 text-white';
                icon.innerHTML = '<i class="fas fa-redo"></i>';
                title.textContent = 'Continuez vos efforts !';
                title.className = 'text-2xl font-bold mb-2 text-orange-800';
                message.textContent = 'Vous n\'avez pas atteint le score minimum. Révisez et réessayez !';
                percentage.className = 'text-2xl font-bold text-orange-600';
            }
            
            score.textContent = result.score + ' / ' + result.max_score;
            percentage.textContent = result.percentage + '%';
            detailsLink.href = '<?= APP_URL ?>/student/quiz/results/' + result.attempt_id;
            
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        // Initialiser la progression
        updateProgress();
    </script>
</body>
</html>
