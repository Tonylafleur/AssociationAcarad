<?php
// Include translation functions if not already included
if (!function_exists('t')) {
    function t($key, $default = '') {
        // Example translation array (replace with your actual translation logic)
        $translations = [
            'perspectives.past_events' => 'Événements Passés',
            'perspectives.past_events_subtitle' => 'Retour sur nos réussites et moments marquants'
        ];
        return isset($translations[$key]) ? $translations[$key] : $default;
    }
}
?>

<!-- Hero Section Moderne -->
<section class="perspectives-hero-modern d-flex align-items-center justify-content-center text-center position-relative">
    <div class="hero-background-overlay-light"></div>
    <div class="container position-relative z-1">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <h1 class="perspectives-hero-title display-4 fw-bold text-white mb-4">Perspectives d'Avenir</h1>
                <p class="perspectives-hero-subtitle lead text-white mb-5" style="font-size: 1.4rem; font-weight: 500; text-shadow: 0 2px 4px rgba(0,0,0,0.5);">
                    Découvrez notre vision stratégique et les projets innovants qui façonneront l'avenir de la valorisation des savoirs
                </p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="#evenements-futurs" class="btn-hero-primary btn-lg">
                        <i class="bi bi-calendar-event me-2"></i>Événements à venir
                    </a>
                    <a href="#evenements-passes" class="btn-hero-secondary btn-lg">
                        <i class="bi bi-clock-history me-2"></i>Événements passés
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Vision Stratégique -->
<section class="vision-section-modern py-5" style="background: var(--pure-white);">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <h2 class="section-title-modern display-5 fw-bold mb-3" style="color: var(--pure-black);">Notre Vision 2025-2030</h2>
                <div class="section-underline mx-auto mb-4"></div>
                <p class="section-subtitle-modern lead" style="color: var(--medium-gray);">Transformer l'éducation et la culture par l'innovation et la collaboration</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="vision-card-modern h-100">
                    <div class="vision-icon-modern">
                        <i class="bi bi-globe-americas"></i>
                    </div>
                    <h4 class="vision-title-modern">Expansion Internationale</h4>
                    <p class="vision-description-modern">Développement de partenariats avec 10 nouvelles institutions européennes et création de programmes d'échanges internationaux.</p>
                    <div class="vision-progress">
                        <div class="progress-bar-modern" style="width: 60%"></div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="vision-card-modern h-100">
                    <div class="vision-icon-modern">
                        <i class="bi bi-cpu"></i>
                    </div>
                    <h4 class="vision-title-modern">Transformation Digitale</h4>
                    <p class="vision-description-modern">Plateforme d'apprentissage en ligne avec réalité virtuelle et intelligence artificielle pour une éducation immersive.</p>
                    <div class="vision-progress">
                        <div class="progress-bar-modern" style="width: 40%"></div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="vision-card-modern h-100">
                    <div class="vision-icon-modern">
                        <i class="bi bi-people"></i>
                    </div>
                    <h4 class="vision-title-modern">Écosystème Collaboratif</h4>
                    <p class="vision-description-modern">Création d'un hub innovant rassemblant chercheurs, artistes et entrepreneurs pour des projets interdisciplinaires.</p>
                    <div class="vision-progress">
                        <div class="progress-bar-modern" style="width: 75%"></div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="vision-card-modern h-100">
                    <div class="vision-icon-modern">
                        <i class="bi bi-tree"></i>
                    </div>
                    <h4 class="vision-title-modern">Développement Durable</h4>
                    <p class="vision-description-modern">Programmes éducatifs axés sur les ODD et création d'un campus écologique modèle.</p>
                    <div class="vision-progress">
                        <div class="progress-bar-modern" style="width: 55%"></div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="vision-card-modern h-100">
                    <div class="vision-icon-modern">
                        <i class="bi bi-search"></i>
                    </div>
                    <h4 class="vision-title-modern">Recherche Innovante</h4>
                    <p class="vision-description-modern">Laboratoire de recherche dédié aux humanités numériques et aux sciences cognitives de l'apprentissage.</p>
                    <div class="vision-progress">
                        <div class="progress-bar-modern" style="width: 30%"></div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="vision-card-modern h-100">
                    <div class="vision-icon-modern">
                        <i class="bi bi-heart"></i>
                    </div>
                    <h4 class="vision-title-modern">Impact Social</h4>
                    <p class="vision-description-modern">Programmes d'inclusion numérique et éductive pour les communautés défavorisées.</p>
                    <div class="vision-progress">
                        <div class="progress-bar-modern" style="width: 80%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Événements Futurs -->
