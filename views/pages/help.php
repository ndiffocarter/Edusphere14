<?php
/**
 * Page Centre d'Aide
 * Edusphere - Plateforme E-Learning
 */
$title = "Centre d'Aide";
ob_start();
?>

<div class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <section class="bg-gradient-to-r from-purple-600 to-indigo-600 py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="w-16 h-16 mx-auto rounded-2xl gradient-primary flex items-center justify-center mb-6">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">
                Centre <span class="text-yellow-300">d'Aide</span>
            </h1>
            <p class="text-xl text-purple-100 max-w-2xl mx-auto mb-8">
                Comment pouvons-nous vous aider aujourd'hui ?
                Trouvez des réponses à vos questions ou contactez notre équipe.
            </p>

            <!-- Recherche -->
            <div class="max-w-xl mx-auto relative">
                <svg class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input 
                    type="text" 
                    id="helpSearch"
                    placeholder="Rechercher dans l'aide..."
                    class="w-full pl-12 pr-4 py-4 text-lg rounded-xl border-0 focus:ring-2 focus:ring-purple-500"
                >
            </div>
        </div>
    </section>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <!-- Catégories -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-16">
            <div class="bg-white rounded-2xl border p-6 hover:shadow-lg transition cursor-pointer help-category">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold">Cours et apprentissage</h3>
                </div>
                <p class="text-sm text-gray-600 mb-4">Comment accéder aux cours, suivre votre progression et obtenir vos certificats</p>
                <ul class="space-y-2">
                    <li><a href="#" class="text-sm text-purple-600 hover:underline">Accéder à mes cours</a></li>
                    <li><a href="#" class="text-sm text-purple-600 hover:underline">Télécharger des ressources</a></li>
                    <li><a href="#" class="text-sm text-purple-600 hover:underline">Obtenir un certificat</a></li>
                </ul>
            </div>

            <div class="bg-white rounded-2xl border p-6 hover:shadow-lg transition cursor-pointer help-category">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold">Paiements et facturation</h3>
                </div>
                <p class="text-sm text-gray-600 mb-4">Gérer vos paiements, demander un remboursement et consulter vos factures</p>
                <ul class="space-y-2">
                    <li><a href="#" class="text-sm text-purple-600 hover:underline">Modes de paiement</a></li>
                    <li><a href="#" class="text-sm text-purple-600 hover:underline">Demander un remboursement</a></li>
                    <li><a href="#" class="text-sm text-purple-600 hover:underline">Historique des achats</a></li>
                </ul>
            </div>

            <div class="bg-white rounded-2xl border p-6 hover:shadow-lg transition cursor-pointer help-category">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold">Compte et profil</h3>
                </div>
                <p class="text-sm text-gray-600 mb-4">Modifier vos informations personnelles et gérer votre compte</p>
                <ul class="space-y-2">
                    <li><a href="#" class="text-sm text-purple-600 hover:underline">Modifier mon profil</a></li>
                    <li><a href="#" class="text-sm text-purple-600 hover:underline">Changer mon mot de passe</a></li>
                    <li><a href="#" class="text-sm text-purple-600 hover:underline">Supprimer mon compte</a></li>
                </ul>
            </div>

            <div class="bg-white rounded-2xl border p-6 hover:shadow-lg transition cursor-pointer help-category">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-lg bg-red-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold">Problèmes techniques</h3>
                </div>
                <p class="text-sm text-gray-600 mb-4">Résoudre les problèmes de lecture vidéo et de connexion</p>
                <ul class="space-y-2">
                    <li><a href="#" class="text-sm text-purple-600 hover:underline">Vidéo ne se charge pas</a></li>
                    <li><a href="#" class="text-sm text-purple-600 hover:underline">Problème de connexion</a></li>
                    <li><a href="#" class="text-sm text-purple-600 hover:underline">Compatibilité navigateur</a></li>
                </ul>
            </div>

            <div class="bg-white rounded-2xl border p-6 hover:shadow-lg transition cursor-pointer help-category">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-lg bg-yellow-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold">Communication</h3>
                </div>
                <p class="text-sm text-gray-600 mb-4">Contacter les instructeurs et participer aux discussions</p>
                <ul class="space-y-2">
                    <li><a href="#" class="text-sm text-purple-600 hover:underline">Envoyer un message</a></li>
                    <li><a href="#" class="text-sm text-purple-600 hover:underline">Participer aux discussions</a></li>
                    <li><a href="#" class="text-sm text-purple-600 hover:underline">Signaler un contenu</a></li>
                </ul>
            </div>

            <div class="bg-white rounded-2xl border p-6 hover:shadow-lg transition cursor-pointer help-category">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-lg bg-indigo-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold">Devenir instructeur</h3>
                </div>
                <p class="text-sm text-gray-600 mb-4">Créer et publier vos propres cours sur la plateforme</p>
                <ul class="space-y-2">
                    <li><a href="#" class="text-sm text-purple-600 hover:underline">S'inscrire comme instructeur</a></li>
                    <li><a href="#" class="text-sm text-purple-600 hover:underline">Créer un cours</a></li>
                    <li><a href="#" class="text-sm text-purple-600 hover:underline">Revenus et commissions</a></li>
                </ul>
            </div>
        </div>

        <!-- Contact Section -->
        <h2 class="text-2xl font-bold text-center text-gray-900 mb-8">
            Vous n'avez pas trouvé de réponse ?
        </h2>
        <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl border p-6 text-center">
                <svg class="w-10 h-10 mx-auto text-purple-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <h3 class="font-semibold mb-2">Email</h3>
                <p class="text-sm text-gray-600 mb-4">
                    Envoyez-nous un email et nous vous répondrons sous 24h
                </p>
                <a href="mailto:support@edusphere.com" class="inline-block border border-purple-600 text-purple-600 px-4 py-2 rounded-lg text-sm hover:bg-purple-50 transition">
                    support@edusphere.com
                </a>
            </div>

            <div class="bg-white rounded-2xl border p-6 text-center">
                <svg class="w-10 h-10 mx-auto text-purple-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
                <h3 class="font-semibold mb-2">Chat en direct</h3>
                <p class="text-sm text-gray-600 mb-4">
                    Discutez avec notre équipe en temps réel
                </p>
                <button class="gradient-primary text-white px-4 py-2 rounded-lg text-sm hover:opacity-90 transition">
                    Démarrer un chat
                </button>
            </div>

            <div class="bg-white rounded-2xl border p-6 text-center">
                <svg class="w-10 h-10 mx-auto text-purple-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <h3 class="font-semibold mb-2">Horaires</h3>
                <p class="text-sm text-gray-600 mb-4">
                    Notre équipe est disponible du lundi au vendredi
                </p>
                <p class="font-medium">9h00 - 18h00 (CET)</p>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('helpSearch').addEventListener('input', function(e) {
    const search = e.target.value.toLowerCase();
    document.querySelectorAll('.help-category').forEach(card => {
        const text = card.textContent.toLowerCase();
        card.style.display = text.includes(search) ? 'block' : 'none';
    });
});
</script>

<?php
$content = ob_get_clean();
include VIEWS_PATH . '/layouts/main.php';
?>
