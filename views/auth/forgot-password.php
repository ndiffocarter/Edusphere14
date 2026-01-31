<?php $title = 'Mot de passe oublié'; ob_start(); ?>
<div class="min-h-screen flex items-center justify-center py-12 px-4 bg-gray-50">
    <div class="max-w-md w-full space-y-8 bg-white p-8 rounded-2xl shadow-xl">
        <div class="text-center">
            <h2 class="text-3xl font-bold text-gray-900">Mot de passe oublié ?</h2>
            <p class="mt-2 text-gray-600">Saisissez votre email pour recevoir un lien.</p>
        </div>
        <form action="/forgot-password" method="POST" class="mt-8 space-y-6">
            <?= csrf_field() ?>
            <input type="email" name="email" required class="w-full p-3 border rounded-xl" placeholder="Votre email">
            <button type="submit" class="w-full py-3 bg-blue-600 text-white rounded-xl font-bold">Envoyer le lien</button>
        </form>
        <div class="text-center mt-4">
            <a href="/login" class="text-blue-600 text-sm font-bold">Retour à la connexion</a>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); include VIEWS_PATH . '/layouts/main.php'; ?>