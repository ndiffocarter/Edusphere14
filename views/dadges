<?php
/**
 * Vue Vérification de Certificat
 * Edusphere - Plateforme E-Learning
 */

$pageTitle = 'Vérification du certificat';
include VIEWS_PATH . '/layouts/main.php';
?>

<div class="min-h-screen bg-gray-50 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full">
        <?php if ($valid && $certificate): ?>
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <!-- Header vert -->
                <div class="bg-gradient-to-r from-green-500 to-emerald-600 px-6 py-8 text-center text-white">
                    <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-check-circle text-5xl"></i>
                    </div>
                    <h1 class="text-2xl font-bold">Certificat Vérifié</h1>
                    <p class="text-green-100 mt-1">Ce certificat est authentique</p>
                </div>

                <!-- Détails -->
                <div class="px-6 py-8">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between py-3 border-b border-gray-100">
                            <span class="text-gray-500">Numéro</span>
                            <span class="font-mono font-bold text-gray-900"><?= htmlspecialchars($certificate['certificate_number']) ?></span>
                        </div>
                        <div class="flex items-center justify-between py-3 border-b border-gray-100">
                            <span class="text-gray-500">Titulaire</span>
                            <span class="font-medium text-gray-900"><?= htmlspecialchars($certificate['student_name']) ?></span>
                        </div>
                        <div class="flex items-center justify-between py-3 border-b border-gray-100">
                            <span class="text-gray-500">Cours</span>
                            <span class="font-medium text-gray-900 text-right max-w-[200px]"><?= htmlspecialchars($certificate['course_title']) ?></span>
                        </div>
                        <div class="flex items-center justify-between py-3 border-b border-gray-100">
                            <span class="text-gray-500">Formateur</span>
                            <span class="font-medium text-gray-900"><?= htmlspecialchars($certificate['professor_name']) ?></span>
                        </div>
                        <div class="flex items-center justify-between py-3 border-b border-gray-100">
                            <span class="text-gray-500">Durée</span>
                            <span class="font-medium text-gray-900"><?= $certificate['duration_hours'] ?> heures</span>
                        </div>
                        <div class="flex items-center justify-between py-3">
                            <span class="text-gray-500">Date d'obtention</span>
                            <span class="font-medium text-gray-900"><?= date('d/m/Y', strtotime($certificate['issued_at'])) ?></span>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="bg-gray-50 px-6 py-4 text-center">
                    <p class="text-sm text-gray-500">
                        Vérifié par <span class="text-primary font-semibold">Edusphere</span>
                    </p>
                </div>
            </div>
        <?php else: ?>
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <!-- Header rouge -->
                <div class="bg-gradient-to-r from-red-500 to-rose-600 px-6 py-8 text-center text-white">
                    <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-times-circle text-5xl"></i>
                    </div>
                    <h1 class="text-2xl font-bold">Certificat Non Trouvé</h1>
                    <p class="text-red-100 mt-1">Ce numéro de certificat n'existe pas</p>
                </div>

                <div class="px-6 py-8 text-center">
                    <p class="text-gray-600 mb-6">
                        Le numéro de certificat que vous avez entré n'a pas été trouvé dans notre base de données.
                        Veuillez vérifier le numéro et réessayer.
                    </p>
                    <a href="<?= APP_URL ?>" class="inline-flex items-center text-primary hover:underline">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Retour à l'accueil
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <!-- Formulaire de recherche -->
        <div class="mt-8 bg-white rounded-xl shadow-lg p-6">
            <h3 class="font-semibold text-gray-900 mb-4">Vérifier un autre certificat</h3>
            <form action="<?= APP_URL ?>/verify" method="GET" class="flex space-x-2">
                <input 
                    type="text" 
                    name="number" 
                    placeholder="Numéro du certificat (ex: CERT-XXXXXXXXXX)"
                    class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                    required>
                <button type="submit" class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-primary-hover transition">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>
    </div>
</div>
