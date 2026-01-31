<?php
require_once __DIR__ . '/../includes/lang.php';
?>

<!-- Hero Section pour Objectifs -->
<section class="page-hero-section">
    <div class="container">
        <div class="hero-content">
            <h1 class="page-hero-title"><?php echo Translation::get('objectifs_hero_title'); ?></h1>
            <p class="page-hero-subtitle"><?php echo Translation::get('objectifs_hero_subtitle'); ?></p>
            <div class="hero-cta">
                <a href="#objectifs" class="btn btn-gold btn-lg">
                    <i class="fas fa-arrow-down me-2"></i>
                    Découvrir nos objectifs
                </a>
            </div>
        </div>
    </div>
    <!-- Image d'arrière-plan hero -->
    <div class="hero-background-image">
        <img src="/assets/images/tradition.jpg" alt="<?php echo Translation::get('objectifs_hero_image_alt'); ?>" class="hero-bg-img">
        <div class="hero-overlay"></div>
    </div>
    <div class="hero-wave">
        <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="shape-fill"></path>
        </svg>
    </div>
</section>

<div class="section" id="objectifs">
    <div class="container">
        <!-- Section : Nos objectifs stratégiques -->
        <section class="mb-6">
            <div class="section-header text-center">
                <span class="section-badge">Notre Mission</span>
                <h2 class="section-title-main"><?php echo Translation::get('objectifs_main_title'); ?></h2>
                <p class="section-subtitle"><?php echo Translation::get('objectifs_main_subtitle'); ?></p>
                <div class="section-divider"></div>
            </div>
            
            <div class="row align-items-stretch g-5">
                <!-- Image à gauche avec effet -->
                <div class="col-lg-6">
                    <div class="modern-image-frame">
                        <div class="image-shape"></div>
                        <img src="/assets/images/culture.jpg" alt="<?php echo Translation::get('objectifs_image_alt'); ?>" class="img-fluid">
                        <div class="image-overlay"></div>
                    </div>
                </div>
                
                <!-- Cartes en colonne verticale modernisées -->
                <div class="col-lg-6">
                    <div class="objectifs-cards-container">
                        <!-- Carte 1 -->
                        <div class="modern-card card-hover">
                            <div class="card-icon-wrapper">
                                <i class="fas fa-bullseye"></i>
                            </div>
                            <div class="card-content">
                                <h4 class="card-title"><?php echo Translation::get('objectif_1_title'); ?></h4>
                                <p class="card-text">
                                    <?php echo Translation::get('objectif_1_text'); ?>
                                </p>
                                <div class="card-progress">
                                    <div class="progress-bar" style="width: 85%"></div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Carte 2 -->
                        <div class="modern-card card-hover">
                            <div class="card-icon-wrapper">
                                <i class="fas fa-project-diagram"></i>
                            </div>
                            <div class="card-content">
                                <h4 class="card-title"><?php echo Translation::get('objectif_2_title'); ?></h4>
                                <p class="card-text">
                                    <?php echo Translation::get('objectif_2_text'); ?>
                                </p>
                                <div class="card-progress">
                                    <div class="progress-bar" style="width: 70%"></div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Carte 3 -->
                        <div class="modern-card card-hover">
                            <div class="card-icon-wrapper">
                                <i class="fas fa-tree"></i>
                            </div>
                            <div class="card-content">
                                <h4 class="card-title"><?php echo Translation::get('objectif_3_title'); ?></h4>
                                <p class="card-text">
                                    <?php echo Translation::get('objectif_3_text'); ?>
                                </p>
                                <div class="card-progress">
                                    <div class="progress-bar" style="width: 90%"></div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Carte 4 -->
                        <div class="modern-card card-hover">
                            <div class="card-icon-wrapper">
                                <i class="fas fa-briefcase"></i>
                            </div>
                            <div class="card-content">
                                <h4 class="card-title"><?php echo Translation::get('objectif_4_title'); ?></h4>
                                <p class="card-text">
                                    <?php echo Translation::get('objectif_4_text'); ?>
                                </p>
                                <div class="card-progress">
                                    <div class="progress-bar" style="width: 65%"></div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Carte 5 -->
                        <div class="modern-card card-hover">
                            <div class="card-icon-wrapper">
                                <i class="fas fa-star"></i>
                            </div>
                            <div class="card-content">
                                <h4 class="card-title"><?php echo Translation::get('objectif_5_title'); ?></h4>
                                <p class="card-text">
                                    <?php echo Translation::get('objectif_5_text'); ?>
                                </p>
                                <div class="card-progress">
                                    <div class="progress-bar" style="width: 80%"></div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Carte 6 -->
                        <div class="modern-card card-hover">
                            <div class="card-icon-wrapper">
                                <i class="fas fa-heart"></i>
                            </div>
                            <div class="card-content">
                                <h4 class="card-title"><?php echo Translation::get('objectif_6_title'); ?></h4>
                                <p class="card-text">
                                    <?php echo Translation::get('objectif_6_text'); ?>
                                </p>
                                <div class="card-progress">
                                    <div class="progress-bar" style="width: 75%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section: Notre approche -->
        <section class="mb-6 section-light">
            <div class="container">
                <div class="section-header text-center">
                    <span class="section-badge">Méthodologie</span>
                    <h2 class="section-title-main"><?php echo Translation::get('approach_title'); ?></h2>
                    <p class="section-subtitle"><?php echo Translation::get('approach_subtitle'); ?></p>
                    <div class="section-divider"></div>
                </div>
                
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <div class="approach-steps">
                            <!-- Étape 1 -->
                            <div class="approach-step">
                                <div class="step-number">
                                    <span>1</span>
                                    <div class="step-connector"></div>
                                </div>
                                <div class="step-content">
                                    <h4><?php echo Translation::get('step_1_title'); ?></h4>
                                    <p><?php echo Translation::get('step_1_text'); ?></p>
                                    <div class="step-features">
                                        <span class="step-feature"><i class="fas fa-check-circle"></i> <?php echo Translation::get('step_1_feature_1'); ?></span>
                                        <span class="step-feature"><i class="fas fa-check-circle"></i> <?php echo Translation::get('step_1_feature_2'); ?></span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Étape 2 -->
                            <div class="approach-step">
                                <div class="step-number">
                                    <span>2</span>
                                    <div class="step-connector"></div>
                                </div>
                                <div class="step-content">
                                    <h4><?php echo Translation::get('step_2_title'); ?></h4>
                                    <p><?php echo Translation::get('step_2_text'); ?></p>
                                    <div class="step-features">
                                        <span class="step-feature"><i class="fas fa-check-circle"></i> <?php echo Translation::get('step_2_feature_1'); ?></span>
                                        <span class="step-feature"><i class="fas fa-check-circle"></i> <?php echo Translation::get('step_2_feature_2'); ?></span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Étape 3 -->
                            <div class="approach-step">
                                <div class="step-number">
                                    <span>3</span>
                                </div>
                                <div class="step-content">
                                    <h4><?php echo Translation::get('step_3_title'); ?></h4>
                                    <p><?php echo Translation::get('step_3_text'); ?></p>
                                    <div class="step-features">
                                        <span class="step-feature"><i class="fas fa-check-circle"></i> <?php echo Translation::get('step_3_feature_1'); ?></span>
                                        <span class="step-feature"><i class="fas fa-check-circle"></i> <?php echo Translation::get('step_3_feature_2'); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="modern-image-frame">
                            <div class="image-shape"></div>
                            <img src="https://images.unsplash.com/photo-1550684848-fac1c5b4e853?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80" alt="<?php echo Translation::get('approach_image_alt'); ?>" class="img-fluid">
                            <div class="image-overlay"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section: Domaines d'intervention -->
        <section class="mb-6">
            <div class="section-header text-center">
                <span class="section-badge">Expertises</span>
                <h2 class="section-title-main"><?php echo Translation::get('domains_title'); ?></h2>
                <p class="section-subtitle"><?php echo Translation::get('domains_subtitle'); ?></p>
                <div class="section-divider"></div>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="domain-card">
                        <div class="domain-icon">
                            <i class="fas fa-music"></i>
                        </div>
                        <div class="domain-content">
                            <h4><?php echo Translation::get('domain_1_title'); ?></h4>
                            <p><?php echo Translation::get('domain_1_text'); ?></p>
                            <ul class="domain-features">
                                <li><i class="fas fa-check"></i> <?php echo Translation::get('domain_1_feature_1'); ?></li>
                                <li><i class="fas fa-check"></i> <?php echo Translation::get('domain_1_feature_2'); ?></li>
                                <li><i class="fas fa-check"></i> <?php echo Translation::get('domain_1_feature_3'); ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="domain-card">
                        <div class="domain-icon">
                            <i class="fas fa-book"></i>
                        </div>
                        <div class="domain-content">
                            <h4><?php echo Translation::get('domain_2_title'); ?></h4>
                            <p><?php echo Translation::get('domain_2_text'); ?></p>
                            <ul class="domain-features">
                                <li><i class="fas fa-check"></i> <?php echo Translation::get('domain_2_feature_1'); ?></li>
                                <li><i class="fas fa-check"></i> <?php echo Translation::get('domain_2_feature_2'); ?></li>
                                <li><i class="fas fa-check"></i> <?php echo Translation::get('domain_2_feature_3'); ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="domain-card">
                        <div class="domain-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="domain-content">
                            <h4><?php echo Translation::get('domain_3_title'); ?></h4>
                            <p><?php echo Translation::get('domain_3_text'); ?></p>
                            <ul class="domain-features">
                                <li><i class="fas fa-check"></i> <?php echo Translation::get('domain_3_feature_1'); ?></li>
                                <li><i class="fas fa-check"></i> <?php echo Translation::get('domain_3_feature_2'); ?></li>
                                <li><i class="fas fa-check"></i> <?php echo Translation::get('domain_3_feature_3'); ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section: Témoignages -->
        <section class="mb-6 section-light">
            <div class="container">
                <div class="section-header text-center">
                    <span class="section-badge">Témoignages</span>
                    <h2 class="section-title-main"><?php echo Translation::get('testimonials_title'); ?></h2>
                    <p class="section-subtitle"><?php echo Translation::get('testimonials_subtitle'); ?></p>
                    <div class="section-divider"></div>
                </div>
                
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="testimonial-card">
                            <div class="testimonial-content">
                                <div class="quote-icon">
                                    <i class="fas fa-quote-left"></i>
                                </div>
                                <p class="testimonial-text"><?php echo Translation::get('testimonial_1_text'); ?></p>
                            </div>
                            <div class="testimonial-author">
                                <div class="author-avatar">
                                    <i class="fas fa-user-circle"></i>
                                </div>
                                <div class="author-info">
                                    <h5 class="author-name"><?php echo Translation::get('testimonial_1_name'); ?></h5>
                                    <p class="author-title"><?php echo Translation::get('testimonial_1_role'); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="testimonial-card">
                            <div class="testimonial-content">
                                <div class="quote-icon">
                                    <i class="fas fa-quote-left"></i>
                                </div>
                                <p class="testimonial-text"><?php echo Translation::get('testimonial_2_text'); ?></p>
                            </div>
                            <div class="testimonial-author">
                                <div class="author-avatar">
                                    <i class="fas fa-user-circle"></i>
                                </div>
                                <div class="author-info">
                                    <h5 class="author-name"><?php echo Translation::get('testimonial_2_name'); ?></h5>
                                    <p class="author-title"><?php echo Translation::get('testimonial_2_role'); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section: CTA -->
        <section class="mb-6">
            <div class="cta-section">
                <div class="cta-background">
                    <div class="cta-shape cta-shape-1"></div>
                    <div class="cta-shape cta-shape-2"></div>
                </div>
                <div class="cta-content text-center">
                    <h2 class="cta-title"><?php echo Translation::get('cta_title'); ?></h2>
                    <p class="cta-subtitle"><?php echo Translation::get('cta_subtitle'); ?></p>
                    <div class="cta-buttons">
                        <a href="?page=dons" class="btn btn-gold btn-lg cta-btn">
                            <i class="fas fa-gift me-2"></i>
                            <?php echo Translation::get('cta_button_donate'); ?>
                        </a>
                        <a href="?page=nous-soutenir" class="btn btn-white btn-lg cta-btn">
                            <i class="fas fa-heart me-2"></i>
                            <?php echo Translation::get('cta_button_volunteer'); ?>
                        </a>
                        <a href="?page=contact" class="btn btn-outline-white btn-lg cta-btn">
                            <i class="fas fa-envelope me-2"></i>
                            <?php echo Translation::get('cta_button_contact'); ?>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<style>
