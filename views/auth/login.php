<?php $title = 'Connexion'; ob_start(); ?>

<div class="min-h-screen flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full">
        <div class="text-center mb-8">
            <a href="/" class="inline-flex items-center text-3xl font-bold gradient-text">
                <span class="mr-2">🎓</span> Edusphere
            </a>
            <h1 class="text-2xl font-bold text-gray-900 mt-6">Connexion</h1>
            <p class="text-gray-600 mt-2">Accédez à votre espace d'apprentissage</p>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-8">
            <form method="POST" action="/login" class="space-y-6">
                <?= csrf_field() ?>
                
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                        Adresse email
                    </label>
                    <input type="email" id="email" name="email" required
                           value="<?= old('email') ?>"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                           placeholder="votre@email.com">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        Mot de passe
                    </label>
                    <input type="password" id="password" name="password" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition"
                           placeholder="••••••••">
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center">
                        <input type="checkbox" name="remember" class="w-4 h-4 text-purple-600 rounded">
                        <span class="ml-2 text-sm text-gray-600">Se souvenir de moi</span>
                    </label>
                    <a href="/forgot-password" class="text-sm text-purple-600 hover:text-purple-700">
                        Mot de passe oublié ?
                    </a>
                </div>

                <button type="submit" 
                        class="w-full gradient-primary text-white py-3 rounded-lg font-semibold hover:opacity-90 transition">
                    Se connecter
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-gray-600">
                    Pas encore de compte ?
                    <a href="/register" class="text-purple-600 hover:text-purple-700 font-semibold">
                        S'inscrire
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); ?>
<?php include VIEWS_PATH . '/layouts/main.php'; ?>
