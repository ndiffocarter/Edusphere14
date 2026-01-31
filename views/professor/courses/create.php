<?php
$title = 'Créer un cours';
$pageTitle = 'Créer un nouveau cours';
$currentPage = 'courses';
ob_start();
?>

<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <a href="/professor/courses" class="inline-flex items-center text-gray-600 hover:text-gray-900 mb-4 transition">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Retour à mes cours
        </a>
        <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Créer un nouveau cours</h1>
        <p class="text-gray-600 mt-1">Remplissez les informations de base de votre cours</p>
    </div>

    <?php if (flash('error')): ?>
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-r-lg mb-6 flex items-center">
            <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <?= flash('error') ?>
        </div>
    <?php endif; ?>

    <form action="/professor/courses" method="POST" enctype="multipart/form-data" class="space-y-6">
        <?= csrf_field() ?>

        <!-- Informations de base -->
        <div class="bg-white rounded-xl shadow-sm border p-6">
            <h2 class="text-lg font-semibold mb-6 flex items-center text-gray-900">
                <span class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
                Informations de base
            </h2>

            <div class="space-y-5">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                        Titre du cours <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="title" 
                           id="title"
                           required
                           value="<?= old('title') ?>"
                           placeholder="Ex: Développement Web avec PHP et MySQL"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>

                <div>
                    <label for="short_description" class="block text-sm font-medium text-gray-700 mb-2">
                        Description courte <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="short_description" 
                           id="short_description"
                           required
                           maxlength="200"
                           value="<?= old('short_description') ?>"
                           placeholder="Une phrase qui résume votre cours"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    <p class="text-sm text-gray-500 mt-1">Maximum 200 caractères</p>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        Description complète <span class="text-red-500">*</span>
                    </label>
                    <textarea name="description" 
                              id="description"
                              required
                              rows="5"
                              placeholder="Décrivez en détail ce que les étudiants apprendront..."
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition resize-none"><?= old('description') ?></textarea>
                </div>
            </div>
        </div>

        <!-- Catégorie et niveau -->
        <div class="bg-white rounded-xl shadow-sm border p-6">
            <h2 class="text-lg font-semibold mb-6 flex items-center text-gray-900">
                <span class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                </span>
                Classification
            </h2>

            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Catégorie <span class="text-red-500">*</span>
                    </label>
                    <select name="category_id" 
                            id="category_id"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        <option value="">Sélectionnez une catégorie</option>
                        <?php foreach ($categories ?? [] as $category): ?>
                            <option value="<?= $category['id'] ?>" <?= old('category_id') === $category['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($category['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="level" class="block text-sm font-medium text-gray-700 mb-2">
                        Niveau <span class="text-red-500">*</span>
                    </label>
                    <select name="level" 
                            id="level"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        <option value="beginner" <?= old('level') === 'beginner' ? 'selected' : '' ?>>Débutant</option>
                        <option value="intermediate" <?= old('level') === 'intermediate' ? 'selected' : '' ?>>Intermédiaire</option>
                        <option value="advanced" <?= old('level') === 'advanced' ? 'selected' : '' ?>>Avancé</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Prix et durée -->
        <div class="bg-white rounded-xl shadow-sm border p-6">
            <h2 class="text-lg font-semibold mb-6 flex items-center text-gray-900">
                <span class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
                Prix et durée
            </h2>

            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                        Prix (€) <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="number" 
                               name="price" 
                               id="price"
                               required
                               min="0"
                               step="0.01"
                               value="<?= old('price', '0') ?>"
                               class="w-full px-4 py-3 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 font-medium">€</span>
                    </div>
                    <p class="text-sm text-gray-500 mt-1">0 pour un cours gratuit. Commission plateforme : <?= PLATFORM_COMMISSION ?>%</p>
                </div>

                <div>
                    <label for="duration_hours" class="block text-sm font-medium text-gray-700 mb-2">
                        Durée estimée (heures)
                    </label>
                    <input type="number" 
                           name="duration_hours" 
                           id="duration_hours"
                           min="0"
                           value="<?= old('duration_hours', '0') ?>"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>
            </div>
        </div>

        <!-- Image de couverture -->
        <div class="bg-white rounded-xl shadow-sm border p-6">
            <h2 class="text-lg font-semibold mb-6 flex items-center text-gray-900">
                <span class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </span>
                Image de couverture
            </h2>

            <div class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-blue-400 transition-all cursor-pointer" id="drop-zone" onclick="document.getElementById('thumbnail').click()">
                <input type="file" 
                       name="thumbnail" 
                       id="thumbnail"
                       accept="image/*"
                       class="hidden">
                <div id="upload-placeholder">
                    <svg class="w-12 h-12 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>
                    <p class="text-gray-600 mb-2">Glissez une image ici ou <span class="text-blue-600 font-medium">parcourir</span></p>
                    <p class="text-sm text-gray-500">PNG, JPG ou WebP. Max 5 Mo. Recommandé: 1280x720</p>
                </div>
                <img id="preview-image" src="" alt="Preview" class="hidden max-h-48 mx-auto rounded-lg">
            </div>
        </div>

        <!-- Actions -->
        <div class="flex flex-col sm:flex-row justify-end gap-3">
            <a href="/professor/courses" 
               class="px-6 py-3 border border-gray-300 rounded-lg font-medium hover:bg-gray-50 transition-all text-center">
                Annuler
            </a>
            <button type="submit" 
                    name="action"
                    value="draft"
                    class="px-6 py-3 bg-gray-600 text-white rounded-lg font-medium hover:bg-gray-700 transition-all">
                Enregistrer comme brouillon
            </button>
            <button type="submit" 
                    name="action"
                    value="continue"
                    class="px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg font-medium hover:from-blue-700 hover:to-purple-700 transition-all">
                Continuer vers le contenu
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropZone = document.getElementById('drop-zone');
    const fileInput = document.getElementById('thumbnail');
    const placeholder = document.getElementById('upload-placeholder');
    const preview = document.getElementById('preview-image');

    // Drag & Drop
    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('border-blue-400', 'bg-blue-50');
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('border-blue-400', 'bg-blue-50');
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('border-blue-400', 'bg-blue-50');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            fileInput.files = files;
            showPreview(files[0]);
        }
    });

    fileInput.addEventListener('change', function() {
        if (this.files.length > 0) {
            showPreview(this.files[0]);
        }
    });

    function showPreview(file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }
});
</script>

<?php
$content = ob_get_clean();
require_once VIEWS_PATH . '/layouts/dashboard.php';
?>