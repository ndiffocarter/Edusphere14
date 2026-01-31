<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Edusphere' ?> - Plateforme E-Learning</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .gradient-text { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        
        /* Animations CSS */
        @keyframes fade-in-up {
            0% {
                opacity: 0;
                transform: translateY(30px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fade-in-left {
            0% {
                opacity: 0;
                transform: translateX(-30px);
            }
            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes fade-in-right {
            0% {
                opacity: 0;
                transform: translateX(30px);
            }
            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes scale-in {
            0% {
                opacity: 0;
                transform: scale(0.9);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }
        
        /* Classes d'animation */
        .animate-on-scroll {
            opacity: 0;
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }
        
        .animate-on-scroll.animate-fade-up {
            transform: translateY(30px);
        }
        
        .animate-on-scroll.animate-fade-left {
            transform: translateX(-30px);
        }
        
        .animate-on-scroll.animate-fade-right {
            transform: translateX(30px);
        }
        
        .animate-on-scroll.animate-scale {
            transform: scale(0.9);
        }
        
        .animate-on-scroll.is-visible {
            opacity: 1;
            transform: translateY(0) translateX(0) scale(1);
        }
        
        /* Animation de flottement */
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
        
        /* Délais d'animation pour les éléments en cascade */
        .delay-100 { transition-delay: 0.1s; }
        .delay-200 { transition-delay: 0.2s; }
        .delay-300 { transition-delay: 0.3s; }
        .delay-400 { transition-delay: 0.4s; }
        .delay-500 { transition-delay: 0.5s; }
        .delay-600 { transition-delay: 0.6s; }
        .delay-700 { transition-delay: 0.7s; }
        
        /* Hover animations améliorées */
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .hover-lift:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.15);
        }
        
        /* Animation du hero au chargement */
        .hero-animate {
            animation: fade-in-up 0.8s ease-out forwards;
        }
        .hero-animate-delay {
            animation: fade-in-up 0.8s ease-out 0.2s forwards;
            opacity: 0;
        }
        .hero-animate-delay-2 {
            animation: fade-in-up 0.8s ease-out 0.4s forwards;
            opacity: 0;
        }
        .hero-animate-right {
            animation: fade-in-right 0.8s ease-out 0.3s forwards;
            opacity: 0;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/" class="flex items-center">
                        <span class="text-2xl mr-2">🎓</span>
                        <span class="text-xl font-bold gradient-text">Edusphere</span>
                    </a>
                    <div class="hidden md:flex ml-10 space-x-8">
                        <a href="/courses" class="text-gray-700 hover:text-purple-600 transition">Cours</a>
                        <a href="/teachers" class="text-gray-700 hover:text-purple-600 transition">Enseignants</a>
                         <a href="/pricing" class="text-gray-700 hover:text-purple-600 transition">Tarifs</a>
                          <a href="/about" class="text-gray-700 hover:text-purple-600 transition">À propos</a>
                    </div>
                </div>
                <!-- Desktop Auth -->
                <div class="hidden md:flex items-center space-x-4">
                    <?php if (is_logged_in()): ?>
                        <?php $dashboardUrl = match(current_user()['role']) {
                            'admin' => '/admin/dashboard',
                            'professor' => '/professor/dashboard',
                            default => '/student/dashboard'
                        }; ?>
                        <a href="<?= $dashboardUrl ?>" class="text-gray-700 hover:text-purple-600 transition"><b>TABLEAU DE BORD</b></a>
                        <a href="/logout" class="gradient-primary text-white px-4 py-2 rounded-lg hover:opacity-90 transition">Déconnexion</a>
                    <?php else: ?>
                        <a href="/login" class="text-gray-700 hover:text-purple-600 transition">Connexion</a>
                        <a href="/register" class="gradient-primary text-white px-4 py-2 rounded-lg hover:opacity-90 transition">Inscription</a>
                    <?php endif; ?>
                </div>
                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-btn" class="p-2 rounded-lg text-gray-600 hover:bg-gray-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden pb-4">
                <div class="space-y-2">
                    <a href="/courses" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">Cours</a>
                    <a href="/teachers" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">Enseignants</a>
                    <a href="/pricing" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">Tarifs</a>
                    <a href="/about" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg">À propos</a>
                    <hr>
                    <?php if (is_logged_in()): ?>
                        <?php $dashboardUrl = match(current_user()['role']) {
                            'admin' => '/admin/dashboard',
                            'professor' => '/professor/dashboard',
                            default => '/student/dashboard'
                        }; ?>
                        <a href="<?= $dashboardUrl ?>" class="block px-4 py-2 gradient-primary text-white rounded-lg text-center font-medium"><b>TABLEAU DE BORD</b></a>
                        <a href="/logout" class="block px-4 py-2 text-red-600 hover:bg-red-50 rounded-lg">Déconnexion</a>
                    <?php else: ?>
                        <div class="pt-2 border-t border-gray-200 mt-2 space-y-2">
                            <a href="/login" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg font-medium">Connexion</a>
                            <a href="/register" class="block px-4 py-2 gradient-primary text-white rounded-lg text-center font-medium">Inscription</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
    
    <script>
    document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    });
    </script>

    <!-- Messages Flash -->
    <?php if ($success = flash('success')): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mx-4 mt-4 rounded" role="alert">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>
    
    <?php if ($error = flash('error')): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mx-4 mt-4 rounded" role="alert">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <!-- Contenu principal -->
    <main>
        <?= $content ?? '' ?>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center mb-4">
                        <span class="text-2xl mr-2">🎓</span>
                        <span class="text-xl font-bold">Edusphere</span>
                    </div>
                    <p class="text-gray-400">La plateforme d'apprentissage en ligne qui vous accompagne vers la réussite.</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Navigation</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="/courses" class="hover:text-white transition">Cours</a></li>
                        <li><a href="/teachers" class="hover:text-white transition">Enseignants</a></li>
                        <li><a href="/about" class="hover:text-white transition">À propos</a></li>
                        <li><a href="/pricing" class="hover:text-white transition">Tarifs</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Ressources</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="/terms" class="hover:text-white transition">CGU</a></li>
                        <li><a href="/privacy" class="hover:text-white transition">Confidentialité</a></li>
                        <li><a href="/help" class="hover:text-white transition">Centre d'aide</a></li>
                        <li><a href="/faq" class="hover:text-white transition">FAQ</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-semibold mb-4">Contact</h4>
                    <p class="text-gray-400">contact@edusphere.com</p>
                        <div class="flex space-x-4 mt-4">
                        <a href="#" class="text-gray-400 hover:text-primary transition-colors">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-primary transition-colors">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-primary transition-colors">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M22.675 0h-21.35c-.732 0-1.325.593-1.325 1.325v21.351c0 .731.593 1.324 1.325 1.324h11.495v-9.294h-3.128v-3.622h3.128v-2.671c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12v9.293h6.116c.73 0 1.323-.593 1.323-1.325v-21.35c0-.732-.593-1.325-1.325-1.325z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; <?= date('Y') ?> Edusphere, tous droits réservés. Powered by <a href="https://climax-tech.com"><u>Climax Technoloy</u></a></p>
            </div>
        </div>
    </footer>

    <script>
        // Fermer les alertes après 5 secondes
        setTimeout(() => {
            document.querySelectorAll('[role="alert"]').forEach(el => {
                el.style.transition = 'opacity 0.5s';
                el.style.opacity = '0';
                setTimeout(() => el.remove(), 500);
            });
        }, 5000);
        
        // Intersection Observer pour les animations au scroll
        document.addEventListener('DOMContentLoaded', function() {
            const observerOptions = {
                root: null,
                rootMargin: '0px 0px -50px 0px',
                threshold: 0.1
            };
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        // Optionnel: arrêter d'observer après l'animation
                        // observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);
            
            // Observer tous les éléments avec la classe animate-on-scroll
            document.querySelectorAll('.animate-on-scroll').forEach(el => {
                observer.observe(el);
            });
        });
    </script>
</body>
</html>
