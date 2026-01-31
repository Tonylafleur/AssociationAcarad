<!-- pages/partenariat.php -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
/* Nouvelle charte graphique Or, Noir, Blanc, Gris */
:root {
    --gold-primary: #D4AF37;
    --gold-secondary: #B8941F;
    --gold-light: #F5E8B5;
    --gold-dark: #8B6914;
    --black-primary: #000000;
    --black-secondary: #1A1A1A;
    --black-light: #2D2D2D;
    --white-primary: #FFFFFF;
    --white-secondary: #F8F9FA;
    --gray-light: #E9ECEF;
    --gray-medium: #6C757D;
    --gray-dark: #495057;
    --border-radius: 12px;
    --box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Bannière Hero */
.partnership-hero {
    background: linear-gradient(135deg, var(--black-primary), var(--black-secondary));
    padding: 120px 0 80px;
    position: relative;
    overflow: hidden;
}

.partnership-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: 
        radial-gradient(circle at 20% 80%, rgba(212, 175, 55, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(212, 175, 55, 0.05) 0%, transparent 50%);
    background-size: cover;
}

.partnership-hero h1 {
    font-size: 3.5rem;
    font-weight: 800;
    margin-bottom: 1.5rem;
    background: linear-gradient(135deg, var(--gold-primary), var(--gold-light));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.partnership-hero .lead {
    font-size: 1.3rem;
    color: var(--white-primary);
    opacity: 0.9;
    margin-bottom: 2.5rem;
}

/* Boutons */
.btn-gold {
    background: linear-gradient(135deg, var(--gold-primary), var(--gold-secondary));
    color: var(--black-primary);
    border: none;
    font-weight: 600;
    transition: var(--transition);
}

.btn-gold:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(212, 175, 55, 0.3);
    color: var(--black-primary);
}

.btn-outline-gold {
    border: 2px solid var(--gold-primary);
    color: var(--gold-primary);
    background: transparent;
    font-weight: 600;
    transition: var(--transition);
}

.btn-outline-gold:hover {
    background: var(--gold-primary);
    color: var(--black-primary);
    transform: translateY(-2px);
}

/* Avantages partenariat */
.benefit-card {
    background: var(--white-primary);
    padding: 3rem 2rem;
    border-radius: var(--border-radius);
    text-align: center;
    box-shadow: var(--box-shadow);
    transition: var(--transition);
    height: 100%;
    border: 1px solid var(--gray-light);
    position: relative;
    overflow: hidden;
}

.benefit-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--gold-primary), var(--gold-secondary));
}

.benefit-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.15);
}

.benefit-icon {
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, var(--gold-light), var(--white-primary));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 2rem;
    color: var(--gold-dark);
    font-size: 2.5rem;
    border: 2px solid var(--gold-primary);
}

.benefit-card h4 {
    color: var(--black-primary);
    margin-bottom: 1rem;
    font-weight: 700;
}

.benefit-card p {
    color: var(--gray-dark);
    line-height: 1.7;
}

/* Types de partenariat */
.partnership-type {
    background: var(--white-primary);
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: var(--box-shadow);
    transition: var(--transition);
    height: 100%;
    border: 1px solid var(--gray-light);
}

.partnership-type:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 45px rgba(0, 0, 0, 0.15);
}

.partnership-type-header {
    padding: 2.5rem 2rem;
    text-align: center;
    position: relative;
    overflow: hidden;
    background: linear-gradient(135deg, var(--black-primary), var(--black-secondary));
}

.partnership-type-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(45deg, transparent, rgba(212, 175, 55, 0.1), transparent);
}

