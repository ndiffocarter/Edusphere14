-- ============================================
-- Table password_resets pour réinitialisation de mot de passe
-- Edusphere - Plateforme E-Learning
-- ============================================

CREATE TABLE IF NOT EXISTS password_resets (
    id CHAR(36) PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    token VARCHAR(255) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP NOT NULL,
    used_at TIMESTAMP NULL,
    
    INDEX idx_email (email),
    INDEX idx_token (token),
    INDEX idx_expires_at (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Nettoyer automatiquement les tokens expirés (à exécuter via un CRON ou événement)
-- DELETE FROM password_resets WHERE expires_at < NOW();

-- Exemple de création d'un événement MySQL pour le nettoyage automatique
-- CREATE EVENT cleanup_password_resets
-- ON SCHEDULE EVERY 1 HOUR
-- DO DELETE FROM password_resets WHERE expires_at < NOW();
