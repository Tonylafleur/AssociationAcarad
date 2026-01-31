<!-- pages/benevolat.php -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
/* Nouvelle charte graphique Or, Noir, Gris, Blanc */
:root {
    --primary-gold: #D4AF37;
    --dark-gold: #B8860B;
    --light-gold: #F5E8B8;
    --pure-black: #000000;
    --dark-gray: #333333;
    --medium-gray: #666666;
    --light-gray: #F5F5F5;
    --pure-white: #FFFFFF;
    --border-radius: 12px;
    --box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Bannière Hero */
.volunteer-hero {
    background: linear-gradient(135deg, var(--pure-black) 0%, var(--dark-gray) 100%);
    padding: 120px 0 80px;
    position: relative;
    overflow: hidden;
}

.volunteer-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><polygon fill="rgba(212,175,55,0.1)" points="0,1000 1000,0 1000,1000"/></svg>');
    background-size: cover;
}

.volunteer-hero h1 {
    font-size: 3.5rem;
    font-weight: 800;
    margin-bottom: 1.5rem;
    background: linear-gradient(135deg, var(--primary-gold), var(--light-gold));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.volunteer-hero .lead {
    font-size: 1.3rem;
    color: var(--light-gray);
    margin-bottom: 2.5rem;
    opacity: 0.9;
}

/* Avantages bénévolat */
.volunteer-benefit {
    background: var(--pure-white);
    padding: 3rem 2rem;
    border-radius: var(--border-radius);
    text-align: center;
    box-shadow: var(--box-shadow);
    transition: var(--transition);
    height: 100%;
    border: 2px solid var(--light-gray);
    position: relative;
    overflow: hidden;
}

.volunteer-benefit::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary-gold), var(--dark-gold));
}

.volunteer-benefit:hover {
    transform: translateY(-8px);
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.15);
    border-color: var(--primary-gold);
}

.volunteer-benefit-icon {
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, var(--light-gold), var(--pure-white));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 2rem;
    color: var(--dark-gold);
    font-size: 2.5rem;
    border: 2px solid var(--primary-gold);
}

.volunteer-benefit h4 {
    color: var(--pure-black);
    margin-bottom: 1rem;
    font-weight: 700;
}

.volunteer-benefit p {
    color: var(--medium-gray);
    line-height: 1.7;
}

/* Missions bénévoles */
.mission-card {
    background: var(--pure-white);
    border-radius: var(--border-radius);
    overflow: hidden;
    box-shadow: var(--box-shadow);
    transition: var(--transition);
    height: 100%;
    border: 2px solid var(--light-gray);
    position: relative;
}

.mission-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 6px;
    z-index: 2;
}

.mission-card.events::before {
    background: linear-gradient(90deg, var(--primary-gold), var(--dark-gold));
}

.mission-card.mediation::before {
    background: linear-gradient(90deg, var(--pure-black), var(--dark-gray));
}

.mission-card.admin::before {
    background: linear-gradient(90deg, var(--medium-gray), var(--dark-gray));
}

.mission-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 45px rgba(0, 0, 0, 0.2);
}

.mission-card-header {
    padding: 2.5rem 2rem;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.mission-card.events .mission-card-header {
    background: linear-gradient(135deg, var(--pure-black), var(--dark-gray));
}

.mission-card.mediation .mission-card-header {
    background: linear-gradient(135deg, var(--dark-gray), var(--medium-gray));
}

.mission-card.admin .mission-card-header {
    background: linear-gradient(135deg, var(--pure-black), var(--dark-gray));
}

.mission-icon {
    width: 80px;
    height: 80px;
    background: rgba(212, 175, 55, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    color: var(--primary-gold);
    font-size: 2rem;
    border: 2px solid var(--primary-gold);
    backdrop-filter: blur(10px);
}

.mission-card-header h3 {
    color: var(--pure-white);
    font-weight: 700;
    margin: 0;
}

.mission-card-body {
    padding: 2.5rem 2rem;
}

.mission-details {
    list-style: none;
    padding: 0;
    margin: 0 0 2.5rem;
}

.mission-details li {
    padding: 0.75rem 0;
    display: flex;
    align-items: center;
    color: var(--dark-gray);
}

.mission-details i {
    color: var(--primary-gold);
    margin-right: 1rem;
    font-size: 1.1rem;
}

/* Badges */
.badge {
    background: var(--light-gray) !important;
    color: var(--dark-gray) !important;
    font-weight: 600;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    border: 1px solid var(--medium-gray);
}

/* Témoignages bénévoles */
.volunteer-testimonial {
    background: var(--pure-white);
    padding: 2.5rem;
    border-radius: var(--border-radius);
    box-shadow: var(--box-shadow);
    border: 2px solid var(--light-gray);
    position: relative;
    overflow: hidden;
}

.volunteer-testimonial::before {
    content: '"';
    position: absolute;
    top: 1rem;
    left: 2rem;
    font-size: 6rem;
    color: var(--light-gold);
    font-family: serif;
    line-height: 1;
    opacity: 0.3;
}

.volunteer-testimonial-content {
    font-size: 1.1rem;
    line-height: 1.7;
    color: var(--dark-gray);
    margin-bottom: 2rem;
    position: relative;
    z-index: 1;
    font-style: italic;
}

.volunteer-testimonial-author {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.volunteer-testimonial-avatar {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, var(--primary-gold), var(--dark-gold));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--pure-white);
    font-size: 1.5rem;
    border: 2px solid var(--light-gold);
}

.volunteer-testimonial-author h5 {
    margin: 0;
    color: var(--pure-black);
    font-weight: 700;
}

.volunteer-testimonial-author span {
    color: var(--medium-gray);
    font-size: 0.9rem;
}

/* Processus de recrutement */
.process-step {
    text-align: center;
    padding: 2rem 1rem;
    position: relative;
}

.process-step:not(:last-child)::after {
    content: '';
    position: absolute;
    top: 50%;
    right: -10%;
    width: 20%;
    height: 2px;
    background: linear-gradient(90deg, var(--primary-gold), var(--medium-gray));
    z-index: 1;
}

.process-step-number {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, var(--primary-gold), var(--dark-gold));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    color: var(--pure-white);
    font-size: 1.5rem;
    font-weight: 700;
    position: relative;
    z-index: 2;
    border: 3px solid var(--light-gold);
    box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
}

