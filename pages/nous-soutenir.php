<?php
require_once __DIR__ . '/../includes/lang.php';
?>

<style>
:root {
    --gold-color: #D4AF37;
    --gold-light: #F4E4A6;
    --gold-dark: #B8860B;
    --black-color: #000000;
    --black-light: #1A1A1A;
    --gray-dark: #333333;
    --gray-medium: #666666;
    --gray-light: #999999;
    --gray-very-light: #E5E5E5;
    --white-color: #FFFFFF;
    --shadow-sm: 0 2px 4px rgba(0,0,0,0.1);
    --shadow-md: 0 4px 6px rgba(0,0,0,0.15);
    --shadow-lg: 0 10px 15px rgba(0,0,0,0.2);
    --shadow-xl: 0 20px 25px rgba(0,0,0,0.25);
    --radius-sm: 8px;
    --radius-md: 12px;
    --radius-lg: 16px;
    --radius-xl: 24px;
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Boutons personnalisés */
.btn-gold {
    background: linear-gradient(135deg, var(--gold-color), var(--gold-dark));
    color: var(--black-color);
    border: none;
    font-weight: 600;
    transition: var(--transition);
}

.btn-gold:hover {
    background: linear-gradient(135deg, var(--gold-dark), var(--gold-color));
    color: var(--black-color);
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.btn-outline-white {
    background: transparent;
    color: var(--white-color);
    border: 2px solid var(--white-color);
    transition: var(--transition);
}

.btn-outline-white:hover {
    background: var(--white-color);
    color: var(--black-color);
    transform: translateY(-2px);
}

.btn-outline-gold {
    background: transparent;
    color: var(--gold-color);
    border: 2px solid var(--gold-color);
    transition: var(--transition);
}

.btn-outline-gold:hover {
    background: var(--gold-color);
    color: var(--black-color);
    transform: translateY(-2px);
}

/* Bannière Hero avec image */
.support-hero {
    background: linear-gradient(135deg, var(--black-color) 0%, var(--black-light) 100%);
    padding: 140px 0 100px;
    position: relative;
    overflow: hidden;
    color: var(--white-color);
}

.hero-background-image {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 1;
    overflow: hidden;
}

.hero-bg-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    filter: brightness(0.8);
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(
        135deg, 
        rgba(0, 0, 0, 0.6) 0%,
        rgba(26, 26, 26, 0.4) 50%, 
        rgba(212, 175, 55, 0.2) 100%
    );
    z-index: 2;
}

.support-hero .container {
    position: relative;
    z-index: 3;
}

.support-hero h1 {
    font-size: 3.5rem;
    font-weight: 800;
    margin-bottom: 1.5rem;
    background: linear-gradient(135deg, var(--gold-light), var(--gold-color));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
}

.support-hero .lead {
    font-size: 1.3rem;
    color: var(--gold-light);
    margin-bottom: 2.5rem;
    opacity: 0.95;
    text-shadow: 1px 1px 4px rgba(0,0,0,0.6);
}

/* Styles spécifiques pour les CTA Hero */
.cta-container {
    max-width: 800px;
    margin: 0 auto;
}

.cta-buttons-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.cta-button-wrapper {
    position: relative;
}

.cta-btn {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.5rem;
    border-radius: var(--radius-lg);
    text-decoration: none;
    font-weight: 600;
    transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    position: relative;
    overflow: hidden;
    border: 2px solid transparent;
    box-shadow: var(--shadow-lg);
    backdrop-filter: blur(10px);
}

.cta-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.6s ease;
}

.cta-btn:hover::before {
    left: 100%;
}

/* Bouton Principal - Don */
.cta-primary {
    background: linear-gradient(135deg, var(--gold-color) 0%, var(--gold-dark) 100%);
    color: var(--black-color);
    transform: translateY(0);
    border: 2px solid var(--gold-color);
    position: relative;
}

.cta-primary:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(212, 175, 55, 0.4);
    border-color: var(--gold-light);
}

.cta-pulse {
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: rgba(255, 255, 255, 0.3);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% {
        width: 0;
        height: 0;
        opacity: 1;
    }
    100% {
        width: 200px;
        height: 200px;
        opacity: 0;
    }
}

