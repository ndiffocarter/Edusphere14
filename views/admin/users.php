<?php
/**
 * Gestion des utilisateurs - Admin
 * Edusphere - Plateforme E-Learning
 */
$title = 'Gestion des utilisateurs - Admin - Edusphere';
$pageTitle = 'Gestion des utilisateurs';
$currentPage = 'users';
ob_start();
?>

<div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 md:mb-8 gap-4">
    <div>
        <h1 class="text-xl md:text-2xl font-bold text-gray-900">Gestion des utilisateurs</h1>
        <p class="text-sm md:text-base text-gray-600">Gérez tous les utilisateurs de la plateforme</p>
    </div>
</div>

<?php if (!empty($_GET['success'])): ?>
<div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm">
    <?= htmlspecialchars($_GET['success']) ?>
</div>
<?php endif; ?>

<!-- Stats -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4 mb-6">
    <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm">
        <p class="text-xs md:text-sm text-gray-500">Total</p>
        <p class="text-xl md:text-2xl font-bold text-gray-900"><?= $stats['total'] ?? 0 ?></p>
    </div>
    <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm">
        <p class="text-xs md:text-sm text-gray-500">Étudiants</p>
        <p class="text-xl md:text-2xl font-bold text-blue-600"><?= $stats['students'] ?? 0 ?></p>
    </div>
    <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm">
        <p class="text-xs md:text-sm text-gray-500">Professeurs</p>
        <p class="text-xl md:text-2xl font-bold text-green-600"><?= $stats['professors'] ?? 0 ?></p>
    </div>
    <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm">
        <p class="text-xs md:text-sm text-gray-500">Admins</p>
        <p class="text-xl md:text-2xl font-bold text-purple-600"><?= $stats['admins'] ?? 0 ?></p>
    </div>
</div>

<!-- Filters -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-3 md:p-4 mb-6">
    <form method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 md:gap-4">
        <div class="flex-1">
            <input type="text" name="search" value="<?= htmlspecialchars($filters['search'] ?? '') ?>" placeholder="Rechercher par nom ou email..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
        </div>
        <select name="role" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
            <option value="">Tous les rôles</option>
            <option value="student" <?= ($filters['role'] ?? '') === 'student' ? 'selected' : '' ?>>Étudiants</option>
            <option value="professor" <?= ($filters['role'] ?? '') === 'professor' ? 'selected' : '' ?>>Professeurs</option>
            <option value="admin" <?= ($filters['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admins</option>
        </select>
        <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-900 transition text-sm">
            Filtrer
        </button>
    </form>
</div>

<!-- Users Table - Desktop -->
<div class="hidden md:block bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Utilisateur</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Rôle</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Activité</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Inscrit le</th>
                    <th class="text-left px-6 py-4 text-sm font-medium text-gray-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (!empty($users)): ?>
                    <?php foreach ($users as $u): ?>
                    
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <img src="<?= htmlspecialchars($avatarUrl) ?>" 
                                     alt="<?= htmlspecialchars($u['full_name'] ?? 'Avatar') ?>" 
                                     class="w-10 h-10 rounded-full object-cover border border-gray-200"
                                     onerror="this.src='/assets/default-avatar.jpg'">
                                <div>
                                    <p class="font-medium text-gray-900 text-sm"><?= htmlspecialchars($u['full_name'] ?? 'Sans nom') ?></p>
                                    <p class="text-xs text-gray-500"><?= htmlspecialchars($u['email'] ?? '') ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <form action="/admin/users/update-role" method="POST" class="inline">
                                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                <select name="role" onchange="this.form.submit()" class="text-sm border border-gray-300 rounded-lg px-2 py-1 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="student" <?= ($u['role'] ?? '') === 'student' ? 'selected' : '' ?>>Étudiant</option>
                                    <option value="professor" <?= ($u['role'] ?? '') === 'professor' ? 'selected' : '' ?>>Professeur</option>
                                    <option value="admin" <?= ($u['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
                                </select>
                            </form>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            <?php if (($u['role'] ?? '') === 'student'): ?>
                                <?= $u['enrollment_count'] ?? 0 ?> cours suivis
                            <?php elseif (($u['role'] ?? '') === 'professor'): ?>
                                <?= $u['course_count'] ?? 0 ?> cours créés
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500"><?= date('d/m/Y', strtotime($u['created_at'] ?? 'now')) ?></td>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-2">
                                <a href="/messages?user=<?= $u['id'] ?>" class="text-blue-600 hover:text-blue-700" title="Contacter">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                    </svg>
                                </a>
                                <?php if ($u['id'] !== ($user['id'] ?? '')): ?>
                                <button onclick="confirmDelete('<?= $u['id'] ?>')" class="text-red-600 hover:text-red-700" title="Supprimer">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">Aucun utilisateur trouvé</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Users Cards - Mobile -->
<div class="md:hidden space-y-4">
    <?php if (!empty($users)): ?>
        <?php foreach ($users as $u): ?>
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="flex items-center space-x-3 mb-3">
                <img src="<?= htmlspecialchars($avatarUrl) ?>" 
                     alt="<?= htmlspecialchars($u['full_name'] ?? 'Avatar') ?>" 
                     class="w-12 h-12 rounded-full object-cover border border-gray-200"
                     onerror="this.src='/assets/default-avatar.jpg'">
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-gray-900 truncate"><?= htmlspecialchars($u['full_name'] ?? 'Sans nom') ?></p>
                    <p class="text-sm text-gray-500 truncate"><?= htmlspecialchars($u['email'] ?? '') ?></p>
                </div>
            </div>
            <div class="flex items-center justify-between">
                <form action="/admin/users/update-role" method="POST" class="inline">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                    <select name="role" onchange="this.form.submit()" class="text-sm border border-gray-300 rounded-lg px-2 py-1">
                        <option value="student" <?= ($u['role'] ?? '') === 'student' ? 'selected' : '' ?>>Étudiant</option>
                        <option value="professor" <?= ($u['role'] ?? '') === 'professor' ? 'selected' : '' ?>>Professeur</option>
                        <option value="admin" <?= ($u['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
                    </select>
                </form>
                <div class="flex items-center space-x-2">
                    <a href="/messages?user=<?= $u['id'] ?>" class="p-2 text-blue-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                        </svg>
                    </a>
                    <?php if ($u['id'] !== ($user['id'] ?? '')): ?>
                    <button onclick="confirmDelete('<?= $u['id'] ?>')" class="p-2 text-red-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>
                    <?php endif; ?>
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-2">Inscrit le <?= date('d/m/Y', strtotime($u['created_at'] ?? 'now')) ?></p>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 text-center">
            <p class="text-gray-500">Aucun utilisateur trouvé</p>
        </div>
    <?php endif; ?>
</div>

<script>
function confirmDelete(userId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/admin/users/delete';
        form.innerHTML = '<input type="hidden" name="csrf_token" value="<?= csrf_token() ?>"><input type="hidden" name="user_id" value="' + userId + '">';
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/dashboard.php';
?>