.process-step h4 {
    color: var(--pure-black);
    margin-bottom: 1rem;
    font-weight: 700;
}

.process-step p {
    color: var(--medium-gray);
    line-height: 1.6;
}

/* Section Contact */
.contact-support .card {
    border: 2px solid var(--light-gray);
    border-radius: var(--border-radius);
    overflow: hidden;
}

.contact-support .card-header {
    background: linear-gradient(135deg, var(--pure-black), var(--dark-gray)) !important;
    border-bottom: 4px solid var(--primary-gold);
}

.contact-support .card-header h3 {
    color: var(--primary-gold);
    font-weight: 700;
}

.contact-support .form-control,
.contact-support .form-select {
    border: 2px solid var(--light-gray);
    border-radius: var(--border-radius);
    padding: 0.75rem 1rem;
    transition: var(--transition);
}

.contact-support .form-control:focus,
.contact-support .form-select:focus {
    border-color: var(--primary-gold);
    box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
}

.contact-support .btn-warning {
    background: linear-gradient(135deg, var(--primary-gold), var(--dark-gold));
    border: none;
    color: var(--pure-white);
    font-weight: 700;
    padding: 1rem 2rem;
    border-radius: var(--border-radius);
    transition: var(--transition);
}

.contact-support .btn-warning:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(212, 175, 55, 0.4);
}

/* Boutons */
.btn-light {
    background: var(--pure-white);
    color: var(--pure-black);
    border: 2px solid var(--pure-white);
    font-weight: 600;
}

.btn-outline-light {
    background: transparent;
    color: var(--pure-white);
    border: 2px solid var(--pure-white);
}

.btn-light:hover {
    background: var(--primary-gold);
    border-color: var(--primary-gold);
    color: var(--pure-black);
}

.btn-outline-light:hover {
    background: var(--primary-gold);
    border-color: var(--primary-gold);
    color: var(--pure-black);
}

