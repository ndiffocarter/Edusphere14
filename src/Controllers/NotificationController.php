<?php
/**
 * Contrôleur Notifications
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers;

use App\Models\Notification;

class NotificationController extends Controller {
    private Notification $notificationModel;

    public function __construct() {
        $this->notificationModel = new Notification();
    }

    /**
     * Liste des notifications
     */
    public function index(): void {
        require_auth();

        $notifications = $this->notificationModel->getByUser($_SESSION['user_id']);
        $unreadCount = $this->notificationModel->getUnreadCount($_SESSION['user_id']);

        if ($this->isAjax()) {
            $this->json([
                'notifications' => $notifications,
                'unread_count' => $unreadCount
            ]);
        } else {
            $this->view('notifications.index', [
                'notifications' => $notifications,
                'unreadCount' => $unreadCount
            ]);
        }
    }

    /**
     * Marquer une notification comme lue
     */
    public function markAsRead(string $notificationId): void {
        require_auth();

        $notification = $this->notificationModel->find($notificationId);
        if ($notification && $notification['user_id'] === $_SESSION['user_id']) {
            $this->notificationModel->update($notificationId, ['read' => true]);
        }

        $this->json(['success' => true]);
    }

    /**
     * Marquer toutes les notifications comme lues
     */
    public function markAllAsRead(): void {
        require_auth();

        $this->notificationModel->markAllAsRead($_SESSION['user_id']);
        
        $this->json(['success' => true]);
    }

    /**
     * Supprimer une notification
     */
    public function delete(string $notificationId): void {
        require_auth();

        $notification = $this->notificationModel->find($notificationId);
        if ($notification && $notification['user_id'] === $_SESSION['user_id']) {
            $this->notificationModel->delete($notificationId);
        }

        $this->json(['success' => true]);
    }

    /**
     * Nombre de notifications non lues (API)
     */
    public function unreadCount(): void {
        require_auth();

        $count = $this->notificationModel->getUnreadCount($_SESSION['user_id']);
        $this->json(['count' => $count]);
    }

    /**
     * Dernières notifications (pour le dropdown)
     */
    public function latest(): void {
        require_auth();

        $notifications = $this->notificationModel->getLatest($_SESSION['user_id'], 5);
        $unreadCount = $this->notificationModel->getUnreadCount($_SESSION['user_id']);

        $this->json([
            'notifications' => $notifications,
            'unread_count' => $unreadCount
        ]);
    }

    private function isAjax(): bool {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
}
