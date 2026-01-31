<?php $title = 'Nouveau mot de passe'; ob_start(); ?>
<div class="min-h-screen flex items-center justify-center py-12 px-4 bg-gray-50">
    <div class="max-w-md w-full space-y-8 bg-white p-8 rounded-2xl shadow-xl">
        <h2 class="text-2xl font-bold text-center">Nouveau mot de passe</h2>
        <form action="/reset-password" method="POST" class="mt-8 space-y-6">
            <?= csrf_field() ?>
            <input type="hidden" name="token" value="<?= $token ?>">
            <input type="password" name="password" required class="w-full p-3 border rounded-xl" placeholder="Nouveau mot de passe">
            <input type="password" name="password_confirm" required class="w-full p-3 border rounded-xl" placeholder="Confirmez le mot de passe">
            <button type="submit" class="w-full py-3 bg-green-600 text-white rounded-xl font-bold">Mettre à jour</button>
        </form>
    </div>
</div>
<?php $content = ob_get_clean(); include VIEWS_PATH . '/layouts/main.php'; ?>