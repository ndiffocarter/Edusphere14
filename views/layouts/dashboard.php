<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard' ?> - Edusphere</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .sidebar-link.active { background: rgba(102, 126, 234, 0.1); color: #667eea; border-right: 3px solid #667eea; }
        .sidebar-link:hover { background: rgba(102, 126, 234, 0.05); }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#667eea',
                        secondary: '#764ba2'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50">
    <?php
    // Initialiser les compteurs de notifications et messages non lus
    $unreadNotifications = get_unread_notifications_count();
    $unreadMessages = get_unread_messages_count();
    
    // Navigation par défaut selon le rôle
    $userRole = strtolower(current_user()['role'] ?? 'student');
    
    if (!isset($navItems) || empty($navItems)) {
        if ($userRole === 'admin') {
            $navItems = [
                ['id' => 'dashboard', 'label' => 'Tableau de bord', 'icon' => '📊', 'url' => '/admin/dashboard'],
                ['id' => 'users', 'label' => 'Utilisateurs', 'icon' => '👥', 'url' => '/admin/users'],
                ['id' => 'courses', 'label' => 'Cours', 'icon' => '📚', 'url' => '/admin/courses'],
                ['id' => 'payments', 'label' => 'Paiements', 'icon' => '💳', 'url' => '/admin/payments'],
                ['id' => 'payouts', 'label' => 'Retraits', 'icon' => '💸', 'url' => '/admin/payouts'],
                ['id' => 'refunds', 'label' => 'Remboursements', 'icon' => '↩️', 'url' => '/admin/refunds'],
                ['id' => 'badges', 'label' => 'Badges', 'icon' => '🏆', 'url' => '/admin/badges'],
                ['id' => 'settings', 'label' => 'Paramètres', 'icon' => '⚙️', 'url' => '/admin/settings'],
            ];
        } elseif ($userRole === 'professor') {
            $navItems = [
                ['id' => 'dashboard', 'label' => 'Tableau de bord', 'icon' => '📊', 'url' => '/professor/dashboard'],
                ['id' => 'courses', 'label' => 'Mes cours', 'icon' => '📚', 'url' => '/professor/courses'],
                ['id' => 'students', 'label' => 'Mes étudiants', 'icon' => '👥', 'url' => '/professor/students'],
                ['id' => 'sales', 'label' => 'Ventes', 'icon' => '💰', 'url' => '/professor/sales'],
                ['id' => 'payouts', 'label' => 'Retraits', 'icon' => '💸', 'url' => '/professor/payouts'],
                ['id' => 'live-sessions', 'label' => 'Sessions live', 'icon' => '🎥', 'url' => '/professor/live-sessions'],
                ['id' => 'messages', 'label' => 'Messages', 'icon' => '💬', 'url' => '/messages'],
                ['id' => 'settings', 'label' => 'Paramètres', 'icon' => '⚙️', 'url' => '/professor/settings'],
            ];
        } else {
            $navItems = [
                ['id' => 'dashboard', 'label' => 'Tableau de bord', 'icon' => '📊', 'url' => '/student/dashboard'],
                ['id' => 'courses', 'label' => 'Mes cours', 'icon' => '📚', 'url' => '/student/courses'],
                ['id' => 'live-sessions', 'label' => 'Sessions live', 'icon' => '🎥', 'url' => '/student/live-sessions'],
                ['id' => 'payments', 'label' => 'Paiements', 'icon' => '💳', 'url' => '/student/payments'],
                ['id' => 'certificates', 'label' => 'Certificats', 'icon' => '🎓', 'url' => '/certificates'],
                ['id' => 'badges', 'label' => 'Badges', 'icon' => '🏆', 'url' => '/badges'],
                ['id' => 'messages', 'label' => 'Messages', 'icon' => '💬', 'url' => '/messages'],
                ['id' => 'settings', 'label' => 'Paramètres', 'icon' => '⚙️', 'url' => '/student/settings'],
            ];
        }
    }
    ?>
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar Mobile Toggle -->
        <button id="sidebar-toggle" class="lg:hidden fixed top-4 left-4 z-50 p-2 bg-white rounded-lg shadow-lg">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <!-- Sidebar Overlay -->
        <div id="sidebar-overlay" class="lg:hidden fixed inset-0 bg-black bg-opacity-50 z-30 hidden"></div>

        <!-- Sidebar -->
        <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-40 w-64 bg-white shadow-lg flex-shrink-0 transform -translate-x-full lg:translate-x-0 transition-transform duration-300">
            <div class="h-full flex flex-col">
                <div class="p-6 border-b">
                    <a href="/" class="flex items-center">
                        <span class="text-2xl mr-2">🎓</span>
                        <span class="text-xl font-bold bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">Edusphere</span>
                    </a>
                </div>

                <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
                    <?php foreach ($navItems as $item): ?>
                        <a href="<?= $item['url'] ?>" 
                           class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-700 transition <?= ($currentPage ?? '') === $item['id'] ? 'active' : '' ?>">
                            <span class="mr-3 text-lg"><?= $item['icon'] ?></span>
                            <span class="font-medium"><?= $item['label'] ?></span>
                        </a>
                    <?php endforeach; ?>
                </nav>

                <div class="p-4 border-t">
                    <a href="/logout" class="flex items-center px-4 py-3 rounded-lg text-red-600 hover:bg-red-50 transition">
                        <span class="mr-3">🚪</span>
                        <span class="font-medium">Déconnexion</span>
                    </a>
                </div>
            </div>
        </aside>

        <!-- Main content -->
        <main class="flex-1 overflow-y-auto lg:ml-0">
            <!-- Header -->
            <header class="bg-white shadow-sm sticky top-0 z-10">
                <div class="flex items-center justify-between px-4 lg:px-8 py-4">
                    <div class="flex items-center">
                        <div class="lg:hidden w-8"></div>
                        <h1 class="text-xl lg:text-2xl font-bold text-gray-800 ml-2 lg:ml-0"><?= $pageTitle ?? 'Tableau de bord' ?></h1>
                    </div>
                    
                    <div class="flex items-center space-x-2 lg:space-x-4">
                        <!-- Notifications -->
                        <a href="/notifications" class="relative p-2 text-gray-600 hover:text-primary transition rounded-lg hover:bg-gray-100">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            <?php if (($unreadNotifications ?? 0) > 0): ?>
                                <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center">
                                    <?= $unreadNotifications ?>
                                </span>
                            <?php endif; ?>
                        </a>
                        
                        <!-- Messages -->
                        <a href="/messages" class="relative p-2 text-gray-600 hover:text-primary transition rounded-lg hover:bg-gray-100">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                            <?php if (($unreadMessages ?? 0) > 0): ?>
                                <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center">
                                    <?= $unreadMessages ?>
                                </span>
                            <?php endif; ?>
                        </a>
                        
                        <!-- User menu -->
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-primary to-secondary flex items-center justify-center overflow-hidden">
                                <?php if (current_user()['avatar_url'] ?? null): ?>
                                    <img src="<?= asset(current_user()['avatar_url']) ?>" alt="" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <span class="text-white font-bold"><?= strtoupper(substr(current_user()['full_name'] ?? 'U', 0, 1)) ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="ml-3 hidden md:block">
                                <div class="font-semibold text-gray-800"><?= htmlspecialchars(current_user()['full_name'] ?? 'Utilisateur') ?></div>
                                <div class="text-sm text-gray-500 capitalize"><?= current_user()['role'] ?? '' ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Messages Flash -->
            <?php if ($success = flash('success')): ?>
                <div class="mx-4 lg:mx-8 mt-4 bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-lg flex items-center" role="alert">
                    <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error = flash('error')): ?>
                <div class="mx-4 lg:mx-8 mt-4 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-lg flex items-center" role="alert">
                    <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <!-- Page content -->
            <div class="p-4 lg:p-8">
                <?= $content ?? '' ?>
            </div>
        </main>
    </div>

    <script>
        // Sidebar toggle for mobile
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebar-overlay');

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('-translate-x-full');
                sidebarOverlay.classList.toggle('hidden');
            });
        }

        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', () => {
                sidebar.classList.add('-translate-x-full');
                sidebarOverlay.classList.add('hidden');
            });
        }

        // Fermer les alertes après 5 secondes
        setTimeout(() => {
            document.querySelectorAll('[role="alert"]').forEach(el => {
                el.style.transition = 'opacity 0.5s';
                el.style.opacity = '0';
                setTimeout(() => el.remove(), 500);
            });
        }, 5000);
    </script>
</body>
</html>