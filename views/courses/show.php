<?php 
$title = htmlspecialchars($course['title']); 

// Mapping des icônes par nom de catégorie
$categoryIcons = [
    'développement web' => '💻', 'web development' => '💻', 'développement' => '💻',
    'development' => '💻', 'programmation' => '💻', 'programming' => '💻',
    'design' => '🎨', 'graphisme' => '🎨', 'ui/ux' => '🎨',
    'marketing' => '📈', 'digital marketing' => '📈',
    'business' => '💼', 'entreprise' => '💼', 'gestion' => '💼', 'management' => '💼',
    'musique' => '🎵', 'music' => '🎵', 'audio' => '🎵',
    'photographie' => '📷', 'photography' => '📷', 'photo' => '📷',
    'vidéo' => '🎬', 'video' => '🎬',
    'santé' => '🏥', 'health' => '🏥', 'fitness' => '💪', 'sport' => '⚽',
    'langue' => '🌍', 'language' => '🌍', 'langues' => '🌍',
    'sciences' => '🔬', 'science' => '🔬',
    'data' => '📊', 'données' => '📊', 'analytics' => '📊',
    'finance' => '💰', 'comptabilité' => '💰', 'accounting' => '💰',
    'éducation' => '🎓', 'education' => '🎓', 'enseignement' => '🎓',
    'art' => '🖼️', 'arts' => '🖼️',
    'cuisine' => '🍳', 'cooking' => '🍳', 'gastronomie' => '🍳',
];

function getCategoryIconDetail($categoryName, $iconMap) {
    $nameLower = mb_strtolower(trim($categoryName));
    foreach ($iconMap as $keyword => $icon) {
        if (strpos($nameLower, $keyword) !== false) {
            return $icon;
        }
    }
    return '📚';
}

ob_start(); 
?>

