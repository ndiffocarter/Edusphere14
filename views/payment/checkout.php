<?php 
$title = 'Paiement - ' . htmlspecialchars($course['title']); 
ob_start(); 
?>

<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-3xl mx-auto px-4">
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <!-- En-tête -->
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-8 py-6 text-white">
                <h1 class="text-2xl font-bold">Finaliser votre achat</h1>
                <p class="text-blue-100 mt-1">Paiement sécurisé</p>
            </div>

            <div class="p-8">
                <!-- Récapitulatif du cours -->
                <div class="flex items-start space-x-4 pb-6 border-b">
                    <img src="<?= asset($course['thumbnail_url'] ?? '/assets/images/course-placeholder.jpg') ?>" 
                         alt="<?= htmlspecialchars($course['title']) ?>"
                         class="w-24 h-16 object-cover rounded-lg">
                    <div class="flex-1">
                        <h2 class="font-semibold text-lg"><?= htmlspecialchars($course['title']) ?></h2>
                        <p class="text-gray-600 text-sm"><?= htmlspecialchars($course['professor_name'] ?? 'Professeur') ?></p>
                    </div>
                    <div class="text-right">
                        <p class="text-2xl font-bold text-blue-600"><?= format_price($course['price']) ?></p>
                    </div>
                </div>

                <!-- Méthodes de paiement -->
                <form id="payment-form" action="/api/payment/initiate" method="POST" class="mt-8">
                    <?= csrf_field() ?>
                    <input type="hidden" name="course_id" value="<?= $course['id'] ?>">

                    <h3 class="font-semibold text-lg mb-4">Choisissez votre méthode de paiement</h3>

                    <div class="space-y-3">
                        <!-- Stripe (Carte bancaire) -->
                        <label class="payment-method-card block cursor-pointer">
                            <input type="radio" name="payment_method" value="stripe" checked class="hidden peer payment-method-radio">
                            <div class="payment-option flex items-center p-4 border-2 border-blue-500 bg-blue-50 rounded-xl transition-all hover:border-gray-300">
                                <div class="flex items-center space-x-2">
                                    <svg class="w-8 h-8 text-blue-600" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M20,8H4V6H20M20,18H4V12H20M20,4H4C2.89,4 2,4.89 2,6V18A2,2 0 0,0 4,20H20A2,2 0 0,0 22,18V6C22,4.89 21.1,4 20,4Z" />
                                    </svg>
                                    <span class="font-bold text-lg" style="color: #635BFF;">Stripe</span>
                                </div>
                                <span class="ml-4 font-medium">Carte bancaire</span>
                                <span class="ml-auto text-sm text-gray-500">Visa, Mastercard, Amex</span>
                            </div>
                        </label>

                        <!-- Orange Money -->
                        <label class="payment-method-card block cursor-pointer">
                            <input type="radio" name="payment_method" value="orange_money" class="hidden peer payment-method-radio">
                            <div class="payment-option flex items-center p-4 border-2 border-gray-200 bg-white rounded-xl transition-all hover:border-gray-300">
                                <div class="w-12 h-8 bg-orange-500 rounded flex items-center justify-center">
                                    <span class="text-white font-bold text-xs">OM</span>
                                </div>
                                <span class="ml-4 font-medium">Orange Money</span>
                                <span class="ml-auto text-sm text-gray-500">Paiement mobile</span>
                            </div>
                        </label>

                        <!-- MTN MoMo -->
                        <label class="payment-method-card block cursor-pointer">
                            <input type="radio" name="payment_method" value="mtn_momo" class="hidden peer payment-method-radio">
                            <div class="payment-option flex items-center p-4 border-2 border-gray-200 bg-white rounded-xl transition-all hover:border-gray-300">
                                <div class="w-12 h-8 bg-yellow-400 rounded flex items-center justify-center">
                                    <span class="text-black font-bold text-xs">MTN</span>
                                </div>
                                <span class="ml-4 font-medium">MTN Mobile Money</span>
                                <span class="ml-auto text-sm text-gray-500">Paiement mobile</span>
                            </div>
                        </label>
                    </div>

                    <!-- Champ téléphone (pour Mobile Money) -->
                    <div id="phone-field" class="mt-6 hidden">
                        <label for="phone_number" class="block text-sm font-medium text-gray-700 mb-2">
                            Numéro de téléphone Mobile Money
                        </label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">+237</span>
                            <input type="tel" 
                                   name="phone_number" 
                                   id="phone_number"
                                   placeholder="6XXXXXXXX"
                                   class="w-full pl-16 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <p class="text-sm text-gray-500 mt-2">
                            Vous recevrez une notification sur votre téléphone pour confirmer le paiement.
                        </p>
                    </div>

                    <!-- Bouton de paiement -->
                    <button type="submit" 
                            id="pay-button"
                            class="w-full mt-8 bg-gradient-to-r from-blue-600 to-purple-600 text-white py-4 rounded-xl font-semibold text-lg hover:from-blue-700 hover:to-purple-700 transition-all flex items-center justify-center space-x-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <span>Payer <?= format_price($course['price']) ?></span>
                    </button>
                </form>

                <!-- Sécurité -->
                <div class="mt-6 flex items-center justify-center text-sm text-gray-500">
                    <svg class="w-5 h-5 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    Paiement 100% sécurisé • Cryptage SSL
                </div>

                <!-- Logos des cartes acceptées -->
               <!-- <div class="mt-4 flex items-center justify-center space-x-4 opacity-60">
                    <span class="text-2xl">💳</span>
                    <span class="text-xs text-gray-500">VISA • MASTERCARD • AMEX</span>
                </div>-->
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('payment-form');
    const phoneField = document.getElementById('phone-field');
    const payButton = document.getElementById('pay-button');
    const paymentMethods = document.querySelectorAll('.payment-method-radio');

    // Fonction pour mettre à jour la sélection visuelle
    function updatePaymentMethodSelection() {
        paymentMethods.forEach(method => {
            const optionDiv = method.closest('.payment-method-card')?.querySelector('.payment-option');
            if (optionDiv) {
                if (method.checked) {
                    // Réinitialiser toutes les classes
                    optionDiv.classList.remove('border-gray-200', 'bg-white', 'border-blue-500', 'bg-blue-50', 'border-orange-500', 'bg-orange-50', 'border-yellow-500', 'bg-yellow-50');
                    
                    // Appliquer les bonnes classes selon le type
                    if (method.value === 'stripe') {
                        optionDiv.classList.add('border-blue-500', 'bg-blue-50');
                    } else if (method.value === 'orange_money') {
                        optionDiv.classList.add('border-orange-500', 'bg-orange-50');
                    } else if (method.value === 'mtn_momo') {
                        optionDiv.classList.add('border-yellow-500', 'bg-yellow-50');
                    }
                } else {
                    // Pour les non-sélectionnés
                    optionDiv.classList.remove('border-blue-500', 'bg-blue-50', 'border-orange-500', 'bg-orange-50', 'border-yellow-500', 'bg-yellow-50');
                    optionDiv.classList.add('border-gray-200', 'bg-white');
                }
            }
        });
    }

    // Afficher/masquer le champ téléphone et mettre à jour la sélection
    paymentMethods.forEach(method => {
        method.addEventListener('change', function() {
            // Mettre à jour la sélection visuelle
            updatePaymentMethodSelection();
            
            // Gérer le champ téléphone
            if (this.value === 'orange_money' || this.value === 'mtn_momo') {
                phoneField.classList.remove('hidden');
                document.getElementById('phone_number').required = true;
            } else {
                phoneField.classList.add('hidden');
                document.getElementById('phone_number').required = false;
            }
        });
    });

    // Labels clickables
    document.querySelectorAll('.payment-method-card').forEach(label => {
        label.addEventListener('click', function(e) {
            // Si on clique sur le label mais pas sur l'input
            if (e.target.tagName !== 'INPUT') {
                const radio = this.querySelector('input[type="radio"]');
                if (radio) {
                    radio.checked = true;
                    radio.dispatchEvent(new Event('change'));
                }
            }
        });
    });

    // Initialiser l'état au chargement
    updatePaymentMethodSelection();

    // Soumettre le formulaire
    form.addEventListener('submit', async function(e) {
        e.preventDefault();

        const originalButtonContent = payButton.innerHTML;
        payButton.disabled = true;
        payButton.innerHTML = '<svg class="animate-spin h-5 w-5 mr-2 inline" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Traitement...';

        try {
            const formData = new FormData(form);
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                if (data.redirect_url) {
                    window.location.href = data.redirect_url;
                } else if (data.payment_method === 'mtn_momo') {
                    // Pour MTN, afficher un modal de confirmation
                    showMtnConfirmation(data);
                }
            } else {
                alert(data.error || 'Une erreur est survenue lors du paiement');
                payButton.disabled = false;
                payButton.innerHTML = originalButtonContent;
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Une erreur est survenue. Veuillez réessayer.');
            payButton.disabled = false;
            payButton.innerHTML = originalButtonContent;
        }
    });
});

