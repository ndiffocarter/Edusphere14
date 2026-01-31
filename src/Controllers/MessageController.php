<?php
/**
 * Contrôleur Messagerie
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers;

use App\Models\Message;
use App\Models\Profile;
use App\Models\Notification;

class MessageController extends Controller {
    private Message $messageModel;
    private Profile $profileModel;

    public function __construct() {
        $this->messageModel = new Message();
        $this->profileModel = new Profile();
    }

    /**
     * Liste des conversations
     */
    public function index(): void {
        require_auth();

        $conversations = $this->messageModel->getConversations($_SESSION['user_id']);
        $unreadCount = $this->messageModel->getUnreadCount($_SESSION['user_id']);

        $this->view('messages.index', [
            'conversations' => $conversations,
            'unreadCount' => $unreadCount
        ]);
    }

    /**
     * Afficher une conversation
     */
    public function show(string $userId): void {
        require_auth();

        $otherUser = $this->profileModel->findByUserId($userId);
        if (!$otherUser) {
            redirect('/messages', ['error' => 'Utilisateur non trouvé']);
        }

        $messages = $this->messageModel->getConversation($_SESSION['user_id'], $userId);
        
        // Marquer comme lus
        $this->messageModel->markAsRead($_SESSION['user_id'], $userId);

        $this->view('messages.show', [
            'messages' => $messages,
            'otherUser' => $otherUser
        ]);
    }

    /**
     * Envoyer un message
     */
    public function send(): void {
        require_auth();

        $receiverId = $_POST['receiver_id'] ?? null;
        $content = trim($_POST['content'] ?? '');

        if (!$receiverId || empty($content)) {
            if ($this->isAjax()) {
                $this->json(['error' => 'Données invalides'], 400);
            }
            redirect('/messages', ['error' => 'Message invalide']);
        }

        $messageId = $this->messageModel->create([
            'sender_id' => $_SESSION['user_id'],
            'receiver_id' => $receiverId,
            'content' => $content,
            'read' => false
        ]);

        // Notification
        $notification = new Notification();
        $senderProfile = $this->profileModel->findByUserId($_SESSION['user_id']);
        $notification->create([
            'user_id' => $receiverId,
            'type' => 'new_message',
            'title' => 'Nouveau message',
            'message' => ($senderProfile['full_name'] ?? 'Un utilisateur') . ' vous a envoyé un message.'
        ]);

        if ($this->isAjax()) {
            $this->json([
                'success' => true,
                'message_id' => $messageId
            ]);
        } else {
            redirect('/messages/' . $receiverId);
        }
    }

    /**
     * API: Récupérer les messages d'une conversation
     */
    public function getMessages(string $userId): void {
        require_auth();

        $since = $_GET['since'] ?? null;
        $messages = $this->messageModel->getConversation($_SESSION['user_id'], $userId, $since);

        $this->json(['messages' => $messages]);
    }

    /**
     * API: Marquer comme lu
     */
    public function markRead(): void {
        require_auth();

        $senderId = $_POST['sender_id'] ?? null;
        if ($senderId) {
            $this->messageModel->markAsRead($_SESSION['user_id'], $senderId);
        }

        $this->json(['success' => true]);
    }

    /**
     * API: Nombre de messages non lus
     */
    public function unreadCount(): void {
        require_auth();

        $count = $this->messageModel->getUnreadCount($_SESSION['user_id']);
        $this->json(['count' => $count]);
    }

    /**
     * Nouvelle conversation
     */
    public function create(): void {
        require_auth();

        // Liste des utilisateurs avec qui on peut discuter
        $db = \Database::getInstance();
        
        // Étudiants: peuvent contacter leurs professeurs
        // Professeurs: peuvent contacter leurs étudiants
        // Admins: peuvent contacter tout le monde
        
        $role = $_SESSION['user']['role'];
        
        if ($role === 'admin') {
            $users = $db->fetchAll("SELECT p.*, u.role FROM profiles p JOIN users u ON p.user_id = u.id WHERE u.id != :user_id", ['user_id' => $_SESSION['user_id']]);
        } elseif ($role === 'professor') {
            // Étudiants inscrits aux cours du professeur
            $users = $db->fetchAll("
                SELECT DISTINCT p.*, 'student' as role 
                FROM profiles p 
                JOIN enrollments e ON p.user_id = e.student_id
                JOIN courses c ON e.course_id = c.id
                WHERE c.professor_id = :professor_id
            ", ['professor_id' => $_SESSION['user_id']]);
        } else {
            // Professeurs des cours auxquels l'étudiant est inscrit
            $users = $db->fetchAll("
                SELECT DISTINCT p.*, 'professor' as role 
                FROM profiles p 
                JOIN courses c ON p.user_id = c.professor_id
                JOIN enrollments e ON c.id = e.course_id
                WHERE e.student_id = :student_id
            ", ['student_id' => $_SESSION['user_id']]);
        }

        $this->view('messages.create', ['users' => $users]);
    }

    private function isAjax(): bool {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
}
