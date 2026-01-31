<?php $title = 'Inscription'; ob_start(); ?>

<style>
    /* Styles personnalisés pour garantir la sélection visuelle */
    .role-card {
        border-width: 2px;
        border-color: #f3f4f6; /* gray-200 */
        transition: all 0.2s ease-in-out;
    }
    
    /* Classe appliquée par JavaScript quand une carte est sélectionnée */
    .role-card-active {
        border-color: #7c3aed !important; /* purple-600 */
        background-color: #f5f3ff !important; /* purple-50 */
        box-shadow: 0 10px 15px -3px rgba(124, 58, 237, 0.1);
    }
</style>

<div class="min-h-screen flex items-center justify-center py-12 px-4 bg-gray-50">
    <div class="max-w-md w-full">
        <div class="text-center mb-8">
            <a href="/" class="inline-flex items-center text-3xl font-bold gradient-text">
                <span class="mr-2">🎓</span> Edusphere
            </a>
            <h1 class="text-2xl font-bold text-gray-900 mt-6">Créer un compte</h1>
            <p class="text-gray-500 mt-2">Rejoignez notre communauté d'apprenants</p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
            <form method="POST" action="/register" class="space-y-6">
                <?= csrf_field() ?>
                
                <!-- Nom Complet -->
                <div>
                    <label for="full_name" class="block text-xs font-bold text-gray-500 uppercase mb-2">Nom complet</label>
                    <input type="text" id="full_name" name="full_name" required value="<?= old('full_name') ?>"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 outline-none transition" placeholder="Jean Dupont">
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-xs font-bold text-gray-500 uppercase mb-2">Adresse Email</label>
                    <input type="email" id="email" name="email" required value="<?= old('email') ?>"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 outline-none transition" placeholder="votre@email.com">
                </div>

                <!-- Mot de passe -->
                <div>
                    <label for="password" class="block text-xs font-bold text-gray-500 uppercase mb-2">Mot de passe</label>
                    <input type="password" id="password" name="password" required minlength="8"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 outline-none transition" placeholder="••••••••">
                           <p class="text-xs text-gray-500 mt-1">Minimum 8 caractères</p>
                </div>
                <div>
                    <label for="password_confirm" class="block text-sm font-medium text-gray-700 mb-2">
                        Confirmer le mot de passe
                    </label>
                    <input type="password" id="password_confirm" name="password_confirm" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                           placeholder="••••••••">
                </div>

                <!-- Choix du Rôle -->
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-3">Je souhaite m'inscrire en tant que :</label>
                    <div class="grid grid-cols-2 gap-4">
                        
                        <!-- Carte Étudiant -->
                        <div id="card_student" onclick="selectRole('student')" 
                             class="role-card role-card-active relative p-5 rounded-2xl text-center cursor-pointer transition-all hover:border-purple-300">
                            <input type="radio" name="role" value="student" id="radio_student" class="hidden" checked>
                            <div class="text-4xl mb-2">🎓</div>
                            <div class="font-bold text-gray-900 text-sm">Étudiant</div>
                            <div class="text-[10px] text-gray-400 uppercase font-bold mt-1">Apprendre</div>
                        </div>

                        <!-- Carte Professeur -->
                        <div id="card_professor" onclick="selectRole('professor')" 
                             class="role-card relative p-5 rounded-2xl text-center cursor-pointer transition-all hover:border-purple-300">
                            <input type="radio" name="role" value="professor" id="radio_professor" class="hidden">
                            <div class="text-4xl mb-2">👨</div>
                            <div class="font-bold text-gray-900 text-sm">Professeur</div>
                            <div class="text-[10px] text-gray-400 uppercase font-bold mt-1">Enseigner</div>
                        </div>

                    </div>
                </div>

                <!-- Conditions -->
                <div class="flex items-start bg-gray-50 p-4 rounded-xl">
                    <input type="checkbox" id="terms" name="terms" required class="w-5 h-5 text-purple-600 border-gray-300 mt-0.5 cursor-pointer">
                    <label for="terms" class="ml-3 text-xs text-gray-500 leading-snug">
                        J'accepte les <a href="/terms" class="text-purple-600 font-bold hover:underline">conditions d'utilisation</a> 
                        et la <a href="/privacy" class="text-purple-600 font-bold hover:underline">politique de confidentialité</a>
                    </label>
                </div>

                <!-- Bouton Submit -->
                <button type="submit" class="w-full py-4 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-xl font-bold hover:shadow-lg transform hover:-translate-y-0.5 transition-all">
                    Créer mon compte
                </button>
            </form>

            <div class="mt-8 text-center pt-6 border-t border-gray-50">
                <p class="text-sm text-gray-500">Déjà inscrit ? <a href="/login" class="text-purple-600 font-bold ml-1">Se connecter</a></p>
            </div>
        </div>
    </div>
</div>

<script>
    /**
     * Fonction pour gérer la sélection de rôle
     * Cette méthode JavaScript est la plus fiable sur tous les navigateurs PC
     */
    function selectRole(role) {
        // 1. Décocher visuellement toutes les cartes (retrait de la classe active)
        document.querySelectorAll('.role-card').forEach(card => {
            card.classList.remove('role-card-active');
        });

        // 2. Cocher le bouton radio invisible correspondant pour le formulaire PHP
        const radio = document.getElementById('radio_' + role);
        if (radio) {
            radio.checked = true;
        }

        // 3. Activer visuellement la carte cliquée
        const selectedCard = document.getElementById('card_' + role);
        if (selectedCard) {
            selectedCard.classList.add('role-card-active');
        }
    }
</script>

<?php $content = ob_get_clean(); ?>
<?php include VIEWS_PATH . '/layouts/main.php'; ?>