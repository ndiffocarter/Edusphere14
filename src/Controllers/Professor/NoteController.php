<?php
/**
 * Contrôleur Notes Professeur
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers\Professor;

use App\Controllers\Controller;

class NoteController extends Controller {
    
    /**
     * Liste toutes les notes des étudiants dans les cours du professeur
     */
    public function index(): void {
        require_role('professor');
        
        $userId = current_user()['id'];
        $db = \Database::getInstance();
        
        // Récupérer toutes les notes des étudiants dans les cours du professeur
        $notes = $db->fetchAll("
            SELECT 
                n.*,
                cl.title as lesson_title,
                c.title as course_title,
                c.id as course_id,
                p.full_name as student_name,
                p.avatar_url as student_avatar
            FROM lesson_notes n
            JOIN course_lessons cl ON n.lesson_id = cl.id
            JOIN course_sections cs ON cl.section_id = cs.id
            JOIN courses c ON cs.course_id = c.id
            JOIN profiles p ON n.student_id = p.user_id
            WHERE c.professor_id = :professor_id
            ORDER BY n.updated_at DESC
            LIMIT 100
        ", ['professor_id' => $userId]);
        
        $this->view('professor.notes', [
            'notes' => $notes
        ]);
    }
    
    /**
     * Notes d'un cours spécifique
     */
    public function byCourse(string $courseId): void {
        require_role('professor');
        
        $userId = current_user()['id'];
        $db = \Database::getInstance();
        
        // Vérifier que le cours appartient au professeur
        $course = $db->fetchOne("
            SELECT * FROM courses WHERE id = :id AND professor_id = :professor_id
        ", ['id' => $courseId, 'professor_id' => $userId]);
        
        if (!$course) {
            $this->redirect('/professor/notes', ['error' => 'Cours non trouvé']);
            return;
        }
        
        // Récupérer les notes du cours
        $notes = $db->fetchAll("
            SELECT 
                n.*,
                cl.title as lesson_title,
                p.full_name as student_name,
                p.avatar_url as student_avatar
            FROM lesson_notes n
            JOIN course_lessons cl ON n.lesson_id = cl.id
            JOIN course_sections cs ON cl.section_id = cs.id
            JOIN profiles p ON n.student_id = p.user_id
            WHERE cs.course_id = :course_id
            ORDER BY n.updated_at DESC
        ", ['course_id' => $courseId]);
        
        $this->view('professor.notes-by-course', [
            'course' => $course,
            'notes' => $notes
        ]);
    }
    
    /**
     * Récupérer les dernières notes (API)
     */
    public function latest(): void {
        require_role('professor');
        
        $userId = current_user()['id'];
        $db = \Database::getInstance();
        
        $notes = $db->fetchAll("
            SELECT 
                n.*,
                cl.title as lesson_title,
                c.title as course_title,
                p.full_name as student_name
            FROM lesson_notes n
            JOIN course_lessons cl ON n.lesson_id = cl.id
            JOIN course_sections cs ON cl.section_id = cs.id
            JOIN courses c ON cs.course_id = c.id
            JOIN profiles p ON n.student_id = p.user_id
            WHERE c.professor_id = :professor_id
            ORDER BY n.updated_at DESC
            LIMIT 10
        ", ['professor_id' => $userId]);
        
        $this->json(['notes' => $notes]);
    }
}