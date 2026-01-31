<?php
/**
 * Contrôleur Teachers (Professeurs publics)
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers;

class TeacherController extends Controller {
    
    /**
     * Liste des professeurs
     */
    public function index(): void {
        $db = \Database::getInstance();
        
        // Correction de la requête : 
        // 1. On part de la table 'users' pour filtrer par rôle 'professor'
        // 2. On fait un LEFT JOIN sur 'profiles' (car p.user_id est la clé étrangère)
        // 3. On compte les cours publiés et les étudiants uniques
        $professors = $db->fetchAll(
            "SELECT u.id, p.full_name, p.avatar_url, p.bio,
                    (SELECT COUNT(*) FROM courses WHERE professor_id = u.id AND status = 'published') as course_count,
                    (SELECT COUNT(DISTINCT e.student_id) 
                     FROM enrollments e 
                     JOIN courses c ON e.course_id = c.id 
                     WHERE c.professor_id = u.id) as student_count
             FROM users u
             LEFT JOIN profiles p ON u.id = p.user_id
             WHERE u.role = 'professor'
             ORDER BY course_count DESC"
        );

        $this->view('pages.teachers', [
            'professors' => $professors
        ]);
    }
}