-- Badges par défaut pour Edusphere
-- Système de gamification complet

-- Supprimer les badges existants (optionnel, décommenter si nécessaire)
-- DELETE FROM user_badges;
-- DELETE FROM badges;

-- ===========================================
-- BADGES BRONZE (Niveau débutant)
-- ===========================================

INSERT INTO badges (id, name, description, icon, points, category, requirement_type, requirement_value, created_at) VALUES
-- Inscriptions
(UUID(), 'Premier Pas', 'Inscrivez-vous à votre premier cours', '👣', 10, 'bronze', 'enrollments', 1, NOW()),
(UUID(), 'Explorateur', 'Inscrivez-vous à 3 cours différents', '🧭', 25, 'bronze', 'enrollments', 3, NOW()),
(UUID(), 'Étudiant Curieux', 'Inscrivez-vous à 5 cours', '📚', 50, 'bronze', 'enrollments', 5, NOW()),

-- Complétion
(UUID(), 'Finisseur', 'Terminez votre premier cours', '🎯', 30, 'bronze', 'completions', 1, NOW()),
(UUID(), 'Persévérant', 'Terminez 3 cours', '💪', 75, 'bronze', 'completions', 3, NOW()),

-- Quiz
(UUID(), 'Premier Quiz', 'Réussissez votre premier quiz', '✅', 15, 'bronze', 'quizzes_passed', 1, NOW()),
(UUID(), 'Bon Élève', 'Réussissez 5 quiz', '🌟', 40, 'bronze', 'quizzes_passed', 5, NOW()),

-- Avis
(UUID(), 'Critique', 'Laissez votre premier avis', '💬', 10, 'bronze', 'reviews', 1, NOW()),

-- Sessions live
(UUID(), 'Participant', 'Assistez à votre première session live', '📹', 20, 'bronze', 'live_sessions', 1, NOW());

-- ===========================================
-- BADGES ARGENT (Niveau intermédiaire)
-- ===========================================

INSERT INTO badges (id, name, description, icon, points, category, requirement_type, requirement_value, created_at) VALUES
-- Inscriptions
(UUID(), 'Collectionneur', 'Inscrivez-vous à 10 cours', '📖', 100, 'silver', 'enrollments', 10, NOW()),
(UUID(), 'Boulimique du Savoir', 'Inscrivez-vous à 15 cours', '🎓', 150, 'silver', 'enrollments', 15, NOW()),

-- Complétion
(UUID(), 'Déterminé', 'Terminez 5 cours', '🏃', 125, 'silver', 'completions', 5, NOW()),
(UUID(), 'Studieux', 'Terminez 10 cours', '📝', 200, 'silver', 'completions', 10, NOW()),

-- Quiz
(UUID(), 'Expert Quiz', 'Réussissez 10 quiz', '🎯', 100, 'silver', 'quizzes_passed', 10, NOW()),
(UUID(), 'Perfectionniste', 'Obtenez 100% à 5 quiz', '💯', 150, 'silver', 'perfect_quizzes', 5, NOW()),

-- Avis
(UUID(), 'Conseiller', 'Laissez 5 avis détaillés', '⭐', 75, 'silver', 'reviews', 5, NOW()),
(UUID(), 'Influenceur', 'Laissez 10 avis', '🌐', 125, 'silver', 'reviews', 10, NOW()),

-- Sessions live
(UUID(), 'Assidu', 'Assistez à 5 sessions live', '🎥', 100, 'silver', 'live_sessions', 5, NOW()),
(UUID(), 'Fan des Lives', 'Assistez à 10 sessions live', '📺', 150, 'silver', 'live_sessions', 10, NOW());

-- ===========================================
-- BADGES OR (Niveau avancé)
-- ===========================================

INSERT INTO badges (id, name, description, icon, points, category, requirement_type, requirement_value, created_at) VALUES
-- Inscriptions
(UUID(), 'Bibliophile', 'Inscrivez-vous à 25 cours', '📕', 250, 'gold', 'enrollments', 25, NOW()),

