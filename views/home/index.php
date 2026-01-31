<?php 
// Récupérer le nombre de cours par catégorie
$db = \Database::getInstance();
$courseCounts = [];
$countResults = $db->fetchAll("SELECT category_id, COUNT(*) as count FROM courses WHERE status = 'published' GROUP BY category_id");
foreach ($countResults as $row) {
    $courseCounts[$row['category_id']] = $row['count'];
}

ob_start(); 
?>

<!-- Hero Section avec design amélioré -->
<section class="relative gradient-primary text-white py-24 overflow-hidden">
    <!-- Decorative elements -->
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-white/5 rounded-full blur-3xl animate-float"></div>
    <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-yellow-400/10 rounded-full blur-3xl"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <div class="hero-animate inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full text-sm mb-6">
                    <span class="animate-pulse">🚀</span>
                    <span>Plateforme #1 de formation en ligne</span>
                </div>
                <h1 class="hero-animate-delay text-4xl md:text-5xl lg:text-6xl font-bold mb-6 leading-tight">
                    Apprenez sans limites avec <span class="text-yellow-300">Edusphere</span>
                </h1>
                <p class="hero-animate-delay-2 text-xl text-purple-100 mb-8 leading-relaxed">
                    Accédez à des milliers de cours de qualité, dispensés par des experts passionnés. 
                    Développez vos compétences à votre rythme.
                </p>
                <div class="hero-animate-delay-2 flex flex-col sm:flex-row gap-4">
                    <a href="/courses" class="bg-white text-purple-600 px-8 py-4 rounded-xl font-semibold text-center hover:bg-purple-50 transition shadow-lg shadow-purple-900/30 flex items-center justify-center gap-2 hover-lift">
                        <span>Explorer les cours</span>
                        <span>→</span>
                    </a>
                    <a href="/register" class="border-2 border-white/50 text-white px-8 py-4 rounded-xl font-semibold text-center hover:bg-white hover:text-purple-600 transition backdrop-blur-sm">
                        S'inscrire gratuitement
                    </a>
                </div>
                
                <!-- Trust badges -->
                <div class="hero-animate-delay-2 flex flex-wrap items-center gap-6 mt-10 text-sm text-purple-200">
                    <div class="flex items-center gap-2">
                        <span class="text-green-400">✓</span> Accès illimité
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-green-400">✓</span> Certificats reconnus
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-green-400">✓</span> Support 24/7
                    </div>
                </div>
            </div>
            <div class="hidden md:block hero-animate-right">
                <div class="bg-white/10 backdrop-blur-md rounded-3xl p-8 text-center border border-white/20 shadow-2xl">
                    <div class="text-7xl mb-6 animate-float">🎓</div>
                    <p class="text-purple-100 mb-6">Rejoignez notre communauté d'apprenants</p>
                    <div class="grid grid-cols-3 gap-4">
                        <div class="bg-white/10 rounded-2xl p-5 backdrop-blur-sm border border-white/10">
                            <div class="text-3xl font-bold text-yellow-300"><?= $stats['courses'] ?? 0 ?>+</div>
                            <div class="text-sm text-purple-200 mt-1">Cours</div>
                        </div>
                        <div class="bg-white/10 rounded-2xl p-5 backdrop-blur-sm border border-white/10">
                            <div class="text-3xl font-bold text-yellow-300"><?= $stats['students'] ?? 0 ?>+</div>
                            <div class="text-sm text-purple-200 mt-1">Étudiants</div>
                        </div>
                        <div class="bg-white/10 rounded-2xl p-5 backdrop-blur-sm border border-white/10">
                            <div class="text-3xl font-bold text-yellow-300"><?= $stats['professors'] ?? 0 ?>+</div>
                            <div class="text-sm text-purple-200 mt-1">Professeurs</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Catégories avec compteur de cours -->
<?php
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