/* Variables de la charte graphique Or, Noir, Gris, Blanc */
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
}

.btn-gold:hover {
    background: linear-gradient(135deg, var(--gold-dark), var(--gold-color));
    color: var(--black-color);
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

.btn-white {
    background: var(--white-color);
    color: var(--black-color);
    border: 2px solid var(--white-color);
}

.btn-white:hover {
    background: transparent;
    color: var(--white-color);
    transform: translateY(-2px);
}

.btn-outline-white {
    background: transparent;
    color: var(--white-color);
    border: 2px solid var(--white-color);
}

.btn-outline-white:hover {
    background: var(--white-color);
    color: var(--black-color);
    transform: translateY(-2px);
}

/* Hero Section */
/* Hero Background Image */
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
    filter: brightness(0.7); /* Réduit moins la luminosité pour plus de visibilité */
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(
        135deg, 
        rgba(0, 0, 0, 0.4) 0%,     /* Overlay plus léger */
        rgba(26, 26, 26, 0.3) 50%, 
        rgba(212, 175, 55, 0.15) 100%
    );
    z-index: 2;
}

/* Ajustement du contenu hero pour qu'il soit au-dessus de l'image */
.hero-content {
    text-align: center;
    position: relative;
    z-index: 3;
}

/* Ajustement de la wave pour qu'elle soit au-dessus de l'image */
.hero-wave {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    overflow: hidden;
    line-height: 0;
    z-index: 2;
}

