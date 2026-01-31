<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --gold: #D4AF37;
    --gold-dark: #B8860B;
    --gold-light: #F0E68C;
    --gold-gradient: linear-gradient(135deg, #D4AF37 0%, #B8860B 100%);
    --black: #000000;
    --dark: #1A1A1A;
    --gray-dark: #333333;
    --gray: #666666;
    --gray-light: #999999;
    --gray-lighter: #CCCCCC;
    --white: #FFFFFF;
    --off-white: #F8F8F8;
    --border: #E5E5E5;
    --shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    --shadow-lg: 0 8px 24px rgba(0, 0, 0, 0.15);
    --success: #10B981;
}

* {
    font-family: 'Inter', sans-serif;
}


/* Hero Section - Charte Or, Noir, Blanc */
.dons-hero-section {
    background: var(--black);
    color: var(--white);
    padding: 100px 0;
    position: relative;
    overflow: hidden;
}

.dons-hero-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: 
        radial-gradient(circle at 20% 80%, rgba(212, 175, 55, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(212, 175, 55, 0.05) 0%, transparent 50%);
}

.dons-hero-section .container {
    position: relative;
    z-index: 2;
}

.display-4 {
    font-weight: 700;
    margin-bottom: 1.5rem;
    color: var(--white);
}

.lead {
    font-size: 1.25rem;
    font-weight: 400;
    opacity: 0.9;
    color: var(--gray-lighter);
}

.dons-btn-primary {
    background: var(--gold-gradient);
    color: var(--black);
    border: none;
    padding: 15px 40px;
    font-weight: 600;
    border-radius: 8px;
    transition: all 0.3s ease;
    box-shadow: var(--shadow);
    text-decoration: none;
    display: inline-block;
}

.dons-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
    color: var(--black);
    background: var(--gold-light);
}

/* Impact Section */
.dons-impact-section {
    background: var(--off-white);
    padding: 80px 0;
}

.dons-impact-card {
    background: var(--white);
    border-radius: 12px;
    padding: 2.5rem;
    text-align: center;
    height: 100%;
    transition: all 0.3s ease;
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
    position: relative;
    overflow: hidden;
}

.dons-impact-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: var(--gold-gradient);
}

.dons-impact-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
    border-color: var(--gold);
}

.dons-card-icon {
    width: 80px;
    height: 80px;
    background: var(--gold-gradient);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    color: var(--black);
    font-size: 2rem;
}

.dons-impact-card h4 {
    color: var(--dark);
    font-weight: 600;
    margin-bottom: 1rem;
}

.dons-impact-card p {
    color: var(--gray);
    line-height: 1.6;
    margin-bottom: 1.5rem;
}

.dons-btn-secondary {
    background: transparent;
    border: 2px solid var(--gold);
    color: var(--gold-dark);
    padding: 10px 25px;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
}

.dons-btn-secondary:hover {
    background: var(--gold);
    color: var(--black);
    transform: translateY(-1px);
}

/* Currency Section */
.dons-currency-section {
    background: var(--white);
    border-bottom: 1px solid var(--border);
}

.dons-currency-selector {
    padding: 2rem 0;
}

.dons-currency-selector h4 {
    color: var(--dark);
    font-weight: 600;
    margin-bottom: 1.5rem;
}

.btn-group {
    gap: 0.5rem;
    flex-wrap: wrap;
    justify-content: center;
}