<section id="evenements-futurs" class="future-events-modern py-5" style="background: var(--light-gray);">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <h2 class="section-title-modern display-5 fw-bold mb-3" style="color: var(--pure-black);">Événements à Venir</h2>
                <div class="section-underline mx-auto mb-4"></div>
                <p class="section-subtitle-modern lead" style="color: var(--medium-gray);">Rejoignez-nous pour ces occasions exceptionnelles</p>
            </div>
        </div>

        <div class="row g-4">
            <!-- Événement 1 -->
            <div class="col-md-6 col-lg-4">
                <div class="event-card-modern h-100">
                    <div class="event-date-modern" style="background: var(--pure-black);">
                        <div class="event-day">15</div>
                        <div class="event-month">Avril</div>
                        <div class="event-year">2025</div>
                    </div>
                    <div class="event-badge-modern" style="background: var(--primary-gold); color: var(--pure-black);">Libation Int</div>
                    <div class="event-content-modern">
                        <h5 class="event-title-modern">IA et Éducation : Nouvelles Frontières</h5>
                        <p class="event-description-modern">Explorez l'impact de l'intelligence artificielle sur les méthodes pédagogiques modernes.</p>
                        <div class="event-details-modern">
                            <div class="event-detail-item">
                                <i class="bi bi-clock"></i>
                                <span>9h00 - 17h00</span>
                            </div>
                            <div class="event-detail-item">
                                <i class="bi bi-geo-alt"></i>
                                <span>Paris</span>
                            </div>
                        </div>
                    </div>
                    <div class="event-actions-modern">
                        <a href="#" class="btn-event-primary">S'inscrire</a>
                        <a href="#" class="btn-event-secondary">Détails</a>
                    </div>
                </div>
            </div>

            <!-- Événement 2 -->
            <div class="col-md-6 col-lg-4">
                <div class="event-card-modern h-100">
                    <div class="event-date-modern" style="background: var(--dark-gray);">
                        <div class="event-day">22</div>
                        <div class="event-month">AVR</div>
                        <div class="event-year">2024</div>
                    </div>
                    <div class="event-badge-modern" style="background: var(--primary-gold); color: var(--pure-black);">Exposition</div>
                    <div class="event-content-modern">
                        <h5 class="event-title-modern">Art et Technologie : Fusion Créative</h5>
                        <p class="event-description-modern">Découvrez comment les nouvelles technologies transforment la création artistique contemporaine.</p>
                        <div class="event-details-modern">
                            <div class="event-detail-item">
                                <i class="bi bi-clock"></i>
                                <span>10h00 - 18h00</span>
                            </div>
                            <div class="event-detail-item">
                                <i class="bi bi-geo-alt"></i>
                                <span>Galerie ACARAD</span>
                            </div>
                        </div>
                    </div>
                    <div class="event-actions-modern">
                        <a href="#" class="btn-event-primary">Réserver</a>
                        <a href="#" class="btn-event-secondary">Détails</a>
                    </div>
                </div>
            </div>

            <!-- Événement 3 -->
            <div class="col-md-6 col-lg-4">
                <div class="event-card-modern h-100">
                    <div class="event-date-modern" style="background: var(--medium-gray);">
                        <div class="event-day">05</div>
                        <div class="event-month">MAI</div>
                        <div class="event-year">2024</div>
                    </div>
                    <div class="event-badge-modern" style="background: var(--primary-gold); color: var(--pure-black);">Conférence</div>
                    <div class="event-content-modern">
                        <h5 class="event-title-modern">Avenir du Travail : Compétences 2030</h5>
                        <p class="event-description-modern">Anticipez les compétences nécessaires pour réussir dans le monde professionnel de demain.</p>
                        <div class="event-details-modern">
                            <div class="event-detail-item">
                                <i class="bi bi-clock"></i>
                                <span>14h00 - 16h30</span>
                            </div>
                            <div class="event-detail-item">
                                <i class="bi bi-laptop"></i>
                                <span>En ligne</span>
                            </div>
                        </div>
                    </div>
                    <div class="event-actions-modern">
                        <a href="#" class="btn-event-primary">S'inscrire</a>
                        <a href="#" class="btn-event-secondary">Détails</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="#" class="btn-view-all">
                <i class="bi bi-arrow-right me-2"></i>Voir tous les événements
            </a>
        </div>
    </div>
