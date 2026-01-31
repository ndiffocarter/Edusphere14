<?php
/**
 * Contrôleur Cours Admin
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Models\Course;
use App\Models\Category;

class CourseController extends Controller {
    private Course $courseModel;
    private Category $categoryModel;

    public function __construct() {
        require_role('admin');
        $this->courseModel = new Course();
        $this->categoryModel = new Category();
    }

    public function index(): void {
        $db = \Database::getInstance();

        // Filtres
        $search = $_GET['search'] ?? '';
        $status = $_GET['status'] ?? '';
        $category = $_GET['category'] ?? '';

        $sql = "
            SELECT 
                c.*,
                cat.name as category_name,
                p.full_name as professor_name,
                COUNT(DISTINCT e.id) as enrollment_count,
                COALESCE(SUM(CASE WHEN pay.status = 'completed' THEN pay.amount ELSE 0 END), 0) as revenue
            FROM courses c
            LEFT JOIN categories cat ON c.category_id = cat.id
            JOIN users u ON c.professor_id = u.id
            LEFT JOIN profiles p ON u.id = p.user_id
            LEFT JOIN enrollments e ON c.id = e.course_id
            LEFT JOIN payments pay ON c.id = pay.course_id
            WHERE 1=1
        ";
        $params = [];

        if ($search) {
            $sql .= " AND (c.title LIKE :search OR p.full_name LIKE :search2)";
            $params['search'] = "%$search%";
            $params['search2'] = "%$search%";
        }

        if ($status) {
            $sql .= " AND c.status = :status";
            $params['status'] = $status;
        }

        if ($category) {
            $sql .= " AND c.category_id = :category";
            $params['category'] = $category;
        }

        $sql .= " GROUP BY c.id ORDER BY c.created_at DESC";

        $courses = $db->fetchAll($sql, $params);
        $categories = $this->categoryModel->all();

        // CORRECTION: Statistiques corrigées
        $stats = $db->fetchOne("
            SELECT 
                COUNT(c.id) as total,
                SUM(CASE WHEN c.status = 'published' THEN 1 ELSE 0 END) as published,
                SUM(CASE WHEN c.status = 'draft' THEN 1 ELSE 0 END) as draft,
                SUM(CASE WHEN c.status = 'archived' THEN 1 ELSE 0 END) as archived,
                COALESCE(
                    (SELECT SUM(pay.amount) 
                     FROM payments pay 
                     WHERE pay.status = 'completed'
                    ), 0
                ) as total_revenue
            FROM courses c
        ");

        $this->view('admin.courses', [
            'courses' => $courses,
            'categories' => $categories,
            'stats' => $stats ?: [
                'total' => 0, 
                'published' => 0, 
                'draft' => 0, 
                'archived' => 0,
                'total_revenue' => 0
            ],
            'filters' => [
                'search' => $search,
                'status' => $status,
                'category' => $category
            ]
        ]);
    }

    public function show(string $id): void {
        $course = $this->courseModel->getWithDetails($id);

        if (!$course) {
            flash('error', 'Cours non trouvé');
            redirect('/admin/courses');
        }

        $this->json(['course' => $course]);
    }

    public function toggleStatus(string $id): void {
        $db = \Database::getInstance();
        
        $course = $db->fetchOne("SELECT * FROM courses WHERE id = :id", ['id' => $id]);
        
        if (!$course) {
            $this->json(['error' => 'Cours non trouvé'], 404);
        }

        $newStatus = match($course['status']) {
            'published' => 'archived',
            'archived' => 'published',
            'draft' => 'published',
            default => 'published'
        };

        $db->update('courses', 
            ['status' => $newStatus, 'updated_at' => date('Y-m-d H:i:s')],
            'id = :id',
            ['id' => $id]
        );

        flash('success', 'Statut du cours mis à jour avec succès');
        $this->json(['success' => true, 'status' => $newStatus]);
    }

    public function delete(string $id): void {
        $db = \Database::getInstance();
        
        $db->delete('courses', 'id = :id', ['id' => $id]);
        
        flash('success', 'Cours supprimé avec succès');
        $this->json(['success' => true]);
    }
}