.btn-outline-primary {
    border: 2px solid var(--gold);
    color: var(--gold-dark);
    background: transparent;
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-check:checked + .btn-outline-primary {
    background: var(--gold-gradient);
    border-color: var(--gold);
    color: var(--black);
    transform: scale(1.05);
}

.btn-outline-primary:hover {
    background: var(--gold-light);
    border-color: var(--gold-light);
    color: var(--black);
    transform: translateY(-1px);
}

/* Donation Options */
.dons-donation-section {
    padding: 80px 0;
    background: var(--off-white);
}

.dons-donation-option {
    background: var(--white);
    border-radius: 12px;
    padding: 2.5rem;
    text-align: center;
    height: 100%;
    transition: all 0.3s ease;
    border: 2px solid var(--border);
    position: relative;
    box-shadow: var(--shadow);
}

.dons-donation-option:hover {
    transform: translateY(-5px);
    border-color: var(--gold);
    box-shadow: var(--shadow-lg);
}

.dons-popular {
    border-color: var(--gold);
    transform: scale(1.05);
    z-index: 2;
}

.dons-popular:hover {
    transform: scale(1.05) translateY(-5px);
}

.dons-popular-badge {
    position: absolute;
    top: -12px;
    left: 50%;
    transform: translateX(-50%);
    background: var(--gold-gradient);
    color: var(--black);
    padding: 8px 20px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    box-shadow: var(--shadow);
}

.dons-option-header {
    margin-bottom: 1.5rem;
}

.dons-option-header i {
    font-size: 3rem;
    background: var(--gold-gradient);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 1rem;
    display: block;
}

.dons-option-header h4 {
    color: var(--dark);
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.dons-amount {
    font-size: 2.2rem;
    font-weight: 700;
    color: var(--gold-dark);
    margin: 1.5rem 0;
    line-height: 1;
}

.dons-amount.currency-xof {
    font-size: 1.8rem;
}

.dons-description {
    color: var(--gray);
    font-size: 1.1rem;
    margin-bottom: 2rem;
    line-height: 1.5;
}

.dons-benefits {
    list-style: none;
    padding: 0;
    margin: 2rem 0;
    text-align: left;
}

.dons-benefits li {
    padding: 0.5rem 0;
    color: var(--dark);
    display: flex;
    align-items: center;
}

.dons-benefits i {
    color: var(--success);
    margin-right: 0.75rem;
    font-size: 1.1rem;
}

.dons-payment-form {
    margin-top: 2rem;
}

.dons-payment-form button {
    background: var(--gold-gradient);
    color: var(--black);
    border: none;
    padding: 15px 30px;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
    width: 100%;
    box-shadow: var(--shadow);
}

.dons-payment-form button:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
    background: var(--gold-light);
}

/* Custom Amount Section */
.dons-custom-amount {
    background: var(--white);
    border-radius: 12px;
    padding: 3rem;
    box-shadow: var(--shadow);
    border: 1px solid var(--border);
}

.dons-custom-amount h3 {
    color: var(--dark);
    font-weight: 600;
    margin-bottom: 2rem;
}

/* Style amélioré pour le champ de saisie avec incrémenteurs */
.amount-input-container {
    position: relative;
    margin-bottom: 1.5rem;
}

.amount-input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.form-control-lg {
    padding: 15px 60px 15px 20px;
    border: 2px solid var(--border);
    border-radius: 8px;
    font-size: 1.8rem;
    font-weight: 700;
    transition: all 0.3s ease;
    background: var(--white);
    color: var(--gold-dark);
    text-align: right;
    height: 80px;
    width: 100%;
}

.form-control-lg:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.2);
    background: var(--white);
    color: var(--gold-dark);
    outline: none;
}

.currency-symbol {
    position: absolute;
    right: 20px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--gold-dark);
    pointer-events: none;
    background: var(--off-white);
    padding: 5px 10px;
    border-radius: 6px;
    border: 2px solid var(--border);
}

.amount-controls {
    display: flex;
    gap: 15px;
    margin-top: 15px;
    justify-content: center;
}

.amount-btn {
    background: var(--gold-gradient);
    color: var(--black);
    border: none;
    padding: 12px 25px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    flex: 1;
    max-width: 150px;
    font-size: 1rem;
}

.amount-btn:hover {
    background: var(--gold-light);
    transform: translateY(-2px);
    box-shadow: var(--shadow);
}

.amount-btn:active {
    transform: translateY(0);
}

.amount-step-info {
    text-align: center;
    font-size: 0.9rem;
    color: var(--gray);
    margin-top: 10px;
    font-weight: 500;
}

