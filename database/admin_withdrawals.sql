-- Table des retraits de commissions admin
-- Edusphere - Plateforme E-Learning

CREATE TABLE IF NOT EXISTS admin_withdrawals (
    id CHAR(36) PRIMARY KEY,
    admin_id CHAR(36) NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    method VARCHAR(50) NOT NULL DEFAULT 'mobile_money',
    details JSON,
    status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
    transaction_id VARCHAR(255),
    error_message TEXT,
    processed_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_admin_id (admin_id),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Ajouter la colonne phone au profil si elle n'existe pas
ALTER TABLE profiles 
ADD COLUMN IF NOT EXISTS phone VARCHAR(20) DEFAULT NULL AFTER paypal_email;

-- Ajouter la colonne bank_account au profil si elle n'existe pas
ALTER TABLE profiles 
ADD COLUMN IF NOT EXISTS bank_account TEXT DEFAULT NULL AFTER phone;
