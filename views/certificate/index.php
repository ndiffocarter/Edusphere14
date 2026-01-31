<?php
/**
 * Vue Liste des Certificats - Design Corrigé
 * Edusphere - Plateforme E-Learning
 */
$pageTitle = 'Mes Certificats';
$currentPage = 'certificates';
ob_start();
?>

<div class="max-w-6xl mx-auto space-y-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">🎓 Mes Certificats</h1>
            <p class="text-gray-500">Retrouvez ici vos diplômes obtenus après avoir terminé vos formations.</p>
        </div>
    </div>

    <?php if (empty($certificates)): ?>
        <!-- État vide -->
        <div class="bg-white rounded-3xl border-2 border-dashed border-gray-200 py-20 text-center space-y-4">
            <div class="w-20 h-20 bg-gray-50 text-gray-300 rounded-full flex items-center justify-center mx-auto">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
            </div>
            <p class="text-gray-500 font-medium">Vous n'avez pas encore de certificats. Terminez un cours pour en obtenir un !</p>
            <a href="/student/courses" class="inline-block px-6 py-2.5 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition">Voir mes cours en cours</a>
        </div>
    <?php else: ?>
        <!-- Grille de Certificats -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($certificates as $cert): ?>
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all flex flex-col overflow-hidden group">
                    <!-- Preview Image -->
                    <div class="relative aspect-video bg-gray-100 overflow-hidden">
                        <img src="<?= asset($cert['thumbnail_url'] ?: 'assets/course-placeholder.jpg') ?>" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" 
                             alt="Cours">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent flex items-end p-4">
                            <span class="text-white text-[10px] font-bold uppercase tracking-widest bg-blue-600 px-2 py-1 rounded">
                                Certifié
                            </span>
                        </div>
                    </div>

                    <!-- Contenu -->
                    <div class="p-5 flex-1 flex flex-col space-y-3">
                        <h3 class="font-bold text-gray-900 leading-tight line-clamp-2 h-10">
                            <?= htmlspecialchars($cert['course_title']) ?>
                        </h3>
                        
                        <div class="space-y-1">
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-tighter">Formateur</p>
                            <p class="text-sm text-gray-700 font-medium truncate">
                                <?= htmlspecialchars($cert['professor_name'] ?? 'Professeur Edusphere') ?>
                            </p>
                        </div>

                        <div class="flex items-center justify-between pt-2">
                            <div class="text-[10px] text-gray-500 font-bold uppercase">
                                Délivré le : <?= date('d/m/Y', strtotime($cert['issued_at'])) ?>
                            </div>
                        </div>

                        <div class="pt-4 mt-auto border-t border-gray-50 flex items-center gap-2">
                            <a href="/certificates/<?= $cert['id'] ?>/download" 
                               class="flex-1 text-center py-2.5 bg-gray-900 text-white rounded-xl text-sm font-bold hover:bg-black transition shadow-sm">
                                📥 Télécharger
                            </a>
                            <a href="/certificates/verify/<?= $cert['certificate_number'] ?>" 
                               class="p-2.5 text-blue-600 bg-blue-50 rounded-xl hover:bg-blue-100 transition" 
                               title="Vérifier l'authenticité">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </a>
                        </div>
                        
                        <!-- Numéro de Certificat -->
                        <p class="text-[9px] text-gray-300 font-mono text-center pt-2">
                            ID : <?= $cert['certificate_number'] ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require_once VIEWS_PATH . '/layouts/dashboard.php';
?>