function getCategoryIcon($categoryName, $dbIcon, $iconMap) {
    if (!empty($dbIcon) && mb_strlen($dbIcon) <= 4 && preg_match('/[\x{1F300}-\x{1F9FF}]/u', $dbIcon)) {
        return $dbIcon;
    }
    $nameLower = mb_strtolower(trim($categoryName));
    foreach ($iconMap as $keyword => $icon) {
        if (strpos($nameLower, $keyword) !== false) {
            return $icon;
        }
    }
    return '📚';
}
?>
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14 animate-on-scroll animate-fade-up">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Explorez par <span class="text-purple-600">catégorie</span></h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Trouvez le cours parfait parmi nos différentes catégories de formation</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <?php $catIndex = 0; foreach ($categories as $category): ?>
                <a href="/courses?category=<?= $category['id'] ?>" 
                   class="animate-on-scroll animate-fade-up delay-<?= min($catIndex * 100, 400) ?> bg-gradient-to-br from-gray-50 to-gray-100 hover:from-purple-50 hover:to-purple-100 rounded-2xl p-6 text-center transition-all duration-300 group border border-gray-100 hover:border-purple-200 hover:shadow-lg hover:shadow-purple-100 hover-lift">
                    <div class="w-16 h-16 mx-auto mb-4 bg-white rounded-2xl flex items-center justify-center text-3xl shadow-sm group-hover:shadow-md transition-shadow">
                        <?= getCategoryIcon($category['name'], $category['icon'] ?? '', $categoryIcons) ?>
                    </div>
                    <h3 class="font-semibold text-gray-800 group-hover:text-purple-600 transition mb-1">
                        <?= htmlspecialchars($category['name']) ?>
                    </h3>
                    <p class="text-sm text-gray-500">
                        <?= $courseCounts[$category['id']] ?? 0 ?> cours
                    </p>
                </a>
            <?php $catIndex++; endforeach; ?>
        </div>
    </div>
</section>

<!-- Cours populaires avec design amélioré -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-14 animate-on-scroll animate-fade-up">
            <div>
                <h2 class="text-3xl md:text-4xl font-bold mb-2">Cours <span class="text-purple-600">populaires</span></h2>
                <p class="text-gray-600">Les cours les plus appréciés par nos étudiants</p>
            </div>
            <a href="/courses" class="hidden md:flex items-center gap-2 text-purple-600 hover:text-purple-700 font-semibold group">
                Voir tout 
                <span class="group-hover:translate-x-1 transition-transform">→</span>
            </a>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php $courseIndex = 0; foreach ($popularCourses as $course): ?>
                <a href="/courses/<?= $course['id'] ?>" class="animate-on-scroll animate-fade-up delay-<?= min($courseIndex * 100, 300) ?> bg-white rounded-2xl shadow-sm overflow-hidden hover:shadow-xl transition-all duration-300 group border border-gray-100 hover-lift">
                    <div class="aspect-video bg-gray-200 relative overflow-hidden">
                        <?php if ($course['thumbnail_url']): ?>
                            <img src="<?= asset($course['thumbnail_url']) ?>" alt="<?= htmlspecialchars($course['title']) ?>" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center text-4xl bg-gradient-to-br from-purple-100 to-purple-200">
                                📚
                            </div>
                        <?php endif; ?>
                        <?php if ($course['price'] == 0): ?>
                            <span class="absolute top-3 right-3 bg-green-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg">Gratuit</span>
                        <?php endif; ?>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    </div>
                    <div class="p-5">
                        <h3 class="font-semibold text-gray-800 group-hover:text-purple-600 transition line-clamp-2 mb-2">
                            <?= htmlspecialchars($course['title']) ?>
                        </h3>
                        <p class="text-sm text-gray-500 flex items-center gap-1">
                            <span class="text-purple-400">👨‍🏫</span>
                            <?= htmlspecialchars($course['professor_name'] ?? 'Professeur') ?>
                        </p>
                        <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-100">
                            <div class="flex items-center text-sm text-gray-500">
                                <span class="text-yellow-500 mr-1">⭐</span>
                                <span class="font-medium text-gray-700"><?= number_format($course['average_rating'] ?? 0, 1) ?></span>
                                <span class="mx-2 text-gray-300">•</span>
                                <span><?= $course['enrollment_count'] ?? 0 ?> inscrits</span>
                            </div>
                        </div>
                        <div class="mt-3">
                            <span class="font-bold text-lg <?= $course['price'] > 0 ? 'text-purple-600' : 'text-green-600' ?>">
                                <?= $course['price'] > 0 ? format_price($course['price']) : 'Gratuit' ?>
                            </span>
                        </div>
                    </div>
                </a>
            <?php $courseIndex++; endforeach; ?>
        </div>
        <div class="text-center mt-10 md:hidden animate-on-scroll animate-fade-up">
            <a href="/courses" class="inline-flex items-center gap-2 text-purple-600 hover:text-purple-700 font-semibold">
                Voir tous les cours →
            </a>
        </div>
    </div>