.partnership-icon {
    width: 80px;
    height: 80px;
    background: rgba(212, 175, 55, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    color: var(--gold-primary);
    font-size: 2rem;
    border: 2px solid var(--gold-primary);
    position: relative;
    z-index: 2;
}

.partnership-type-header h3 {
    color: var(--white-primary);
    font-weight: 700;
    margin: 0;
    position: relative;
    z-index: 2;
}

.partnership-type-body {
    padding: 2.5rem 2rem;
}

.partnership-benefits {
    list-style: none;
    padding: 0;
    margin: 0 0 2.5rem;
}

.partnership-benefits li {
    padding: 0.75rem 0;
    display: flex;
    align-items: center;
    color: var(--gray-dark);
}

.partnership-benefits i {
    color: var(--gold-primary);
    margin-right: 1rem;
    font-size: 1.1rem;
}

/* Partenaires existants */
.partner-logo {
    position: relative;
    overflow: hidden;
    padding: 0;
    height: 150px;
    background: var(--white-primary);
    border-radius: var(--border-radius);
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: var(--box-shadow);
    transition: var(--transition);
    border: 1px solid var(--gray-light);
}

.partner-logo::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(212, 175, 55, 0.1), transparent);
    transition: left 0.6s ease;
}

.partner-logo:hover::before {
    left: 100%;
}

.partner-logo:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
}

.partner-logo-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: var(--border-radius);
    filter: grayscale(100%);
    transition: var(--transition);
}

.partner-logo:hover .partner-logo-img {
    filter: grayscale(0%);
    transform: scale(1.05);
}

/* Section Contact */
.contact-support .card {
    border: none;
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: var(--box-shadow);
}

.contact-support .card-header {
    background: linear-gradient(135deg, var(--black-primary), var(--black-secondary));
    border: none;
    padding: 2.5rem;
    position: relative;
    overflow: hidden;
}

.contact-support .card-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(45deg, transparent, rgba(212, 175, 55, 0.1), transparent);
}

.contact-support .card-header h3,
.contact-support .card-header p {
    position: relative;
    z-index: 2;
}

.contact-support .form-control,
.contact-support .form-select {
    border: 2px solid var(--gray-light);
    border-radius: 8px;
    padding: 0.75rem 1rem;
    transition: var(--transition);
    background: var(--white-primary);
}

.contact-support .form-control:focus,
.contact-support .form-select:focus {
    border-color: var(--gold-primary);
    box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
}

/* Responsive */
@media (min-width: 768px) {
    .partner-logo {
        height: 180px;
    }
}

@media (min-width: 1200px) {
    .partner-logo {
        height: 200px;
    }
}