/* Amélioration de la visibilité du texte sur l'image */
.page-hero-title {
    font-family: 'Inter', sans-serif;
    font-size: clamp(3rem, 6vw, 5rem);
    line-height: 1.1;
    color: var(--white-color);
    margin-bottom: 1.5rem;
    font-weight: 800;
    text-shadow: 2px 2px 8px rgba(0,0,0,0.7); /* Ombre plus prononcée */
}

.page-hero-subtitle {
    font-size: 1.5rem;
    color: var(--gold-light);
    max-width: 700px;
    margin: 0 auto 2.5rem;
    line-height: 1.6;
    font-weight: 400;
    text-shadow: 1px 1px 4px rgba(0,0,0,0.6); /* Ombre pour le sous-titre */
}

.page-hero-section {
    background: linear-gradient(135deg, var(--black-color) 0%, var(--black-light) 100%);
    height: 80vh;
    min-height: 600px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    margin-top: 0;
    padding-top: 120px;
    margin-bottom: 0;
    overflow: hidden;
}

.hero-content {
    text-align: center;
    position: relative;
    z-index: 2;
}

.page-hero-title {
    font-family: 'Inter', sans-serif;
    font-size: clamp(3rem, 6vw, 5rem);
    line-height: 1.1;
    color: var(--white-color);
    margin-bottom: 1.5rem;
    font-weight: 800;
    text-shadow: 2px 2px 12px rgba(0,0,0,0.5);
}