-- Complétion
(UUID(), 'Marathonien', 'Terminez 15 cours', '🏅', 300, 'gold', 'completions', 15, NOW()),
(UUID(), 'Diplômé', 'Terminez 20 cours avec succès', '🎖️', 400, 'gold', 'completions', 20, NOW()),

-- Quiz
(UUID(), 'Maître Quiz', 'Réussissez 25 quiz', '🧠', 250, 'gold', 'quizzes_passed', 25, NOW()),
(UUID(), 'Génie', 'Obtenez 100% à 15 quiz', '💡', 350, 'gold', 'perfect_quizzes', 15, NOW()),

-- Avis
(UUID(), 'Mentor', 'Laissez 25 avis utiles', '🦉', 200, 'gold', 'reviews', 25, NOW()),

-- Sessions live
(UUID(), 'Fidèle', 'Assistez à 25 sessions live', '🌟', 250, 'gold', 'live_sessions', 25, NOW());

-- ===========================================
-- BADGES PLATINE (Niveau expert)
-- ===========================================

INSERT INTO badges (id, name, description, icon, points, category, requirement_type, requirement_value, created_at) VALUES
-- Inscriptions
(UUID(), 'Encyclopédiste', 'Inscrivez-vous à 50 cours', '📚', 500, 'platinum', 'enrollments', 50, NOW()),

-- Complétion
(UUID(), 'Légende', 'Terminez 30 cours', '👑', 600, 'platinum', 'completions', 30, NOW()),
(UUID(), 'Maître Absolu', 'Terminez 50 cours', '🏆', 1000, 'platinum', 'completions', 50, NOW()),

-- Quiz
(UUID(), 'Cerveau', 'Réussissez 50 quiz', '🎓', 500, 'platinum', 'quizzes_passed', 50, NOW()),
(UUID(), 'Perfection Incarnée', 'Obtenez 100% à 30 quiz', '💎', 750, 'platinum', 'perfect_quizzes', 30, NOW()),

-- Avis
(UUID(), 'Sage', 'Laissez 50 avis constructifs', '🦋', 400, 'platinum', 'reviews', 50, NOW()),

-- Sessions live
(UUID(), 'Légende du Live', 'Assistez à 50 sessions live', '🎬', 500, 'platinum', 'live_sessions', 50, NOW());

-- ===========================================
-- BADGES SPÉCIAUX
-- ===========================================

INSERT INTO badges (id, name, description, icon, points, category, requirement_type, requirement_value, created_at) VALUES
-- Badges de bienvenue et engagement
(UUID(), 'Bienvenue !', 'Créez votre compte Edusphere', '🎉', 5, 'special', 'account_created', 1, NOW()),
(UUID(), 'Profil Complet', 'Remplissez toutes les informations de votre profil', '📋', 15, 'special', 'profile_complete', 1, NOW()),
(UUID(), 'Ambassadeur', 'Parrainez 3 nouveaux utilisateurs', '🤝', 100, 'special', 'referrals', 3, NOW()),

-- Badges de rapidité
(UUID(), 'Speedrunner', 'Terminez un cours en moins d\'une semaine', '⚡', 50, 'special', 'fast_completion', 1, NOW()),

-- Badges de régularité
(UUID(), 'Régulier', 'Connectez-vous 7 jours consécutifs', '📅', 30, 'special', 'login_streak', 7, NOW()),
(UUID(), 'Dévoué', 'Connectez-vous 30 jours consécutifs', '🔥', 150, 'special', 'login_streak', 30, NOW()),

-- Badges sociaux
(UUID(), 'Communicant', 'Envoyez 10 messages aux professeurs', '💌', 25, 'special', 'messages_sent', 10, NOW()),
(UUID(), 'Débatteur', 'Participez à 20 discussions de cours', '🗣️', 75, 'special', 'discussions', 20, NOW());

-- ===========================================
-- Vérification
-- ===========================================
SELECT category, COUNT(*) as count, SUM(points) as total_points 
FROM badges 
GROUP BY category 
ORDER BY FIELD(category, 'bronze', 'silver', 'gold', 'platinum', 'special');