.form-check-input:checked {
    background-color: var(--gold);
    border-color: var(--gold);
}

.form-check-label {
    color: var(--dark);
    font-weight: 500;
    cursor: pointer;
}

/* Responsive Design */
@media (max-width: 768px) {
    .dons-hero-section {
        padding: 60px 0;
    }
    
    .display-4 {
        font-size: 2.5rem;
    }
    
    .dons-popular {
        transform: none;
    }
    
    .dons-popular:hover {
        transform: translateY(-5px);
    }
    
    .dons-donation-option {
        margin-bottom: 2rem;
    }
    
    .dons-amount {
        font-size: 1.8rem;
    }
    
    .dons-amount.currency-xof {
        font-size: 1.5rem;
    }
    
    .form-control-lg {
        font-size: 1.5rem;
        height: 70px;
        padding: 12px 55px 12px 15px;
    }
    
    .currency-symbol {
        font-size: 1.5rem;
        right: 15px;
        padding: 4px 8px;
    }
    
    .amount-controls {
        flex-direction: column;
        gap: 10px;
    }
    
    .amount-btn {
        max-width: none;
        padding: 15px 20px;
    }
}

/* Animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.dons-impact-card,
.dons-donation-option,
.dons-custom-amount {
    animation: fadeInUp 0.6s ease-out;
}

.dons-donation-option:nth-child(2) {
    animation-delay: 0.2s;
}

.dons-donation-option:nth-child(3) {
    animation-delay: 0.4s;
}

/* États de chargement */
.dons-payment-form button:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none !important;
}

/* États focus pour l'accessibilité */
.dons-btn-primary:focus,
.dons-btn-secondary:focus,
.btn-outline-primary:focus,
.dons-payment-form button:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.3);
}

/* Scrollbar personnalisée */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: var(--off-white);
}

::-webkit-scrollbar-thumb {
    background: var(--gold);
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: var(--gold-dark);
}

/* Styles pour les messages de validation */
.validation-message {
    font-size: 0.9rem;
    margin-top: 0.5rem;
    display: none;
    padding: 0.75rem;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.validation-message.show {
    display: block;
}

.validation-message.error {
    color: #DC2626;
    background-color: rgba(220, 38, 38, 0.1);
    border: 1px solid rgba(220, 38, 38, 0.2);
}

.validation-message.success {
    color: var(--success);
    background-color: rgba(16, 185, 129, 0.1);
    border: 1px solid rgba(16, 185, 129, 0.2);
}

.validation-message i {
    margin-right: 0.5rem;
}

.is-valid {
    border-color: var(--success) !important;
}

.is-invalid {
    border-color: #DC2626 !important;
    box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1) !important;
}

/* Styles généraux pour la charte */
.display-5 {
    font-weight: 700;
    color: var(--dark);
}

.text-muted {
    color: var(--gray) !important;
}

.bg-light {
    background-color: var(--off-white) !important;
}

.bg-white {
    background-color: var(--white) !important;
}

/* Amélioration des transitions */
.dons-impact-card,
.dons-donation-option,
.dons-custom-amount {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Animation shake pour les erreurs */
@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    75% { transform: translateX(5px); }
}

/* Animation pour le champ de saisie */
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.02); }
    100% { transform: scale(1); }
}
</style>

<!-- Les sections Hero, Impact et Currency restent identiques -->
<section class="dons-hero-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h1 class="display-4 fw-bold mb-4">Soutenez l'art et la culture africaine</h1>
                <p class="lead mb-5">Votre don permet de préserver et promouvoir le patrimoine culturel africain et d'accompagner les artistes contemporains.</p>
                <a href="#donate" class="btn btn-light btn-lg dons-btn-primary">
                    <i class="fas fa-heart me-2"></i>Faire un don maintenant
                </a>
            </div>
        </div>
    </div>
</section>

