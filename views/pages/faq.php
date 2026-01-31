<?php
/**
 * Page FAQ
 * Edusphere - Plateforme E-Learning
 */
$title = 'Questions Fréquentes';
ob_start();
?>

<div class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <section class="bg-gradient-to-r from-purple-600 to-indigo-600 py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="w-16 h-16 mx-auto rounded-2xl gradient-primary flex items-center justify-center mb-6">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">
                Questions <span class="text-yellow-300">Fréquentes</span>
            </h1>
            <p class="text-xl text-purple-100">
                Trouvez rapidement des réponses aux questions les plus courantes sur notre plateforme d'apprentissage.
            </p>
        </div>
    </section>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <!-- Général -->
        <div class="mb-12">
            <h2 class="text-xl font-semibold text-purple-600 mb-4">Général</h2>
            <div class="space-y-3">
                <details class="bg-white border rounded-lg group">
                    <summary class="px-4 py-4 cursor-pointer font-medium flex justify-between items-center">
                        Qu'est-ce qu'Edusphere ?
                        <svg class="w-5 h-5 text-gray-500 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <div class="px-4 pb-4 text-gray-600">
                        Edusphere est une plateforme d'apprentissage en ligne qui connecte des instructeurs experts avec des apprenants du monde entier. Nous proposons une large variété de cours dans de nombreux domaines, du développement web au marketing digital en passant par les langues et le développement personnel.
                    </div>
                </details>
                <details class="bg-white border rounded-lg group">
                    <summary class="px-4 py-4 cursor-pointer font-medium flex justify-between items-center">
                        Comment créer un compte ?
                        <svg class="w-5 h-5 text-gray-500 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <div class="px-4 pb-4 text-gray-600">
                        Pour créer un compte, cliquez sur le bouton 'S'inscrire' en haut à droite de la page. Vous pouvez vous inscrire avec votre adresse email. Une fois inscrit, vous aurez accès à toutes les fonctionnalités de la plateforme.
                    </div>
                </details>
                <details class="bg-white border rounded-lg group">
                    <summary class="px-4 py-4 cursor-pointer font-medium flex justify-between items-center">
                        Edusphere est-il disponible sur mobile ?
                        <svg class="w-5 h-5 text-gray-500 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <div class="px-4 pb-4 text-gray-600">
                        Oui, notre site web est entièrement responsive et fonctionne parfaitement sur tous les appareils mobiles. Vous pouvez accéder à vos cours et continuer votre apprentissage depuis votre smartphone ou tablette.
                    </div>
                </details>
            </div>
        </div>

        <!-- Cours et apprentissage -->
        <div class="mb-12">
            <h2 class="text-xl font-semibold text-purple-600 mb-4">Cours et apprentissage</h2>
            <div class="space-y-3">
                <details class="bg-white border rounded-lg group">
                    <summary class="px-4 py-4 cursor-pointer font-medium flex justify-between items-center">
                        Comment accéder à un cours après l'achat ?
                        <svg class="w-5 h-5 text-gray-500 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <div class="px-4 pb-4 text-gray-600">
                        Une fois votre paiement confirmé, le cours apparaît automatiquement dans votre tableau de bord étudiant. Vous pouvez y accéder à tout moment en vous connectant à votre compte et en cliquant sur 'Mes cours'.
                    </div>
                </details>
                <details class="bg-white border rounded-lg group">
                    <summary class="px-4 py-4 cursor-pointer font-medium flex justify-between items-center">
                        Les cours ont-ils une date d'expiration ?
                        <svg class="w-5 h-5 text-gray-500 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <div class="px-4 pb-4 text-gray-600">
                        Non ! Une fois que vous avez acheté un cours, vous y avez accès à vie. Vous pouvez le suivre à votre rythme, le revoir autant de fois que vous le souhaitez, et bénéficier des mises à jour futures gratuitement.
                    </div>
                </details>
                <details class="bg-white border rounded-lg group">
                    <summary class="px-4 py-4 cursor-pointer font-medium flex justify-between items-center">
                        Comment obtenir mon certificat ?
                        <svg class="w-5 h-5 text-gray-500 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <div class="px-4 pb-4 text-gray-600">
                        Une fois que vous avez terminé toutes les leçons d'un cours et réussi les quiz (si applicable), votre certificat est automatiquement généré. Vous pouvez le télécharger depuis la page du cours ou votre tableau de bord.
                    </div>
                </details>
                <details class="bg-white border rounded-lg group">
                    <summary class="px-4 py-4 cursor-pointer font-medium flex justify-between items-center">
                        Puis-je télécharger les vidéos des cours ?
                        <svg class="w-5 h-5 text-gray-500 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <div class="px-4 pb-4 text-gray-600">
                        Pour des raisons de droits d'auteur, les vidéos ne sont pas téléchargeables. Cependant, vous pouvez les visionner en streaming aussi souvent que vous le souhaitez. Certains instructeurs proposent des ressources téléchargeables (PDF, fichiers de projet, etc.).
                    </div>
                </details>
            </div>
        </div>

        <!-- Paiements et remboursements -->
        <div class="mb-12">
            <h2 class="text-xl font-semibold text-purple-600 mb-4">Paiements et remboursements</h2>
            <div class="space-y-3">
                <details class="bg-white border rounded-lg group">
                    <summary class="px-4 py-4 cursor-pointer font-medium flex justify-between items-center">
                        Quels modes de paiement acceptez-vous ?
                        <svg class="w-5 h-5 text-gray-500 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <div class="px-4 pb-4 text-gray-600">
                        Nous acceptons les paiements via PayPal, Orange Money et MTN Mobile Money. Cela vous permet de payer avec votre compte PayPal, directement par carte bancaire, ou via mobile money. Toutes les transactions sont sécurisées et chiffrées.
                    </div>
                </details>
                <details class="bg-white border rounded-lg group">
                    <summary class="px-4 py-4 cursor-pointer font-medium flex justify-between items-center">
                        Puis-je obtenir un remboursement ?
                        <svg class="w-5 h-5 text-gray-500 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <div class="px-4 pb-4 text-gray-600">
                        Oui, nous offrons une garantie de remboursement de 14 jours. Si vous n'êtes pas satisfait d'un cours et que vous n'avez pas consommé plus de 20% du contenu, vous pouvez demander un remboursement complet. Contactez notre support avec votre numéro de commande.
                    </div>
                </details>
                <details class="bg-white border rounded-lg group">
                    <summary class="px-4 py-4 cursor-pointer font-medium flex justify-between items-center">
                        Comment obtenir une facture ?
                        <svg class="w-5 h-5 text-gray-500 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <div class="px-4 pb-4 text-gray-600">
                        Toutes vos factures sont disponibles dans la section 'Mes paiements' de votre tableau de bord. Vous pouvez les télécharger en PDF à tout moment. Si vous avez besoin d'une facture avec des informations spécifiques (TVA, adresse entreprise), contactez notre support.
                    </div>
                </details>
            </div>
        </div>

        <!-- Pour les instructeurs -->
        <div class="mb-12">
            <h2 class="text-xl font-semibold text-purple-600 mb-4">Pour les instructeurs</h2>
            <div class="space-y-3">
                <details class="bg-white border rounded-lg group">
                    <summary class="px-4 py-4 cursor-pointer font-medium flex justify-between items-center">
                        Comment devenir instructeur ?
                        <svg class="w-5 h-5 text-gray-500 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <div class="px-4 pb-4 text-gray-600">
                        Pour devenir instructeur, créez un compte en sélectionnant 'Professeur' lors de l'inscription. Une fois votre compte créé, vous aurez accès aux outils de création de cours dans votre tableau de bord professeur.
                    </div>
                </details>
                <details class="bg-white border rounded-lg group">
                    <summary class="px-4 py-4 cursor-pointer font-medium flex justify-between items-center">
                        Quelle est la commission de la plateforme ?
                        <svg class="w-5 h-5 text-gray-500 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <div class="px-4 pb-4 text-gray-600">
                        Edusphere prélève une commission de 15% sur chaque vente. Vous conservez donc 85% des revenus générés par vos cours. Cette commission couvre l'hébergement, le support technique et la promotion de vos cours.
                    </div>
                </details>
                <details class="bg-white border rounded-lg group">
                    <summary class="px-4 py-4 cursor-pointer font-medium flex justify-between items-center">
                        Quand et comment suis-je payé ?
                        <svg class="w-5 h-5 text-gray-500 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <div class="px-4 pb-4 text-gray-600">
                        Les paiements sont effectués mensuellement via PayPal. Vous devez configurer votre adresse PayPal dans vos paramètres de profil. Le seuil minimum de retrait est de 50€. Vous pouvez suivre vos revenus dans la section 'Ventes' de votre tableau de bord.
                    </div>
                </details>
                <details class="bg-white border rounded-lg group">
                    <summary class="px-4 py-4 cursor-pointer font-medium flex justify-between items-center">
                        Puis-je fixer librement le prix de mes cours ?
                        <svg class="w-5 h-5 text-gray-500 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <div class="px-4 pb-4 text-gray-600">
                        Oui, vous êtes libre de définir le prix de vos cours. Nous recommandons de vous baser sur la durée du contenu, la valeur apportée et les prix pratiqués pour des cours similaires sur la plateforme.
                    </div>
                </details>
            </div>
        </div>

        <!-- CTA -->
        <div class="gradient-primary rounded-3xl p-8 text-center text-white">
            <svg class="w-12 h-12 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
            </svg>
            <h3 class="text-2xl font-bold mb-2">
                Vous avez d'autres questions ?
            </h3>
            <p class="text-purple-100 mb-6">
                Notre équipe de support est là pour vous aider. N'hésitez pas à nous contacter !
            </p>
            <a href="/help" class="inline-block bg-white text-purple-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                Contacter le support
            </a>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include VIEWS_PATH . '/layouts/main.php';
?>
