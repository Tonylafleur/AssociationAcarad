<?php
// Récupération des données du formulaire
$amount = isset($_POST['amount']) ? htmlspecialchars($_POST['amount']) : '50';
$plan = isset($_POST['plan']) ? htmlspecialchars($_POST['plan']) : 'custom';
$monthly = isset($_POST['monthly']) ? true : false;
$currency = isset($_POST['currency']) ? htmlspecialchars($_POST['currency']) : 'EUR';
$converted_amount = isset($_POST['converted_amount']) ? htmlspecialchars($_POST['converted_amount']) : $amount;

// Déterminer le type de don basé sur le montant
if ($plan === 'base') {
    $donation_type = "Soutien de base";
} elseif ($plan === 'regular') {
    $donation_type = "Soutien régulier";
} elseif ($plan === 'major') {
    $donation_type = "Soutien majeur";
} else {
    $donation_type = "Don personnalisé";
}

// Symboles de devises
$currency_symbols = [
    'EUR' => '€',
    'USD' => '$',
    'XOF' => 'FCFA',
    'RUB' => '₽'
];

$currency_symbol = $currency_symbols[$currency] ?? '€';
?>

<style>
    :root {
        --primary-blue: #4361ee;
        --secondary-blue: #3a56d4;
        --dark-blue: #2a48c4;
        --light-blue: #f0f4ff;
        --success-green: #28a745;
        --warning-orange: #fd7e14;
        --danger-red: #dc3545;
        --light-gray: #f8f9fa;
        --medium-gray: #e9ecef;
        --dark-gray: #6c757d;
        --text-dark: #212529;
        --border-radius: 12px;
        --box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        --transition: all 0.3s ease;
    }
    
    .payment-banner {
        background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
        color: white;
        padding: 2rem 0;
        margin-bottom: 2rem;
    }
    
    .security-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(255, 255, 255, 0.2);
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-weight: 500;
    }
    
    .donation-summary-section {
    border-bottom: 1px solid var(--medium-gray);
    }

    .donation-summary-card {
        background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
        color: white;
        padding: 1.25rem 1.5rem;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
    }

    .donation-summary-card h4 {
        color: white;
        font-weight: 600;
        font-size: 1.1rem;
        margin-bottom: 1rem;
    }

    .summary-item {
        padding: 0.4rem 0;
    }

    .summary-value {
        font-size: 0.95rem;
        font-weight: 600;
        margin-top: 0.25rem;
    }

    /* Responsive pour mobile */
    @media (max-width: 768px) {
        .donation-summary-card {
            padding: 1rem;
        }
        
        .donation-summary-card h4 {
            font-size: 1rem;
            margin-bottom: 0.75rem;
        }
        
        .summary-value {
            font-size: 0.9rem;
        }
        
        .summary-item {
            padding: 0.3rem 0;
        }
        
        .alert {
            padding: 0.5rem;
            font-size: 0.85rem;
        }
    }

    @media (max-width: 576px) {
        .donation-summary-card {
            padding: 0.75rem;
        }
        
        .row.g-2 {
            gap: 0.5rem;
        }
    }
    
    .donation-summary-card {
        background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
        color: white;
        padding: 2rem;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
    }
    
    .donation-summary-card h3 {
        color: white;
        font-weight: 600;
    }
    
    .summary-item {
        padding: 0.75rem 0;
    }
    
    .summary-value {
        font-size: 1.2rem;
        font-weight: 600;
        margin-top: 0.5rem;
    }
    
    .payment-card, .summary-card {
        border: none;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        overflow: hidden;
        transition: var(--transition);
        background: white;
    }
    
    .payment-card:hover, .summary-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
    }
    
    .payment-card-header, .summary-card-header {
        padding: 1.5rem;
        color: white;
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .card-header-blue {
        background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
    }
    
    .card-header-purple {
        background: linear-gradient(135deg, #764ba2, var(--primary-blue));
    }
    
    .header-icon {
        font-size: 1.5rem;
    }
    
    .payment-card-body, .summary-card-body {
        padding: 2rem;
    }
    
    .payment-section-label {
        font-weight: 600;
        margin-bottom: 1rem;
        display: block;
        color: var(--text-dark);
        font-size: 1.1rem;
    }
    
    .payment-options {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
    }
    
    .payment-option {
        flex: 1;
        border: 2px solid var(--medium-gray);
        border-radius: 10px;
        padding: 1rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        cursor: pointer;
        transition: var(--transition);
        background: white;
    }
    
    .payment-option:hover {
        border-color: var(--primary-blue);
        background-color: var(--light-blue);
    }
    
    .payment-option.active {
        border-color: var(--primary-blue);
        background-color: var(--light-blue);
        position: relative;
    }
    
    .payment-option.active::after {
        content: '';
        position: absolute;
        top: -2px;
        right: -2px;
        width: 20px;
        height: 20px;
        background: var(--primary-blue);
        border-bottom-left-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .payment-option.active::before {
        content: '✓';
        position: absolute;
        top: -2px;
        right: -2px;
        color: white;
        z-index: 1;
        font-size: 12px;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .payment-option-icon {
        font-size: 1.5rem;
        color: var(--dark-gray);
    }
    
    .payment-option.active .payment-option-icon {
        color: var(--primary-blue);
    }
    
    .payment-option span {
        font-weight: 500;
    }
    
    .payment-form-active {
        display: block;
    }
    
    .payment-form-hidden {
        display: none;
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: var(--text-dark);
    }
    
    .form-control {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid var(--medium-gray);
        border-radius: 8px;
        font-size: 1rem;
        transition: var(--transition);
        background-color: white;
    }
    
    .form-control:focus {
        border-color: var(--primary-blue);
        box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
        outline: none;
    }
    
    .input-with-icon {
        position: relative;
    }
    
    .input-with-icon i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--dark-gray);
    }
    
    .input-with-icon input {
        padding-left: 3rem;
    }
    
    .input-with-icon.right-icon i {
        left: auto;
        right: 1rem;
    }
    
    .input-with-icon.right-icon input {
        padding-left: 1rem;
        padding-right: 3rem;
    }
    
    .form-save {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 2rem;
    }
    
    .form-save input[type="checkbox"] {
        width: 18px;
        height: 18px;
    }
    
    .payment-submit-btn {
        width: 100%;
        padding: 1rem 2rem;
        background: linear-gradient(135deg, var(--success-green), #20c997);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 1.1rem;
        font-weight: 600;
        transition: var(--transition);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }
    
    .payment-submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
    }
    
    .paypal-btn {
        background: linear-gradient(135deg, #0070ba, #1546a0) !important;
    }
    
    .paypal-btn:hover {
        box-shadow: 0 5px 15px rgba(0, 112, 186, 0.3) !important;
    }
    
    .payment-alert {
        background-color: var(--light-blue);
        border-left: 4px solid var(--primary-blue);
        padding: 1rem;
        margin-bottom: 1.5rem;
        border-radius: 4px;
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
    }
    
    .payment-alert i {
        color: var(--primary-blue);
        font-size: 1.2rem;
    }
    
    .payment-alert p {
        margin: 0;
    }
    
    .donation-amount {
        font-size: 2.5rem;
        font-weight: 700;
        text-align: center;
        color: var(--primary-blue);
        margin-bottom: 0.5rem;
    }
    
    .donation-type {
        text-align: center;
        margin-bottom: 2rem;
    }
    
    .donation-type span {
        display: block;
        font-weight: 600;
        font-size: 1.2rem;
    }
    
    .donation-type small {
        color: var(--dark-gray);
    }
    
    .summary-details {
        margin-bottom: 2rem;
    }
    
    .summary-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem 0;
        border-bottom: 1px solid var(--light-gray);
    }
    
    .summary-divider {
        border-top: 2px solid var(--medium-gray);
        margin: 1rem 0;
    }
    
    .summary-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--primary-blue);
    }
    
    .donation-impact {
        margin-bottom: 1.5rem;
    }
    
    .donation-impact h5 {
        margin-bottom: 1rem;
        color: var(--text-dark);
    }
    
    .impact-list {
        list-style: none;
        padding: 0;
    }
    
    .impact-list li {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 0.5rem 0;
    }
    
    .impact-list i {
        color: var(--primary-blue);
        width: 20px;
    }
    
    .exchange-info .alert {
        margin-bottom: 0;
        padding: 0.75rem;
        border-radius: 8px;
    }
    
    @media (max-width: 768px) {
        .payment-options {
            flex-direction: column;
        }
        
        .payment-card-body, .summary-card-body {
            padding: 1.5rem;
        }
        
        .donation-summary-card {
            padding: 1.5rem;
        }
        
        .security-badge {
            margin-top: 1rem;
            justify-content: center;
            width: 100%;
        }
    }
    
    .loading-spinner {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 3px solid rgba(255,255,255,.3);
        border-radius: 50%;
        border-top-color: #fff;
        animation: spin 1s ease-in-out infinite;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    
    .form-control.valid {
        border-color: var(--success-green);
    }
    
    .form-control.invalid {
        border-color: var(--danger-red);
    }
    
    .validation-message {
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }
    
    .validation-message.valid {
        color: var(--success-green);
    }
    
    .validation-message.invalid {
        color: var(--danger-red);
    }
</style>

<!-- Bannière de la page de paiement -->
<section class="payment-banner">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1><i class="fas fa-lock me-2"></i>Paiement sécurisé</h1>
                <p class="mb-0">Finalisez votre don en toute sécurité pour soutenir la culture africaine</p>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="security-badge">
                    <i class="fas fa-shield-alt"></i>
                    <span>Paiement 100% sécurisé</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Récapitulatif du don - Version ultra compacte -->
<section class="donation-summary-section py-2 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="donation-summary-card">
                    <div class="row align-items-center g-3">
                        <div class="col-md-3">
                            <div class="d-flex align-items-center justify-content-center">
                                <i class="fas fa-receipt me-2 opacity-80"></i>
                                <span class="fw-semibold">Récapitulatif</span>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="text-center">
                                <small class="text-light opacity-80 d-block">Montant</small>
                                <span class="fw-bold"><?php echo $amount; ?> €</span>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="text-center">
                                <small class="text-light opacity-80 d-block">Devise</small>
                                <span class="fw-bold"><?php echo $currency; ?></span>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="text-center">
                                <small class="text-light opacity-80 d-block">À payer</small>
                                <span class="fw-bold text-dark bg-warning rounded px-2 py-1 border border-warning">
                                    <?php echo number_format($converted_amount, 2) . ' ' . $currency_symbol; ?>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <small class="text-light opacity-80 d-block">Type</small>
                                <span class="fw-bold"><?php echo $donation_type; ?></span>
                                <?php if ($monthly): ?>
                                <small class="text-warning d-block mt-1">
                                    <i class="fas fa-sync-alt me-1"></i>Mensuel
                                </small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Content -->
<section class="payment-main compact-layout">
    <div class="container">
        <div class="row">
            <div class="col-lg-7 mb-4">
                <div class="payment-card">
                    <div class="payment-card-header card-header-blue">
                        <div class="header-icon">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <h3>Informations de paiement</h3>
                    </div>
                    <div class="payment-card-body">
                        
                        <!-- Payment Methods -->
                        <div class="payment-methods">
                            <label class="payment-section-label">Méthode de paiement</label>
                            <div class="payment-options">
                                <div class="payment-option active" data-method="card">
                                    <div class="payment-option-icon">
                                        <i class="fas fa-credit-card"></i>
                                    </div>
                                    <span>Carte bancaire</span>
                                </div>
                                <div class="payment-option" data-method="paypal">
                                    <div class="payment-option-icon">
                                        <i class="fab fa-paypal"></i>
                                    </div>
                                    <span>PayPal</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Card Payment Form (shown by default) -->
                        <div id="cardPaymentForm" class="payment-form-active">
                            <form id="paymentForm" action="/pages/confirmation.php" method="POST">
                                <input type="hidden" name="amount" value="<?php echo $amount; ?>">
                                <input type="hidden" name="plan" value="<?php echo $plan; ?>">
                                <input type="hidden" name="monthly" value="<?php echo $monthly ? '1' : '0'; ?>">
                                <input type="hidden" name="currency" value="<?php echo $currency; ?>">
                                <input type="hidden" name="converted_amount" value="<?php echo $converted_amount; ?>">
                                
                                <div class="payment-section">
                                    <label class="payment-section-label">Informations de carte</label>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="cardNumber">Numéro de carte</label>
                                                <div class="input-with-icon">
                                                    <i class="fas fa-credit-card"></i>
                                                    <input type="text" id="cardNumber" class="form-control" placeholder="1234 5678 9012 3456" required>
                                                </div>
                                                <div class="validation-message" id="cardNumberValidation"></div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="cardName">Titulaire de la carte</label>
                                                <input type="text" id="cardName" class="form-control" placeholder="Teferet Tchoffa" required>
                                                <div class="validation-message" id="cardNameValidation"></div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="expiryDate">Expiration</label>
                                                <input type="text" id="expiryDate" class="form-control" placeholder="MM/AA" required>
                                                <div class="validation-message" id="expiryDateValidation"></div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="cvv">CVV</label>
                                                <div class="input-with-icon right-icon">
                                                    <input type="text" id="cvv" class="form-control" placeholder="123" required>
                                                    <i class="fas fa-question-circle" data-bs-toggle="tooltip" title="Les 3 chiffres au dos de votre carte"></i>
                                                </div>
                                                <div class="validation-message" id="cvvValidation"></div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="zipCode">Code postal</label>
                                                <input type="text" id="zipCode" class="form-control" placeholder="75001" required>
                                                <div class="validation-message" id="zipCodeValidation"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-save">
                                    <input type="checkbox" id="saveCard" checked>
                                    <label for="saveCard">Enregistrer ma carte pour des dons futurs</label>
                                </div>
                                
                                <button type="submit" class="payment-submit-btn" id="submitButton">
                                    <i class="fas fa-lock"></i>
                                    Payer <?php echo $converted_amount . ' ' . $currency_symbol; ?>
                                    <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </form>
                        </div>
                        
                        <!-- PayPal Payment Form (hidden by default) -->
                        <div id="paypalPaymentForm" class="payment-form-hidden">
                            <div class="payment-alert">
                                <i class="fas fa-info-circle"></i>
                                <p>Vous serez redirigé vers PayPal pour finaliser votre paiement.</p>
                            </div>
                            <form id="paypalForm" action="https://www.paypal.com/cgi-bin/webscr" method="post" target="_top">
                                <input type="hidden" name="cmd" value="_donations">
                                <input type="hidden" name="business" value="votre-email-paypal@acarad.org">
                                <input type="hidden" name="item_name" value="Don ACARAD - <?php echo $donation_type; ?>">
                                <input type="hidden" name="amount" value="<?php echo $amount; ?>">
                                <input type="hidden" name="currency_code" value="<?php echo $currency; ?>">
                                <input type="hidden" name="no_note" value="1">
                                <input type="hidden" name="lc" value="FR">
                                <input type="hidden" name="bn" value="PP-DonationsBF:btn_donateCC_LG.gif:NonHostedGuest">
                                <input type="hidden" name="return" value="https://votre-site.com/pages/confirmation-paypal.php">
                                <input type="hidden" name="cancel_return" value="https://votre-site.com/pages/paiement-annule.php">
                                <button type="submit" class="payment-submit-btn paypal-btn">
                                    <i class="fab fa-paypal"></i>
                                    Payer <?php echo $converted_amount . ' ' . $currency_symbol; ?> avec PayPal
                                    <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-5">
                <div class="summary-card">
                    <div class="summary-card-header card-header-purple">
                        <div class="header-icon">
                            <i class="fas fa-receipt"></i>
                        </div>
                        <h3>Détails de la transaction</h3>
                    </div>
                    <div class="summary-card-body">
                        <div class="donation-visual">
                            <div class="donation-amount">
                                <?php echo $converted_amount . ' ' . $currency_symbol; ?>
                            </div>
                            <div class="donation-type">
                                <span><?php echo $donation_type; ?></span>
                                <small><?php echo $monthly ? 'Don mensuel' : 'Don ponctuel'; ?></small>
                            </div>
                        </div>
                        
                        <div class="summary-details">
                            <div class="summary-item">
                                <span>Type de don</span>
                                <strong><?php echo $donation_type; ?></strong>
                            </div>
                            <div class="summary-item">
                                <span>Montant original</span>
                                <strong><?php echo $amount; ?> €</strong>
                            </div>
                            <div class="summary-item">
                                <span>Devise</span>
                                <strong><?php echo $currency . ' (' . $currency_symbol . ')'; ?></strong>
                            </div>
                            <div class="summary-item">
                                <span>Fréquence</span>
                                <strong><?php echo $monthly ? 'Mensuel' : 'Ponctuel'; ?></strong>
                            </div>
                            <div class="summary-item">
                                <span>Frais de conversion</span>
                                <strong class="text-success">0<?php echo $currency_symbol; ?></strong>
                            </div>
                            <div class="summary-divider"></div>
                            <div class="summary-total">
                                <span>Total à payer</span>
                                <strong><?php echo $converted_amount . ' ' . $currency_symbol; ?></strong>
                            </div>
                        </div>
                        
                        <div class="donation-impact">
                            <h5>Votre don va permettre:</h5>
                            <ul class="impact-list">
                                <li>
                                    <i class="fas fa-paint-brush"></i>
                                    <span>Soutenir un artiste talentueux</span>
                                </li>
                                <li>
                                    <i class="fas fa-hands-helping"></i>
                                    <span>Préserver le patrimoine culturel</span>
                                </li>
                                <li>
                                    <i class="fas fa-graduation-cap"></i>
                                    <span>Éduquer les jeunes générations</span>
                                </li>
                            </ul>
                        </div>

                        <!-- Information sur les taux de change -->
                        <div class="exchange-info mt-4">
                            <div class="alert alert-warning">
                                <i class="fas fa-info-circle me-2"></i>
                                <small>
                                    <strong>Information:</strong> Le montant final peut varier légèrement selon le taux de change appliqué par votre banque ou PayPal au moment du prélèvement.
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Sélection de la méthode de paiement
    document.querySelectorAll('.payment-option').forEach(option => {
        option.addEventListener('click', function() {
            const method = this.getAttribute('data-method');
            
            // Désactiver toutes les options
            document.querySelectorAll('.payment-option').forEach(opt => {
                opt.classList.remove('active');
            });
            
            // Activer l'option cliquée
            this.classList.add('active');
            
            // Afficher le formulaire correspondant
            if (method === 'card') {
                document.getElementById('cardPaymentForm').classList.remove('payment-form-hidden');
                document.getElementById('cardPaymentForm').classList.add('payment-form-active');
                document.getElementById('paypalPaymentForm').classList.remove('payment-form-active');
                document.getElementById('paypalPaymentForm').classList.add('payment-form-hidden');
            } else {
                document.getElementById('cardPaymentForm').classList.remove('payment-form-active');
                document.getElementById('cardPaymentForm').classList.add('payment-form-hidden');
                document.getElementById('paypalPaymentForm').classList.remove('payment-form-hidden');
                document.getElementById('paypalPaymentForm').classList.add('payment-form-active');
            }
        });
    });
    
    // Validation du formulaire de carte
    document.getElementById('paymentForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validation des champs
        if (!validateForm()) {
            return;
        }
        
        // Simulation de traitement de paiement
        const submitBtn = document.getElementById('submitButton');
        const originalText = submitBtn.innerHTML;
        
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="loading-spinner"></span> Traitement en cours...';
        
        setTimeout(function() {
            window.location.href = '/pages/confirmation.php';
        }, 2000);
    });
    
    // Fonction de validation du formulaire
    function validateForm() {
        let isValid = true;
        
        // Validation du numéro de carte
        const cardNumber = document.getElementById('cardNumber').value.replace(/\s/g, '');
        const cardNumberValidation = document.getElementById('cardNumberValidation');
        
        if (cardNumber.length !== 16 || !/^\d+$/.test(cardNumber)) {
            document.getElementById('cardNumber').classList.add('invalid');
            document.getElementById('cardNumber').classList.remove('valid');
            cardNumberValidation.textContent = 'Le numéro de carte doit contenir 16 chiffres';
            cardNumberValidation.className = 'validation-message invalid';
            isValid = false;
        } else {
            document.getElementById('cardNumber').classList.add('valid');
            document.getElementById('cardNumber').classList.remove('invalid');
            cardNumberValidation.textContent = 'Numéro de carte valide';
            cardNumberValidation.className = 'validation-message valid';
        }
        
        // Validation du nom du titulaire
        const cardName = document.getElementById('cardName').value;
        const cardNameValidation = document.getElementById('cardNameValidation');
        
        if (cardName.trim().length < 3) {
            document.getElementById('cardName').classList.add('invalid');
            document.getElementById('cardName').classList.remove('valid');
            cardNameValidation.textContent = 'Veuillez saisir le nom du titulaire';
            cardNameValidation.className = 'validation-message invalid';
            isValid = false;
        } else {
            document.getElementById('cardName').classList.add('valid');
            document.getElementById('cardName').classList.remove('invalid');
            cardNameValidation.textContent = 'Nom valide';
            cardNameValidation.className = 'validation-message valid';
        }
        
        // Validation de la date d'expiration
        const expiryDate = document.getElementById('expiryDate').value;
        const expiryDateValidation = document.getElementById('expiryDateValidation');
        const expiryRegex = /^(0[1-9]|1[0-2])\/([0-9]{2})$/;
        
        if (!expiryRegex.test(expiryDate)) {
            document.getElementById('expiryDate').classList.add('invalid');
            document.getElementById('expiryDate').classList.remove('valid');
            expiryDateValidation.textContent = 'Format invalide (MM/AA requis)';
            expiryDateValidation.className = 'validation-message invalid';
            isValid = false;
        } else {
            document.getElementById('expiryDate').classList.add('valid');
            document.getElementById('expiryDate').classList.remove('invalid');
            expiryDateValidation.textContent = 'Date valide';
            expiryDateValidation.className = 'validation-message valid';
        }
        
        // Validation du CVV
        const cvv = document.getElementById('cvv').value;
        const cvvValidation = document.getElementById('cvvValidation');
        
        if (cvv.length < 3 || !/^\d+$/.test(cvv)) {
            document.getElementById('cvv').classList.add('invalid');
            document.getElementById('cvv').classList.remove('valid');
            cvvValidation.textContent = 'Le CVV doit contenir 3 chiffres';
            cvvValidation.className = 'validation-message invalid';
            isValid = false;
        } else {
            document.getElementById('cvv').classList.add('valid');
            document.getElementById('cvv').classList.remove('invalid');
            cvvValidation.textContent = 'CVV valide';
            cvvValidation.className = 'validation-message valid';
        }
        
        // Validation du code postal
        const zipCode = document.getElementById('zipCode').value;
        const zipCodeValidation = document.getElementById('zipCodeValidation');
        
        if (zipCode.length < 4 || !/^\d+$/.test(zipCode)) {
            document.getElementById('zipCode').classList.add('invalid');
            document.getElementById('zipCode').classList.remove('valid');
            zipCodeValidation.textContent = 'Code postal invalide';
            zipCodeValidation.className = 'validation-message invalid';
            isValid = false;
        } else {
            document.getElementById('zipCode').classList.add('valid');
            document.getElementById('zipCode').classList.remove('invalid');
            zipCodeValidation.textContent = 'Code postal valide';
            zipCodeValidation.className = 'validation-message valid';
        }
        
        return isValid;
    }
    
    // Formatage du numéro de carte
    document.getElementById('cardNumber').addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length > 16) value = value.slice(0, 16);
        
        // Ajouter un espace tous les 4 caractères
        value = value.replace(/(\d{4})/g, '$1 ').trim();
        e.target.value = value;
    });
    
    // Formatage de la date d'expiration
    document.getElementById('expiryDate').addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length > 4) value = value.slice(0, 4);
        
        if (value.length > 2) {
            value = value.slice(0, 2) + '/' + value.slice(2);
        }
        e.target.value = value;
    });
    
    // Initialisation des tooltips Bootstrap
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
</script>