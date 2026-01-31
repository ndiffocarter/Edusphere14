<?php
/**
 * Contrôleur Avis/Reviews
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers;

use App\Models\Enrollment;
use App\Models\Notification;

class ReviewController extends Controller {

    /**
     * Ajouter un avis
     */
    public function store(): void {
        require_auth();

        // Récupérer les données JSON
        $data = json_decode(file_get_contents('php://input'), true);
        
        $courseId = $data['course_id'] ?? null;
        $rating = (int)($data['rating'] ?? 0);
        $comment = trim($data['comment'] ?? '');

        if (!$courseId || $rating < 1 || $rating > 5) {
            $this->json(['error' => 'Données invalides'], 400);
        }

        // Vérifier que l'utilisateur est inscrit au cours
        $enrollment = new Enrollment();
        if (!$enrollment->isEnrolled($_SESSION['user_id'], $courseId)) {
            $this->json(['error' => 'Vous devez être inscrit au cours pour laisser un avis'], 403);
        }

        $db = \Database::getInstance();

        // Vérifier si un avis existe déjà
        $existing = $db->fetchOne("
            SELECT id FROM reviews 
            WHERE course_id = :course_id AND student_id = :student_id
        ", ['course_id' => $courseId, 'student_id' => $_SESSION['user_id']]);

        if ($existing) {
            // Mettre à jour l'avis existant
            $db->update('reviews', [
                'rating' => $rating,
                'comment' => $comment,
                'updated_at' => date('Y-m-d H:i:s')
            ], 'id = :id', ['id' => $existing['id']]);

            $this->json(['success' => true, 'message' => 'Avis mis à jour']);
        } else {
            // Créer un nouvel avis
            $db->insert('reviews', [
                'id' => $this->generateUUID(),
                'course_id' => $courseId,
                'student_id' => $_SESSION['user_id'],
                'rating' => $rating,
                'comment' => $comment
            ]);

            // Notifier le professeur
            $course = $db->fetchOne("SELECT professor_id, title FROM courses WHERE id = :id", ['id' => $courseId]);
            if ($course) {
                $notification = new Notification();
                $notification->create([
                    'user_id' => $course['professor_id'],
                    'type' => 'new_review',
                    'title' => 'Nouvel avis',
                    'message' => "Un étudiant a laissé un avis {$rating}/5 sur votre cours \"{$course['title']}\""
                ]);
            }

            $this->json(['success' => true, 'message' => 'Avis ajouté avec succès']);
        }
    }

    /**
     * Supprimer un avis
     */
    public function delete(string $reviewId): void {
        require_auth();

        $db = \Database::getInstance();

        $review = $db->fetchOne("
            SELECT * FROM reviews WHERE id = :id
        ", ['id' => $reviewId]);

        if (!$review) {
            $this->json(['error' => 'Avis non trouvé'], 404);
        }

        // Seul l'auteur ou un admin peut supprimer
        if ($review['student_id'] !== $_SESSION['user_id'] && $_SESSION['user']['role'] !== 'admin') {
            $this->json(['error' => 'Non autorisé'], 403);
        }

        $db->delete('reviews', 'id = :id', ['id' => $reviewId]);

        $this->json(['success' => true, 'message' => 'Avis supprimé']);
    }

    /**
     * Récupérer les avis d'un cours
     */
    public function getByCourse(string $courseId): void {
        $db = \Database::getInstance();

        $reviews = $db->fetchAll("
            SELECT r.*, p.full_name as student_name, p.avatar_url
            FROM reviews r
            LEFT JOIN profiles p ON r.student_id = p.user_id
            WHERE r.course_id = :course_id
            ORDER BY r.created_at DESC
        ", ['course_id' => $courseId]);

        $stats = $db->fetchOne("
            SELECT 
                COUNT(*) as total,
                AVG(rating) as average,
                SUM(CASE WHEN rating = 5 THEN 1 ELSE 0 END) as five_star,
                SUM(CASE WHEN rating = 4 THEN 1 ELSE 0 END) as four_star,
                SUM(CASE WHEN rating = 3 THEN 1 ELSE 0 END) as three_star,
                SUM(CASE WHEN rating = 2 THEN 1 ELSE 0 END) as two_star,
                SUM(CASE WHEN rating = 1 THEN 1 ELSE 0 END) as one_star
            FROM reviews
            WHERE course_id = :course_id
        ", ['course_id' => $courseId]);

        $this->json([
            'reviews' => $reviews,
            'stats' => $stats
        ]);
    }

    private function generateUUID(): string {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}