</section>

<!-- Section Événements Passés -->
<section id="evenements-passes" class="past-events-modern py-5" style="background: var(--pure-white);">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <h2 class="section-title-modern display-5 fw-bold mb-3" style="color: var(--pure-black);">Évènements passés</h2>
                <div class="section-underline mx-auto mb-4"></div>
                <p class="section-subtitle-modern lead" style="color: var(--medium-gray);"><?php echo t('perspectives.past_events_subtitle', 'Retour sur nos réussites et moments marquants'); ?></p>
            </div>
        </div>

        <div class="row g-4">
            <!-- Événement passé 1 -->
            <div class="col-md-6 col-lg-4">
                <div class="past-event-card-modern h-100">
                    <div class="past-event-header" style="background: var(--dark-gray);">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="event-type-badge">Symposium</span>
                            <span class="event-date">12 DÉC 2023</span>
                        </div>
                    </div>
                    <div class="past-event-body">
                        <h5 class="past-event-title">Innovation Pédagogique : Retours d'Expérience</h5>
                        <p class="past-event-description">Partage d'expériences sur les méthodes d'enseignement innovantes avec 15 intervenants internationaux.</p>
                        
                        <div class="event-stats-modern">
                            <div class="stat-item">
                                <i class="bi bi-people"></i>
                                <span>250 participants</span>
                            </div>
                            <div class="stat-item">
                                <i class="bi bi-star"></i>
                                <span>95% satisfaction</span>
                            </div>
                        </div>
                        
                        <div class="event-tags-modern">
                            <span class="tag tag-primary">Éducation</span>
                            <span class="tag tag-success">Innovation</span>
                            <span class="tag tag-info">International</span>
                        </div>
                    </div>
                    <div class="past-event-footer">
                        <a href="#" class="btn-past-event">
                            <i class="bi bi-images"></i> Photos
                        </a>
                        <a href="#" class="btn-past-event">
                            <i class="bi bi-play-circle"></i> Replay
                        </a>
                    </div>
                </div>
            </div>

            <!-- Événement passé 2 -->
            <div class="col-md-6 col-lg-4">
                <div class="past-event-card-modern h-100">
                    <div class="past-event-header" style="background: var(--pure-black);">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="event-type-badge">Lancement</span>
                            <span class="event-date">08 NOV 2023</span>
                        </div>
                    </div>
                    <div class="past-event-body">
                        <h5 class="past-event-title">Inauguration du Lab Innovation</h5>
                        <p class="past-event-description">Ouverture officielle de notre laboratoire d'innovation pédagogique équipé des dernières technologies.</p>
                        
                        <div class="event-stats-modern">
                            <div class="stat-item">
                                <i class="bi bi-people"></i>
                                <span>180 invités</span>
                            </div>
                            <div class="stat-item">
                                <i class="bi bi-handshake"></i>
                                <span>12 partenaires</span>
                            </div>
                        </div>
                        
                        <div class="event-tags-modern">
                            <span class="tag tag-primary">Technologie</span>
                            <span class="tag tag-success">Innovation</span>
                            <span class="tag tag-warning">Partenariat</span>
                        </div>
                    </div>
                    <div class="past-event-footer">
                        <a href="#" class="btn-past-event">
                            <i class="bi bi-images"></i> Photos
                        </a>
                        <a href="#" class="btn-past-event">
                            <i class="bi bi-file-pdf"></i> Dossier
                        </a>
                    </div>
                </div>
            </div>

            <!-- Événement passé 3 -->
            <div class="col-md-6 col-lg-4">
                <div class="past-event-card-modern h-100">
                    <div class="past-event-header" style="background: var(--medium-gray);">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="event-type-badge">Table Ronde</span>
                            <span class="event-date">20 OCT 2023</span>
                        </div>
                    </div>
                    <div class="past-event-body">
                        <h5 class="past-event-title">Durabilité dans l'Éducation</h5>
                        <p class="past-event-description">Discussion sur l'intégration des principes de développement durable dans les curricula éducatifs.</p>
                        
                        <div class="event-stats-modern">
                            <div class="stat-item">
                                <i class="bi bi-people"></i>
                                <span>120 participants</span>
                            </div>
                            <div class="stat-item">
                                <i class="bi bi-lightbulb"></i>
                                <span>15 recommandations</span>
                            </div>
                        </div>
                        
                        <div class="event-tags-modern">
                            <span class="tag tag-success">Développement Durable</span>
                            <span class="tag tag-primary">Éducation</span>
                            <span class="tag tag-info">Environnement</span>
                        </div>
                    </div>
                    <div class="past-event-footer">
                        <a href="#" class="btn-past-event">
                            <i class="bi bi-images"></i> Photos
                        </a>
                        <a href="#" class="btn-past-event">
                            <i class="bi bi-file-text"></i> Rapport
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pagination Moderne -->
        <nav class="pagination-modern mt-5">
            <a href="#" class="page-nav disabled">
                <i class="bi bi-chevron-left"></i>
            </a>
            <div class="page-numbers">
                <a href="#" class="page-number active">1</a>
                <a href="#" class="page-number">2</a>
                <a href="#" class="page-number">3</a>
            </div>
            <a href="#" class="page-nav">
                <i class="bi bi-chevron-right"></i>
            </a>
        </nav>

        <div class="text-center mt-4">
            <a href="#" class="btn-archive">
                <i class="bi bi-archive me-2"></i>Voir tous les événements passés
            </a>
        </div>
    </div>