<div class="bg-gray-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2">
                <div class="inline-flex items-center gap-2 bg-purple-500/20 text-purple-300 text-sm font-medium px-3 py-1.5 rounded-full mb-4">
                    <span><?= getCategoryIconDetail($course['category_name'] ?? 'Cours', $categoryIcons) ?></span>
                    <?= htmlspecialchars($course['category_name'] ?? 'Cours') ?>
                </div>
                <h1 class="text-3xl md:text-4xl font-bold mb-4"><?= htmlspecialchars($course['title']) ?></h1>
                <p class="text-xl text-gray-300 mb-6"><?= htmlspecialchars($course['short_description'] ?? '') ?></p>
                
                <div class="flex flex-wrap items-center gap-4 text-sm">
                    <div class="flex items-center">
                        <span class="text-yellow-400 mr-1">⭐</span>
                        <span class="font-semibold"><?= number_format($course['average_rating'] ?? 0, 1) ?></span>
                        <span class="text-gray-400 ml-1">(<?= $course['review_count'] ?? 0 ?> avis)</span>
                    </div>
                    <div class="text-gray-400">•</div>
                    <div><?= $course['enrollment_count'] ?? 0 ?> étudiants inscrits</div>
                    <div class="text-gray-400">•</div>
                    <div>
                        <?= match($course['level']) {
                            'beginner' => '🌱 Débutant',
                            'intermediate' => '🌿 Intermédiaire',
                            'advanced' => '🌳 Avancé',
                            default => $course['level']
                        } ?>
                    </div>
                </div>

                <div class="flex items-center mt-6">
                    <div class="w-12 h-12 rounded-full bg-purple-600 flex items-center justify-center overflow-hidden">
                        <?php if ($course['professor_avatar']): ?>
                            <img src="<?= asset($course['professor_avatar']) ?>" alt="" class="w-full h-full object-cover">
                        <?php else: ?>
                            <span class="text-xl">👨‍🏫</span>
                        <?php endif; ?>
                    </div>
                    <div class="ml-3">
                        <div class="font-semibold"><?= htmlspecialchars($course['professor_name'] ?? 'Professeur') ?></div>
                        <div class="text-sm text-gray-400">Instructeur</div>
                    </div>
                </div>
            </div>

            <!-- Carte d'achat -->
            <div class="lg:col-span-1">
                <div class="bg-white text-gray-900 rounded-xl shadow-xl overflow-hidden sticky top-24">
                    <?php if ($course['thumbnail_url']): ?>
                        <img src="<?= asset($course['thumbnail_url']) ?>" alt="" class="w-full aspect-video object-cover">
                    <?php else: ?>
                        <div class="w-full aspect-video bg-gradient-to-br from-purple-100 to-purple-200 flex items-center justify-center text-6xl">📚</div>
                    <?php endif; ?>
                    
                    <div class="p-6">
                        <div class="text-3xl font-bold text-purple-600 mb-4">
                            <?= $course['price'] > 0 ? format_price($course['price']) : 'Gratuit' ?>
                        </div>
                        
                        <?php if ($isEnrolled): ?>
                            <a href="/student/course/<?= $course['id'] ?>" 
                               class="block w-full gradient-primary text-white text-center py-3 rounded-lg font-semibold hover:opacity-90 transition">
                                Continuer le cours
                            </a>
                        <?php elseif (is_logged_in()): ?>
                            <a href="/checkout/<?= $course['id'] ?>" 
                               class="block w-full gradient-primary text-white text-center py-3 rounded-lg font-semibold hover:opacity-90 transition">
                                <?= $course['price'] > 0 ? 'Acheter maintenant' : "S'inscrire gratuitement" ?>
                            </a>
                        <?php else: ?>
                            <a href="/login?redirect=/courses/<?= $course['id'] ?>" 
                               class="block w-full gradient-primary text-white text-center py-3 rounded-lg font-semibold hover:opacity-90 transition">
                                Se connecter pour s'inscrire
                            </a>
                        <?php endif; ?>
                        
                        <ul class="mt-6 space-y-3 text-sm">
                            <li class="flex items-center text-gray-600">
                                <span class="mr-2">📚</span>
                                <?= count($sections) ?> sections
                            </li>
                            <li class="flex items-center text-gray-600">
                                <span class="mr-2">🎥</span>
                                <?php 
                                    $totalLessons = 0;
                                    foreach ($sections as $s) $totalLessons += count($s['lessons'] ?? []);
                                    echo $totalLessons;
                                ?> leçons
                            </li>
                            <li class="flex items-center text-gray-600">
                                <span class="mr-2">⏱️</span>
                                <?= $course['duration_hours'] ?? 0 ?>h de contenu
                            </li>
                            <li class="flex items-center text-gray-600">
                                <span class="mr-2">📱</span>
                                Accès sur mobile et desktop
                            </li>
                            <li class="flex items-center text-gray-600">
                                <span class="mr-2">🏆</span>
                                Certificat de complétion
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <!-- Description -->
            <section class="mb-12">
                <h2 class="text-2xl font-bold mb-4">Description du cours</h2>
                <div class="prose max-w-none text-gray-600">
                    <?= nl2br(htmlspecialchars($course['description'] ?? 'Aucune description disponible.')) ?>
                </div>
            </section>

            <!-- Programme -->
            <section class="mb-12">
                <h2 class="text-2xl font-bold mb-6">Programme du cours</h2>
                <div class="space-y-4">
                    <?php foreach ($sections as $index => $section): ?>
                        <div class="border rounded-xl overflow-hidden">
                            <button class="w-full flex items-center justify-between p-4 bg-gray-50 hover:bg-gray-100 transition text-left"
                                    onclick="this.nextElementSibling.classList.toggle('hidden')">
                                <div>
                                    <span class="font-semibold">Section <?= $index + 1 ?>: <?= htmlspecialchars($section['title']) ?></span>
                                    <span class="text-sm text-gray-500 ml-2"><?= count($section['lessons'] ?? []) ?> leçons</span>
                                </div>
                                <span class="text-gray-400">▼</span>
                            </button>
                            <div class="<?= $index > 0 ? 'hidden' : '' ?>">
                                <?php foreach ($section['lessons'] ?? [] as $lesson): ?>
                                    <div class="flex items-center justify-between p-4 border-t hover:bg-gray-50">
                                        <div class="flex items-center">
                                            <span class="text-gray-400 mr-3">
                                                <?= $lesson['video_url'] ? '🎥' : '📄' ?>
                                            </span>
                                            <span><?= htmlspecialchars($lesson['title']) ?></span>
                                            <?php if ($lesson['is_free']): ?>
                                                <span class="ml-2 text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded">Gratuit</span>
                                            <?php endif; ?>
                                        </div>
                                        <span class="text-sm text-gray-500"><?= $lesson['duration_minutes'] ?? 0 ?> min</span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Avis -->
            <section>
                <h2 class="text-2xl font-bold mb-6">Avis des étudiants</h2>
                
                <!-- Formulaire d'avis pour les étudiants inscrits -->
                <?php if (isset($canReview) && $canReview): ?>
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-2 border-blue-200 rounded-xl p-6 mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Donnez votre avis sur ce cours</h3>
                        <form id="review-form" class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Note</label>
                                <div class="flex gap-2" id="rating-stars">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <button type="button" 
                                                class="rating-star text-3xl text-gray-300 hover:text-yellow-400 transition" 
                                                data-rating="<?= $i ?>">☆</button>
                                    <?php endfor; ?>
                                </div>
                                <input type="hidden" id="rating-input" name="rating" value="0">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Votre commentaire</label>
                                <textarea id="comment-input" 
                                          name="comment" 
                                          rows="4" 
                                          class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                                          placeholder="Partagez votre expérience avec ce cours..."></textarea>
                            </div>
                            
                            <div class="flex items-center gap-4">
                                <button type="submit" 
                                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium transition">
                                    Publier mon avis
                                </button>
                                <div id="review-message" class="hidden text-sm"></div>
                            </div>
                        </form>
                    </div>
                <?php elseif (isset($hasReviewed) && $hasReviewed): ?>
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                        <p class="text-green-800">✓ Vous avez déjà laissé un avis sur ce cours. Merci !</p>
                    </div>
                <?php elseif (!is_logged_in()): ?>
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-6">
                        <p class="text-gray-700">
                            <a href="/login" class="text-blue-600 hover:underline">Connectez-vous</a> 
                            et inscrivez-vous au cours pour laisser un avis.
                        </p>
                    </div>
                <?php elseif (!$isEnrolled): ?>
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-6">
                        <p class="text-gray-700">Inscrivez-vous au cours pour laisser un avis.</p>
                    </div>
                <?php endif; ?>
                
                <?php if (empty($reviews)): ?>
                    <p class="text-gray-500">Aucun avis pour le moment. Soyez le premier à donner votre avis !</p>
                <?php else: ?>
                    <div class="space-y-6">
                        <?php foreach ($reviews as $review): ?>
                            <div class="bg-white border rounded-xl p-6">
                                <div class="flex items-start justify-between">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center overflow-hidden">
                                            <?php if ($review['avatar_url']): ?>
                                                <img src="<?= asset($review['avatar_url']) ?>" alt="" class="w-full h-full object-cover">
                                            <?php else: ?>
                                                <span>👤</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="ml-3">
                                            <div class="font-semibold"><?= htmlspecialchars($review['full_name'] ?? 'Étudiant') ?></div>
                                            <div class="text-sm text-gray-500"><?= format_date($review['created_at']) ?></div>
                                        </div>
                                    </div>
                                    <div class="flex text-yellow-400 text-xl">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <span><?= $i <= $review['rating'] ? '★' : '☆' ?></span>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                <?php if ($review['comment']): ?>
                                    <p class="mt-4 text-gray-600"><?= htmlspecialchars($review['comment']) ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </div>