/* Responsive */
@media (max-width: 768px) {
    .volunteer-hero {
        padding: 100px 0 60px;
    }
    
    .volunteer-hero h1 {
        font-size: 2.5rem;
    }
    
    .volunteer-hero .lead {
        font-size: 1.1rem;
    }
    
    .volunteer-benefit,
    .mission-card-body {
        padding: 2rem 1.5rem;
    }
    
    .process-step:not(:last-child)::after {
        display: none;
    }
    
    .volunteer-testimonial {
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
</style>

<section class="volunteer-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 mx-auto text-center fade-in-up">
                <h1 class="display-4 fw-bold">Devenir Bénévole</h1>
                <p class="lead mb-5">Rejoignez notre équipe de bénévoles passionnés et contribuez activement à la promotion de l'art et de la culture africaine.</p>
                
                <div class="d-flex flex-column flex-md-row justify-content-center gap-3">
                    <a href="#missions" class="btn btn-light btn-lg px-4 py-3 rounded-pill fw-bold">
                        <i class="fas fa-hands-helping me-2"></i>Découvrir les missions
                    </a>
                    <a href="#contact-form" class="btn btn-outline-light btn-lg px-4 py-3 rounded-pill">
                        Postuler maintenant
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Avantages -->
<section class="py-5" style="background: var(--light-gray);">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center mb-5">
                <h2 class="fw-bold" style="color: var(--pure-black);">Les avantages du bénévolat</h2>
                <p class="lead" style="color: var(--medium-gray);">Donnez de votre temps et recevez bien plus en retour</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="volunteer-benefit">
                    <div class="volunteer-benefit-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4>Réseau social</h4>
                    <p>Rencontrez des personnes passionnées par l'art et la culture africaine et élargissez votre réseau.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="volunteer-benefit">
                    <div class="volunteer-benefit-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h4>Formation continue</h4>
                    <p>Bénéficiez de formations sur l'art africain et développez de nouvelles compétences.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="volunteer-benefit">
                    <div class="volunteer-benefit-icon">
                        <i class="fas fa-ticket-alt"></i>
                    </div>
                    <h4>Accès privilégié</h4>
                    <p>Accédez gratuitement à nos expositions et événements, y compris les vernissages privés.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="volunteer-benefit">
                    <div class="volunteer-benefit-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h4>Reconnaissance</h4>
                    <p>Recevez une attestation de bénévolat et des lettres de recommandation pour votre CV.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="volunteer-benefit">
                    <div class="volunteer-benefit-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h4>Épanouissement</h4>
                    <p>Contribuez à une cause qui vous tient à cœur et faites la différence dans votre communauté.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="volunteer-benefit">
                    <div class="volunteer-benefit-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h4>Flexibilité</h4>
                    <p>Choisissez vos missions selon vos disponibilités et vos centres d'intérêt.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Missions -->
<section id="missions" class="py-5" style="background: var(--pure-white);">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center mb-5">
                <h2 class="fw-bold" style="color: var(--pure-black);">Nos missions bénévoles</h2>
                <p class="lead" style="color: var(--medium-gray);">Diverses opportunités selon vos compétences et disponibilités</p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="mission-card events">
                    <div class="mission-card-header">
                        <div class="mission-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <h3>Événementiel</h3>
                    </div>
                    <div class="mission-card-body">
                        <p class="mb-4" style="color: var(--dark-gray);">Participez à l'organisation et à l'animation de nos événements culturels.</p>
                        <ul class="mission-details">
                            <li><i class="fas fa-check"></i> Accueil des visiteurs</li>
                            <li><i class="fas fa-check"></i> Installation des expositions</li>
                            <li><i class="fas fa-check"></i> Animation d'ateliers</li>
                            <li><i class="fas fa-check"></i> Logistique événementielle</li>
                        </ul>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge"><i class="fas fa-clock me-1"></i> Ponctuel</span>
                            <span class="badge"><i class="fas fa-users me-1"></i> Équipe</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="mission-card mediation">
                    <div class="mission-card-header">
                        <div class="mission-icon">
                            <i class="fas fa-microphone"></i>
                        </div>
                        <h3>Médiation culturelle</h3>
                    </div>
                    <div class="mission-card-body">
                        <p class="mb-4" style="color: var(--dark-gray);">Transmettez votre passion pour l'art africain aux visiteurs.</p>
                        <ul class="mission-details">
                            <li><i class="fas fa-check"></i> Visites guidées</li>
                            <li><i class="fas fa-check"></i> Accueil des groupes</li>
                            <li><i class="fas fa-check"></i> Animation scolaire</li>
                            <li><i class="fas fa-check"></i> Présentation des œuvres</li>
                        </ul>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge"><i class="fas fa-clock me-1"></i> Régulier</span>
                            <span class="badge"><i class="fas fa-user me-1"></i> Individuel</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="mission-card admin">
                    <div class="mission-card-header">
                        <div class="mission-icon">
                            <i class="fas fa-desktop"></i>
                        </div>
                        <h3>Administratif & Communication</h3>
                    </div>
                    <div class="mission-card-body">
                        <p class="mb-4" style="color: var(--dark-gray);">Apportez vos compétences au fonctionnement de l'association.</p>
                        <ul class="mission-details">
                            <li><i class="fas fa-check"></i> Gestion des bases de données</li>
                            <li><i class="fas fa-check"></i> Communication digitale</li>
                            <li><i class="fas fa-check"></i> Traduction de documents</li>
                            <li><i class="fas fa-check"></i> Recherche de financements</li>
                        </ul>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge"><i class="fas fa-clock me-1"></i> Flexible</span>
                            <span class="badge"><i class="fas fa-home me-1"></i> Télétravail possible</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Processus -->
<section class="py-5" style="background: var(--light-gray);">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center mb-5">
                <h2 class="fw-bold" style="color: var(--pure-black);">Comment devenir bénévole ?</h2>
                <p class="lead" style="color: var(--medium-gray);">Un processus simple en 4 étapes</p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="process-step">
                    <div class="process-step-number">1</div>
                    <h4>Candidature en ligne</h4>
                    <p>Remplissez notre formulaire de candidature en précisant vos centres d'intérêt et disponibilités.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="process-step">
                    <div class="process-step-number">2</div>
                    <h4>Entretien de motivation</h4>
                    <p>Nous vous rencontrons pour échanger sur vos motivations et définir ensemble votre mission.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="process-step">
                    <div class="process-step-number">3</div>
                    <h4>Formation d'intégration</h4>
                    <p>Participez à notre session de formation pour découvrir l'association et votre mission.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="process-step">
                    <div class="process-step-number">4</div>
                    <h4>Début de mission</h4>
                    <p>Intégrez notre équipe de bénévoles et commencez votre mission accompagné d'un référent.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Témoignages -->
<section class="py-5" style="background: var(--pure-white);">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center mb-5">
                <h2 class="fw-bold" style="color: var(--pure-black);">Ils témoignent</h2>
                <p class="lead" style="color: var(--medium-gray);">Découvrez l'expérience de nos bénévoles actuels</p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="volunteer-testimonial">
                    <div class="volunteer-testimonial-content">
                        "Devenir bénévole à ACARAD a été une révélation. J'ai non seulement approfondi mes connaissances sur l'art africain, mais j'ai aussi rencontré des personnes extraordinaires. Chaque visite guidée est une nouvelle occasion de partager ma passion."
                    </div>
                    <div class="volunteer-testimonial-author">
                        <div class="volunteer-testimonial-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <h5>Marie D.</h5>
                            <span>Bénévole médiation culturelle depuis 2 ans</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="volunteer-testimonial">
                    <div class="volunteer-testimonial-content">
                        "En tant qu'étudiant en histoire de l'art, cette expérience de bénévolat m'a offert une immersion unique dans le milieu culturel. J'ai pu participer à l'organisation d'expositions et développer des compétences précieuses pour mon avenir professionnel."
                    </div>
                    <div class="volunteer-testimonial-author">
                        <div class="volunteer-testimonial-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <h5>Thomas L.</h5>
                            <span>Bénévole événementiel depuis 1 an</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Contact -->
<section id="contact-form" class="contact-support py-5" style="background: var(--light-gray);">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card shadow">
                    <div class="card-header text-white text-center py-4">
                        <h3 class="mb-0">Devenir Bénévole</h3>
                        <p class="mb-0">Rejoignez notre équipe de bénévoles passionnés</p>
                    </div>
                    <div class="card-body p-4">
                        <form id="volunteerContactForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="firstName" class="form-label">Prénom</label>
                                    <input type="text" class="form-control" id="firstName" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="lastName" class="form-label">Nom</label>
                                    <input type="text" class="form-control" id="lastName" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label">Téléphone</label>
                                    <input type="tel" class="form-control" id="phone">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="missionType" class="form-label">Type de mission qui vous intéresse</label>
                                <select class="form-select" id="missionType">
                                    <option value="">Sélectionnez une option</option>
                                    <option value="events">Événementiel</option>
                                    <option value="mediation">Médiation culturelle</option>
                                    <option value="admin">Administratif & Communication</option>
                                    <option value="other">Autre</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="availability" class="form-label">Vos disponibilités</label>
                                <select class="form-select" id="availability">
                                    <option value="">Sélectionnez une option</option>
                                    <option value="weekdays">En semaine</option>
                                    <option value="weekends">Week-ends</option>
                                    <option value="evenings">Soirées</option>
                                    <option value="flexible">Flexible</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="volunteerMessage" class="form-label">Votre motivation</label>
                                <textarea class="form-control" id="volunteerMessage" rows="5" placeholder="Pourquoi souhaitez-vous devenir bénévole à ACARAD ? Quelles sont vos compétences ou expériences pertinentes ?" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-warning btn-lg w-100">Postuler comme bénévole</button>
                        </form>
                    </div>
                </div>
                <div class="text-center mt-4">
                    <p style="color: var(--dark-gray);">Vous avez des questions ? Contactez notre responsable des bénévoles à : <a href="mailto:benevolat@acarad.org" style="color: var(--primary-gold); text-decoration: none; font-weight: 600;">benevolat@acarad.org</a></p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Validation du formulaire de bénévolat
    const volunteerContactForm = document.getElementById('volunteerContactForm');
    if (volunteerContactForm) {
        volunteerContactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Merci pour votre candidature ! Nous vous contacterons très rapidement pour un entretien de motivation.');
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
    document.querySelectorAll('.volunteer-benefit, .mission-card, .process-step, .volunteer-testimonial').forEach(el => {
        observer.observe(el);
    });
});
</script>