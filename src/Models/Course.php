<?php
/**
 * Modèle Course - Version Corrigée avec Compteurs Dynamiques
 * Edusphere - Plateforme E-Learning
 */

namespace App\Models;

class Course extends Model {
    protected string $table = 'courses';

    /**
     * Récupérer tous les cours publiés (pour le catalogue public)
     */
    public function getPublished(): array {
        $sql = "SELECT c.*, cat.name as category_name, p.full_name as professor_name, p.avatar_url as professor_avatar,
                       (SELECT COUNT(*) FROM enrollments WHERE course_id = c.id) as enrollment_count,
                       (SELECT COUNT(*) FROM course_sections WHERE course_id = c.id) as section_count,
                       (SELECT COUNT(*) FROM course_lessons cl JOIN course_sections cs ON cl.section_id = cs.id WHERE cs.course_id = c.id) as lesson_count,
                       (SELECT AVG(rating) FROM reviews WHERE course_id = c.id) as average_rating
                FROM courses c
                LEFT JOIN categories cat ON c.category_id = cat.id
                LEFT JOIN profiles p ON c.professor_id = p.user_id
                WHERE c.status = 'published'
                ORDER BY c.created_at DESC";
        return $this->db->fetchAll($sql);
    }

    /**
     * Récupérer les cours d'un professeur avec compteurs actualisés
     */
    public function getByProfessor(string $professorId): array {
        $sql = "SELECT c.*, cat.name as category_name,
                       -- Nombre d'étudiants inscrits
                       (SELECT COUNT(*) FROM enrollments WHERE course_id = c.id) as enrollment_count,
                       -- Nombre de sections
                       (SELECT COUNT(*) FROM course_sections WHERE course_id = c.id) as section_count,
                       -- Nombre total de leçons (somme des leçons de toutes les sections du cours)
                       (SELECT COUNT(*) FROM course_lessons cl 
                        JOIN course_sections cs ON cl.section_id = cs.id 
                        WHERE cs.course_id = c.id) as lesson_count,
                       -- Note moyenne
                       (SELECT AVG(rating) FROM reviews WHERE course_id = c.id) as avg_rating
                FROM courses c
                LEFT JOIN categories cat ON c.category_id = cat.id
                WHERE c.professor_id = :professor_id
                ORDER BY c.created_at DESC";
        return $this->db->fetchAll($sql, ['professor_id' => $professorId]);
    }

    /**
     * Détails d'un cours spécifique
     */
    public function getWithDetails(string $id): ?array {
        $sql = "SELECT c.*, cat.name as category_name, cat.icon as category_icon,
                       p.full_name as professor_name, p.avatar_url as professor_avatar, p.bio as professor_bio,
                       (SELECT COUNT(*) FROM enrollments WHERE course_id = c.id) as enrollment_count,
                       (SELECT COUNT(*) FROM course_sections WHERE course_id = c.id) as section_count,
                       (SELECT COUNT(*) FROM course_lessons cl JOIN course_sections cs ON cl.section_id = cs.id WHERE cs.course_id = c.id) as lesson_count,
                       (SELECT AVG(rating) FROM reviews WHERE course_id = c.id) as average_rating,
                       (SELECT COUNT(*) FROM reviews WHERE course_id = c.id) as review_count,
                       (SELECT ROUND(SUM(cl.duration_minutes) / 60, 1) FROM course_lessons cl 
                        JOIN course_sections cs ON cl.section_id = cs.id 
                        WHERE cs.course_id = c.id) as duration_hours
                FROM courses c
                LEFT JOIN categories cat ON c.category_id = cat.id
                LEFT JOIN profiles p ON c.professor_id = p.user_id
                WHERE c.id = :id";
        return $this->db->fetchOne($sql, ['id' => $id]);
    }

    /**
     * Récupérer les sections et leçons pour l'affichage du programme
     */
    public function getSections(string $courseId): array {
        $sql = "SELECT * FROM course_sections WHERE course_id = :course_id ORDER BY order_index";
        $sections = $this->db->fetchAll($sql, ['course_id' => $courseId]);

        foreach ($sections as &$section) {
            $sql = "SELECT * FROM course_lessons WHERE section_id = :section_id ORDER BY order_index";
            $section['lessons'] = $this->db->fetchAll($sql, ['section_id' => $section['id']]);
            
            // Vérifier si un quiz existe pour cette section
            $sqlQuiz = "SELECT id, title FROM quizzes WHERE section_id = :section_id";
            $section['quiz'] = $this->db->fetchOne($sqlQuiz, ['section_id' => $section['id']]);
        }

        return $sections;
    }

    /**
     * Cours les plus populaires
     */
    public function getPopular(int $limit = 8): array {
        $sql = "SELECT c.*, cat.name as category_name, p.full_name as professor_name, p.avatar_url as professor_avatar,
                       (SELECT COUNT(*) FROM enrollments WHERE course_id = c.id) as enrollment_count,
                       (SELECT AVG(rating) FROM reviews WHERE course_id = c.id) as average_rating
                FROM courses c
                LEFT JOIN categories cat ON c.category_id = cat.id
                LEFT JOIN profiles p ON c.professor_id = p.user_id
                WHERE c.status = 'published'
                ORDER BY enrollment_count DESC
                LIMIT :limit";
        return $this->db->fetchAll($sql, ['limit' => $limit]);
    }

    /**
     * Recherche de cours avec filtres et compteurs
     */
    public function search(string $query, ?string $categoryId = null, ?string $level = null): array {
        $params = [];
        $conditions = ["c.status = 'published'"];

        if (!empty($query)) {
            // Correction ici : on utilise deux noms de paramètres différents (:q1 et :q2)
            $conditions[] = "(c.title LIKE :q1 OR c.description LIKE :q2)";
            $params['q1'] = "%{$query}%";
            $params['q2'] = "%{$query}%";
        }

        if ($categoryId) {
            $conditions[] = "c.category_id = :category_id";
            $params['category_id'] = $categoryId;
        }

        if ($level) {
            $conditions[] = "c.level = :level";
            $params['level'] = $level;
        }

        $whereClause = implode(' AND ', $conditions);

        $sql = "SELECT c.*, cat.name as category_name, p.full_name as professor_name, p.avatar_url as professor_avatar,
                       (SELECT COUNT(*) FROM enrollments WHERE course_id = c.id) as enrollment_count,
                       (SELECT COUNT(*) FROM course_sections WHERE course_id = c.id) as section_count,
                       (SELECT COUNT(*) FROM course_lessons cl JOIN course_sections cs ON cl.section_id = cs.id WHERE cs.course_id = c.id) as lesson_count,
                       (SELECT AVG(rating) FROM reviews WHERE course_id = c.id) as average_rating
                FROM courses c
                LEFT JOIN categories cat ON c.category_id = cat.id
                LEFT JOIN profiles p ON c.professor_id = p.user_id
                WHERE {$whereClause}
                ORDER BY c.created_at DESC";

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Vérifier si un étudiant est inscrit
     */
    public function isEnrolled(string $courseId, string $studentId): bool {
        $sql = "SELECT COUNT(*) as count FROM enrollments WHERE course_id = :course_id AND student_id = :student_id";
        $result = $this->db->fetchOne($sql, ['course_id' => $courseId, 'student_id' => $studentId]);
        return $result['count'] > 0;
    }
}