/* Badge URGENT amélioré */
.urgent-badge {
    position: absolute;
    top: -12px;
    right: -12px;
    background: linear-gradient(135deg, #dc3545, #c82333);
    color: var(--white-color);
    padding: 8px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    animation: blink 2s infinite;
    border: 2px solid var(--white-color);
    box-shadow: 0 4px 12px rgba(220, 53, 69, 0.4);
    z-index: 10;
    white-space: nowrap;
}

.urgent-badge::before {
    content: '';
    position: absolute;
    top: 50%;
    left: -4px;
    transform: translateY(-50%);
    width: 8px;
    height: 8px;
    background: var(--white-color);
    border-radius: 50%;
    animation: pulse-dot 1.5s infinite;
}

@keyframes blink {
    0%, 50% {
        opacity: 1;
        transform: scale(1);
    }
    25% {
        transform: scale(1.05);
    }
    51%, 100% {
        opacity: 0.9;
        transform: scale(1);
    }
}

@keyframes pulse-dot {
    0%, 100% {
        opacity: 1;
        transform: translateY(-50%) scale(1);
    }
    50% {
        opacity: 0.7;
        transform: translateY(-50%) scale(1.2);
    }
}

/* Bouton Secondaire - Partenariat */
.cta-secondary {
    background: linear-gradient(135deg, var(--gray-dark) 0%, var(--black-light) 100%);
    color: var(--white-color);
    transform: translateY(0);
    border: 2px solid var(--gray-medium);
}

.cta-secondary:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.4);
    border-color: var(--gold-color);
}

/* Bouton Tertiaire - Bénévolat */
.cta-tertiary {
    background: linear-gradient(135deg, var(--gray-medium) 0%, var(--gray-dark) 100%);
    color: var(--white-color);
    transform: translateY(0);
    border: 2px solid var(--gray-light);
}

.cta-tertiary:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.4);
    border-color: var(--gold-color);
}

/* Icônes CTA */
.cta-icon {
    width: 50px;
    height: 50px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    flex-shrink: 0;
    transition: all 0.3s ease;
}

.cta-primary .cta-icon {
    background: rgba(0, 0, 0, 0.2);
    color: var(--black-color);
}

.cta-btn:hover .cta-icon {
    transform: scale(1.1);
    background: rgba(255, 255, 255, 0.3);
}

.cta-primary:hover .cta-icon {
    background: rgba(0, 0, 0, 0.3);
}

/* Contenu CTA */
.cta-content {
    flex: 1;
    text-align: left;
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.cta-title {
    font-size: 1.1rem;
    font-weight: 700;
    display: block;
}

.cta-subtitle {
    font-size: 0.85rem;
    opacity: 0.9;
    font-weight: 500;
    display: block;
}

.cta-primary .cta-subtitle {
    color: var(--black-color);
    opacity: 0.8;
}

/* Flèche CTA */
.cta-arrow {
    opacity: 0.8;
    transition: all 0.3s ease;
    transform: translateX(0);
}

.cta-btn:hover .cta-arrow {
    transform: translateX(5px);
    opacity: 1;
}

/* Bouton Outline Secondaire */
.cta-outline {
    display: inline-flex;
    align-items: center;
    padding: 1rem 2rem;
    border: 2px solid var(--gold-color);
    border-radius: 50px;
    color: var(--gold-color);
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
    background: rgba(212, 175, 55, 0.1);
}

.cta-outline:hover {
    background: var(--gold-color);
    color: var(--black-color);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
}

/* Chiffres Clés */
.key-figures {
    background: var(--gray-very-light);
    position: relative;
    padding: 80px 0;
}

.figure-item {
    padding: 2rem 1rem;
    text-align: center;
    transition: var(--transition);
}

.figure-item:hover {
    transform: translateY(-10px);
}

.figure-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, var(--gold-color), var(--gold-dark));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    color: var(--black-color);
    font-size: 2rem;
    box-shadow: var(--shadow-lg);
    border: 2px solid var(--white-color);
}