.page-hero-subtitle {
    font-size: 1.5rem;
    color: var(--gold-light);
    max-width: 700px;
    margin: 0 auto 2.5rem;
    line-height: 1.6;
    font-weight: 400;
}

.hero-cta .btn {
    padding: 1rem 2.5rem;
    font-weight: 600;
    border-radius: var(--radius-lg);
    transition: var(--transition);
}

.hero-wave {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    overflow: hidden;
    line-height: 0;
}

.hero-wave svg {
    position: relative;
    display: block;
    width: calc(100% + 1.3px);
    height: 80px;
}

.hero-wave .shape-fill {
    fill: var(--white-color);
}

/* Badges de section */
.section-badge {
    display: inline-block;
    background: linear-gradient(135deg, var(--gold-color), var(--gold-light));
    color: var(--black-color);
    padding: 0.5rem 1.5rem;
    border-radius: 50px;
    font-weight: 700;
    font-size: 0.9rem;
    margin-bottom: 1rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: 2px solid var(--gold-color);
}

/* En-têtes de section */
.section-header {
    margin-bottom: 4rem;
}

.section-title-main {
    font-family: 'Inter', sans-serif;
    font-size: 3rem;
    font-weight: 800;
    color: var(--black-color);
    margin-bottom: 1rem;
}

