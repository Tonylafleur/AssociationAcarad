<?php
require_once __DIR__ . '/../includes/lang.php';
?>

<!-- Hero Section -->
<section class="page-hero-section">
    <div class="container">
        <h1 class="page-hero-title"><?php echo Translation::get('legal_title'); ?></h1>
        <p class="page-hero-subtitle"><?php echo Translation::get('legal_subtitle'); ?></p>
    </div>
</section>

<div class="section">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <!-- Informations de l'association -->
                <div class="legal-section mb-5">
                    <h2 class="legal-section-title"><?php echo Translation::get('legal_association_info'); ?></h2>
                    <div class="legal-card">
                        <div class="legal-content">
                            <h4><?php echo Translation::get('legal_association_name'); ?></h4>
                            <p><strong><?php echo Translation::get('legal_name'); ?>:</strong> <?php echo Translation::get('site_name'); ?> (ACARAD)</p>
                            <p><strong><?php echo Translation::get('legal_legal_form'); ?>:</strong> <?php echo Translation::get('legal_association_type'); ?></p>
                            <p><strong><?php echo Translation::get('legal_rcs'); ?>:</strong> En cours d'immatriculation</p>
                            <p><strong><?php echo Translation::get('legal_siret'); ?>:</strong> En cours d'obtention</p>
                            <p><strong><?php echo Translation::get('legal_ape'); ?>:</strong> 9499Z - Autres organisations fonctionnant par adhésion volontaire</p>
                        </div>
                    </div>
                </div>

                <!-- Siège social -->
                <div class="legal-section mb-5">
                    <h2 class="legal-section-title"><?php echo Translation::get('legal_headquarters'); ?></h2>
                    <div class="legal-card">
                        <div class="legal-content">
                            <p><strong><?php echo Translation::get('legal_address'); ?>:</strong> Cameroun, Afrique Centrale</p>
                            <p><strong><?php echo Translation::get('legal_email'); ?>:</strong> <?php echo CONTACT_EMAIL; ?></p>
                            <p><strong><?php echo Translation::get('legal_phone'); ?>:</strong> +237 672 651 959</p>
                        </div>
                    </div>
                </div>

                <!-- Directeur de publication -->
                <div class="legal-section mb-5">
                    <h2 class="legal-section-title"><?php echo Translation::get('legal_publication_director'); ?></h2>
                    <div class="legal-card">
                        <div class="legal-content">
                            <p>Mme Teferet Tchoffa</p>
                            <p><?php echo Translation::get('legal_president'); ?> <?php echo Translation::get('site_name'); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Hébergement -->
                <div class="legal-section mb-5">
                    <h2 class="legal-section-title"><?php echo Translation::get('legal_hosting'); ?></h2>
                    <div class="legal-card">
                        <div class="legal-content">
                            <h4>XAMPP - Développement Local</h4>
                            <p><strong><?php echo Translation::get('legal_address'); ?>:</strong> Serveur de développement local</p>
                            <p><strong>Version:</strong> XAMPP 8.2.4</p>
                            <p><strong>Environnement:</strong> Développement</p>
                        </div>
                    </div>
                </div>

                <!-- Propriété intellectuelle -->
                <div class="legal-section mb-5">
                    <h2 class="legal-section-title"><?php echo Translation::get('legal_intellectual_property'); ?></h2>
                    <div class="legal-card">
                        <div class="legal-content">
                            <p><?php echo Translation::get('legal_intellectual_text_1'); ?></p>
                            <p><?php echo Translation::get('legal_intellectual_text_2'); ?></p>
                            <p><?php echo Translation::get('legal_intellectual_text_3'); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Protection des données -->
                <div class="legal-section mb-5">
                    <h2 class="legal-section-title"><?php echo Translation::get('legal_data_protection'); ?></h2>
                    <div class="legal-card">
                        <div class="legal-content">
                            <p><?php echo Translation::get('legal_data_text_1'); ?></p>
                            <p><?php echo Translation::get('legal_data_text_2'); ?></p>
                            <p><?php echo Translation::get('legal_data_text_3'); ?></p>
                            <p><?php echo Translation::get('legal_data_text_4'); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Cookies -->
                <div class="legal-section mb-5">
                    <h2 class="legal-section-title"><?php echo Translation::get('legal_cookies'); ?></h2>
                    <div class="legal-card">
                        <div class="legal-content">
                            <p><?php echo Translation::get('legal_cookies_text_1'); ?></p>
                            <p><?php echo Translation::get('legal_cookies_text_2'); ?></p>
                            <p><?php echo Translation::get('legal_cookies_text_3'); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Contact juridique -->
                <div class="legal-section">
                    <h2 class="legal-section-title"><?php echo Translation::get('legal_contact'); ?></h2>
                    <div class="legal-card">
                        <div class="legal-content">
                            <p><?php echo Translation::get('legal_contact_text'); ?></p>
                            <div class="text-center mt-4">
                                <a href="?page=contact" class="btn btn-primary">
                                    <i class="bi bi-envelope me-2"></i>
                                    <?php echo Translation::get('legal_contact_button'); ?>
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
    background: linear-gradient(135deg, rgba(37, 99, 235, 0.85) 0%, rgba(59, 130, 246, 0.75) 100%), url('https://images.unsplash.com/photo-1589829545856-d10d557cf95f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80') no-repeat center center/cover;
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

.legal-section {
    margin-bottom: 3rem;
}

.legal-section-title {
    font-family: var(--font-title);
    color: var(--color-primary);
    font-size: 1.8rem;
    margin-bottom: 1.5rem;
    padding-bottom: 0.5rem;
    border-bottom: 3px solid var(--color-primary);
}

.legal-card {
    background: var(--color-white);
    border-radius: var(--radius-lg);
    padding: 2rem;
    box-shadow: var(--shadow-md);
    border: 2px solid var(--color-border);
    transition: var(--transition);
}

.legal-card:hover {
    box-shadow: var(--shadow-lg);
    border-color: var(--color-primary);
}

.legal-content h4 {
    color: var(--color-dark);
    margin-bottom: 1rem;
    font-size: 1.3rem;
    font-weight: 600;
}

.legal-content p {
    color: var(--color-text);
    line-height: 1.7;
    margin-bottom: 1rem;
}

.legal-content strong {
    color: var(--color-dark);
    font-weight: 600;
}

@media (max-width: 768px) {
    .page-hero-section {
        height: 40vh;
        min-height: 300px;
        padding-top: 120px;
    }
    
    .legal-card {
        padding: 1.5rem;
    }
    
    .legal-section-title {
        font-size: 1.5rem;
    }
}
</style>