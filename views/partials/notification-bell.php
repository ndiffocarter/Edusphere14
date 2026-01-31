<?php
/**
 * Composant Cloche de Notifications
 * Edusphere - Plateforme E-Learning
 */
?>

<!-- Notification Bell -->
<div class="relative">
    <button id="notification-bell" 
            class="relative p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500">
        <i class="fas fa-bell text-xl"></i>
        <span id="notification-count" 
              class="hidden absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center">
            0
        </span>
    </button>

    <!-- Dropdown des notifications -->
    <div id="notification-dropdown" 
         class="hidden absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-xl border z-50 overflow-hidden">
        <div class="p-4 border-b bg-gray-50 flex items-center justify-between">
            <h3 class="font-semibold text-gray-900">Notifications</h3>
            <button onclick="window.notificationManager?.markAllAsRead()" 
                    class="text-sm text-blue-600 hover:text-blue-800">
                Tout marquer comme lu
            </button>
        </div>
        
        <div id="notification-list" class="max-h-96 overflow-y-auto">
            <div class="p-4 text-center text-gray-500">
                <i class="fas fa-spinner fa-spin text-2xl mb-2"></i>
                <p>Chargement...</p>
            </div>
        </div>
        
        <div class="p-3 border-t bg-gray-50 text-center">
            <a href="<?= APP_URL ?>/notifications" class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                Voir toutes les notifications
            </a>
        </div>
    </div>
</div>

<!-- Message Badge -->
<a href="<?= APP_URL ?>/messages" class="relative p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-full transition-colors">
    <i class="fas fa-envelope text-xl"></i>
    <span id="message-count" 
          class="hidden absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center">
        0
    </span>
</a>
