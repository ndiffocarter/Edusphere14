<?php
/**
 * Vue Modification de Cours - Edusphere
 * Système complet de gestion (Sections & Leçons) avec protection JSON
 */
$title = 'Modifier - ' . htmlspecialchars($course['title']);
$pageTitle = 'Édition du cours';
$currentPage = 'courses';
ob_start();
?>

<!-- Import Quill.js (WYSIWYG) -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

<div class="max-w-6xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <a href="/professor/courses" class="inline-flex items-center text-sm text-blue-600 font-bold mb-2 hover:text-blue-800 transition">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Retour à mes cours
            </a>
            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900"><?= htmlspecialchars($course['title']) ?></h1>
        </div>
        
        <div class="flex items-center gap-3">
            <span class="px-3 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider <?= $course['status'] === 'published' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' ?>">
                ● <?= $course['status'] === 'published' ? 'Publié' : 'Brouillon' ?>
            </span>
            <?php if ($course['status'] === 'draft'): ?>
                <button onclick="publishCourse('<?= $course['id'] ?>')" class="px-5 py-2.5 bg-gradient-to-r from-green-600 to-teal-600 text-white rounded-lg font-bold hover:shadow-lg transition-all">
                    Publier le cours
                </button>
            <?php endif; ?>
        </div>
    </div>

    <!-- Navigation par Onglets -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto border-b border-gray-100 bg-gray-50/50">
            <nav class="flex min-w-max px-4">
                <button class="tab-btn active px-6 py-4 text-sm font-bold text-blue-600 border-b-2 border-blue-600 transition" data-tab="info">📝 Informations</button>
                <button class="tab-btn px-6 py-4 text-sm font-bold text-gray-500 hover:text-blue-600 border-b-2 border-transparent transition" data-tab="content">📚 Programme</button>
                <button class="tab-btn px-6 py-4 text-sm font-bold text-gray-500 hover:text-blue-600 border-b-2 border-transparent transition" data-tab="quizzes">🎯 Quiz</button>
               <!--  <button class="tab-btn px-6 py-4 text-sm font-bold text-gray-500 hover:text-blue-600 border-b-2 border-transparent transition" data-tab="students">👥 Étudiants</button>-->
            </nav>
        </div>

        <div class="p-4 lg:p-8">
            <!-- ONGLET 1: INFORMATIONS GÉNÉRALES -->
            <div id="tab-info" class="tab-content space-y-6">
                <form action="/professor/courses/<?= $course['id'] ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
                    <?= csrf_field() ?>
                    <div class="grid lg:grid-cols-3 gap-8">
                        <div class="space-y-4">
                            <label class="block text-xs font-bold text-gray-500 uppercase">Image de couverture</label>
                            <div class="relative group aspect-video rounded-xl overflow-hidden border-2 border-dashed border-gray-200 hover:border-blue-400 transition-all">
                                <img id="img-preview" src="<?= asset($course['thumbnail_url'] ?: 'assets/course-placeholder.jpg') ?>" class="w-full h-full object-cover">
                                <label for="thumbnail" class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center cursor-pointer transition-opacity">
                                    <span class="text-white text-xs font-bold uppercase">Changer l'image</span>
                                    <input type="file" name="thumbnail" id="thumbnail" class="hidden" accept="image/*" onchange="previewImage(this)">
                                </label>
                            </div>
                        </div>

                        <div class="lg:col-span-2 space-y-6">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Titre du cours</label>
                                <input type="text" name="title" value="<?= htmlspecialchars($course['title']) ?>" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" required>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Description courte</label>
                                <input type="text" name="short_description" value="<?= htmlspecialchars($course['short_description'] ?? '') ?>" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                            </div>

                            <div class="grid md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Catégorie</label>
                                    <select name="category_id" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-white">
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?= $cat['id'] ?>" <?= $course['category_id'] == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Niveau</label>
                                    <select name="level" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-white">
                                        <option value="beginner" <?= $course['level'] == 'beginner' ? 'selected' : '' ?>>Débutant</option>
                                        <option value="intermediate" <?= $course['level'] == 'intermediate' ? 'selected' : '' ?>>Intermédiaire</option>
                                        <option value="advanced" <?= $course['level'] == 'advanced' ? 'selected' : '' ?>>Avancé</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Prix (€)</label>
                                    <input type="number" name="price" step="0.01" value="<?= $course['price'] ?>" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Description complète</label>
                        <textarea name="description" rows="6" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none"><?= htmlspecialchars($course['description'] ?? '') ?></textarea>
                    </div>

                    <div class="flex justify-end pt-4">
                        <button type="submit" class="px-8 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-xl font-bold hover:shadow-lg transition-all">
                            Sauvegarder
                        </button>
                    </div>
                </form>
            </div>

            <!-- ONGLET 2: PROGRAMME (SECTIONS & LEÇONS) -->
            <div id="tab-content" class="tab-content hidden space-y-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-bold text-gray-900">Programme du cours</h2>
                    <button onclick="openSectionModal()" class="px-4 py-2 bg-blue-600 text-white rounded-lg font-bold hover:bg-blue-700 shadow-md transition">
                        + Ajouter une Section
                    </button>
                </div>

                <div class="space-y-4" id="sections-list">
                    <?php if (empty($sections)): ?>
                        <div class="text-center py-12 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200">
                            <p class="text-gray-500">Votre programme est vide.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($sections as $section): ?>
                            <div class="border border-gray-100 rounded-2xl overflow-hidden shadow-sm bg-white">
                                <!-- Header Section -->
                                <div class="flex items-center justify-between p-4 bg-gray-50 border-b border-gray-100">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 bg-white rounded-lg shadow-xs text-gray-400">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                                        </div>
                                        <h3 class="font-bold text-gray-800"><?= htmlspecialchars($section['title']) ?></h3>
                                    </div>
                                    <div class="flex gap-2">
                                        <!-- Edit Section - Protection des données JSON pour éviter le bug d'affichage -->
                                        <button onclick='openSectionModal(<?= htmlspecialchars(json_encode(["id" => $section["id"], "title" => $section["title"], "description" => $section["description"]]), ENT_QUOTES, "UTF-8") ?>)' class="p-2 text-gray-500 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                        </button>
                                        <!-- Add Lesson -->
                                        <button onclick="openLessonModal('<?= $section['id'] ?>')" class="p-2 text-blue-600 hover:bg-blue-100 rounded-lg transition">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                        </button>
                                        <!-- Delete Section -->
                                        <button onclick="deleteSection('<?= $section['id'] ?>')" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </div>
                                </div>
                                <!-- Liste Leçons -->
                                <div class="divide-y divide-gray-50">
                                    <?php if(empty($section['lessons'])): ?>
                                        <p class="p-4 text-xs text-gray-400 italic">Aucune leçon.</p>
                                    <?php else: ?>
                                        <?php foreach ($section['lessons'] as $lesson): ?>
                                            <div class="flex items-center justify-between p-4 hover:bg-blue-50/30 transition group">
                                                <div class="flex items-center gap-3">
                                                    <span class="<?= $lesson['video_url'] ? 'text-blue-500' : 'text-gray-400' ?>"><?= $lesson['video_url'] ? '▶' : '📄' ?></span>
                                                    <span class="text-sm font-medium text-gray-700"><?= htmlspecialchars($lesson['title']) ?></span>
                                                </div>
                                                <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition">
                                                    <button onclick='openLessonModal("<?= $section['id'] ?>", <?= htmlspecialchars(json_encode($lesson), ENT_QUOTES, "UTF-8") ?>)' class="p-1.5 text-blue-600 hover:bg-blue-100 rounded transition">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                                    </button>
                                                    <button onclick="deleteLesson('<?= $lesson['id'] ?>')" class="p-1.5 text-red-400 hover:text-red-600 transition">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                    </button>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ONGLET 3: QUIZ -->
            <!-- ONGLET 3: QUIZ (Dans views/professor/courses/edit.php) -->