@media (max-width: 768px) {
    .partnership-hero {
        padding: 100px 0 60px;
    }
    
    .partnership-hero h1 {
        font-size: 2.5rem;
    }
    
    .partnership-hero .lead {
        font-size: 1.1rem;
    }
    
    .benefit-card,
    .partnership-type-body {
        padding: 2rem 1.5rem;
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

.fade-in-up {
    animation: fadeInUp 0.6s ease-out;
}

/* Badge Or */
.badge-gold {
    background: linear-gradient(135deg, var(--gold-primary), var(--gold-secondary));
    color: var(--black-primary);
    font-weight: 600;
}

.text-gold {
    color: #D4AF37 !important;
}
</style>

<section class="partnership-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 mx-auto text-center fade-in-up">
                <h1 class="display-4 fw-bold">Devenir Partenaire</h1>
                <p class="lead mb-5">Rejoignez ACARAD dans sa mission d'excellence pour la promotion de l'art et de la culture africaine. Ensemble, créons un héritage durable.</p>
                
                <div class="d-flex flex-column flex-md-row justify-content-center gap-3">
                    <a href="#contact-form" class="btn btn-gold btn-lg px-4 py-3 rounded-pill fw-bold">
                        <i class="fas fa-handshake me-2"></i>Devenir Partenaire
                    </a>
                    <a href="#avantages" class="btn btn-outline-gold btn-lg px-4 py-3 rounded-pill">
                        Découvrir les avantages
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Avantages -->
<section id="avantages" class="py-5" style="background: var(--white-secondary);">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center mb-5">
                <h2 class="fw-bold">Les avantages du partenariat</h2>
                <p class="lead text-gray-dark">Votre entreprise bénéficie de prestiges et d'avantages exclusifs</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-crown"></i>
                    </div>
                    <h4>Prestige et Excellence</h4>
                    <p>Associez votre marque à l'excellence et au prestige de la culture africaine contemporaine.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h4>Visibilité Ciblée</h4>
                    <p>Bénéficiez d'une visibilité auprès d'un public d'influenceurs et de connaisseurs.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-gem"></i>
                    </div>
                    <h4>Accès Privilégié</h4>
                    <p>Accès exclusif aux vernissages, rencontres avec les artistes et événements privés.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-chess-queen"></i>
                    </div>
                    <h4>Positionnement d'Expert</h4>
                    <p>Positionnez votre entreprise comme expert et mécène de la culture africaine.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-network-wired"></i>
                    </div>
                    <h4>Réseau Élitiste</h4>
                    <p>Intégrez un réseau exclusif de collectionneurs, galeristes et institutions culturelles.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-medal"></i>
                    </div>
                    <h4>Reconnaissance Institutionnelle</h4>
                    <p>Bénéficiez de la reconnaissance et du crédit de notre institution culturelle.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Types de partenariat -->
<section class="py-5" style="background: var(--white-primary);">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center mb-5">
                <h2 class="fw-bold">Nos formules de partenariat</h2>
                <p class="lead text-gray-dark">Des engagements sur mesure pour l'excellence</p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="partnership-type">
                    <div class="partnership-type-header">
                        <div class="partnership-icon">
                            <i class="fas fa-crown"></i>
                        </div>
                        <h3>Partenaire Or</h3>
                    </div>
                    <div class="partnership-type-body">
                        <p class="mb-4">Pour les entreprises souhaitant un partenariat d'exception et une visibilité maximale.</p>
                        <ul class="partnership-benefits">
                            <li><i class="fas fa-check"></i> Naming sur nos expositions majeures</li>
                            <li><i class="fas fa-check"></i> Invitations VIP illimitées</li>
                            <li><i class="fas fa-check"></i> Programme sur mesure avec les artistes</li>
                            <li><i class="fas fa-check"></i> Communication dédiée et exclusive</li>
                        </ul>
                        <a href="#contact-form" class="btn btn-gold w-100 py-3 fw-bold">Devenir Partenaire Or</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="partnership-type">
                    <div class="partnership-type-header">
                        <div class="partnership-icon">
                            <i class="fas fa-gem"></i>
                        </div>
                        <h3>Partenaire Argent</h3>
                    </div>
                    <div class="partnership-type-body">
                        <p class="mb-4">Pour les entreprises recherchant un partenariat prestigieux et impactant.</p>
                        <ul class="partnership-benefits">
                            <li><i class="fas fa-check"></i> Visibilité sur nos supports premium</li>
                            <li><i class="fas fa-check"></i> Accès aux vernissages privés</li>
                            <li><i class="fas fa-check"></i> Rencontres exclusives avec artistes</li>
                            <li><i class="fas fa-check"></i> Contenu éditorial personnalisé</li>
                        </ul>
                        <a href="#contact-form" class="btn btn-gold w-100 py-3 fw-bold">Devenir Partenaire Argent</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="partnership-type">
                    <div class="partnership-type-header">
                        <div class="partnership-icon">
                            <i class="fas fa-award"></i>
                        </div>
                        <h3>Partenaire Bronze</h3>
                    </div>
                    <div class="partnership-type-body">
                        <p class="mb-4">Pour initier un partenariat valorisant avec la culture africaine contemporaine.</p>
                        <ul class="partnership-benefits">
                            <li><i class="fas fa-check"></i> Logo sur nos supports de communication</li>
                            <li><i class="fas fa-check"></i> Invitations aux événements</li>
                            <li><i class="fas fa-check"></i> Accès au réseau ACARAD</li>
                            <li><i class="fas fa-check"></i> Newsletter exclusive</li>
                        </ul>
                        <a href="#contact-form" class="btn btn-gold w-100 py-3 fw-bold">Devenir Partenaire Bronze</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Partenaires existants -->
<section class="py-5" style="background: var(--white-secondary);">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center mb-5">
                <h2 class="fw-bold">Ils nous font confiance</h2>
                <p class="lead text-gray-dark">Des partenaires prestigieux qui partagent notre vision</p>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-6 col-md-4 col-lg-2 mb-4">
                <div class="partner-logo">
                    <img src="/assets/images/chegamys.jpg" alt="Chegamy Partenaire" class="partner-logo-img">
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2 mb-4">
                <div class="partner-logo">
                    <img src="/assets/images/devoirdememoire.jpg" alt="Devoir de Mémoire Partenaire" class="partner-logo-img">
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2 mb-4">
                <div class="partner-logo">
                    <img src="/assets/images/partenaire3.jpg" alt="Partenaire 3" class="partner-logo-img">
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2 mb-4">
                <div class="partner-logo">
                    <img src="/assets/images/partenaire4.jpg" alt="Partenaire 4" class="partner-logo-img">
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2 mb-4">
                <div class="partner-logo">
                    <img src="/assets/images/partenaire5.jpg" alt="Partenaire 5" class="partner-logo-img">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Contact -->
<section id="contact-form" class="contact-support py-5" style="background: var(--white-primary);">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card shadow">
                    <div class="card-header text-white text-center py-4">
                        <h3 class="mb-0">Devenir Partenaire</h3>
                        <p class="mb-0">Contactez-nous pour discuter d'un partenariat d'exception</p>
                    </div>
                    <div class="card-body p-4">
                        <form id="partnershipContactForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="company" class="form-label">Entreprise/Organisation <span class="text-gold">*</span></label>
                                    <input type="text" class="form-control" id="company" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="sector" class="form-label">Secteur d'activité <span class="text-gold">*</span></label>
                                    <input type="text" class="form-control" id="sector" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="contactName" class="form-label">Nom du contact <span class="text-gold">*</span></label>
                                    <input type="text" class="form-control" id="contactName" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="contactEmail" class="form-label">Email <span class="text-gold">*</span></label>
                                    <input type="email" class="form-control" id="contactEmail" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="partnershipType" class="form-label">Type de partenariat souhaité</label>
                                <select class="form-select" id="partnershipType">
                                    <option value="">Sélectionnez une option</option>
                                    <option value="gold">Partenaire Or</option>
                                    <option value="silver">Partenaire Argent</option>
                                    <option value="bronze">Partenaire Bronze</option>
                                    <option value="custom">Sur mesure</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="partnershipMessage" class="form-label">Votre message <span class="text-gold">*</span></label>
                                <textarea class="form-control" id="partnershipMessage" rows="5" placeholder="Décrivez votre vision du partenariat et vos attentes..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-gold btn-lg w-100">Envoyer ma demande de partenariat</button>
                        </form>
                    </div>
                </div>
                <div class="text-center mt-4">
                    <p class="text-gray-dark">Contact direct : <a href="mailto:partenariats@acarad.org" class="text-gold">partenariats@acarad.org</a> | <span class="text-gold">+33 1 45 67 89 00</span></p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Validation du formulaire de partenariat
    const partnershipContactForm = document.getElementById('partnershipContactForm');
    if (partnershipContactForm) {
        partnershipContactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Merci pour votre demande de partenariat prestigieux ! Notre directeur des partenariats vous contactera personnellement.');
            this.reset();
        });
    }
    
    // Animation au scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in-up');
            }
        });
    }, observerOptions);
    
    // Observer les éléments à animer
    document.querySelectorAll('.benefit-card, .partnership-type, .partner-logo').forEach(el => {
        observer.observe(el);
    });
});
</script>