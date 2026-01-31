<?php
require_once __DIR__ . '/../includes/lang.php';
?>

<!-- Hero Section -->
<section class="page-hero-section">
    <div class="container">
        <h1 class="page-hero-title"><?php echo Translation::get('privacy_title'); ?></h1>
        <p class="page-hero-subtitle"><?php echo Translation::get('privacy_subtitle'); ?></p>
    </div>
</section>

<div class="section">
    <div class="container">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <!-- Introduction -->
                <div class="privacy-section mb-5">
                    <div class="privacy-card">
                        <div class="privacy-content">
                            <p class="lead"><?php echo Translation::get('privacy_intro'); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Collecte des données -->
                <div class="privacy-section mb-5">
                    <h2 class="privacy-section-title"><?php echo Translation::get('privacy_collection_title'); ?></h2>
                    <div class="privacy-card">
                        <div class="privacy-content">
                            <h4><?php echo Translation::get('privacy_collection_subtitle'); ?></h4>
                            <p><?php echo Translation::get('privacy_collection_text_1'); ?></p>
                            <p><?php echo Translation::get('privacy_collection_text_2'); ?></p>
                            
                            <div class="data-types mt-4">
                                <h5><?php echo Translation::get('privacy_data_types'); ?></h5>
                                <ul class="privacy-list">
                                    <li><i class="bi bi-check-circle text-primary me-2"></i> <?php echo Translation::get('privacy_data_type_1'); ?></li>
                                    <li><i class="bi bi-check-circle text-primary me-2"></i> <?php echo Translation::get('privacy_data_type_2'); ?></li>
                                    <li><i class="bi bi-check-circle text-primary me-2"></i> <?php echo Translation::get('privacy_data_type_3'); ?></li>
                                    <li><i class="bi bi-check-circle text-primary me-2"></i> <?php echo Translation::get('privacy_data_type_4'); ?></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Utilisation des données -->
                <div class="privacy-section mb-5">
                    <h2 class="privacy-section-title"><?php echo Translation::get('privacy_usage_title'); ?></h2>
                    <div class="privacy-card">
                        <div class="privacy-content">
                            <p><?php echo Translation::get('privacy_usage_text_1'); ?></p>
                            
                            <div class="usage-purposes mt-4">
                                <h5><?php echo Translation::get('privacy_usage_purposes'); ?></h5>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <div class="purpose-item">
                                            <div class="purpose-icon">
                                                <i class="bi bi-envelope"></i>
                                            </div>
                                            <div class="purpose-content">
                                                <h6><?php echo Translation::get('privacy_purpose_1_title'); ?></h6>
                                                <p><?php echo Translation::get('privacy_purpose_1_text'); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="purpose-item">
                                            <div class="purpose-icon">
                                                <i class="bi bi-graph-up"></i>
                                            </div>
                                            <div class="purpose-content">
                                                <h6><?php echo Translation::get('privacy_purpose_2_title'); ?></h6>
                                                <p><?php echo Translation::get('privacy_purpose_2_text'); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="purpose-item">
                                            <div class="purpose-icon">
                                                <i class="bi bi-megaphone"></i>
                                            </div>
                                            <div class="purpose-content">
                                                <h6><?php echo Translation::get('privacy_purpose_3_title'); ?></h6>
                                                <p><?php echo Translation::get('privacy_purpose_3_text'); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="purpose-item">
                                            <div class="purpose-icon">
                                                <i class="bi bi-shield-check"></i>
                                            </div>
                                            <div class="purpose-content">
                                                <h6><?php echo Translation::get('privacy_purpose_4_title'); ?></h6>
                                                <p><?php echo Translation::get('privacy_purpose_4_text'); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Partage des données -->
                <div class="privacy-section mb-5">
                    <h2 class="privacy-section-title"><?php echo Translation::get('privacy_sharing_title'); ?></h2>
                    <div class="privacy-card">
                        <div class="privacy-content">
                            <p><?php echo Translation::get('privacy_sharing_text_1'); ?></p>
                            <p><?php echo Translation::get('privacy_sharing_text_2'); ?></p>
                            
                            <div class="sharing-partners mt-4">
                                <h5><?php echo Translation::get('privacy_sharing_partners'); ?></h5>
                                <ul class="privacy-list">
                                    <li><i class="bi bi-building me-2"></i> <?php echo Translation::get('privacy_partner_1'); ?></li>
                                    <li><i class="bi bi-tools me-2"></i> <?php echo Translation::get('privacy_partner_2'); ?></li>
                                    <li><i class="bi bi-shield me-2"></i> <?php echo Translation::get('privacy_partner_3'); ?></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Vos droits -->
                <div class="privacy-section mb-5">
                    <h2 class="privacy-section-title"><?php echo Translation::get('privacy_rights_title'); ?></h2>
                    <div class="privacy-card">
                        <div class="privacy-content">
                            <p><?php echo Translation::get('privacy_rights_text'); ?></p>
                            
                            <div class="rights-grid mt-4">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <div class="right-item">
                                            <div class="right-icon">
                                                <i class="bi bi-eye"></i>
                                            </div>
                                            <div class="right-content">
                                                <h6><?php echo Translation::get('privacy_right_1_title'); ?></h6>
                                                <p><?php echo Translation::get('privacy_right_1_text'); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="right-item">
                                            <div class="right-icon">
                                                <i class="bi bi-pencil"></i>
                                            </div>
                                            <div class="right-content">
                                                <h6><?php echo Translation::get('privacy_right_2_title'); ?></h6>
                                                <p><?php echo Translation::get('privacy_right_2_text'); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="right-item">
                                            <div class="right-icon">
                                                <i class="bi bi-trash"></i>
                                            </div>
                                            <div class="right-content">
                                                <h6><?php echo Translation::get('privacy_right_3_title'); ?></h6>
                                                <p><?php echo Translation::get('privacy_right_3_text'); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="right-item">
                                            <div class="right-icon">
                                                <i class="bi bi-download"></i>
                                            </div>
                                            <div class="right-content">
                                                <h6><?php echo Translation::get('privacy_right_4_title'); ?></h6>
                                                <p><?php echo Translation::get('privacy_right_4_text'); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact DPO -->
                <div class="privacy-section">
                    <h2 class="privacy-section-title"><?php echo Translation::get('privacy_contact_title'); ?></h2>
                    <div class="privacy-card">
                        <div class="privacy-content text-center">
                            <div class="contact-icon mb-3">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <h4><?php echo Translation::get('privacy_contact_subtitle'); ?></h4>
                            <p><?php echo Translation::get('privacy_contact_text'); ?></p>
                            <div class="contact-info mt-4">
                                <p><strong>Email:</strong> <?php echo CONTACT_EMAIL; ?></p>
                                <p><strong><?php echo Translation::get('privacy_contact_response'); ?></strong></p>
                            </div>
                            <div class="mt-4">
                                <a href="?page=contact" class="btn btn-primary me-3">
                                    <i class="bi bi-envelope me-2"></i>
                                    <?php echo Translation::get('privacy_contact_button'); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.page-hero-section {
    background: url('https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80') no-repeat center center/cover;
    height: 50vh;
    min-height: 400px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    margin-top: 0;
    padding-top: 140px;
    margin-bottom: 0;
}

