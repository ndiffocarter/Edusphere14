# Edusphere - Plateforme E-Learning PHP/MySQL

## 🚀 Installation

### Prérequis
- PHP 8.1+
- MySQL 8.0+
- Composer
- Serveur web (Apache/Nginx)

### Étapes d'installation

1. **Copier les fichiers** sur votre serveur web

2. **Créer la base de données**
```bash
mysql -u root -p < database/schema.sql
```

3. **Configurer la connexion**
Modifier `config/database.php` avec vos identifiants MySQL

4. **Configurer l'application**
Modifier `config/config.php` avec vos paramètres (PayPal, SMTP, etc.)

5. **Installer les dépendances** (optionnel)
```bash
composer install
```

6. **Configurer le serveur web**
Pointer le document root vers le dossier du projet

## 📁 Structure du projet

```
php-edusphere/
├── config/
│   ├── config.php      # Configuration générale
│   └── database.php    # Connexion BDD
├── database/
│   └── schema.sql      # Schéma complet MySQL
├── src/
│   ├── Controllers/    # Contrôleurs MVC
│   ├── Models/         # Modèles de données
│   └── Services/       # Services métier
├── views/              # Vues HTML/PHP
├── public/             # Assets publics
│   ├── css/
│   ├── js/
│   └── uploads/
└── index.php           # Point d'entrée
```

## 🔐 Compte admin par défaut
- **Email:** admin@edusphere.com
- **Mot de passe:** admin123

## 📋 Fonctionnalités
- Gestion des cours (création, sections, leçons)
- Système de paiement PayPal (15% commission)
- Quiz avec correction automatique
- Sessions vidéo en direct (Jitsi)
- Messagerie interne
- Gamification (badges, points, classement)
- Certificats de complétion