.figure-number {
    font-size: 3rem;
    font-weight: 800;
    color: var(--gold-color);
    margin-bottom: 0.5rem;
}

.figure-label {
    font-size: 1.1rem;
    color: var(--gray-dark);
    font-weight: 500;
}

/* Cartes de raison */
.reason-card {
    background: var(--white-color);
    padding: 3rem 2rem;
    border-radius: var(--radius-xl);
    text-align: center;
    box-shadow: var(--shadow-md);
    transition: var(--transition);
    height: 100%;
    border: 2px solid var(--gray-very-light);
    position: relative;
    overflow: hidden;
}

.reason-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(135deg, var(--gold-color), var(--gold-dark));
}

.reason-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-xl);
    border-color: var(--gold-color);
}

.reason-icon {
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, var(--gold-light), #F8F0D5);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 2rem;
    color: var(--gold-color);
    font-size: 2.5rem;
    border: 2px solid var(--gold-light);
}

.reason-card h4 {
    color: var(--black-color);
    margin-bottom: 1rem;
    font-weight: 700;
}

.reason-card p {
    color: var(--gray-medium);
    line-height: 1.7;
}

/* Cartes de soutien */
.support-card {
    background: var(--white-color);
    border-radius: var(--radius-xl);
    overflow: hidden;
    box-shadow: var(--shadow-md);
    transition: var(--transition);
    height: 100%;
    border: 2px solid var(--gray-very-light);
    position: relative;
}

.support-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-xl);
    border-color: var(--gold-color);
}

.support-card-header {
    padding: 2.5rem 2rem;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.support-card.dons .support-card-header {
    background: linear-gradient(135deg, var(--gold-color), var(--gold-dark));
}

.support-card.partenariat .support-card-header {
    background: linear-gradient(135deg, var(--gray-dark), var(--black-light));
}

.support-card.benevolat .support-card-header {
    background: linear-gradient(135deg, var(--gray-medium), var(--gray-dark));
}

.support-icon {
    width: 80px;
    height: 80px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    color: var(--white-color);
    font-size: 2rem;
    backdrop-filter: blur(10px);
    border: 2px solid rgba(255, 255, 255, 0.3);
}

.support-card.dons .support-icon {
    color: var(--black-color);
    background: rgba(0, 0, 0, 0.2);
}

.support-card-header h3 {
    color: var(--white-color);
    font-weight: 700;
    margin: 0;
}

.support-card.dons .support-card-header h3 {
    color: var(--black-color);
}

.support-card-body {
    padding: 2.5rem 2rem;
}

.support-benefits {
    list-style: none;
    padding: 0;
    margin: 0 0 2.5rem;
}

.support-benefits li {
    padding: 0.75rem 0;
    display: flex;
    align-items: center;
    color: var(--gray-medium);
}

.support-benefits i {
    color: var(--gold-color);
    margin-right: 1rem;
    font-size: 1.1rem;
}

/* Témoignages */
.testimonials {
    background: var(--white-color);
    padding: 80px 0;
}

.testimonial-card {
    background: var(--white-color);
    padding: 2.5rem;
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-md);
    border: 2px solid var(--gray-very-light);
    position: relative;
    transition: var(--transition);
}

.testimonial-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
    border-color: var(--gold-color);
}

.testimonial-card::before {
    content: '"';
    position: absolute;
    top: 1rem;
    left: 2rem;
    font-size: 4rem;
    color: var(--gold-light);
    font-family: serif;
    line-height: 1;
}

.testimonial-content {
    font-size: 1.1rem;
    line-height: 1.7;
    color: var(--gray-dark);
    margin-bottom: 2rem;
    position: relative;
    z-index: 1;
}

.testimonial-author {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.testimonial-avatar {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, var(--gold-color), var(--gold-dark));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--black-color);
    font-size: 1.5rem;
    border: 2px solid var(--gold-light);
}

.testimonial-author h5 {
    margin: 0;
    color: var(--black-color);
    font-weight: 600;
}

.testimonial-author span {
    color: var(--gray-medium);
    font-size: 0.9rem;
}

