<?php
/**
 * Vue Création de Session Live - Design Corrigé
 */
$title = 'Planifier un Live - Edusphere';
$pageTitle = 'Nouveau Direct';
$currentPage = 'live-sessions';
ob_start();
?>

<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="mb-6">
        <a href="/professor/live-sessions" class="inline-flex items-center text-sm text-blue-600 font-bold mb-2 hover:text-blue-800 transition">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Retour aux sessions
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Planifier une session en direct</h1>
        <p class="text-gray-500">Créez un événement interactif pour vos apprenants.</p>
    </div>

    <form action="/professor/live-sessions" method="POST" class="space-y-6">
        <?= csrf_field() ?>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-6">
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Titre de la session</label>
                <input type="text" name="title" required placeholder="Ex: Coaching hebdomadaire" 
                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Cours associé (Optionnel)</label>
                <select name="course_id" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-white outline-none">
                    <option value="">-- Session ouverte à tous --</option>
                    <?php foreach ($courses as $course): ?>
                        <option value="<?= $course['id'] ?>"><?= htmlspecialchars($course['title']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Date et Heure</label>
                    <input type="datetime-local" name="scheduled_at" required 
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Durée estimée (min)</label>
                    <input type="number" name="duration_minutes" value="60" 
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Nombre max de participants</label>
                <input type="number" name="max_participants" value="100" 
                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Description</label>
                <textarea name="description" rows="3" placeholder="De quoi allez-vous parler ?" 
                          class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition"></textarea>
            </div>
        </div>

        <div class="flex justify-end gap-4 pt-4">
            <a href="/professor/live-sessions" class="px-8 py-3 border border-gray-200 rounded-xl font-bold text-gray-600 hover:bg-gray-50 transition">Annuler</a>
            <button type="submit" class="px-8 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-xl font-bold hover:shadow-lg transition-all">Créer la session</button>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
require_once VIEWS_PATH . '/layouts/dashboard.php';
?>