<section class="dons-impact-section py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold display-5 mb-3">L'impact de votre don</h2>
            <p class="lead text-muted">Chaque contribution fait une différence tangible dans la préservation de notre patrimoine culturel</p>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="dons-impact-card">
                    <div class="dons-card-icon">
                        <i class="fas fa-paint-brush"></i>
                    </div>
                    <h4>Soutien aux artistes</h4>
                    <p>Financement de matériel, d'ateliers et d'expositions pour les artistes émergents et établis.</p>
                    <div class="dons-card-footer">
                        <button class="dons-btn-secondary">En savoir plus</button>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="dons-impact-card">
                    <div class="dons-card-icon">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <h4>Programmes éducatifs</h4>
                    <p>Ateliers et formations pour transmettre les techniques artistiques traditionnelles aux jeunes générations.</p>
                    <div class="dons-card-footer">
                        <button class="dons-btn-secondary">En savoir plus</button>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="dons-impact-card">
                    <div class="dons-card-icon">
                        <i class="fas fa-globe-africa"></i>
                    </div>
                    <h4>Préservation culturelle</h4>
                    <p>Documentation et conservation des formes d'art traditionnelles menacées de disparition.</p>
                    <div class="dons-card-footer">
                        <button class="dons-btn-secondary">En savoir plus</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="dons-currency-section py-4 bg-white">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="dons-currency-selector text-center">
                    <h4 class="mb-4"><i class="fas fa-exchange-alt me-2"></i>Choisissez votre devise</h4>
                    <div class="btn-group" role="group" aria-label="Sélection de devise">
                        <input type="radio" class="btn-check" name="currency" id="currency-eur" value="EUR" checked>
                        <label class="btn btn-outline-primary" for="currency-eur">€ EUR</label>
                        
                        <input type="radio" class="btn-check" name="currency" id="currency-usd" value="USD">
                        <label class="btn btn-outline-primary" for="currency-usd">$ USD</label>
                        
                        <input type="radio" class="btn-check" name="currency" id="currency-xof" value="XOF">
                        <label class="btn btn-outline-primary" for="currency-xof">FCFA</label>
                        
                        <input type="radio" class="btn-check" name="currency" id="currency-rub" value="RUB">
                        <label class="btn btn-outline-primary" for="currency-rub">₽ RUB</label>
                    </div>
                    <div class="mt-4">
                        <small class="text-muted" id="exchangeRateText">
                            <i class="fas fa-info-circle me-1"></i>Taux de change: 1€ = 1.08$ | 655.96 FCFA | 98.45₽
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Donation Options avec le champ de saisie visible -->
<section id="donate" class="dons-donation-section py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold display-5 mb-3">Choisissez votre mode de soutien</h2>
            <p class="lead text-muted">Plusieurs façons de contribuer à notre mission</p>
        </div>
        
        <div class="row mb-5">
            <!-- Les options de don fixes restent identiques -->
            <div class="col-md-4 mb-4">
                <div class="dons-donation-option">
                    <div class="dons-option-header">
                        <i class="fas fa-seedling"></i>
                        <h4>Soutien de base</h4>
                    </div>
                    <div class="dons-amount" data-base-amount="30">30€</div>
                    <p class="dons-description">Finance du matériel pour un artiste pendant un mois</p>
                    <ul class="dons-benefits">
                        <li><i class="fas fa-check"></i> Impact direct</li>
                        <li><i class="fas fa-check"></i> Reçu fiscal</li>
                        <li><i class="fas fa-check"></i> Newsletter</li>
                    </ul>
                    <form action="?page=proceder-au-paiement" method="POST" class="dons-payment-form">
                        <input type="hidden" name="amount" value="30">
                        <input type="hidden" name="plan" value="base">
                        <input type="hidden" name="currency" value="EUR" class="currency-input">
                        <input type="hidden" name="converted_amount" value="30" class="converted-amount-input">
                        <button type="submit" class="dons-btn-primary w-100">
                            <i class="fas fa-lock me-2"></i>Choisir cette option
                        </button>
                    </form>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="dons-donation-option dons-popular">
                    <div class="dons-popular-badge">Le plus populaire</div>
                    <div class="dons-option-header">
                        <i class="fas fa-tree"></i>
                        <h4>Soutien régulier</h4>
                    </div>
                    <div class="dons-amount" data-base-amount="60">60€</div>
                    <p class="dons-description">Permet d'organiser un atelier pour 10 enfants</p>
                    <ul class="dons-benefits">
                        <li><i class="fas fa-check"></i> Impact direct</li>
                        <li><i class="fas fa-check"></i> Reçu fiscal</li>
                        <li><i class="fas fa-check"></i> Newsletter</li>
                        <li><i class="fas fa-check"></i> Invitation événements</li>
                    </ul>
                    <form action="?page=proceder-au-paiement" method="POST" class="dons-payment-form">
                        <input type="hidden" name="amount" value="60">
                        <input type="hidden" name="plan" value="regular">
                        <input type="hidden" name="currency" value="EUR" class="currency-input">
                        <input type="hidden" name="converted_amount" value="60" class="converted-amount-input">
                        <button type="submit" class="dons-btn-primary w-100">
                            <i class="fas fa-lock me-2"></i>Choisir cette option
                        </button>
                    </form>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="dons-donation-option">
                    <div class="dons-option-header">
                        <i class="fas fa-hand-holding-heart"></i>
                        <h4>Soutien majeur</h4>
                    </div>
                    <div class="dons-amount" data-base-amount="120">120€</div>
                    <p class="dons-description">Contribue au financement d'une exposition complète</p>
                    <ul class="dons-benefits">
                        <li><i class="fas fa-check"></i> Impact direct</li>
                        <li><i class="fas fa-check"></i> Reçu fiscal</li>
                        <li><i class="fas fa-check"></i> Newsletter</li>
                        <li><i class="fas fa-check"></i> Invitation événements</li>
                        <li><i class="fas fa-check"></i> Rencontre avec artistes</li>
                    </ul>
                    <form action="?page=proceder-au-paiement" method="POST" class="dons-payment-form">
                        <input type="hidden" name="amount" value="120">
                        <input type="hidden" name="plan" value="major">
                        <input type="hidden" name="currency" value="EUR" class="currency-input">
                        <input type="hidden" name="converted_amount" value="120" class="converted-amount-input">
                        <button type="submit" class="dons-btn-primary w-100">
                            <i class="fas fa-lock me-2"></i>Choisir cette option
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Section Montant Personnalisé avec champ visible -->
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="dons-custom-amount">
                    <h3 class="text-center mb-4"><i class="fas fa-edit me-2"></i>Montant personnalisé</h3>
                    
                    <form id="donationForm" action="?page=proceder-au-paiement" method="POST">
                        <div class="mb-4">
                            <label for="customAmount" class="form-label fw-semibold mb-3">Montant de votre don</label>
                            
                            <div class="amount-input-container">
                                <div class="amount-input-wrapper">
                                    <!-- CHAMP DE SAISIE BIEN VISIBLE -->
                                    <input type="number" 
                                           class="form-control form-control-lg" 
                                           id="customAmount" 
                                           name="amount" 
                                           min="30" 
                                           step="5" 
                                           value="50" 
                                           required
                                           aria-describedby="stepInfo">
                                    <span class="currency-symbol" id="currencySymbol">€</span>
                                </div>
                                
                                <!-- Contrôles d'incrémentation -->
                                <div class="amount-controls">
                                    <button type="button" class="amount-btn" id="decreaseAmount">
                                        <i class="fas fa-minus me-2"></i>Diminuer
                                    </button>
                                    <button type="button" class="amount-btn" id="increaseAmount">
                                        <i class="fas fa-plus me-2"></i>Augmenter
                                    </button>
                                </div>
                                
                                <div class="amount-step-info" id="stepInfo">
                                    Pas d'incrémentation: <span id="currentStep">5</span> <span id="stepCurrency">€</span>
                                </div>
                            </div>
                            
                            <div class="validation-message" id="validationMessage">
                                <i class="fas fa-exclamation-circle me-1"></i>
                                <span id="validationText">Le montant minimum est de 30€</span>
                            </div>
                            
                            <input type="hidden" name="currency" value="EUR" id="customCurrency">
                            <input type="hidden" name="converted_amount" value="50" id="customConvertedAmount">
                        </div>
                        
                        <div class="form-check form-switch mb-4 p-3 bg-light rounded">
                            <input class="form-check-input" type="checkbox" id="monthly" name="monthly">
                            <label class="form-check-label fw-medium" for="monthly">
                                <i class="fas fa-sync-alt me-2"></i>Je souhaite donner ce montant chaque mois
                            </label>
                        </div>
                        
                        <div class="text-center">
                            <button type="submit" class="dons-btn-primary btn-lg px-5">
                                <i class="fas fa-lock me-2"></i>Procéder au paiement sécurisé
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Taux de change et pas d'incrémentation par devise
const exchangeRates = {
    'EUR': { 
        symbol: '€', 
        rate: 1, 
        decimals: 2,
        step: 5, // Pas de 5€ pour l'EUR
        stepBase: 5
    },
    'USD': { 
        symbol: '$', 
        rate: 1.08, 
        decimals: 2,
        step: 5.40, // 5€ × 1.08
        stepBase: 5
    },
    'XOF': { 
        symbol: 'FCFA', 
        rate: 655.96, 
        decimals: 0,
        step: 3280, // 5€ × 655.96, arrondi à 3280 FCFA
        stepBase: 5
    },
    'RUB': { 
        symbol: '₽', 
        rate: 98.45, 
        decimals: 2,
        step: 492.25, // 5€ × 98.45
        stepBase: 5
    }
};