</section>

<!-- Enseignants avec design amélioré -->
<?php if (!empty($topProfessors)): ?>
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14 animate-on-scroll animate-fade-up">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Nos meilleurs <span class="text-purple-600">enseignants</span></h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Apprenez auprès d'experts reconnus dans leur domaine</p>
        </div>
        <div class="grid md:grid-cols-4 gap-8">
            <?php $profIndex = 0; foreach ($topProfessors as $professor): ?>
                <div class="text-center group animate-on-scroll animate-scale delay-<?= min($profIndex * 100, 300) ?>">
                    <div class="relative inline-block">
                        <div class="w-28 h-28 mx-auto rounded-full bg-gradient-to-br from-purple-400 to-purple-600 p-1 shadow-lg group-hover:shadow-purple-200 transition-all duration-300 group-hover:scale-105">
                            <div class="w-full h-full rounded-full bg-white flex items-center justify-center text-3xl overflow-hidden">
                                <?php if ($professor['avatar_url']): ?>
                                    <img src="<?= asset($professor['avatar_url']) ?>" alt="" class="w-full h-full object-cover">
                                <?php else: ?>
                                    👨‍🏫
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="absolute -bottom-1 -right-1 bg-green-500 text-white text-xs px-2 py-0.5 rounded-full">Pro</div>
                    </div>
                    <h3 class="font-semibold mt-4 text-lg"><?= htmlspecialchars($professor['full_name'] ?? 'Professeur') ?></h3>
                    <div class="flex items-center justify-center gap-4 mt-2 text-sm">
                        <span class="text-gray-500"><span class="font-medium text-gray-700"><?= $professor['course_count'] ?? 0 ?></span> cours</span>
                        <span class="text-purple-600"><span class="font-medium"><?= $professor['student_count'] ?? 0 ?></span> étudiants</span>
                    </div>
                </div>
            <?php $profIndex++; endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA amélioré -->
<section class="py-24 gradient-primary relative overflow-hidden">
    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.05\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-50"></div>
    <div class="max-w-4xl mx-auto px-4 text-center text-white relative z-10">
        <div class="animate-on-scroll animate-fade-up inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full text-sm mb-6">
            <span>🎯</span>
            <span>Commencez dès aujourd'hui</span>
        </div>
        <h2 class="animate-on-scroll animate-fade-up delay-100 text-3xl md:text-5xl font-bold mb-6">Prêt à commencer votre parcours ?</h2>
        <p class="animate-on-scroll animate-fade-up delay-200 text-xl text-purple-100 mb-10 max-w-2xl mx-auto">
            Rejoignez des milliers d'apprenants et développez vos compétences avec les meilleurs experts.
        </p>
        <div class="animate-on-scroll animate-fade-up delay-300 flex flex-col sm:flex-row gap-4 justify-center">
            <a href="/register" class="inline-flex items-center justify-center gap-2 bg-white text-purple-600 px-10 py-4 rounded-xl font-semibold text-lg hover:bg-purple-50 transition shadow-xl shadow-purple-900/30 hover-lift">
                Créer mon compte gratuit
                <span>→</span>
            </a>
            <a href="/courses" class="inline-flex items-center justify-center gap-2 border-2 border-white/50 text-white px-10 py-4 rounded-xl font-semibold text-lg hover:bg-white/10 transition">
                Parcourir les cours
            </a>
        </div>
    </div>
</section>