</section>

<style>
/* Variables de la charte graphique */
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

/* Hero Section */
.perspectives-hero-modern {
    background: linear-gradient(135deg, rgba(0, 0, 0, 0.3) 0%, rgba(0, 0, 0, 0.1) 100%), 
                url('/assets/images/art.png') center/cover no-repeat;
    min-height: 70vh;
    padding: 4rem 0;
    position: relative;
}

.hero-background-overlay-light {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, 
                rgba(212, 175, 55, 0.15) 0%, 
                rgba(0, 0, 0, 0.4) 50%,
                rgba(212, 175, 55, 0.1) 100%);
}

.perspectives-hero-modern .container {
    position: relative;
    z-index: 2;
}

.perspectives-hero-title {
    font-size: 3.5rem;
    font-weight: 800;
    text-shadow: 0 4px 12px rgba(0, 0, 0, 0.8);
    background: linear-gradient(135deg, #FFFFFF 0%, var(--light-gold) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 1.5rem;
}

.perspectives-hero-subtitle {
    font-size: 1.4rem !important;
    font-weight: 500 !important;
    text-shadow: 0 2px 8px rgba(0, 0, 0, 0.8) !important;
    opacity: 0.95 !important;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

.btn-hero-primary, .btn-hero-secondary {
    padding: 1rem 2rem;
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    transition: var(--transition);
    border: 2px solid transparent;
}

.btn-hero-primary {
    background: var(--pure-white);
    color: var(--pure-black);
    border: 2px solid var(--pure-white);
}

.btn-hero-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255,255,255,0.3);
    background: var(--primary-gold);
    border-color: var(--primary-gold);
    color: var(--pure-black);
}

.btn-hero-secondary {
    background: transparent;
    color: var(--pure-white);
    border: 2px solid var(--pure-white);
}

.btn-hero-secondary:hover {
    background: var(--primary-gold);
    color: var(--pure-black);
    border-color: var(--primary-gold);
    transform: translateY(-2px);
}

/* Sections communes */
.section-title-modern {
    font-weight: 800;
}

.section-underline {
    width: 80px;
    height: 4px;
    background: linear-gradient(135deg, var(--primary-gold) 0%, var(--dark-gold) 100%);
    border-radius: 2px;
}

.section-subtitle-modern {
    font-size: 1.2rem;
}

/* Cartes Vision */
.vision-card-modern {
    background: var(--pure-white);
    border-radius: var(--border-radius);
    padding: 2rem;
    box-shadow: var(--box-shadow);
    transition: var(--transition);
    position: relative;
    overflow: hidden;
    border: 2px solid var(--light-gray);
}

