<?php
/**
 * Contrôleur Cours Professeur
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers\Professor;

use App\Controllers\Controller;
use App\Models\Course;
use App\Models\Category;

class CourseController extends Controller {
    private Course $courseModel;
    private Category $categoryModel;

    public function __construct() {
        $this->courseModel = new Course();
        $this->categoryModel = new Category();
    }

    public function index(): void {
        require_role('professor');

        $userId = current_user()['id'];
        $courses = $this->courseModel->getByProfessor($userId);

        $this->view('professor.courses.index', [
            'courses' => $courses
        ]);
    }

    public function create(): void {
        require_role('professor');

        $categories = $this->categoryModel->all();

        $this->view('professor.courses.create', [
            'categories' => $categories
        ]);
    }

    public function store(): void {
        require_role('professor');

        if (!verify_csrf($_POST['csrf_token'] ?? '')) {
            $this->redirect('/professor/courses/create', ['error' => 'Session expirée.']);
        }

        $data = [
            'title' => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'short_description' => trim($_POST['short_description'] ?? ''),
            'category_id' => $_POST['category_id'] ?: null,
            'level' => $_POST['level'] ?? 'beginner',
            'price' => (float) ($_POST['price'] ?? 0),
            'professor_id' => current_user()['id'],
            'status' => 'draft'
        ];

        $errors = $this->validate($data, [
            'title' => 'required|min:3|max:255',
            'description' => 'required|min:10'
        ]);

        if (!empty($errors)) {
            $_SESSION['old_input'] = $data;
            $this->redirect('/professor/courses/create', ['error' => 'Veuillez corriger les erreurs.']);
        }

        // Upload thumbnail
        if (!empty($_FILES['thumbnail']['name'])) {
            try {
                $data['thumbnail_url'] = $this->uploadFile($_FILES['thumbnail'], 'thumbnails');
            } catch (\Exception $e) {
                $this->redirect('/professor/courses/create', ['error' => $e->getMessage()]);
            }
        }

        $courseId = $this->courseModel->create($data);

        $this->redirect('/professor/courses/' . $courseId . '/edit', [
            'success' => 'Cours créé avec succès ! Ajoutez maintenant des sections et leçons.'
        ]);
    }

    public function edit(string $id): void {
        require_role('professor');

        $course = $this->courseModel->find($id);
        
        if (!$course || $course['professor_id'] !== current_user()['id']) {
            $this->redirect('/professor/courses', ['error' => 'Cours non trouvé.']);
        }

        $sections = $this->courseModel->getSections($id);
        $categories = $this->categoryModel->all();

        $this->view('professor.courses.edit', [
            'course' => $course,
            'sections' => $sections,
            'categories' => $categories
        ]);
    }

    public function update(string $id): void {
        require_role('professor');

        if (!verify_csrf($_POST['csrf_token'] ?? '')) {
            $this->redirect('/professor/courses/' . $id . '/edit', ['error' => 'Session expirée.']);
        }

        $course = $this->courseModel->find($id);
        if (!$course || $course['professor_id'] !== current_user()['id']) {
            $this->redirect('/professor/courses', ['error' => 'Cours non trouvé.']);
        }

        $data = [
            'title' => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'short_description' => trim($_POST['short_description'] ?? ''),
            'category_id' => $_POST['category_id'] ?: null,
            'level' => $_POST['level'] ?? 'beginner',
            'price' => (float) ($_POST['price'] ?? 0),
            'status' => $_POST['status'] ?? 'draft'
        ];

        // Upload nouveau thumbnail
        if (!empty($_FILES['thumbnail']['name'])) {
            try {
                $data['thumbnail_url'] = $this->uploadFile($_FILES['thumbnail'], 'thumbnails');
            } catch (\Exception $e) {
                $this->redirect('/professor/courses/' . $id . '/edit', ['error' => $e->getMessage()]);
            }
        }

        $this->courseModel->update($id, $data);

        $this->redirect('/professor/courses/' . $id . '/edit', [
            'success' => 'Cours mis à jour avec succès.'
        ]);
    }

    /**
     * MÉTHODE AJOUTÉE : Publier un cours
     */
    public function publish(string $id): void {
        require_role('professor');

        $userId = current_user()['id'];
        $course = $this->courseModel->find($id);

        // Vérification de sécurité : le cours existe et appartient au prof connecté
        if (!$course || $course['professor_id'] !== $userId) {
            $this->json(['success' => false, 'message' => 'Accès refusé ou cours introuvable'], 403);
            return;
        }

        // Mise à jour du statut en 'published'
        $result = $this->courseModel->update($id, ['status' => 'published']);

        if ($result) {
            $this->json(['success' => true, 'message' => 'Cours publié avec succès']);
        } else {
            $this->json(['success' => false, 'message' => 'Erreur lors de la publication'], 500);
        }
    }

    public function delete(string $id): void {
        require_role('professor');

        $course = $this->courseModel->find($id);
        if (!$course || $course['professor_id'] !== current_user()['id']) {
            $this->redirect('/professor/courses', ['error' => 'Cours non trouvé.']);
        }

        $this->courseModel->delete($id);

        $this->redirect('/professor/courses', [
            'success' => 'Cours supprimé avec succès.'
        ]);
    }
}