/* Impact */
.impact-section {
    background: var(--gray-very-light);
    padding: 80px 0;
}

.impact-item {
    text-align: center;
    padding: 2rem 1rem;
    transition: var(--transition);
    background: var(--white-color);
    border-radius: var(--radius-lg);
    border: 2px solid var(--gray-very-light);
}

.impact-item:hover {
    transform: translateY(-5px);
    border-color: var(--gold-color);
    box-shadow: var(--shadow-md);
}

.impact-image {
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, var(--gold-light), #F8F0D5);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    color: var(--gold-color);
    font-size: 2.5rem;
    border: 2px solid var(--gold-light);
}

.impact-content h4 {
    color: var(--black-color);
    margin-bottom: 1rem;
    font-weight: 600;
}

.impact-content p {
    color: var(--gray-medium);
    line-height: 1.6;
}

/* Formulaire de contact - CORRIGÉ */
.contact-support {
    background: var(--white-color);
    padding: 80px 0;
}

.contact-support .card {
    border: none;
    border-radius: var(--radius-xl);
    overflow: hidden;
    box-shadow: var(--shadow-xl);
    border: 2px solid var(--gray-very-light);
}

.contact-support .card-header {
    background: linear-gradient(135deg, var(--black-color), var(--black-light));
    border: none;
    padding: 2.5rem;
    border-bottom: 4px solid var(--gold-color);
}

.contact-support .card-header h3 {
    color: var(--white-color);
    margin-bottom: 0.5rem;
}

.contact-support .card-header p {
    color: var(--gold-light);
    margin: 0;
}

/* Styles corrigés pour les champs de formulaire */
.contact-support .form-control,
.contact-support .form-select {
    border: 2px solid var(--gray-very-light);
    border-radius: var(--radius-md);
    padding: 0.75rem 1rem;
    transition: var(--transition);
    background: var(--white-color);
    color: var(--black-color) !important; /* Force la couleur du texte */
    font-weight: 500;
}

/* Assure la visibilité du texte saisi */
.contact-support .form-control::placeholder {
    color: var(--gray-light) !important;
    opacity: 1;
}

.contact-support .form-control:focus,
.contact-support .form-select:focus {
    border-color: var(--gold-color);
    box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
    color: var(--black-color) !important;
    background-color: var(--white-color) !important;
}

/* Styles spécifiques pour chaque type d'input */
.contact-support input[type="text"],
.contact-support input[type="email"],
.contact-support textarea,
.contact-support select {
    color: var(--black-color) !important;
    background-color: var(--white-color) !important;
}

.contact-support input[type="text"]:focus,
.contact-support input[type="email"]:focus,
.contact-support textarea:focus,
.contact-support select:focus {
    color: var(--black-color) !important;
    background-color: var(--white-color) !important;
}