<div id="tab-quizzes" class="tab-content hidden space-y-6">
    <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100">
        <h2 class="text-xl font-bold mb-6 text-gray-900">Quiz par section</h2>
        <div class="space-y-4">
            <?php foreach ($sections as $section): ?>
                <div class="flex flex-col md:flex-row items-start md:items-center justify-between bg-white p-5 rounded-xl shadow-sm border border-gray-100 gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center font-bold">
                            S<?= $section['order_index'] ?>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Section</p>
                            <h3 class="font-bold text-gray-800"><?= htmlspecialchars($section['title']) ?></h3>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 w-full md:w-auto">
                        <?php 
                        // Vérifier si un quiz existe pour cette section
                        $db = \Database::getInstance();
                        $quiz = $db->fetchOne("SELECT id, title FROM quizzes WHERE section_id = :sid", ['sid' => $section['id']]);
                        ?>

                        <?php if ($quiz): ?>
                            <div class="flex-1 md:flex-none flex items-center gap-2">
                                <span class="hidden md:inline text-xs font-bold text-green-500 uppercase mr-2">✅ Quiz Créé</span>
                                <a href="/professor/quiz/<?= $quiz['id'] ?>/edit" class="flex-1 md:flex-none px-5 py-2.5 bg-blue-600 text-white rounded-lg font-bold hover:bg-blue-700 transition text-center shadow-sm">
                                    Modifier le Quiz
                                </a>
                                <button onclick="deleteQuiz('<?= $quiz['id'] ?>')" class="p-2.5 text-red-500 hover:bg-red-50 rounded-lg transition border border-red-100">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        <?php else: ?>
                            <a href="/professor/sections/<?= $section['id'] ?>/quiz/create" class="w-full md:w-auto px-5 py-2.5 border-2 border-blue-600 text-blue-600 rounded-lg font-bold hover:bg-blue-50 transition text-center">
                                + Créer un Quiz
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>


            <!-- ONGLET 4: ÉTUDIANTS -->
            <div id="tab-students" class="tab-content hidden">
                 <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-xs font-bold text-gray-500 uppercase tracking-wider border-b border-gray-100">
                                <th class="px-4 py-4">Étudiant</th>
                                <th class="px-4 py-4">Progression</th>
                                <th class="px-4 py-4">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <?php foreach ($enrollments ?? [] as $e): ?>
                                <tr>
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-3">
                                            <img src="<?= asset($e['avatar_url'] ?: 'assets/default-avatar.png') ?>" class="w-8 h-8 rounded-full object-cover">
                                            <span class="text-sm font-bold text-gray-800"><?= htmlspecialchars($e['full_name']) ?></span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-full bg-gray-100 rounded-full h-1.5 max-w-[100px]">
                                                <div class="bg-blue-600 h-1.5 rounded-full" style="width: <?= $e['progress'] ?>%"></div>
                                            </div>
                                            <span class="text-[10px] font-bold text-gray-500"><?= $e['progress'] ?>%</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 text-xs text-gray-500 font-medium"><?= date('d/m/Y', strtotime($e['enrolled_at'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL SECTION -->