.section-subtitle {
    font-size: 1.3rem;
    color: var(--gray-medium);
    max-width: 600px;
    margin: 0 auto;
    line-height: 1.6;
}

.section-divider {
    width: 80px;
    height: 4px;
    background: linear-gradient(135deg, var(--gold-color), var(--gold-dark));
    margin: 2rem auto;
    border-radius: 2px;
}

/* Cartes modernisées */
.objectifs-cards-container {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.modern-card {
    background: var(--white-color);
    border-radius: var(--radius-lg);
    padding: 2rem;
    box-shadow: var(--shadow-md);
    border: 2px solid var(--gray-very-light);
    transition: var(--transition);
    display: flex;
    align-items: flex-start;
    gap: 1.5rem;
    position: relative;
    overflow: hidden;
}

.modern-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    background: linear-gradient(135deg, var(--gold-color), var(--gold-dark));
    transition: var(--transition);
}

.modern-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-xl);
    border-color: var(--gold-color);
}

.modern-card:hover::before {
    width: 6px;
}

.card-hover:hover .card-icon-wrapper {
    background: linear-gradient(135deg, var(--gold-color), var(--gold-dark));
    color: var(--black-color);
    transform: scale(1.1) rotate(5deg);
}

.card-icon-wrapper {
    width: 70px;
    height: 70px;
    background: var(--gray-very-light);
    border-radius: var(--radius-lg);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
    color: var(--gold-color);
    transition: var(--transition);
    flex-shrink: 0;
    border: 2px solid var(--gray-light);
}

.card-content {
    flex: 1;
}

.card-title {
    font-family: 'Inter', sans-serif;
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--black-color);
    margin-bottom: 0.75rem;
    line-height: 1.4;
}

.card-text {
    color: var(--gray-dark);
    line-height: 1.6;
    margin-bottom: 1.5rem;
}

.card-progress {
    background: var(--gray-very-light);
    border-radius: 10px;
    height: 6px;
    overflow: hidden;
}

.progress-bar {
    background: linear-gradient(135deg, var(--gold-color), var(--gold-dark));
    height: 100%;
    border-radius: 10px;
    transition: width 1.5s ease-in-out;
}

/* Cadres d'image modernes */
.modern-image-frame {
    position: relative;
    border-radius: var(--radius-xl);
    overflow: hidden;
    box-shadow: var(--shadow-lg);
    border: 3px solid var(--gray-very-light);
}

.modern-image-frame img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: var(--transition);
}

.modern-image-frame:hover img {
    transform: scale(1.05);
}

.image-shape {
    position: absolute;
    top: -20px;
    right: -20px;
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, var(--gold-color), transparent);
    border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
    z-index: 1;
}

.image-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(45deg, rgba(212, 175, 55, 0.1), transparent);
    opacity: 0;
    transition: var(--transition);
}

.modern-image-frame:hover .image-overlay {
    opacity: 1;
}

/* Étapes de l'approche */
.approach-steps {
    display: flex;
    flex-direction: column;
    gap: 2.5rem;
}

.approach-step {
    display: flex;
    align-items: flex-start;
    gap: 2rem;
    padding: 2rem;
    background: var(--white-color);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
    transition: var(--transition);
    position: relative;
    border: 2px solid var(--gray-very-light);
}

