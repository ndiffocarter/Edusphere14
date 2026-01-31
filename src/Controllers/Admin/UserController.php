<?php
/**
 * Contrôleur Utilisateurs Admin
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Models\User;

class UserController extends Controller {
    private User $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function index(): void {
        require_role('admin');

        $role = $_GET['role'] ?? null;
        $search = $_GET['search'] ?? '';

        $db = \Database::getInstance();
        
        $sql = "SELECT u.*, p.full_name, p.avatar_url,
                       (SELECT COUNT(*) FROM enrollments WHERE student_id = u.id) as enrollment_count,
                       (SELECT COUNT(*) FROM courses WHERE professor_id = u.id) as course_count
                FROM users u
                LEFT JOIN profiles p ON u.id = p.user_id
                WHERE 1=1";
        $params = [];

        if ($role) {
            $sql .= " AND u.role = :role";
            $params['role'] = $role;
        }

        if ($search) {
            $sql .= " AND (u.email LIKE :search OR p.full_name LIKE :search2)";
            $params['search'] = "%{$search}%";
            $params['search2'] = "%{$search}%";
        }

        $sql .= " ORDER BY u.created_at DESC";

        $users = $db->fetchAll($sql, $params);

        $this->view('admin.users', [
            'users' => $users,
            'filters' => [
                'role' => $role,
                'search' => $search
            ],
            'stats' => [
                'total' => $this->userModel->count(),
                'students' => $this->userModel->count(['role' => 'student']),
                'professors' => $this->userModel->count(['role' => 'professor']),
                'admins' => $this->userModel->count(['role' => 'admin'])
            ]
        ]);
    }

    public function updateRole(): void {
        require_role('admin');

        $userId = $_POST['user_id'] ?? null;
        $newRole = $_POST['role'] ?? null;

        if (!$userId || !in_array($newRole, ['student', 'professor', 'admin'])) {
            $this->redirect('/admin/users', ['error' => 'Données invalides.']);
        }

        $this->userModel->update($userId, ['role' => $newRole]);

        $this->redirect('/admin/users', ['success' => 'Rôle mis à jour avec succès.']);
    }

    public function delete(): void {
        require_role('admin');

        $userId = $_POST['user_id'] ?? null;

        if (!$userId) {
            $this->redirect('/admin/users', ['error' => 'Utilisateur non trouvé.']);
        }

        // Ne pas supprimer l'admin actuel
        if ($userId === current_user()['id']) {
            $this->redirect('/admin/users', ['error' => 'Vous ne pouvez pas supprimer votre propre compte.']);
        }

        $this->userModel->delete($userId);

        $this->redirect('/admin/users', ['success' => 'Utilisateur supprimé avec succès.']);
    }
}