<div id="section-modal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all animate-fade-in-up">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <h3 id="section-modal-title" class="text-lg font-bold text-gray-900">Section</h3>
            <button onclick="closeSectionModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
        </div>
        <form id="section-form" method="POST" action="/professor/courses/<?= $course['id'] ?>/sections" class="p-6 space-y-4">
            <?= csrf_field() ?>
            <input type="text" name="title" id="section-title" required placeholder="Titre de la section" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
            <textarea name="description" id="section-desc" rows="3" placeholder="Description (optionnel)" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none"></textarea>
            <div class="flex gap-3 pt-2">
                <button type="button" onclick="closeSectionModal()" class="flex-1 px-4 py-3 border border-gray-200 rounded-xl font-bold text-gray-600 hover:bg-gray-50 transition">Annuler</button>
                <button type="submit" class="flex-1 px-4 py-3 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 shadow-lg transition">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL LEÇON -->
<div id="lesson-modal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden animate-fade-in-up">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <h3 id="lesson-modal-title" class="text-lg font-bold text-gray-900">Détails de la Leçon</h3>
            <button onclick="closeLessonModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
        </div>
        <form id="lesson-form" method="POST" class="p-6 space-y-4">
            <?= csrf_field() ?>
            <input type="text" name="title" id="lesson-title" required placeholder="Titre de la leçon" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
            
            <div class="space-y-2">
                <label class="text-xs font-bold text-gray-500 uppercase tracking-wider">Contenu textuel</label>
                <div id="editor" style="height: 180px;" class="bg-white"></div>
                <input type="hidden" name="content" id="lesson-content">
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <input type="url" name="video_url" id="lesson-video" placeholder="Lien Vidéo" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                <input type="number" name="duration_minutes" id="lesson-duration" value="10" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="is_free" id="lesson-free" class="w-5 h-5 text-blue-600 rounded">
                <span class="text-xs font-bold text-gray-600 uppercase">Aperçu gratuit</span>
            </label>

            <div class="flex gap-3 pt-4">
                <button type="button" onclick="closeLessonModal()" class="flex-1 px-4 py-3 border border-gray-200 rounded-xl font-bold text-gray-600 hover:bg-gray-50 transition">Annuler</button>
                <button type="submit" id="lesson-submit-btn" class="flex-1 px-4 py-3 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 shadow-lg transition">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
    // Initialisation Quill
    var quill = new Quill('#editor', {
        theme: 'snow',
        placeholder: 'Rédigez le contenu de votre leçon ici...',
        modules: { toolbar: [['bold', 'italic', 'underline'], [{ 'list': 'ordered'}, { 'list': 'bullet' }], ['link', 'code-block']] }
    });

    // --- ONGLETS ---
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active', 'text-blue-600', 'border-blue-600'));
            btn.classList.add('active', 'text-blue-600', 'border-blue-600');
            document.querySelectorAll('.tab-content').forEach(c => c.classList.add('hidden'));
            document.getElementById('tab-' + btn.dataset.tab).classList.remove('hidden');
        });
    });

    // --- MODAL SECTION ---
    function openSectionModal(section = null) {
        const modal = document.getElementById('section-modal');
        const form = document.getElementById('section-form');
        const title = document.getElementById('section-modal-title');
        if (section) {
            title.innerText = "Modifier la Section";
            form.action = `/professor/sections/${section.id}/update`;
            document.getElementById('section-title').value = section.title;
            document.getElementById('section-desc').value = section.description || '';
        } else {
            title.innerText = "Nouvelle Section";
            form.action = "/professor/courses/<?= $course['id'] ?>/sections";
            form.reset();
        }
        modal.classList.replace('hidden', 'flex');
    }
    function closeSectionModal() { document.getElementById('section-modal').classList.replace('flex', 'hidden'); }

    // --- MODAL LEÇON ---
    function openLessonModal(sectionId, lesson = null) {
        const modal = document.getElementById('lesson-modal');
        const form = document.getElementById('lesson-form');
        const title = document.getElementById('lesson-modal-title');
        const submitBtn = document.getElementById('lesson-submit-btn');

        if (lesson) {
            title.innerText = "Modifier la Leçon";
            submitBtn.innerText = "Mettre à jour la leçon";
            form.action = `/professor/lessons/${lesson.id}/update`;
            document.getElementById('lesson-title').value = lesson.title;
            document.getElementById('lesson-video').value = lesson.video_url || '';
            document.getElementById('lesson-duration').value = lesson.duration_minutes || 10;
            document.getElementById('lesson-free').checked = (lesson.is_free == 1);
            quill.root.innerHTML = lesson.content || '';
        } else {
            title.innerText = "Ajouter une Leçon";
            submitBtn.innerText = "Créer la leçon";
            form.action = `/professor/sections/${sectionId}/lessons`;
            form.reset();
            quill.root.innerHTML = '';
        }
        modal.classList.replace('hidden', 'flex');
    }
    function closeLessonModal() { document.getElementById('lesson-modal').classList.replace('flex', 'hidden'); }

    document.getElementById('lesson-form').onsubmit = function() {
        document.getElementById('lesson-content').value = quill.root.innerHTML;
    };
    
    async function deleteQuiz(id) {
    if(!confirm('Êtes-vous sûr de vouloir supprimer ce quiz et toutes ses questions ?')) return;
    const res = await fetch(`/professor/quiz/${id}`, { method: 'DELETE', headers: {'X-CSRF-Token': '<?= csrf_token() ?>'} });
    if(res.ok) location.reload();
}

    // --- API ACTIONS ---
    async function publishCourse(id) {
        if(!confirm('Publier ce cours ?')) return;
        const res = await fetch(`/professor/courses/${id}/publish`, { method: 'POST', headers: {'X-CSRF-Token': '<?= csrf_token() ?>', 'X-Requested-With': 'XMLHttpRequest'} });
        const data = await res.json();
        if(data.success) location.reload();
    }

    async function deleteSection(id) {
        if(!confirm('Supprimer cette section et ses leçons ?')) return;
        await fetch('/professor/sections/' + id, { method: 'DELETE', headers: {'X-CSRF-Token': '<?= csrf_token() ?>'} });
        location.reload();
    }

    async function deleteLesson(id) {
        if(!confirm('Supprimer cette leçon ?')) return;
        await fetch('/professor/lessons/' + id, { method: 'DELETE', headers: {'X-CSRF-Token': '<?= csrf_token() ?>'} });
        location.reload();
    }

    function previewImage(i) { if(i.files && i.files[0]) { const r = new FileReader(); r.onload = e => document.getElementById('img-preview').src = e.target.result; r.readAsDataURL(i.files[0]); } }
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/dashboard.php';
?>