.approach-step:hover {
    transform: translateX(10px);
    box-shadow: var(--shadow-lg);
    border-color: var(--gold-color);
}

.step-number {
    position: relative;
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, var(--gold-color), var(--gold-dark));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--black-color);
    font-weight: 800;
    font-size: 1.5rem;
    flex-shrink: 0;
    border: 4px solid var(--white-color);
    box-shadow: var(--shadow-md);
}

.step-connector {
    position: absolute;
    top: 100%;
    left: 50%;
    transform: translateX(-50%);
    width: 2px;
    height: 2.5rem;
    background: linear-gradient(to bottom, var(--gold-color), transparent);
}

.step-content h4 {
    font-family: 'Inter', sans-serif;
    color: var(--black-color);
    margin-bottom: 0.75rem;
    font-size: 1.4rem;
    font-weight: 700;
}

.step-content p {
    color: var(--gray-dark);
    margin-bottom: 1.5rem;
    line-height: 1.6;
}

.step-features {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
}

.step-feature {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background: var(--gray-very-light);
    padding: 0.75rem 1.25rem;
    border-radius: var(--radius-md);
    font-size: 0.95rem;
    color: var(--gray-dark);
    border: 1px solid var(--gray-light);
    font-weight: 500;
}

.step-feature i {
    color: var(--gold-color);
}

/* Cartes de domaines */
.domain-card {
    background: var(--white-color);
    border-radius: var(--radius-xl);
    padding: 3rem 2rem;
    text-align: center;
    box-shadow: var(--shadow-md);
    border: 2px solid var(--gray-very-light);
    transition: var(--transition);
    height: 100%;
    position: relative;
    overflow: hidden;
}

.domain-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(135deg, var(--gold-color), var(--gold-dark));
}

.domain-card:hover {
    transform: translateY(-10px);
    box-shadow: var(--shadow-xl);
    border-color: var(--gold-color);
}

.domain-icon {
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, var(--gold-color), var(--gold-dark));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 2rem;
    color: var(--black-color);
    font-size: 2.5rem;
    transition: var(--transition);
    border: 4px solid var(--white-color);
    box-shadow: var(--shadow-lg);
}

.domain-card:hover .domain-icon {
    transform: scale(1.1) rotate(10deg);
}

.domain-content h4 {
    font-family: 'Inter', sans-serif;
    color: var(--black-color);
    margin-bottom: 1rem;
    font-size: 1.5rem;
    font-weight: 700;
}

.domain-content p {
    color: var(--gray-dark);
    margin-bottom: 2rem;
    line-height: 1.6;
    font-size: 1.1rem;
}

.domain-features {
    list-style: none;
    padding: 0;
    margin: 0;
    text-align: left;
}

.domain-features li {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1rem;
    color: var(--gray-dark);
    font-size: 1rem;
    font-weight: 500;
}

.domain-features i {
    color: var(--gold-color);
    font-size: 1rem;
}

/* Cartes de témoignages */
.testimonial-card {
    background: var(--white-color);
    border-radius: var(--radius-xl);
    padding: 3rem;
    box-shadow: var(--shadow-lg);
    border: 2px solid var(--gray-very-light);
    transition: var(--transition);
    height: 100%;
    position: relative;
}

.testimonial-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-xl);
    border-color: var(--gold-color);
}

.quote-icon {
    font-size: 4rem;
    color: var(--gold-color);
    opacity: 0.2;
    margin-bottom: 1.5rem;
}

.testimonial-text {
    font-size: 1.2rem;
    line-height: 1.7;
    color: var(--gray-dark);
    font-style: italic;
    margin-bottom: 2.5rem;
    position: relative;
}

.testimonial-author {
    display: flex;
    align-items: center;
    gap: 1.5rem;
}

.author-avatar {
    width: 80px;
    height: 80px;
    background: var(--gray-very-light);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: var(--gold-color);
    flex-shrink: 0;
    border: 3px solid var(--gray-light);
}

.author-info h5 {
    color: var(--black-color);
    margin-bottom: 0.5rem;
    font-size: 1.3rem;
    font-weight: 700;
}

