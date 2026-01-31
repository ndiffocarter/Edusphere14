<?php
/**
 * Page Tarification
 * Edusphere - Plateforme E-Learning
 */
$title = 'Tarification';
ob_start();
?>

<div class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <section class="bg-gradient-to-r from-purple-600 to-indigo-600 py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-white/20 text-white mb-4">
                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
                Tarification simple
            </span>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">
                Une tarification <span class="text-yellow-300">transparente</span>
            </h1>
            <p class="text-xl text-purple-100">
                Pas d'abonnement, pas de frais cachés. Payez uniquement pour les cours que vous souhaitez suivre.
            </p>
        </div>
    </section>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <!-- Pour les apprenants -->
        <h2 class="text-2xl font-bold text-center text-gray-900 mb-8">Pour les apprenants</h2>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            <div class="bg-white rounded-2xl p-6 text-center border">
                <div class="w-12 h-12 mx-auto rounded-xl bg-purple-100 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <h3 class="font-semibold mb-2">Achat à l'unité</h3>
                <p class="text-sm text-gray-600">Achetez uniquement les cours qui vous intéressent, sans abonnement</p>
            </div>
            <div class="bg-white rounded-2xl p-6 text-center border">
                <div class="w-12 h-12 mx-auto rounded-xl bg-green-100 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h3 class="font-semibold mb-2">Accès à vie</h3>
                <p class="text-sm text-gray-600">Une fois acheté, le cours vous appartient pour toujours</p>
            </div>
            <div class="bg-white rounded-2xl p-6 text-center border">
                <div class="w-12 h-12 mx-auto rounded-xl bg-yellow-100 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                </div>
                <h3 class="font-semibold mb-2">Certificats inclus</h3>
                <p class="text-sm text-gray-600">Obtenez un certificat de complétion pour chaque cours terminé</p>
            </div>
            <div class="bg-white rounded-2xl p-6 text-center border">
                <div class="w-12 h-12 mx-auto rounded-xl bg-blue-100 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <h3 class="font-semibold mb-2">Support communautaire</h3>
                <p class="text-sm text-gray-600">Accédez aux discussions et à l'entraide entre apprenants</p>
            </div>
        </div>

        <!-- CTA Apprenants -->
        <div class="gradient-primary rounded-3xl p-8 text-center text-white mb-16">
            <h3 class="text-2xl font-bold mb-4">Commencez à apprendre dès aujourd'hui</h3>
            <p class="text-purple-100 mb-6">
                Explorez notre catalogue de cours et trouvez celui qui correspond à vos objectifs.
                Chaque cours a son propre prix, défini par l'instructeur.
            </p>
            <a href="/courses" class="inline-flex items-center bg-white text-purple-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                Explorer les cours
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </a>
        </div>

        <!-- Pour les instructeurs -->
        <h2 class="text-2xl font-bold text-center text-gray-900 mb-8">Pour les instructeurs</h2>
        
        <div class="bg-white rounded-3xl border-2 border-purple-200 p-8 mb-8">
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-6">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-700 mb-2">Recommandé</span>
                    <h3 class="text-2xl font-bold">Programme Instructeur</h3>
                    <p class="text-gray-600 mt-2">Partagez votre expertise et générez des revenus</p>
                </div>
                <div class="text-right">
                    <div class="text-4xl font-bold text-purple-600">85%</div>
                    <div class="text-sm text-gray-600">de revenus pour vous</div>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-4 mb-6">
                <div class="flex items-center gap-3">
                    <div class="w-5 h-5 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <span class="text-sm">Publication gratuite de vos cours</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-5 h-5 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <span class="text-sm">Conservation de 85% des revenus</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-5 h-5 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <span class="text-sm">Outils de création de cours intuitifs</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-5 h-5 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <span class="text-sm">Statistiques détaillées sur vos ventes</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-5 h-5 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <span class="text-sm">Support dédié aux instructeurs</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-5 h-5 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <span class="text-sm">Paiements sécurisés via PayPal</span>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-4">
                <a href="/register" class="flex-1 gradient-primary text-white text-center px-6 py-3 rounded-lg font-semibold hover:opacity-90 transition inline-flex items-center justify-center">
                    Devenir instructeur
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
                <a href="/about" class="flex-1 border-2 border-purple-600 text-purple-600 text-center px-6 py-3 rounded-lg font-semibold hover:bg-purple-50 transition">
                    En savoir plus
                </a>
            </div>
        </div>

        <!-- Commission explanation -->
        <div class="bg-gradient-to-r from-purple-50 to-indigo-50 rounded-3xl p-8">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-12 h-12 rounded-xl bg-white flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold">Comment fonctionne la commission ?</h3>
            </div>
            
            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div class="bg-white rounded-xl p-6 text-center">
                    <div class="text-4xl font-bold text-purple-600 mb-2">85%</div>
                    <div class="font-semibold mb-2">Part du Professeur</div>
                    <p class="text-sm text-gray-600">
                        Vous conservez 85% de chaque vente. Pour un cours à 100€, vous recevez 85€.
                    </p>
                </div>
                <div class="bg-white rounded-xl p-6 text-center">
                    <div class="text-4xl font-bold text-indigo-600 mb-2">15%</div>
                    <div class="font-semibold mb-2">Commission Plateforme</div>
                    <p class="text-sm text-gray-600">
                        Couvre l'hébergement, le support, les paiements et la promotion.
                    </p>
                </div>
            </div>

            <div class="bg-gray-100 rounded-xl p-4">
                <div class="grid sm:grid-cols-2 gap-3 text-sm">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Hébergement des cours
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Traitement des paiements 
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Support technique
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Outils d'analyse avancés
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include VIEWS_PATH . '/layouts/main.php';
?>