function showMtnConfirmation(data) {
    const modal = document.createElement('div');
    modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
    modal.innerHTML = `
        <div class="bg-white rounded-2xl p-8 max-w-md mx-4 text-center">
            <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold mb-2">Confirmez sur votre téléphone</h3>
            <p class="text-gray-600 mb-6">${data.message}</p>
            <button onclick="checkPaymentStatus('${data.check_status_url}')" 
                    class="w-full bg-yellow-400 text-black py-3 rounded-xl font-semibold hover:bg-yellow-500 transition-all">
                J'ai confirmé le paiement
            </button>
            <button onclick="this.closest('.fixed').remove()" 
                    class="w-full mt-3 text-gray-500 hover:text-gray-700">
                Annuler
            </button>
        </div>
    `;
    document.body.appendChild(modal);
}

async function checkPaymentStatus(url) {
    try {
        const response = await fetch(url);
        const data = await response.json();
        
        if (data.status === 'completed') {
            window.location.href = '/payment/success';
        } else if (data.status === 'failed') {
            alert('Le paiement a échoué. Veuillez réessayer.');
            window.location.reload();
        } else {
            alert('Paiement en cours de traitement. Veuillez patienter...');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Erreur lors de la vérification du statut');
    }
}
</script>

<?php $content = ob_get_clean(); ?>
<?php include VIEWS_PATH . '/layouts/main.php'; ?>