/* Labels du formulaire */
.contact-support .form-label {
    color: var(--black-color);
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.contact-support .btn {
    padding: 1rem 2rem;
    border-radius: var(--radius-md);
    font-weight: 600;
    transition: var(--transition);
    background: linear-gradient(135deg, var(--gold-color), var(--gold-dark));
    color: var(--black-color);
    border: none;
}

.contact-support .btn:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

/* Lien email */
.text-gold {
    color: var(--gold-color) !important;
    font-weight: 600;
    text-decoration: none;
}

.text-gold:hover {
    color: var(--gold-dark) !important;
    text-decoration: underline;
}

/* Responsive */
@media (max-width: 768px) {
    .support-hero {
        padding: 120px 0 80px;
    }
    
    .support-hero h1 {
        font-size: 2.5rem;
    }
    
    .support-hero .lead {
        font-size: 1.1rem;
    }
    
    .cta-buttons-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .cta-btn {
        padding: 1.25rem;
    }
    
    .cta-icon {
        width: 40px;
        height: 40px;
        font-size: 1.1rem;
    }
    
    .cta-title {
        font-size: 1rem;
    }
    
    .cta-subtitle {
        font-size: 0.8rem;
    }
    
    .urgent-badge {
        font-size: 0.65rem;
        padding: 6px 10px;
        top: -10px;
        right: -10px;
    }
    
    .figure-number {
        font-size: 2.5rem;
    }
    
    .reason-card,
    .support-card-body {
        padding: 2rem 1.5rem;
    }
}

@media (max-width: 480px) {
    .cta-btn {
        flex-direction: column;
        text-align: center;
        gap: 0.75rem;
    }
    
    .cta-content {
        text-align: center;
    }
    
    .cta-arrow {
        display: none;
    }
    
    .urgent-badge {
        position: relative;
        top: 0;
        right: 0;
        margin-bottom: 0.5rem;
        align-self: center;
    }
}

/* Animation d'entrée */
.fade-in-up {
    animation: fadeInUp 0.8s ease-out;
}

.cta-buttons-grid > * {
    animation: slideInUp 0.6s ease-out both;
}

.cta-buttons-grid > *:nth-child(1) { animation-delay: 0.1s; }
.cta-buttons-grid > *:nth-child(2) { animation-delay: 0.2s; }
.cta-buttons-grid > *:nth-child(3) { animation-delay: 0.3s; }

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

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
</style>

<section class="support-hero">
    <!-- Image d'arrière-plan hero -->
    <div class="hero-background-image">
        <img src="/assets/images/soutenir.jpg" alt="Soutenir l'ACARAD - Promotion de l'art et de la culture africaine" class="hero-bg-img">
        <div class="hero-overlay"></div>
    </div>
    
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 mx-auto text-center fade-in-up">
                <h1 class="display-4 fw-bold">Soutenir ACARAD</h1>
                <p class="lead mb-5">Rejoignez notre mission de promotion de l'art et de la culture africaine. Chaque geste compte pour préserver notre héritage culturel.</p>
                
                <!-- Boutons CTA Principaux -->
                <div class="cta-container">
                    <div class="cta-buttons-grid">
                        <!-- Bouton Don Principal avec badge URGENT amélioré -->
                        <div class="cta-button-wrapper">
                            <a href="?page=dons" class="cta-btn cta-primary">
                                <div class="urgent-badge">URGENT</div>
                                <div class="cta-icon">
                                    <i class="fas fa-donate"></i>
                                </div>
                                <div class="cta-content">
                                    <span class="cta-title">Faire un don</span>
                                    <span class="cta-subtitle">Soutenez financièrement</span>
                                </div>
                                <div class="cta-arrow">
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                                <div class="cta-pulse"></div>
                            </a>
                        </div>

                        <!-- Bouton Partenariat -->
                        <div class="cta-button-wrapper">
                            <a href="?page=partenariat" class="cta-btn cta-secondary">
                                <div class="cta-icon">
                                    <i class="fas fa-handshake"></i>
                                </div>
                                <div class="cta-content">
                                    <span class="cta-title">Devenir partenaire</span>
                                    <span class="cta-subtitle">Partenariat entreprise</span>
                                </div>
                                <div class="cta-arrow">
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                            </a>
                        </div>

                        <!-- Bouton Bénévolat -->
                        <div class="cta-button-wrapper">
                            <a href="?page=benevole" class="cta-btn cta-tertiary">
                                <div class="cta-icon">
                                    <i class="fas fa-hands-helping"></i>
                                </div>
                                <div class="cta-content">
                                    <span class="cta-title">Devenir bénévole</span>
                                    <span class="cta-subtitle">Donnez de votre temps</span>
                                </div>
                                <div class="cta-arrow">
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Bouton Secondaire -->
                    <div class="secondary-cta mt-4">
                        <a href="#impact" class="cta-outline">
                            <i class="fas fa-play-circle me-2"></i>
                            Découvrir notre impact
                            <i class="fas fa-chevron-down ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Témoignages -->
<section class="testimonials py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center mb-5">
                <h2 class="fw-bold">Ils nous soutiennent</h2>
                <p class="lead">Découvrez les témoignages de nos donateurs et partenaires</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <p>"Soutenir ACARAD, c'est contribuer à la préservation d'un patrimoine culturel riche et diversifié. Chaque don a un impact direct sur la vie des artistes et des communautés."</p>
                    </div>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <h5>Marie K.</h5>
                            <span>Donatrice régulière</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <p>"Notre entreprise est fière de s'associer à ACARAD. Leur travail remarquable pour la promotion de la culture africaine correspond parfaitement à nos valeurs d'inclusion et de diversité."</p>
                    </div>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <h5>Thomas D.</h5>
                            <span>Partenaire corporate</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Impact des dons -->
<section id="impact" class="impact-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center mb-5">
                <h2 class="fw-bold">L'impact de votre soutien</h2>
                <p class="lead">Votre contribution fait une différence tangible</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="impact-item">
                    <div class="impact-image">
                        <i class="fas fa-paint-brush"></i>
                    </div>
                    <div class="impact-content">
                        <h4>Ateliers éducatifs</h4>
                        <p>Financement de workshops pour 200 jeunes par an</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="impact-item">
                    <div class="impact-image">
                        <i class="fas fa-images"></i>
                    </div>
                    <div class="impact-content">
                        <h4>Expositions</h4>
                        <p>Organisation de 5 expositions annuelles</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="impact-item">
                    <div class="impact-image">
                        <i class="fas fa-music"></i>
                    </div>
                    <div class="impact-content">
                        <h4>Soutien aux artistes</h4>
                        <p>Accompagnement de 50 artistes émergents</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-4">
                <div class="impact-item">
                    <div class="impact-image">
                        <i class="fas fa-paint-roller"></i>
                    </div>
                    <div class="impact-content">
                        <h4>Équipement</h4>
                        <p>Fourniture de matériel artistique professionnel</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Contact -->
<section id="contact-form" class="contact-support py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card shadow">
                    <div class="card-header text-center py-4">
                        <h3 class="mb-0">Contactez-nous</h3>
                        <p class="mb-0">Pour toute question concernant le soutien à l'ACARAD</p>
                    </div>
                    <div class="card-body p-4">
                        <form id="supportContactForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Nom complet</label>
                                    <input type="text" class="form-control" id="name" required placeholder="Votre nom complet">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" required placeholder="votre@email.com">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="interest" class="form-label">Type de soutien</label>
                                <select class="form-select" id="interest">
                                    <option value="">Sélectionnez une option</option>
                                    <option value="don">Don financier</option>
                                    <option value="don">Don matériel</option>
                                    <option value="partnership">Partenariat</option>
                                    <option value="volunteer">Bénévolat</option>
                                    <option value="other">Autre</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Message</label>
                                <textarea class="form-control" id="message" rows="5" required placeholder="Décrivez votre demande..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-gold btn-lg w-100">Envoyer le message</button>
                        </form>
                    </div>
                </div>
                <div class="text-center mt-4">
                    <p>Vous pouvez aussi nous contacter directement à : <a href="mailto:contact@acarad.org" class="text-gold">contact@acarad.org</a></p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Animation interactive des CTA
document.addEventListener('DOMContentLoaded', function() {
    const ctaButtons = document.querySelectorAll('.cta-btn');
    
    ctaButtons.forEach(button => {
        // Effet de profondeur au hover
        button.addEventListener('mouseenter', function() {
            this.style.transform = this.classList.contains('cta-primary') 
                ? 'translateY(-8px) scale(1.02)' 
                : 'translateY(-6px) scale(1.02)';
        });
        
        button.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
        
        // Effet de clic
        button.addEventListener('mousedown', function() {
            this.style.transform = 'translateY(-2px) scale(0.98)';
        });
        
        button.addEventListener('mouseup', function() {
            this.style.transform = this.classList.contains('cta-primary') 
                ? 'translateY(-8px) scale(1.02)' 
                : 'translateY(-6px) scale(1.02)';
        });
    });
    
    // Animation de scroll pour le bouton "Découvrir notre impact"
    const discoverBtn = document.querySelector('.cta-outline');
    if (discoverBtn) {
        discoverBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector('#impact');
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    }
    
    // Validation du formulaire
    const supportContactForm = document.getElementById('supportContactForm');
    if (supportContactForm) {
        supportContactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Merci pour votre message ! Nous vous contacterons très rapidement.');
            this.reset();
        });
    }
});
</script>