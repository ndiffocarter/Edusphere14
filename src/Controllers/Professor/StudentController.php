<?php
/**
 * Contrôleur Étudiants du Professeur
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers\Professor;

use App\Controllers\Controller;

class StudentController extends Controller {
    
    public function __construct() {
        require_role('professor');
    }

    public function index(): void {
        $db = \Database::getInstance();
        $professorId = $_SESSION['user_id'];

        // Récupérer tous les étudiants inscrits aux cours du professeur
        $students = $db->fetchAll("
            SELECT DISTINCT 
                p.user_id,
                p.full_name,
                p.avatar_url,
                u.email,
                e.enrolled_at,
                e.progress,
                c.title as course_title,
                c.id as course_id
            FROM enrollments e
            JOIN courses c ON e.course_id = c.id
            JOIN users u ON e.student_id = u.id
            LEFT JOIN profiles p ON u.id = p.user_id
            WHERE c.professor_id = :professor_id
            ORDER BY e.enrolled_at DESC
        ", ['professor_id' => $professorId]);

        // Statistiques - Version compatible MySQL 5.7
        $stats = $db->fetchOne("
            SELECT 
                COUNT(*) as total_students,
                SUM(CASE WHEN min_progress >= 100 THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN max_progress > 0 AND min_progress < 100 THEN 1 ELSE 0 END) as in_progress,
                ROUND(AVG(avg_progress), 1) as avg_progress
            FROM (
                SELECT 
                    e.student_id,
                    MAX(e.progress) as max_progress,
                    MIN(e.progress) as min_progress,
                    AVG(e.progress) as avg_progress
                FROM enrollments e
                JOIN courses c ON e.course_id = c.id
                WHERE c.professor_id = :professor_id
                GROUP BY e.student_id
            ) as student_stats
        ", ['professor_id' => $professorId]);

        // Récupérer les cours pour le filtre
        $courses = $db->fetchAll("
            SELECT id, title FROM courses WHERE professor_id = :professor_id ORDER BY title
        ", ['professor_id' => $professorId]);

        $this->view('professor.students', [
            'students' => $students,
            'stats' => $stats ?: ['total_students' => 0, 'completed' => 0, 'in_progress' => 0, 'avg_progress' => 0],
            'courses' => $courses
        ]);
    }

    public function show(string $studentId): void {
        $db = \Database::getInstance();
        $professorId = $_SESSION['user_id'];

        // Vérifier que l'étudiant est inscrit à un cours du professeur
        $student = $db->fetchOne("
            SELECT DISTINCT p.*, u.email
            FROM profiles p
            JOIN users u ON p.user_id = u.id
            JOIN enrollments e ON u.id = e.student_id
            JOIN courses c ON e.course_id = c.id
            WHERE u.id = :student_id AND c.professor_id = :professor_id
        ", ['student_id' => $studentId, 'professor_id' => $professorId]);

        if (!$student) {
            flash('error', 'Étudiant non trouvé');
            redirect('/professor/students');
        }

        // Cours de l'étudiant avec le professeur
        $enrollments = $db->fetchAll("
            SELECT e.*, c.title, c.thumbnail_url
            FROM enrollments e
            JOIN courses c ON e.course_id = c.id
            WHERE e.student_id = :student_id AND c.professor_id = :professor_id
        ", ['student_id' => $studentId, 'professor_id' => $professorId]);

        $this->view('professor.student-detail', [
            'student' => $student,
            'enrollments' => $enrollments
        ]);
    }
}