<?php
/**
 * Modèle Enrollment
 * Edusphere - Plateforme E-Learning
 */

namespace App\Models;

class Enrollment extends Model {
    protected string $table = 'enrollments';

    public function getByStudent(string $studentId): array {
        $sql = "SELECT e.*, e.course_id, c.title, c.thumbnail_url, c.level, c.duration_hours,
                       cat.name as category_name, p.full_name as professor_name,
                       (SELECT COUNT(*) FROM course_lessons cl 
                        JOIN course_sections cs ON cl.section_id = cs.id 
                        WHERE cs.course_id = c.id) as total_lessons,
                       (SELECT COUNT(*) FROM lesson_progress lp 
                        JOIN course_lessons cl ON lp.lesson_id = cl.id 
                        JOIN course_sections cs ON cl.section_id = cs.id 
                        WHERE cs.course_id = c.id AND lp.student_id = e.student_id AND lp.completed = 1) as completed_lessons
                FROM enrollments e
                JOIN courses c ON e.course_id = c.id
                LEFT JOIN categories cat ON c.category_id = cat.id
                LEFT JOIN profiles p ON c.professor_id = p.user_id
                WHERE e.student_id = :student_id
                ORDER BY e.enrolled_at DESC";
        return $this->db->fetchAll($sql, ['student_id' => $studentId]);
    }

    public function getByCourse(string $courseId): array {
        $sql = "SELECT e.*, p.full_name as student_name, p.avatar_url as student_avatar, u.email
                FROM enrollments e
                JOIN users u ON e.student_id = u.id
                LEFT JOIN profiles p ON u.id = p.user_id
                WHERE e.course_id = :course_id
                ORDER BY e.enrolled_at DESC";
        return $this->db->fetchAll($sql, ['course_id' => $courseId]);
    }

    public function enroll(string $studentId, string $courseId): string {
        $existing = $this->findWhere([
            'student_id' => $studentId,
            'course_id' => $courseId
        ]);

        if ($existing) {
            return $existing['id'];
        }

        return $this->create([
            'student_id' => $studentId,
            'course_id' => $courseId,
            'progress' => 0
        ]);
    }

    public function updateProgress(string $studentId, string $courseId): void {
        // Calculer le pourcentage de progression
        $sql = "SELECT 
                    (SELECT COUNT(*) FROM lesson_progress lp 
                     JOIN course_lessons cl ON lp.lesson_id = cl.id 
                     JOIN course_sections cs ON cl.section_id = cs.id 
                     WHERE cs.course_id = :course_id AND lp.student_id = :student_id AND lp.completed = 1) as completed,
                    (SELECT COUNT(*) FROM course_lessons cl 
                     JOIN course_sections cs ON cl.section_id = cs.id 
                     WHERE cs.course_id = :course_id2) as total";
        
        $result = $this->db->fetchOne($sql, [
            'course_id' => $courseId,
            'course_id2' => $courseId,
            'student_id' => $studentId
        ]);

        $progress = 0;
        if ($result['total'] > 0) {
            $progress = round(($result['completed'] / $result['total']) * 100);
        }

        $completedAt = $progress >= 100 ? date('Y-m-d H:i:s') : null;

        $this->db->update(
            $this->table,
            ['progress' => $progress, 'completed_at' => $completedAt],
            'student_id = :student_id AND course_id = :course_id',
            ['student_id' => $studentId, 'course_id' => $courseId]
        );
    }

    public function getRecentByProfessor(string $professorId, int $limit = 10): array {
        $sql = "SELECT e.*, c.title as course_title, p.full_name as student_name, p.avatar_url as student_avatar
                FROM enrollments e
                JOIN courses c ON e.course_id = c.id
                JOIN profiles p ON e.student_id = p.user_id
                WHERE c.professor_id = :professor_id
                ORDER BY e.enrolled_at DESC
                LIMIT :limit";
        return $this->db->fetchAll($sql, ['professor_id' => $professorId, 'limit' => $limit]);
    }

    /**
     * Vérifier si un étudiant est inscrit à un cours
     */
    public function isEnrolled(string $studentId, string $courseId): bool {
        $sql = "SELECT COUNT(*) as count FROM enrollments WHERE student_id = :student_id AND course_id = :course_id";
        $result = $this->db->fetchOne($sql, ['student_id' => $studentId, 'course_id' => $courseId]);
        return $result && $result['count'] > 0;
    }
}