.author-info p {
    color: var(--gray-medium);
    margin: 0;
    font-size: 1rem;
}

/* Section CTA */
.cta-section {
    background: linear-gradient(135deg, var(--black-color) 0%, var(--black-light) 100%);
    border-radius: var(--radius-xl);
    padding: 5rem 2rem;
    text-align: center;
    position: relative;
    overflow: hidden;
    border: 3px solid var(--gold-color);
}

.cta-background {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    overflow: hidden;
}

.cta-shape {
    position: absolute;
    border-radius: 50%;
    background: rgba(212, 175, 55, 0.1);
}

.cta-shape-1 {
    width: 200px;
    height: 200px;
    top: -50px;
    right: -50px;
}

.cta-shape-2 {
    width: 150px;
    height: 150px;
    bottom: -30px;
    left: -30px;
}

.cta-content {
    position: relative;
    z-index: 2;
}

.cta-title {
    color: var(--white-color);
    font-size: 3rem;
    margin-bottom: 1.5rem;
    font-weight: 800;
}

.cta-subtitle {
    color: var(--gold-light);
    font-size: 1.3rem;
    margin-bottom: 3rem;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.6;
}

.cta-buttons {
    display: flex;
    gap: 1.5rem;
    justify-content: center;
    flex-wrap: wrap;
}

.cta-btn {
    padding: 1.25rem 2.5rem;
    font-weight: 600;
    text-decoration: none;
    border-radius: var(--radius-lg);
    transition: var(--transition);
    border: 2px solid transparent;
    font-size: 1.1rem;
}

.cta-btn:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-lg);
}

/* Sections light */
.section-light {
    background: var(--gray-very-light);
    padding: 5rem 0;
    margin: 0 -2rem;
    border-radius: var(--radius-xl);
}

/* Responsive */
@media (max-width: 768px) {
    .page-hero-section {
        height: 70vh;
        min-height: 500px;
        padding-top: 100px;
    }
    
    .page-hero-title {
        font-size: 2.5rem;
    }
    
    .page-hero-subtitle {
        font-size: 1.2rem;
    }
    
    .section-title-main {
        font-size: 2.2rem;
    }
    
    .modern-card {
        flex-direction: column;
        text-align: center;
        padding: 1.5rem;
    }
    
    .card-icon-wrapper {
        margin: 0 auto;
    }
    
    .approach-step {
        flex-direction: column;
        text-align: center;
        gap: 1.5rem;
    }
    
    .step-number {
        margin: 0 auto;
    }
    
    .step-connector {
        display: none;
    }
    
    .cta-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .cta-buttons .cta-btn {
        width: 100%;
        max-width: 300px;
    }
    
    .cta-title {
        font-size: 2.2rem;
    }
}

@media (max-width: 576px) {
    .page-hero-section {
        height: 60vh;
        min-height: 400px;
    }
    
    .cta-section {
        padding: 3rem 1.5rem;
    }
    
    .testimonial-card {
        padding: 2rem 1.5rem;
    }
    
    .domain-card {
        padding: 2rem 1.5rem;
    }
}
</style>

<script>
// Animation au défilement améliorée
document.addEventListener('DOMContentLoaded', function() {
    const animatedElements = document.querySelectorAll('.modern-card, .approach-step, .domain-card, .testimonial-card');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                
                // Animation des barres de progression
                const progressBar = entry.target.querySelector('.progress-bar');
                if (progressBar) {
                    const width = progressBar.style.width;
                    progressBar.style.width = '0';
                    setTimeout(() => {
                        progressBar.style.width = width;
                    }, 300);
                }
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });
    
    animatedElements.forEach(element => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(30px)';
        element.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(element);
    });
    
    // Animation des formes flottantes
    const shapes = document.querySelectorAll('.cta-shape');
    shapes.forEach((shape, index) => {
        shape.style.animation = `float ${3 + index}s ease-in-out infinite`;
    });
});

// Keyframes pour l'animation flottante
const style = document.createElement('style');
style.textContent = `
    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(180deg); }
    }
`;
document.head.appendChild(style);
</script>