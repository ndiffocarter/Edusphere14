<?php
/**
 * Page À propos
 * Edusphere - Plateforme E-Learning
 */
$title = 'À propos';
ob_start();
?>

<div class="bg-gray-50 min-h-screen">
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-purple-600 to-indigo-600 py-20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">
                À propos d'<span class="text-yellow-300">Edusphere</span>
            </h1>
            <p class="text-xl text-purple-100">
                Edusphere est bien plus qu'une plateforme d'apprentissage en ligne. C'est une communauté 
                passionnée qui croit que l'éducation de qualité devrait être accessible à tous.
            </p>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div class="bg-white rounded-2xl p-6 shadow-lg text-center">
                <svg class="w-8 h-8 mx-auto mb-3 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                <div class="text-3xl font-bold text-gray-900">50,000+</div>
                <div class="text-gray-600">Étudiants</div>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-lg text-center">
                <svg class="w-8 h-8 mx-auto mb-3 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                <div class="text-3xl font-bold text-gray-900">1,200+</div>
                <div class="text-gray-600">Cours</div>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-lg text-center">
                <svg class="w-8 h-8 mx-auto mb-3 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M12 14l9-5-9-5-9 5 9 5z"/>
                    <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/>
                </svg>
                <div class="text-3xl font-bold text-gray-900">500+</div>
                <div class="text-gray-600">Instructeurs</div>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-lg text-center">
                <svg class="w-8 h-8 mx-auto mb-3 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                </svg>
                <div class="text-3xl font-bold text-gray-900">98%</div>
                <div class="text-gray-600">Satisfaction</div>
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Notre Mission</h2>
                <p class="text-gray-600 mb-6">
                    Chez Edusphere, nous croyons que chaque personne mérite d'avoir accès à une éducation 
                    de qualité, peu importe où elle se trouve. Notre mission est de démocratiser l'apprentissage 
                    en connectant les meilleurs experts avec des apprenants motivés du monde entier.
                </p>
                <p class="text-gray-600">
                    Nous offrons une plateforme intuitive et accessible où les instructeurs peuvent partager 
                    leur expertise et les étudiants peuvent développer leurs compétences à leur propre rythme.
                </p>
            </div>
            <div class="bg-gradient-to-r from-purple-100 to-indigo-100 rounded-2xl p-8">
                <img 
                    src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=600&h=400&fit=crop" 
                    alt="Étudiants apprenant" 
                    class="rounded-xl shadow-lg"
                >
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="bg-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Nos Valeurs</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    Ces valeurs guident chacune de nos décisions et nous permettent de créer 
                    la meilleure expérience d'apprentissage possible.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-gray-50 rounded-2xl p-6">
                    <div class="w-12 h-12 rounded-xl bg-purple-100 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-lg mb-2">Excellence</h3>
                    <p class="text-sm text-gray-600">
                        Nous visons l'excellence dans tout ce que nous faisons, de la qualité des cours à l'expérience utilisateur.
                    </p>
                </div>
                <div class="bg-gray-50 rounded-2xl p-6">
                    <div class="w-12 h-12 rounded-xl bg-red-100 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-lg mb-2">Passion</h3>
                    <p class="text-sm text-gray-600">
                        La passion pour l'apprentissage et le partage des connaissances est au cœur de notre communauté.
                    </p>
                </div>
                <div class="bg-gray-50 rounded-2xl p-6">
                    <div class="w-12 h-12 rounded-xl bg-yellow-100 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-lg mb-2">Innovation</h3>
                    <p class="text-sm text-gray-600">
                        Nous innovons constamment pour offrir les meilleures méthodes d'apprentissage et technologies.
                    </p>
                </div>
                <div class="bg-gray-50 rounded-2xl p-6">
                    <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-lg mb-2">Accessibilité</h3>
                    <p class="text-sm text-gray-600">
                        L'éducation doit être accessible à tous, partout dans le monde.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="gradient-primary rounded-3xl p-8 md:p-12 text-center text-white">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Prêt à rejoindre l'aventure ?</h2>
            <p class="text-purple-100 max-w-2xl mx-auto mb-8">
                Que vous soyez un apprenant curieux ou un expert souhaitant partager ses connaissances, 
                Edusphere est fait pour vous.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/courses" class="bg-white text-purple-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                    Explorer les cours
                </a>
                <a href="/register" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-purple-600 transition">
                    Devenir instructeur
                </a>
            </div>
        </div>
    </section>
</div>

<?php
$content = ob_get_clean();
include VIEWS_PATH . '/layouts/main.php';
?>
