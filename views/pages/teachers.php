<?php
/**
 * Page Professeurs
 * Edusphere - Plateforme E-Learning
 */
$title = 'Nos Professeurs';
ob_start();
?>

<div class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <section class="bg-gradient-to-r from-purple-600 to-indigo-600 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">
                Nos <span class="text-yellow-300">Instructeurs</span>
            </h1>
            <p class="text-xl text-purple-100 max-w-2xl mx-auto">
                Apprenez auprès d'experts passionnés et reconnus dans leur domaine
            </p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Recherche -->
        <div class="max-w-md mx-auto mb-12">
            <div class="relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input 
                    type="text" 
                    id="searchProfessors"
                    placeholder="Rechercher un professeur..."
                    class="w-full pl-10 pr-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                >
            </div>
        </div>

        <!-- Grille de professeurs -->
        <?php if (empty($professors)): ?>
            <div class="text-center py-16">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Aucun professeur trouvé</h3>
                <p class="text-gray-600">Essayez une autre recherche</p>
            </div>
        <?php else: ?>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="professorsGrid">
                <?php foreach ($professors as $professor): ?>
                    <div class="bg-white rounded-2xl border p-6 text-center hover:shadow-lg transition professor-card" data-name="<?= strtolower($professor['full_name'] ?? '') ?>">
                        <!-- Avatar -->
                        <div class="w-20 h-20 mx-auto mb-4 rounded-full overflow-hidden bg-gradient-to-r from-purple-500 to-indigo-500 flex items-center justify-center">
                            
                                <span class="text-2xl font-bold text-white">
                                    <?= strtoupper(substr($professor['full_name'] ?? 'P', 0, 1)) ?>
                                </span>
                            
                        </div>
                        
                        <!-- Nom -->
                        <h3 class="font-semibold text-lg text-gray-900 mb-2">
                            <?= htmlspecialchars($professor['full_name'] ?? 'Professeur') ?>
                        </h3>
                        
                        <!-- Bio -->
                        <p class="text-sm text-gray-600 line-clamp-2 mb-4">
                            <?= htmlspecialchars($professor['bio'] ?? 'Instructeur passionné sur Edusphere') ?>
                        </p>
                        
                        <!-- Stats -->
                        <div class="flex items-center justify-center gap-4 text-sm text-gray-500">
                            <div class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                                <span><?= $professor['course_count'] ?? 0 ?> cours</span>
                            </div>
                            <div class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                                <span><?= $professor['student_count'] ?? 0 ?></span>
                            </div>
                        </div>
                        
                        <!-- Bouton Voir profil -->
                      <!--  <a href="/profile/<?= $professor['id'] ?>" class="mt-4 inline-block text-purple-600 hover:text-purple-700 font-medium text-sm">
                            Voir le profil →
                        </a>-->
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.getElementById('searchProfessors').addEventListener('input', function(e) {
    const search = e.target.value.toLowerCase();
    document.querySelectorAll('.professor-card').forEach(card => {
        const name = card.dataset.name;
        card.style.display = name.includes(search) ? 'block' : 'none';
    });
});
</script>

<?php
$content = ob_get_clean();
include VIEWS_PATH . '/layouts/main.php';
?>
