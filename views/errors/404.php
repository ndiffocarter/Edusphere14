<?php $title = 'Page non trouvée'; ob_start(); ?>

<div class="min-h-screen flex items-center justify-center py-12 px-4">
    <div class="text-center">
        <div class="text-8xl mb-6">🔍</div>
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Page non trouvée</h1>
        <p class="text-xl text-gray-600 mb-8">La page que vous recherchez n'existe pas ou a été déplacée.</p>
        <a href="/" class="gradient-primary text-white px-8 py-3 rounded-lg font-semibold inline-block hover:opacity-90 transition">
            Retour à l'accueil
        </a>
    </div>
</div>

<?php $content = ob_get_clean(); ?>
<?php include VIEWS_PATH . '/layouts/main.php'; ?>
