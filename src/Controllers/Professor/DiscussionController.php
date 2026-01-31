<?php
/**
 * Contrôleur Discussions Professeur
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers\Professor;

use App\Controllers\Controller;

class DiscussionController extends Controller {
    
    /**
     * Liste toutes les discussions des cours du professeur
     */
    public function index(): void {
        require_role('professor');
        
        $userId = current_user()['id'];
        $db = \Database::getInstance();
        
        // Récupérer toutes les discussions des cours du professeur
        $discussions = $db->fetchAll("
            SELECT 
                d.*,
                cl.title as lesson_title,
                c.title as course_title,
                c.id as course_id,
                p.full_name as student_name,
                p.avatar_url as student_avatar
            FROM lesson_discussions d
            JOIN course_lessons cl ON d.lesson_id = cl.id
            JOIN course_sections cs ON cl.section_id = cs.id
            JOIN courses c ON cs.course_id = c.id
            JOIN profiles p ON d.student_id = p.user_id
            WHERE c.professor_id = :professor_id
            ORDER BY d.created_at DESC
            LIMIT 100
        ", ['professor_id' => $userId]);
        
        $this->view('professor.discussions', [
            'discussions' => $discussions
        ]);
    }
    
    /**
     * Discussions d'un cours spécifique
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
            $this->redirect('/professor/discussions', ['error' => 'Cours non trouvé']);
            return;
        }
        
        // Récupérer les discussions du cours
        $discussions = $db->fetchAll("
            SELECT 
                d.*,
                cl.title as lesson_title,
                p.full_name as student_name,
                p.avatar_url as student_avatar,
                (
                    SELECT COUNT(*) 
                    FROM discussion_replies dr 
                    WHERE dr.discussion_id = d.id
                ) as reply_count
            FROM lesson_discussions d
            JOIN course_lessons cl ON d.lesson_id = cl.id
            JOIN course_sections cs ON cl.section_id = cs.id
            JOIN profiles p ON d.student_id = p.user_id
            WHERE cs.course_id = :course_id
            ORDER BY d.created_at DESC
        ", ['course_id' => $courseId]);
        
        $this->view('professor.discussions-by-course', [
            'course' => $course,
            'discussions' => $discussions
        ]);
    }
    
    /**
     * Récupérer les dernières discussions (API)
     */
    public function latest(): void {
        require_role('professor');
        
        $userId = current_user()['id'];
        $db = \Database::getInstance();
        
        $discussions = $db->fetchAll("
            SELECT 
                d.*,
                cl.title as lesson_title,
                c.title as course_title,
                p.full_name as student_name
            FROM lesson_discussions d
            JOIN course_lessons cl ON d.lesson_id = cl.id
            JOIN course_sections cs ON cl.section_id = cs.id
            JOIN courses c ON cs.course_id = c.id
            JOIN profiles p ON d.student_id = p.user_id
            WHERE c.professor_id = :professor_id
            ORDER BY d.created_at DESC
            LIMIT 10
        ", ['professor_id' => $userId]);
        
        $this->json(['discussions' => $discussions]);
    }
    
    /**
     * Répondre à une discussion
     */
    public function reply(string $discussionId): void {
        require_role('professor');
        
        $content = trim($_POST['content'] ?? '');
        
        if (empty($content)) {
            $this->json(['error' => 'Le contenu ne peut pas être vide'], 400);
            return;
        }
        
        $userId = current_user()['id'];
        $db = \Database::getInstance();
        
        // Vérifier que la discussion existe et appartient à un cours du professeur
        $discussion = $db->fetchOne("
            SELECT d.*, c.professor_id
            FROM lesson_discussions d
            JOIN course_lessons cl ON d.lesson_id = cl.id
            JOIN course_sections cs ON cl.section_id = cs.id
            JOIN courses c ON cs.course_id = c.id
            WHERE d.id = :id
        ", ['id' => $discussionId]);
        
        if (!$discussion) {
            $this->json(['error' => 'Discussion non trouvée'], 404);
            return;
        }
        
        if ($discussion['professor_id'] !== $userId) {
            $this->json(['error' => 'Non autorisé'], 403);
            return;
        }
        
        // Créer la réponse
        $replyId = $this->generateUUID();
        $db->insert('discussion_replies', [
            'id' => $replyId,
            'discussion_id' => $discussionId,
            'user_id' => $userId,
            'content' => $content,
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        // Notifier l'étudiant
        $notification = new \App\Models\Notification();
        $notification->create([
            'user_id' => $discussion['student_id'],
            'type' => 'discussion_reply',
            'title' => 'Nouvelle réponse',
            'message' => 'Le professeur a répondu à votre question'
        ]);
        
        $this->json([
            'success' => true,
            'reply_id' => $replyId,
            'message' => 'Réponse ajoutée avec succès'
        ]);
    }
    
    /**
     * Supprimer une discussion
     */
    public function delete(string $discussionId): void {
        require_role('professor');
        
        $userId = current_user()['id'];
        $db = \Database::getInstance();
        
        // Vérifier que la discussion appartient à un cours du professeur
        $discussion = $db->fetchOne("
            SELECT d.*, c.professor_id
            FROM lesson_discussions d
            JOIN course_lessons cl ON d.lesson_id = cl.id
            JOIN course_sections cs ON cl.section_id = cs.id
            JOIN courses c ON cs.course_id = c.id
            WHERE d.id = :id
        ", ['id' => $discussionId]);
        
        if (!$discussion) {
            $this->json(['error' => 'Discussion non trouvée'], 404);
            return;
        }
        
        if ($discussion['professor_id'] !== $userId) {
            $this->json(['error' => 'Non autorisé'], 403);
            return;
        }
        
        // Supprimer les réponses d'abord
        $db->delete('discussion_replies', 'discussion_id = :id', ['id' => $discussionId]);
        
        // Supprimer la discussion
        $db->delete('lesson_discussions', 'id = :id', ['id' => $discussionId]);
        
        $this->json([
            'success' => true,
            'message' => 'Discussion supprimée avec succès'
        ]);
    }
    
    private function generateUUID(): string {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}