<?php
if (!defined('CONTACT_EMAIL')) {
    define('CONTACT_EMAIL', 'contact@acarad.org');
}
require_once __DIR__ . '/lang.php';
?>
</main>

<!-- footer.php - Partie CSS mise à jour -->
<style>
    .btn-primary {
        background: linear-gradient(135deg, var(--gold-primary) 0%, var(--gold-dark) 100%);
        color: var(--white);
        border: none;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        margin-top: 8px;
        position: relative;
        overflow: hidden;
    }

    .btn-primary::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: all 0.5s ease;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, var(--gold-dark) 0%, #A67C00 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(212, 175, 55, 0.4);
    }

    .btn-primary:hover::before {
        left: 100%;
    }

    .btn-primary:active {
        transform: translateY(0);
        box-shadow: 0 2px 8px rgba(212, 175, 55, 0.3);
    }

    .btn-primary i {
        font-size: 16px;
        transition: transform 0.3s ease;
        color: var(--white);
    }

    .btn-primary:hover i {
        transform: translateX(2px);
    }

    .main-footer {
        background: var(--gray-dark);
        color: var(--white);
        border-top: 3px solid var(--gold-primary);
    }

    .footer-brand h4 {
        color: var(--gold-primary);
        font-weight: 700;
        /* Suppression du soulignement bleu */
        position: relative;
        padding-bottom: 0;
    }

    /* Suppression du pseudo-élément qui créait le soulignement bleu */
    .footer-brand h4::after {
        display: none;
    }

    .footer-logo {
        /* Logo visible avec sa couleur d'origine */
        width: 80px;
        height: auto;
        filter: none;
    }

    .footer-section h5 {
        color: var(--gold-primary);
        font-weight: 600;
        margin-bottom: 1rem;
        position: relative;
    }

    .footer-section h5::after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 0;
        width: 30px;
        height: 2px;
        background: var(--gold-primary);
    }

    .footer-links li a {
        color: var(--white);
        opacity: 0.8;
        transition: all 0.3s ease;
        padding: 0.25rem 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .footer-links li a:hover {
        color: var(--gold-primary);
        opacity: 1;
        transform: translateX(5px);
    }

    .footer-links li a i {
        color: var(--gold-primary);
        width: 18px;
        font-size: 1.1rem;
        transition: all 0.3s ease;
    }

    .footer-links li a:hover i {
        transform: scale(1.1);
    }

    .contact-item {
        color: var(--white);
        opacity: 0.8;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
    }

    .contact-item i {
        color: var(--gold-primary);
        width: 20px;
        font-size: 1.1rem;
        margin-top: 0.1rem;
    }

    .contact-item a {
        color: var(--white);
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .contact-item a:hover {
        color: var(--gold-primary);
    }

    .social-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        color: var(--gold-primary);
        transition: all 0.3s ease;
        margin-right: 0.5rem;
        text-decoration: none;
        border: 1px solid rgba(255,255,255,0.1);
        position: relative;
        overflow: hidden;
    }

    .social-icon::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(212, 175, 55, 0.2), transparent);
        transition: all 0.5s ease;
    }

    .social-icon:hover {
        background: var(--gold-primary);
        color: var(--gray-dark);
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(212, 175, 55, 0.3);
    }

    .social-icon:hover::before {
        left: 100%;
    }

    .social-icon i {
        font-size: 1.2rem;
        z-index: 1;
    }

    .footer-bottom {
        border-top: 1px solid rgba(255,255,255,0.1);
        padding-top: 1.5rem;
    }

    .footer-legal a {
        color: var(--white);
        opacity: 0.7;
        transition: all 0.3s ease;
        text-decoration: none;
        position: relative;
    }

    .footer-legal a::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 0;
        height: 1px;
        background: var(--gold-primary);
        transition: all 0.3s ease;
    }

    .footer-legal a:hover {
        color: var(--gold-primary);
        opacity: 1;
    }

    .footer-legal a:hover::after {
        width: 100%;
    }

    .separator {
        color: var(--gold-primary);
        margin: 0 0.5rem;
    }

    .back-to-top {
        background: linear-gradient(135deg, var(--gold-primary) 0%, var(--gold-dark) 100%);
        color: var(--white);
        border: none;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        z-index: 1000;
        position: fixed;
        bottom: 20px;
        right: 20px;
    }

    .back-to-top.visible {
        opacity: 1;
        visibility: visible;
    }

    .back-to-top:hover {
        background: linear-gradient(135deg, var(--gold-dark) 0%, #A67C00 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(212, 175, 55, 0.4);
    }

    .form-control {
        background: rgba(255,255,255,0.1);
        border: 1px solid rgba(255,255,255,0.2);
        color: var(--white);
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    .form-control::placeholder {
        color: rgba(255,255,255,0.6);
    }

    .form-control:focus {
        background: rgba(255,255,255,0.15);
        border-color: var(--gold-primary);
        color: var(--white);
        box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
    }

    /* Styles pour le conteneur du footer */
    .footer-container {
        display: grid;
        grid-template-columns: 1.5fr 1fr 1fr 1.2fr;
        gap: 3rem;
        margin-bottom: 3rem;
    }

    .brand-info p {
        color: #E5E7EB;
        line-height: 1.6;
        margin-bottom: 0;
        font-size: 0.95rem;
    }

    .footer-newsletter {
        margin-top: 2rem;
    }

    .newsletter-form .form-group {
        margin-bottom: 1rem;
    }

    .social-links h5 {
        margin-bottom: 1rem;
    }

    .social-icons {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .footer-container {
            grid-template-columns: 1.5fr 1fr 1fr;
            gap: 2.5rem;
        }
        
        .footer-section:last-child {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 992px) {
        .footer-container {
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }
    }

    @media (max-width: 768px) {
        .footer-container {
            grid-template-columns: 1fr;
            gap: 2rem;
        }
        
        .footer-bottom {
            flex-direction: column;
            gap: 1rem;
            text-align: center;
        }
        
        .footer-legal {
            flex-wrap: wrap;
            justify-content: center;
        }
    }
</style>

<footer class="main-footer">
    <div class="container">
        <div class="footer-container">
            <!-- Brand Section -->
            <div class="footer-section">
                <div class="footer-brand">
                    <?php if (file_exists(__DIR__ . '/../assets/images/logoA.png')) : ?>
                        <img src="/assets/images/logoA.png" alt="<?php echo Translation::get('site_name'); ?>" class="footer-logo">
                    <?php endif; ?>
                    <div class="brand-info">
                        <h4><?php echo Translation::get('site_name'); ?></h4>
                        <p><?php echo Translation::get('site_description'); ?></p>
                    </div>
                </div>
                
                <!-- Newsletter -->
                <div class="footer-newsletter">
                    <h5><?php echo Translation::get('footer_newsletter'); ?></h5>
                    <form class="newsletter-form">
                        <div class="form-group">
                            <input type="email" class="form-control" 
                                   placeholder="<?php echo Translation::get('footer_newsletter_placeholder'); ?>" 
                                   required>
                        </div>
                        <button type="submit" class="btn-primary">
                            <i class="bi bi-send"></i> <?php echo Translation::get('footer_newsletter_button'); ?>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Navigation Links -->
            <div class="footer-section">
                <h5><?php echo Translation::get('footer_navigation'); ?></h5>
                <ul class="footer-links">
                    <li><a href="?page=home"><i class="bi bi-house"></i> <?php echo Translation::get('menu_home'); ?></a></li>
                    <li><a href="?page=qui-sommes-nous"><i class="bi bi-info-circle"></i> <?php echo Translation::get('menu_about'); ?></a></li>
                    <li><a href="?page=objectifs"><i class="bi bi-bullseye"></i> <?php echo Translation::get('menu_goals'); ?></a></li>
                    <li><a href="?page=missions"><i class="bi bi-flag"></i> <?php echo Translation::get('menu_missions'); ?></a></li>
                    <li><a href="?page=cibles"><i class="bi bi-bullseye"></i> <?php echo Translation::get('menu_targets'); ?></a></li>
                </ul>
            </div>

            <!-- Activités Links -->
            <div class="footer-section">
                <h5><?php echo Translation::get('footer_activities'); ?></h5>
                <ul class="footer-links">
                    <li><a href="?page=activites"><i class="bi bi-activity"></i> <?php echo Translation::get('menu_activities'); ?></a></li>
                    <li><a href="?page=perspectives"><i class="bi bi-binoculars"></i> <?php echo Translation::get('menu_perspectives'); ?></a></li>
                    <li><a href="?page=dons"><i class="bi bi-gift"></i> <?php echo Translation::get('menu_donations'); ?></a></li>
                    <li><a href="?page=nous-soutenir"><i class="bi bi-heart"></i> <?php echo Translation::get('menu_support_us'); ?></a></li>
                    <li><a href="?page=contact"><i class="bi bi-envelope"></i> <?php echo Translation::get('menu_contact'); ?></a></li>
                </ul>
            </div>

            <!-- Contact & Social -->
            <div class="footer-section">
                <h5><?php echo Translation::get('footer_contact'); ?></h5>
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="bi bi-envelope"></i>
                        <a href="mailto:<?php echo CONTACT_EMAIL; ?>"><?php echo CONTACT_EMAIL; ?></a>
                    </div>
                    <div class="contact-item">
                        <i class="bi bi-telephone"></i>
                        <a href="tel:+237672651959">+237 672 651 959</a>
                    </div>
                    <div class="contact-item">
                        <i class="bi bi-geo-alt"></i>
                        <span><?php echo Translation::get('footer_location'); ?></span>
                    </div>
                </div>

                <div class="social-links">
                    <h5><?php echo Translation::get('footer_follow'); ?></h5>
                    <div class="social-icons">
                        <a href="https://www.facebook.com/profile.php?id=100064522641428&mibextid=ZbWKwL" class="social-icon" aria-label="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <!--<a href="https://twitter.com/acarad" class="social-icon" aria-label="Twitter">
                            <i class="bi bi-twitter"></i> -->
                        </a>
                        <a href="https://www.instagram.com/acarad_cameroon?igsh=bDBldG42dzExcGZo" class="social-icon" aria-label="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <!--<a href="https://chat.whatsapp.com/BEv7JefQNc15WgumfwstTb?mode=ems_share_t" class="social-icon" aria-label="Whatsapp">
                            <i class="bi bi-whatsapp"></i> -->
                        </a>
                        <a href="https://youtube.com/acarad" class="social-icon" aria-label="YouTube">
                            <i class="bi bi-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="footer-copyright">
                <p>&copy; 2025 <?php echo Translation::get('site_name'); ?>. <?php echo Translation::get('footer_copyright'); ?></p>
            </div>
            <div class="footer-legal">
                <a href="?page=mentions-legales"><?php echo Translation::get('footer_legal'); ?></a>
                <span class="separator">•</span>
                <a href="?page=confidentialite"><?php echo Translation::get('footer_privacy'); ?></a>
                <span class="separator">•</span>
                <a href="?page=cookies"><?php echo Translation::get('footer_cookies'); ?></a>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Back to Top Button
    const backToTop = document.createElement('button');
    backToTop.className = 'back-to-top';
    backToTop.innerHTML = '<i class="bi bi-arrow-up"></i>';
    backToTop.setAttribute('aria-label', '<?php echo Translation::get('footer_back_to_top'); ?>');
    document.body.appendChild(backToTop);

    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            backToTop.classList.add('visible');
        } else {
            backToTop.classList.remove('visible');
        }
    });

    backToTop.addEventListener('click', (e) => {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // Newsletter Form
    const newsletterForm = document.querySelector('.newsletter-form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const email = newsletterForm.querySelector('input[type="email"]').value;
            alert('<?php echo Translation::get("newsletter_success"); ?>');
            newsletterForm.reset();
        });
    }
</script>
</body>
</html>