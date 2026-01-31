<?php
/**
 * Page Résultats de Quiz
 * Edusphere - Plateforme E-Learning
 */
$title = 'Résultats du Quiz';
ob_start();

$passed = $attempt['passed'] ?? false;
$score = $attempt['score'] ?? 0;
$maxScore = $attempt['max_score'] ?? 0;
$percentage = $maxScore > 0 ? round(($score / $maxScore) * 100) : 0;
?>

<div class="p-8 max-w-3xl mx-auto">
    <!-- Header avec résultat -->
    <div class="bg-white rounded-2xl border p-8 text-center mb-8">
        <!-- Cercle de score -->
        <div class="relative w-32 h-32 mx-auto mb-6">
            <svg class="w-full h-full transform -rotate-90">
                <circle 
                    cx="64" cy="64" r="56" 
                    fill="none" 
                    stroke="#e5e7eb" 
                    stroke-width="12"
                />
                <circle 
                    cx="64" cy="64" r="56" 
                    fill="none" 
                    stroke="<?= $passed ? '#22c55e' : '#ef4444' ?>" 
                    stroke-width="12"
                    stroke-linecap="round"
                    stroke-dasharray="<?= $percentage * 3.52 ?>, 352"
                />
            </svg>
            <div class="absolute inset-0 flex items-center justify-center">
                <span class="text-3xl font-bold <?= $passed ? 'text-green-600' : 'text-red-600' ?>">
                    <?= $percentage ?>%
                </span>
            </div>
        </div>

        <?php if ($passed): ?>
            <div class="inline-flex items-center gap-2 bg-green-100 text-green-700 px-4 py-2 rounded-full mb-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Quiz réussi !
            </div>
        <?php else: ?>
            <div class="inline-flex items-center gap-2 bg-red-100 text-red-700 px-4 py-2 rounded-full mb-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Quiz non réussi
            </div>
        <?php endif; ?>

        <h1 class="text-2xl font-bold text-gray-900 mb-2"><?= htmlspecialchars($quiz['title'] ?? 'Quiz') ?></h1>
        <p class="text-gray-600 mb-4">
            Vous avez obtenu <span class="font-semibold"><?= $score ?></span> points sur <span class="font-semibold"><?= $maxScore ?></span>
        </p>
        <p class="text-sm text-gray-500">
            Score minimum requis : <?= $quiz['passing_score'] ?? 70 ?>%
        </p>
    </div>

    <!-- Récapitulatif des réponses -->
    <div class="bg-white rounded-2xl border overflow-hidden mb-8">
        <div class="p-6 border-b">
            <h2 class="text-lg font-semibold text-gray-900">Détail des réponses</h2>
        </div>
        <div class="divide-y">
            <?php foreach ($responses ?? [] as $index => $response): ?>
                <div class="p-6">
                    <div class="flex items-start gap-4">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 <?= $response['is_correct'] ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' ?>">
                            <?php if ($response['is_correct']): ?>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            <?php else: ?>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            <?php endif; ?>
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-900 mb-2">
                                Question <?= $index + 1 ?> : <?= htmlspecialchars($response['question']) ?>
                            </p>
                            <p class="text-sm mb-1">
                                <span class="text-gray-500">Votre réponse :</span>
                                <span class="<?= $response['is_correct'] ? 'text-green-600' : 'text-red-600' ?> font-medium">
                                    <?= htmlspecialchars($response['selected_answer'] ?? 'Non répondu') ?>
                                </span>
                            </p>
                            <?php if (!$response['is_correct'] && !empty($response['correct_answer'])): ?>
                                <p class="text-sm">
                                    <span class="text-gray-500">Bonne réponse :</span>
                                    <span class="text-green-600 font-medium"><?= htmlspecialchars($response['correct_answer']) ?></span>
                                </p>
                            <?php endif; ?>
                        </div>
                        <div class="text-right">
                            <span class="text-sm font-medium <?= $response['is_correct'] ? 'text-green-600' : 'text-gray-400' ?>">
                                +<?= $response['is_correct'] ? ($response['points'] ?? 1) : 0 ?> pts
                            </span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Actions -->
    <div class="flex items-center justify-between">
        <a href="/student/courses/<?= $course_id ?? '' ?>" class="text-purple-600 hover:text-purple-700 flex items-center gap-2 font-medium">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Retour au cours
        </a>
        
        <?php if (!$passed): ?>
            <a href="/student/quiz/<?= $quiz['id'] ?>" class="gradient-primary text-white px-6 py-3 rounded-lg font-semibold hover:opacity-90 transition flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                Réessayer le quiz
            </a>
        <?php endif; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
include VIEWS_PATH . '/layouts/dashboard.php';
?>
