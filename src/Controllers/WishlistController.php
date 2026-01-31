<?php
/**
 * Contrôleur Liste de souhaits
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers;

use App\Models\Course;

class WishlistController extends Controller {

    /**
     * Afficher la liste de souhaits
     */
    public function index(): void {
        require_auth();

        $db = \Database::getInstance();

        $wishlist = $db->fetchAll("
            SELECT c.*, cat.name as category_name,
                   p.full_name as professor_name,
                   COUNT(DISTINCT e.id) as enrollment_count,
                   COALESCE(AVG(r.rating), 0) as avg_rating
            FROM course_wishlist w
            JOIN courses c ON w.course_id = c.id
            LEFT JOIN categories cat ON c.category_id = cat.id
            LEFT JOIN profiles p ON c.professor_id = p.user_id
            LEFT JOIN enrollments e ON c.id = e.course_id
            LEFT JOIN reviews r ON c.id = r.course_id
            WHERE w.user_id = :user_id AND c.status = 'published'
            GROUP BY c.id
            ORDER BY w.created_at DESC
        ", ['user_id' => $_SESSION['user_id']]);

        $this->view('wishlist.index', ['wishlist' => $wishlist]);
    }

    /**
     * Ajouter à la liste de souhaits
     */
    public function add(string $courseId): void {
        require_auth();

        $db = \Database::getInstance();

        // Vérifier si le cours existe
        $course = $db->fetchOne("SELECT id FROM courses WHERE id = :id", ['id' => $courseId]);
        if (!$course) {
            $this->json(['error' => 'Cours non trouvé'], 404);
        }

        // Vérifier si déjà dans la wishlist
        $existing = $db->fetchOne("
            SELECT id FROM course_wishlist 
            WHERE user_id = :user_id AND course_id = :course_id
        ", ['user_id' => $_SESSION['user_id'], 'course_id' => $courseId]);

        if ($existing) {
            $this->json(['error' => 'Déjà dans votre liste'], 400);
        }

        // Ajouter
        $db->insert('course_wishlist', [
            'id' => $this->generateUUID(),
            'user_id' => $_SESSION['user_id'],
            'course_id' => $courseId
        ]);

        $this->json(['success' => true, 'message' => 'Ajouté à votre liste de souhaits']);
    }

    /**
     * Retirer de la liste de souhaits
     */
    public function remove(string $courseId): void {
        require_auth();

        $db = \Database::getInstance();

        $db->delete('course_wishlist', 
            'user_id = :user_id AND course_id = :course_id',
            ['user_id' => $_SESSION['user_id'], 'course_id' => $courseId]
        );

        $this->json(['success' => true, 'message' => 'Retiré de votre liste']);
    }

    /**
     * Basculer (ajouter/retirer)
     */
    public function toggle(string $courseId): void {
        require_auth();

        $db = \Database::getInstance();

        $existing = $db->fetchOne("
            SELECT id FROM course_wishlist 
            WHERE user_id = :user_id AND course_id = :course_id
        ", ['user_id' => $_SESSION['user_id'], 'course_id' => $courseId]);

        if ($existing) {
            $db->delete('course_wishlist', 'id = :id', ['id' => $existing['id']]);
            $this->json(['success' => true, 'in_wishlist' => false]);
        } else {
            $db->insert('course_wishlist', [
                'id' => $this->generateUUID(),
                'user_id' => $_SESSION['user_id'],
                'course_id' => $courseId
            ]);
            $this->json(['success' => true, 'in_wishlist' => true]);
        }
    }

    /**
     * Vérifier si un cours est dans la wishlist
     */
    public function check(string $courseId): void {
        require_auth();

        $db = \Database::getInstance();

        $existing = $db->fetchOne("
            SELECT id FROM course_wishlist 
            WHERE user_id = :user_id AND course_id = :course_id
        ", ['user_id' => $_SESSION['user_id'], 'course_id' => $courseId]);

        $this->json(['in_wishlist' => $existing !== null]);
    }

    private function generateUUID(): string {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}