.vision-card-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary-gold), var(--dark-gold));
}

.vision-card-modern:hover {
    transform: translateY(-8px);
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.15);
    border-color: var(--primary-gold);
}

.vision-icon-modern {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary-gold), var(--dark-gold));
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1.5rem;
    border: 2px solid var(--light-gold);
}

.vision-icon-modern i {
    font-size: 2rem;
    color: var(--pure-white);
}

.vision-title-modern {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--pure-black);
    margin-bottom: 1rem;
}

.vision-description-modern {
    color: var(--medium-gray);
    line-height: 1.6;
    margin-bottom: 1.5rem;
}

.vision-progress {
    background: var(--light-gray);
    border-radius: 10px;
    height: 6px;
    overflow: hidden;
}

.progress-bar-modern {
    height: 100%;
    background: linear-gradient(135deg, var(--primary-gold), var(--dark-gold));
    border-radius: 10px;
    transition: width 1s ease;
}

/* Cartes Événements Futurs */
.event-card-modern {
    background: var(--pure-white);
    border-radius: var(--border-radius);
    box-shadow: var(--box-shadow);
    transition: var(--transition);
    overflow: hidden;
    position: relative;
    border: 2px solid var(--light-gray);
}

.event-card-modern:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
    border-color: var(--primary-gold);
}

.event-date-modern {
    padding: 1.5rem;
    text-align: center;
    color: var(--pure-white);
}

.event-day {
    font-size: 2rem;
    font-weight: 800;
    line-height: 1;
}

.event-month {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.event-year {
    font-size: 0.9rem;
    opacity: 0.9;
}

.event-badge-modern {
    position: absolute;
    top: 1rem;
    right: auto;
    left: 1rem;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    z-index: 2;
}

.event-content-modern {
    padding: 1.5rem;
}

.event-title-modern {
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--pure-black);
    margin-bottom: 1rem;
}

.event-description-modern {
    color: var(--medium-gray);
    line-height: 1.6;
    margin-bottom: 1.5rem;
}

.event-details-modern {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.event-detail-item {
    display: flex;
    align-items: center;
    color: var(--medium-gray);
    font-size: 0.9rem;
}

.event-detail-item i {
    margin-right: 0.5rem;
    width: 16px;
    color: var(--primary-gold);
}

.event-actions-modern {
    padding: 1rem 1.5rem;
    background: var(--light-gray);
    display: flex;
    gap: 0.5rem;
}

.btn-event-primary, .btn-event-secondary {
    padding: 0.5rem 1.5rem;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    transition: var(--transition);
    flex: 1;
    text-align: center;
}

.btn-event-primary {
    background: var(--primary-gold);
    color: var(--pure-black);
    border: 2px solid var(--primary-gold);
}

.btn-event-primary:hover {
    background: var(--dark-gold);
    transform: translateY(-1px);
    box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
}

.btn-event-secondary {
    background: transparent;
    color: var(--pure-black);
    border: 2px solid var(--medium-gray);
}

.btn-event-secondary:hover {
    background: var(--medium-gray);
    color: var(--pure-white);
    border-color: var(--medium-gray);
}

/* Cartes Événements Passés */
.past-event-card-modern {
    background: var(--pure-white);
    border-radius: var(--border-radius);
    box-shadow: var(--box-shadow);
    transition: var(--transition);
    overflow: hidden;
    border: 2px solid var(--light-gray);
    position: relative;
}

.past-event-card-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary-gold), var(--dark-gold));
}

.past-event-card-modern:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
    border-color: var(--primary-gold);
}

.past-event-header {
    padding: 1rem 1.5rem;
    color: var(--pure-white);
}

.event-type-badge {
    background: rgba(255, 255, 255, 0.2);
    padding: 0.25rem 0.75rem;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 600;
}

.event-date {
    font-size: 0.9rem;
    font-weight: 600;
}

.past-event-body {
    padding: 1.5rem;
}

.past-event-title {
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--pure-black);
    margin-bottom: 1rem;
}

.past-event-description {
    color: var(--medium-gray);
    line-height: 1.6;
    margin-bottom: 1.5rem;
}

.event-stats-modern {
    display: flex;
    justify-content: space-between;
    margin-bottom: 1.5rem;
}

