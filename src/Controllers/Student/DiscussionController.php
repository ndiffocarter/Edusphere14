<?php
/**
 * Contrôleur Discussions Étudiant
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers\Student;

use App\Controllers\Controller;

class DiscussionController extends Controller {
    
    public function __construct() {
        // Constructeur
    }

    /**
     * Liste des discussions d'une leçon
     */
    public function index(string $lessonId): void {
        require_auth();

        $db = \Database::getInstance();
        
        // Vérifier que l'étudiant est inscrit au cours de cette leçon
        $lesson = $db->fetchOne("
            SELECT cl.*, cs.course_id 
            FROM course_lessons cl
            JOIN course_sections cs ON cl.section_id = cs.id
            WHERE cl.id = :lesson_id
        ", ['lesson_id' => $lessonId]);

        if (!$lesson) {
            $this->json(['error' => 'Leçon non trouvée'], 404);
            return;
        }

        $enrollment = $db->fetchOne("
            SELECT * FROM enrollments 
            WHERE course_id = :course_id AND student_id = :student_id
        ", ['course_id' => $lesson['course_id'], 'student_id' => $_SESSION['user_id']]);

        if (!$enrollment) {
            $this->json(['error' => 'Non inscrit à ce cours'], 403);
            return;
        }

        // Récupérer les discussions avec les réponses
        $discussions = $db->fetchAll("
            SELECT d.*, p.full_name, p.avatar_url,
                   (SELECT COUNT(*) FROM lesson_discussions WHERE parent_id = d.id) as reply_count
            FROM lesson_discussions d
            LEFT JOIN profiles p ON d.user_id = p.id
            WHERE d.lesson_id = :lesson_id AND d.parent_id IS NULL
            ORDER BY d.created_at DESC
        ", ['lesson_id' => $lessonId]);

        // Ajouter les réponses pour chaque discussion
        foreach ($discussions as &$discussion) {
            $discussion['replies'] = $db->fetchAll("
                SELECT d.*, p.full_name, p.avatar_url
                FROM lesson_discussions d
                LEFT JOIN profiles p ON d.user_id = p.id
                WHERE d.parent_id = :parent_id
                ORDER BY d.created_at ASC
            ", ['parent_id' => $discussion['id']]);
        }

        $this->json(['success' => true, 'discussions' => $discussions]);
    }

    /**
     * Créer une nouvelle discussion
     */
    public function store(string $lessonId): void {
        require_auth();

        $db = \Database::getInstance();
        $data = json_decode(file_get_contents('php://input'), true);
        $content = trim($data['content'] ?? '');

        if (empty($content)) {
            $this->json(['error' => 'Le contenu est requis'], 400);
            return;
        }

        // Vérifier l'inscription
        $lesson = $db->fetchOne("
            SELECT cl.*, cs.course_id 
            FROM course_lessons cl
            JOIN course_sections cs ON cl.section_id = cs.id
            WHERE cl.id = :lesson_id
        ", ['lesson_id' => $lessonId]);

        if (!$lesson) {
            $this->json(['error' => 'Leçon non trouvée'], 404);
            return;
        }

        $enrollment = $db->fetchOne("
            SELECT * FROM enrollments 
            WHERE course_id = :course_id AND student_id = :student_id
        ", ['course_id' => $lesson['course_id'], 'student_id' => $_SESSION['user_id']]);

        if (!$enrollment) {
            $this->json(['error' => 'Non inscrit à ce cours'], 403);
            return;
        }

        $discussionId = $this->generateUUID();
        $db->insert('lesson_discussions', [
            'id' => $discussionId,
            'lesson_id' => $lessonId,
            'user_id' => $_SESSION['user_id'],
            'content' => $content,
            'parent_id' => null
        ]);

        // Récupérer la discussion créée
        $discussion = $db->fetchOne("
            SELECT d.*, p.full_name, p.avatar_url
            FROM lesson_discussions d
            LEFT JOIN profiles p ON d.user_id = p.id
            WHERE d.id = :id
        ", ['id' => $discussionId]);

        // Notifier le professeur
        $course = $db->fetchOne("SELECT * FROM courses WHERE id = :id", ['id' => $lesson['course_id']]);
        if ($course) {
            $studentProfile = $db->fetchOne("SELECT full_name FROM profiles WHERE id = :id", ['id' => $_SESSION['user_id']]);
            $db->insert('notifications', [
                'id' => $this->generateUUID(),
                'user_id' => $course['professor_id'],
                'title' => 'Nouvelle discussion',
                'message' => ($studentProfile['full_name'] ?? 'Un étudiant') . ' a posté une question sur "' . $lesson['title'] . '"',
                'type' => 'discussion',
                'data' => json_encode(['lesson_id' => $lessonId, 'discussion_id' => $discussionId])
            ]);
        }

        $this->json(['success' => true, 'discussion' => $discussion]);
    }

    /**
     * Répondre à une discussion
     */
    public function reply(string $discussionId): void {
        require_auth();

        $db = \Database::getInstance();
        $data = json_decode(file_get_contents('php://input'), true);
        $content = trim($data['content'] ?? '');

        if (empty($content)) {
            $this->json(['error' => 'Le contenu est requis'], 400);
            return;
        }

        // Vérifier que la discussion parent existe
        $parentDiscussion = $db->fetchOne("
            SELECT d.*, cl.title as lesson_title, cs.course_id
            FROM lesson_discussions d
            JOIN course_lessons cl ON d.lesson_id = cl.id
            JOIN course_sections cs ON cl.section_id = cs.id
            WHERE d.id = :id
        ", ['id' => $discussionId]);

        if (!$parentDiscussion) {
            $this->json(['error' => 'Discussion non trouvée'], 404);
            return;
        }

        $replyId = $this->generateUUID();
        $db->insert('lesson_discussions', [
            'id' => $replyId,
            'lesson_id' => $parentDiscussion['lesson_id'],
            'user_id' => $_SESSION['user_id'],
            'content' => $content,
            'parent_id' => $discussionId
        ]);

        // Notifier l'auteur de la discussion originale
        if ($parentDiscussion['user_id'] !== $_SESSION['user_id']) {
            $replierProfile = $db->fetchOne("SELECT full_name FROM profiles WHERE id = :id", ['id' => $_SESSION['user_id']]);
            $db->insert('notifications', [
                'id' => $this->generateUUID(),
                'user_id' => $parentDiscussion['user_id'],
                'title' => 'Nouvelle réponse',
                'message' => ($replierProfile['full_name'] ?? 'Quelqu\'un') . ' a répondu à votre discussion',
                'type' => 'discussion_reply',
                'data' => json_encode(['discussion_id' => $discussionId, 'reply_id' => $replyId])
            ]);
        }

        $reply = $db->fetchOne("
            SELECT d.*, p.full_name, p.avatar_url
            FROM lesson_discussions d
            LEFT JOIN profiles p ON d.user_id = p.id
            WHERE d.id = :id
        ", ['id' => $replyId]);

        $this->json(['success' => true, 'reply' => $reply]);
    }

    /**
     * Modifier une discussion
     */
    public function update(string $discussionId): void {
        require_auth();

        $db = \Database::getInstance();
        $data = json_decode(file_get_contents('php://input'), true);
        $content = trim($data['content'] ?? '');

        if (empty($content)) {
            $this->json(['error' => 'Le contenu est requis'], 400);
            return;
        }

        $discussion = $db->fetchOne("SELECT * FROM lesson_discussions WHERE id = :id", ['id' => $discussionId]);
        
        if (!$discussion || $discussion['user_id'] !== $_SESSION['user_id']) {
            $this->json(['error' => 'Non autorisé'], 403);
            return;
        }

        $db->update('lesson_discussions', ['content' => $content, 'updated_at' => date('Y-m-d H:i:s')], 'id = :id', ['id' => $discussionId]);

        $this->json(['success' => true]);
    }

    /**
     * Supprimer une discussion
     */
    public function delete(string $discussionId): void {
        require_auth();

        $db = \Database::getInstance();
        $discussion = $db->fetchOne("SELECT * FROM lesson_discussions WHERE id = :id", ['id' => $discussionId]);
        
        if (!$discussion || $discussion['user_id'] !== $_SESSION['user_id']) {
            $this->json(['error' => 'Non autorisé'], 403);
            return;
        }

        // Supprimer les réponses d'abord
        $db->delete('lesson_discussions', 'parent_id = :parent_id', ['parent_id' => $discussionId]);
        $db->delete('lesson_discussions', 'id = :id', ['id' => $discussionId]);

        $this->json(['success' => true]);
    }

    private function generateUUID(): string {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}