// Texte des taux de change
const exchangeRateTexts = {
    'EUR': '1€ = 1.08$ | 655.96 FCFA | 98.45₽',
    'USD': '1$ = 0.93€ | 607.37 FCFA | 91.16₽',
    'XOF': '1000 FCFA = 1.52€ | 1.65$ | 150.15₽',
    'RUB': '100₽ = 1.02€ | 1.10$ | 670.20 FCFA'
};

// Montants minimums en EUR (30€ de base)
const MIN_AMOUNT_EUR = 30;

document.addEventListener('DOMContentLoaded', function() {
    const currencyRadios = document.querySelectorAll('input[name="currency"]');
    const amountElements = document.querySelectorAll('.dons-amount');
    const currencyInputs = document.querySelectorAll('.currency-input');
    const convertedAmountInputs = document.querySelectorAll('.converted-amount-input');
    const currencySymbol = document.getElementById('currencySymbol');
    const customCurrency = document.getElementById('customCurrency');
    const customConvertedAmount = document.getElementById('customConvertedAmount');
    const customAmountInput = document.getElementById('customAmount');
    const exchangeRateText = document.getElementById('exchangeRateText');
    const validationMessage = document.getElementById('validationMessage');
    const validationText = document.getElementById('validationText');
    
    // Nouveaux éléments pour les contrôles d'incrémentation
    const decreaseBtn = document.getElementById('decreaseAmount');
    const increaseBtn = document.getElementById('increaseAmount');
    const currentStep = document.getElementById('currentStep');
    const stepCurrency = document.getElementById('stepCurrency');

    // Fonction pour formater le montant selon la devise
    function formatAmount(amount, currency) {
        const rateInfo = exchangeRates[currency];
        const convertedAmount = amount * rateInfo.rate;
        
        if (rateInfo.decimals === 0) {
            return Math.round(convertedAmount).toLocaleString('fr-FR');
        } else {
            return convertedAmount.toLocaleString('fr-FR', {
                minimumFractionDigits: rateInfo.decimals,
                maximumFractionDigits: rateInfo.decimals
            });
        }
    }
    
    // Fonction pour calculer le montant minimum selon la devise
    function getMinimumAmount(currency) {
        const rateInfo = exchangeRates[currency];
        const minAmount = MIN_AMOUNT_EUR * rateInfo.rate;
        
        if (rateInfo.decimals === 0) {
            return Math.round(minAmount);
        } else {
            return parseFloat(minAmount.toFixed(rateInfo.decimals));
        }
    }
    
    // Fonction pour obtenir le pas d'incrémentation selon la devise
    function getStepAmount(currency) {
        const rateInfo = exchangeRates[currency];
        return rateInfo.step;
    }
    
    // Fonction pour formater l'affichage du pas
    function formatStepDisplay(step, currency) {
        const rateInfo = exchangeRates[currency];
        if (rateInfo.decimals === 0) {
            return Math.round(step).toLocaleString('fr-FR');
        } else {
            return step.toLocaleString('fr-FR', {
                minimumFractionDigits: rateInfo.decimals,
                maximumFractionDigits: rateInfo.decimals
            });
        }
    }
    
    // Fonction pour mettre à jour les montants
    function updateAmounts(selectedCurrency) {
        const rateInfo = exchangeRates[selectedCurrency];
        const symbol = rateInfo.symbol;
        const minAmount = getMinimumAmount(selectedCurrency);
        const stepAmount = getStepAmount(selectedCurrency);
        
        // Mettre à jour les montants des options fixes
        amountElements.forEach(element => {
            const baseAmount = parseFloat(element.getAttribute('data-base-amount'));
            const formattedAmount = formatAmount(baseAmount, selectedCurrency);
            element.textContent = `${formattedAmount}${symbol}`;
            
            if (selectedCurrency === 'XOF') {
                element.classList.add('currency-xof');
            } else {
                element.classList.remove('currency-xof');
            }
        });
        
        // Mettre à jour les formulaires des options fixes
        currencyInputs.forEach(input => {
            input.value = selectedCurrency;
        });
        
        convertedAmountInputs.forEach((input, index) => {
            const baseAmount = parseFloat(amountElements[index].getAttribute('data-base-amount'));
            const convertedAmount = baseAmount * rateInfo.rate;
            input.value = rateInfo.decimals === 0 ? Math.round(convertedAmount) : convertedAmount.toFixed(rateInfo.decimals);
        });
        
        // Mettre à jour le formulaire personnalisé
        currencySymbol.textContent = symbol;
        customCurrency.value = selectedCurrency;
        
        // Mettre à jour l'attribut min et step du champ de saisie
        customAmountInput.min = minAmount;
        customAmountInput.step = stepAmount;
        
        // Mettre à jour le montant converti pour le formulaire personnalisé
        const currentAmount = parseFloat(customAmountInput.value);
        const customConverted = currentAmount * rateInfo.rate;
        customConvertedAmount.value = rateInfo.decimals === 0 ? Math.round(customConverted) : customConverted.toFixed(rateInfo.decimals);
        
        // Mettre à jour l'affichage du pas d'incrémentation
        currentStep.textContent = formatStepDisplay(stepAmount, selectedCurrency);
        stepCurrency.textContent = symbol;
        
        // Mettre à jour le message de validation
        updateValidationMessage(selectedCurrency);
        
        // Mettre à jour le texte des taux de change
        exchangeRateText.textContent = `Taux de change: ${exchangeRateTexts[selectedCurrency]}`;
        
        // Re-valider le montant actuel
        validateAmount(currentAmount, selectedCurrency);
    }
    
    // Fonction pour mettre à jour le message de validation
    function updateValidationMessage(currency) {
        const rateInfo = exchangeRates[currency];
        const minAmount = getMinimumAmount(currency);
        const symbol = rateInfo.symbol;
        
        let formattedMinAmount;
        if (rateInfo.decimals === 0) {
            formattedMinAmount = minAmount.toLocaleString('fr-FR');
        } else {
            formattedMinAmount = minAmount.toLocaleString('fr-FR', {
                minimumFractionDigits: rateInfo.decimals,
                maximumFractionDigits: rateInfo.decimals
            });
        }
        
        validationText.textContent = `Le montant minimum est de ${formattedMinAmount}${symbol}`;
    }
    
    // Fonction pour incrémenter le montant
    function incrementAmount(increment = true) {
        const selectedCurrency = document.querySelector('input[name="currency"]:checked').value;
        const rateInfo = exchangeRates[selectedCurrency];
        const stepAmount = getStepAmount(selectedCurrency);
        const currentAmount = parseFloat(customAmountInput.value);
        const minAmount = getMinimumAmount(selectedCurrency);
        
        let newAmount;
        if (increment) {
            newAmount = currentAmount + stepAmount;
        } else {
            newAmount = currentAmount - stepAmount;
            if (newAmount < minAmount) {
                newAmount = minAmount;
            }
        }
        
        // Arrondir selon les décimales de la devise
        if (rateInfo.decimals === 0) {
            newAmount = Math.round(newAmount);
        } else {
            newAmount = parseFloat(newAmount.toFixed(rateInfo.decimals));
        }
        
        customAmountInput.value = newAmount;
        
        // Déclencher l'événement input pour mettre à jour les valeurs cachées
        const inputEvent = new Event('input', { bubbles: true });
        customAmountInput.dispatchEvent(inputEvent);
        
        // Animation de feedback
        customAmountInput.style.animation = 'pulse 0.3s ease-in-out';
        setTimeout(() => {
            customAmountInput.style.animation = '';
        }, 300);
    }
    
    // Événement de changement de devise
    currencyRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.checked) {
                updateAmounts(this.value);
            }
        });
    });
    
    // Événements pour les boutons d'incrémentation
    decreaseBtn.addEventListener('click', function() {
        incrementAmount(false);
    });
    
    increaseBtn.addEventListener('click', function() {
        incrementAmount(true);
    });
    
    // Mettre à jour le montant converti quand le montant personnalisé change
    customAmountInput.addEventListener('input', function() {
        const selectedCurrency = document.querySelector('input[name="currency"]:checked').value;
        const rateInfo = exchangeRates[selectedCurrency];
        const customAmount = parseFloat(this.value);
        
        if (!isNaN(customAmount)) {
            const customConverted = customAmount * rateInfo.rate;
            customConvertedAmount.value = rateInfo.decimals === 0 ? Math.round(customConverted) : customConverted.toFixed(rateInfo.decimals);
            
            // Validation en temps réel
            validateAmount(customAmount, selectedCurrency);
        }
    });
    
    // Fonction de validation du montant
    function validateAmount(amount, currency) {
        const minAmount = getMinimumAmount(currency);
        
        if (amount < minAmount) {
            customAmountInput.classList.remove('is-valid');
            customAmountInput.classList.add('is-invalid');
            validationMessage.classList.remove('success');
            validationMessage.classList.add('error', 'show');
            validationMessage.querySelector('i').className = 'fas fa-exclamation-circle me-1';
            return false;
        } else {
            customAmountInput.classList.remove('is-invalid');
            customAmountInput.classList.add('is-valid');
            validationMessage.classList.remove('error', 'success', 'show');
            return true;
        }
    }
    
    // Validation du formulaire de don personnalisé
    const donationForm = document.getElementById('donationForm');
    if (donationForm) {
        donationForm.addEventListener('submit', function(e) {
            const selectedCurrency = document.querySelector('input[name="currency"]:checked').value;
            const amount = parseFloat(document.getElementById('customAmount').value);
            
            if (!validateAmount(amount, selectedCurrency)) {
                e.preventDefault();
                validationMessage.style.animation = 'shake 0.5s ease-in-out';
                setTimeout(() => {
                    validationMessage.style.animation = '';
                }, 500);
                return false;
            }
        });
    }
    
    // Initialiser avec l'EUR
    updateAmounts('EUR');
});
</script>