.stat-item {
    display: flex;
    align-items: center;
    color: var(--medium-gray);
    font-size: 0.9rem;
}

.stat-item i {
    margin-right: 0.5rem;
    color: var(--primary-gold);
}

.event-tags-modern {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.tag {
    padding: 0.25rem 0.75rem;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 600;
}

.tag-primary { background: rgba(212, 175, 55, 0.1); color: var(--dark-gold); border: 1px solid var(--light-gold); }
.tag-success { background: rgba(184, 134, 11, 0.1); color: var(--dark-gold); border: 1px solid var(--light-gold); }
.tag-info { background: rgba(102, 102, 102, 0.1); color: var(--medium-gray); border: 1px solid var(--light-gray); }
.tag-warning { background: rgba(51, 51, 51, 0.1); color: var(--dark-gray); border: 1px solid var(--light-gray); }

.past-event-footer {
    padding: 1rem 1.5rem;
    background: var(--light-gray);
    display: flex;
    justify-content: space-between;
}

.btn-past-event {
    padding: 0.5rem 1rem;
    border-radius: 20px;
    text-decoration: none;
    font-size: 0.9rem;
    color: var(--pure-black);
    border: 1px solid var(--medium-gray);
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-past-event:hover {
    background: var(--primary-gold);
    color: var(--pure-black);
    border-color: var(--primary-gold);
    transform: translateY(-1px);
}

/* Boutons supplémentaires */
.btn-view-all, .btn-archive {
    padding: 1rem 2rem;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: var(--transition);
    display: inline-flex;
    align-items: center;
}

.btn-view-all {
    background: var(--primary-gold);
    color: var(--pure-black);
    border: 2px solid var(--primary-gold);
}

.btn-view-all:hover {
    background: var(--dark-gold);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(212, 175, 55, 0.3);
}

.btn-archive {
    background: transparent;
    color: var(--pure-black);
    border: 2px solid var(--medium-gray);
}

.btn-archive:hover {
    background: var(--medium-gray);
    color: var(--pure-white);
    transform: translateY(-2px);
}

/* Pagination Moderne */
.pagination-modern {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 1rem;
}

.page-nav, .page-number {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: var(--transition);
}

.page-nav {
    background: var(--light-gray);
    color: var(--medium-gray);
    border: 1px solid var(--light-gray);
}

.page-nav:hover:not(.disabled) {
    background: var(--primary-gold);
    color: var(--pure-black);
    border-color: var(--primary-gold);
}

.page-nav.disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.page-number {
    background: var(--light-gray);
    color: var(--medium-gray);
    font-weight: 600;
    border: 1px solid var(--light-gray);
}

.page-number.active {
    background: var(--primary-gold);
    color: var(--pure-black);
    border-color: var(--primary-gold);
}

.page-number:hover:not(.active) {
    background: var(--medium-gray);
    color: var(--pure-white);
    border-color: var(--medium-gray);
}

.page-numbers {
    display: flex;
    gap: 0.5rem;
}

/* Responsive */
@media (max-width: 768px) {
    .perspectives-hero-title {
        font-size: 2.5rem;
    }
    
    .btn-hero-primary, .btn-hero-secondary {
        width: 100%;
        margin-bottom: 1rem;
    }
    
    .event-stats-modern {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .past-event-footer {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .btn-past-event {
        justify-content: center;
    }
    
    .perspectives-hero-modern {
        min-height: 60vh;
        padding: 3rem 0;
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

<script>
// Animation des barres de progression
document.addEventListener('DOMContentLoaded', function() {
    const progressBars = document.querySelectorAll('.progress-bar-modern');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const progressBar = entry.target;
                const width = progressBar.style.width;
                progressBar.style.width = '0%';
                
                setTimeout(() => {
                    progressBar.style.transition = 'width 1.5s ease';
                    progressBar.style.width = width;
                }, 300);
                
                observer.unobserve(progressBar);
            }
        });
    }, { threshold: 0.5 });
    
    progressBars.forEach(bar => observer.observe(bar));
});

// Animation des cartes au scroll
const cardObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('fade-in-up');
        }
    });
}, { threshold: 0.1 });

document.querySelectorAll('.vision-card-modern, .event-card-modern, .past-event-card-modern').forEach(card => {
    cardObserver.observe(card);
});
</script>