<!-- Section Témoignages -->
<section class="py-24 bg-gray-50 relative overflow-hidden">
    <div class="absolute top-0 left-1/4 w-72 h-72 bg-purple-200/30 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-1/4 w-72 h-72 bg-yellow-200/30 rounded-full blur-3xl"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center max-w-3xl mx-auto mb-16 animate-on-scroll animate-fade-up">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">
                Ce que disent nos <span class="text-purple-600">étudiants</span>
            </h2>
            <p class="text-gray-600 text-lg">
                Découvrez les témoignages de ceux qui ont transformé leur carrière grâce à Edusphere
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Témoignage 1 -->
            <div class="animate-on-scroll animate-fade-up delay-100 bg-white p-8 rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 relative group hover-lift">
                <div class="absolute top-6 right-6 text-purple-200 text-6xl font-serif">"</div>
                
                <div class="flex gap-1 mb-6">
                    <?php for ($i = 0; $i < 5; $i++): ?>
                        <span class="text-yellow-400">⭐</span>
                    <?php endfor; ?>
                </div>
                
                <p class="text-gray-700 mb-6 leading-relaxed relative z-10">
                    "Grâce à Edusphere, j'ai pu me reconvertir dans le développement web en seulement 6 mois. Les cours sont clairs et les professeurs très pédagogues."
                </p>
                
                <div class="flex items-center gap-4 pt-6 border-t border-gray-100">
                    <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop&crop=face" 
                         alt="Alice Martin" 
                         class="w-12 h-12 rounded-full object-cover ring-2 ring-purple-100">
                    <div>
                        <p class="font-semibold text-gray-900">Alice Martin</p>
                        <p class="text-sm text-gray-500">Développeuse Web</p>
                    </div>
                </div>
            </div>

            <!-- Témoignage 2 -->
            <div class="animate-on-scroll animate-fade-up delay-200 bg-white p-8 rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 relative group hover-lift">
                <div class="absolute top-6 right-6 text-purple-200 text-6xl font-serif">"</div>
                
                <div class="flex gap-1 mb-6">
                    <?php for ($i = 0; $i < 5; $i++): ?>
                        <span class="text-yellow-400">⭐</span>
                    <?php endfor; ?>
                </div>
                
                <p class="text-gray-700 mb-6 leading-relaxed relative z-10">
                    "La qualité des formations est exceptionnelle. J'ai particulièrement apprécié les projets pratiques qui m'ont permis de constituer mon portfolio."
                </p>
                
                <div class="flex items-center gap-4 pt-6 border-t border-gray-100">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop&crop=face" 
                         alt="Pierre Dubois" 
                         class="w-12 h-12 rounded-full object-cover ring-2 ring-purple-100">
                    <div>
                        <p class="font-semibold text-gray-900">Pierre Dubois</p>
                        <p class="text-sm text-gray-500">Designer UI/UX</p>
                    </div>
                </div>
            </div>

            <!-- Témoignage 3 -->
            <div class="animate-on-scroll animate-fade-up delay-300 bg-white p-8 rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 relative group hover-lift">
                <div class="absolute top-6 right-6 text-purple-200 text-6xl font-serif">"</div>
                
                <div class="flex gap-1 mb-6">
                    <?php for ($i = 0; $i < 5; $i++): ?>
                        <span class="text-yellow-400">⭐</span>
                    <?php endfor; ?>
                </div>
                
                <p class="text-gray-700 mb-6 leading-relaxed relative z-10">
                    "Les certificats Edusphere sont reconnus par les entreprises. Grâce à ma formation, j'ai décroché le poste de mes rêves en marketing digital."
                </p>
                
                <div class="flex items-center gap-4 pt-6 border-t border-gray-100">
                    <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&h=100&fit=crop&crop=face" 
                         alt="Sophie Laurent" 
                         class="w-12 h-12 rounded-full object-cover ring-2 ring-purple-100">
                    <div>
                        <p class="font-semibold text-gray-900">Sophie Laurent</p>
                        <p class="text-sm text-gray-500">Consultante Marketing</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $content = ob_get_clean(); ?>
<?php include VIEWS_PATH . '/layouts/main.php'; ?>