.page-hero-title {
    font-family: var(--font-title);
    font-size: clamp(2rem, 4vw, 3.5rem);
    line-height: 1.2;
    color: var(--color-white);
    text-align: center;
    margin-bottom: 1rem;
    font-weight: 700;
    text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.3);
}

.page-hero-subtitle {
    font-size: 1.2rem;
    color: rgba(255, 255, 255, 0.95);
    text-align: center;
    max-width: 600px;
    margin: 0 auto;
    line-height: 1.6;
    text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.3);
}

.privacy-section {
    margin-top: 40px;
    padding: 60px 0;
}

.privacy-section-title {
    font-family: var(--font-title);
    color: var(--color-primary);
    font-size: 1.8rem;
    margin-bottom: 1.5rem;
    padding-bottom: 0.5rem;
    border-bottom: 3px solid var(--color-primary);
}

.privacy-card {
    background: var(--color-white);
    border-radius: var(--radius-lg);
    padding: 2.5rem;
    box-shadow: var(--shadow-md);
    border: 2px solid var(--color-border);
    transition: var(--transition);
}

.privacy-card:hover {
    box-shadow: var(--shadow-lg);
    border-color: var(--color-primary);
}

.privacy-content .lead {
    font-size: 1.2rem;
    color: var(--color-text);
    line-height: 1.7;
}

.privacy-list {
    list-style: none;
    padding: 0;
    margin: 1rem 0;
}

.privacy-list li {
    padding: 0.5rem 0;
    color: var(--color-text);
}

.purpose-item, .right-item {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    padding: 1.5rem;
    background: var(--color-surface);
    border-radius: var(--radius-lg);
    margin-bottom: 1rem;
    border: 1px solid var(--color-border);
}

.purpose-icon, .right-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, var(--color-primary), var(--color-accent));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--color-white);
    font-size: 1.2rem;
    flex-shrink: 0;
}

.purpose-content h6, .right-content h6 {
    color: var(--color-dark);
    margin-bottom: 0.5rem;
    font-size: 1.1rem;
}

.purpose-content p, .right-content p {
    color: var(--color-text);
    margin: 0;
    font-size: 0.95rem;
    line-height: 1.5;
}

.contact-icon {
    font-size: 4rem;
    color: var(--color-primary);
    opacity: 0.8;
}

.contact-info {
    background: var(--color-surface);
    padding: 1.5rem;
    border-radius: var(--radius-lg);
    border: 1px solid var(--color-border);
}

@media (max-width: 768px) {
    .page-hero-section {
        height: 40vh;
        min-height: 300px;
        padding-top: 120px;
    }
    
    .privacy-card {
        padding: 2rem 1.5rem;
    }
    
    .purpose-item, .right-item {
        flex-direction: column;
        text-align: center;
    }
    
    .purpose-icon, .right-icon {
        margin: 0 auto;
    }
}

/* Correction de l'affichage de la colonne contact */
.contact-info {
    color: var(--color-dark) !important;
}

.contact-item {
    color: var(--color-dark) !important;
}

.contact-item a,
.contact-item span {
    color: var(--color-dark) !important;
    text-decoration: none;
}

.contact-item a:hover {
    color: var(--color-primary) !important;
    text-decoration: underline;
}

.contact-item i {
    color: var(--color-primary) !important;
}

/* Assurer la visibilité du texte */
.footer-section h5,
.footer-links a,
.contact-info,
.social-links h5 {
    color: var(--color-dark) !important;
}

.footer-links a:hover {
    color: var(--color-primary) !important;
}

/* Correction spécifique pour la page confidentialite */
.page-confidentialite .main-footer,
.page-confidentialite .footer-section,
.page-confidentialite .contact-info,
.page-confidentialite .contact-item,
.page-confidentialite .contact-item a,
.page-confidentialite .contact-item span {
    color: var(--color-dark) !important;
}
</style>