</div>

<script>
// Gestion des étoiles de notation
document.querySelectorAll('.rating-star').forEach(star => {
    star.addEventListener('click', function() {
        const rating = parseInt(this.dataset.rating);
        document.getElementById('rating-input').value = rating;
        
        // Mettre à jour l'affichage des étoiles
        document.querySelectorAll('.rating-star').forEach((s, index) => {
            if (index < rating) {
                s.textContent = '★';
                s.classList.remove('text-gray-300');
                s.classList.add('text-yellow-400');
            } else {
                s.textContent = '☆';
                s.classList.remove('text-yellow-400');
                s.classList.add('text-gray-300');
            }
        });
    });
});

// Soumission du formulaire d'avis
const reviewForm = document.getElementById('review-form');
if (reviewForm) {
    reviewForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const rating = document.getElementById('rating-input').value;
        const comment = document.getElementById('comment-input').value.trim();
        const messageEl = document.getElementById('review-message');
        
        if (rating == 0) {
            messageEl.textContent = 'Veuillez sélectionner une note';
            messageEl.className = 'text-red-600';
            messageEl.classList.remove('hidden');
            return;
        }
        
        fetch('/api/reviews', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                course_id: '<?= $course['id'] ?>',
                rating: parseInt(rating),
                comment: comment
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                messageEl.textContent = 'Avis publié avec succès !';
                messageEl.className = 'text-green-600';
                messageEl.classList.remove('hidden');
                setTimeout(() => location.reload(), 1500);
            } else {
                messageEl.textContent = data.error || 'Erreur lors de la publication';
                messageEl.className = 'text-red-600';
                messageEl.classList.remove('hidden');
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            messageEl.textContent = 'Erreur lors de la publication';
            messageEl.className = 'text-red-600';
            messageEl.classList.remove('hidden');
        });
    });
}
</script>

<?php $content = ob_get_clean(); ?>
<?php include VIEWS_PATH . '/layouts/main.php'; ?>
