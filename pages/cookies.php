<?php
require_once __DIR__ . '/../includes/lang.php';
?>

<!-- Hero Section -->
<section class="page-hero-section">
    <div class="container">
        <h1 class="page-hero-title"><?php echo Translation::get('cookies_title'); ?></h1>
        <p class="page-hero-subtitle"><?php echo Translation::get('cookies_subtitle'); ?></p>
    </div>
</section>

<div class="section">
    <div class="container">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <!-- Introduction -->
                <div class="cookies-section mb-5">
                    <div class="cookies-card">
                        <div class="cookies-content">
                            <p class="lead"><?php echo Translation::get('cookies_intro'); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Qu'est-ce qu'un cookie -->
                <div class="cookies-section mb-5">
                    <h2 class="cookies-section-title"><?php echo Translation::get('cookies_what_title'); ?></h2>
                    <div class="cookies-card">
                        <div class="cookies-content">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <p><?php echo Translation::get('cookies_what_text_1'); ?></p>
                                    <p><?php echo Translation::get('cookies_what_text_2'); ?></p>
                                    <p><?php echo Translation::get('cookies_what_text_3'); ?></p>
                                </div>
                                <div class="col-md-4 text-center">
                                    <div class="cookie-icon-large">
                                        <i class="bi bi-cookie"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Types de cookies -->
                <div class="cookies-section mb-5">
                    <h2 class="cookies-section-title"><?php echo Translation::get('cookies_types_title'); ?></h2>
                    <div class="cookies-card">
                        <div class="cookies-content">
                            <p><?php echo Translation::get('cookies_types_intro'); ?></p>
                            
                            <div class="cookies-types-grid mt-4">
                                <div class="row g-4">
                                    <!-- Cookie Essentiel -->
                                    <div class="col-md-6">
                                        <div class="cookie-type-card essential">
                                            <div class="cookie-type-header">
                                                <div class="cookie-type-icon">
                                                    <i class="bi bi-shield-check"></i>
                                                </div>
                                                <h5><?php echo Translation::get('cookie_type_1_title'); ?></h5>
                                            </div>
                                            <div class="cookie-type-body">
                                                <p><?php echo Translation::get('cookie_type_1_text'); ?></p>
                                                <div class="cookie-duration">
                                                    <small><strong><?php echo Translation::get('cookie_duration'); ?>:</strong> <?php echo Translation::get('cookie_type_1_duration'); ?></small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Cookie Analytics -->
                                    <div class="col-md-6">
                                        <div class="cookie-type-card analytics">
                                            <div class="cookie-type-header">
                                                <div class="cookie-type-icon">
                                                    <i class="bi bi-graph-up"></i>
                                                </div>
                                                <h5><?php echo Translation::get('cookie_type_2_title'); ?></h5>
                                            </div>
                                            <div class="cookie-type-body">
                                                <p><?php echo Translation::get('cookie_type_2_text'); ?></p>
                                                <div class="cookie-duration">
                                                    <small><strong><?php echo Translation::get('cookie_duration'); ?>:</strong> <?php echo Translation::get('cookie_type_2_duration'); ?></small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Cookie Fonctionnel -->
                                    <div class="col-md-6">
                                        <div class="cookie-type-card functional">
                                            <div class="cookie-type-header">
                                                <div class="cookie-type-icon">
                                                    <i class="bi bi-gear"></i>
                                                </div>
                                                <h5><?php echo Translation::get('cookie_type_3_title'); ?></h5>
                                            </div>
                                            <div class="cookie-type-body">
                                                <p><?php echo Translation::get('cookie_type_3_text'); ?></p>
                                                <div class="cookie-duration">
                                                    <small><strong><?php echo Translation::get('cookie_duration'); ?>:</strong> <?php echo Translation::get('cookie_type_3_duration'); ?></small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Cookie Préférences -->
                                    <div class="col-md-6">
                                        <div class="cookie-type-card preferences">
                                            <div class="cookie-type-header">
                                                <div class="cookie-type-icon">
                                                    <i class="bi bi-palette"></i>
                                                </div>
                                                <h5><?php echo Translation::get('cookie_type_4_title'); ?></h5>
                                            </div>
                                            <div class="cookie-type-body">
                                                <p><?php echo Translation::get('cookie_type_4_text'); ?></p>
                                                <div class="cookie-duration">
                                                    <small><strong><?php echo Translation::get('cookie_duration'); ?>:</strong> <?php echo Translation::get('cookie_type_4_duration'); ?></small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Gestion des cookies -->
                <div class="cookies-section mb-5">
                    <h2 class="cookies-section-title"><?php echo Translation::get('cookies_management_title'); ?></h2>
                    <div class="cookies-card">
                        <div class="cookies-content">
                            <p><?php echo Translation::get('cookies_management_text_1'); ?></p>
                            <p><?php echo Translation::get('cookies_management_text_2'); ?></p>
                            
                            <div class="browser-guide mt-4">
                                <h5><?php echo Translation::get('cookies_browser_guide'); ?></h5>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <div class="browser-item">
                                            <div class="browser-icon">
                                                <i class="bi bi-google"></i>
                                            </div>
                                            <div class="browser-content">
                                                <h6>Google Chrome</h6>
                                                <p><?php echo Translation::get('cookies_browser_chrome'); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="browser-item">
                                            <div class="browser-icon">
                                                <i class="bi bi-firefox"></i>
                                            </div>
                                            <div class="browser-content">
                                                <h6>Mozilla Firefox</h6>
                                                <p><?php echo Translation::get('cookies_browser_firefox'); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="browser-item">
                                            <div class="browser-icon">
                                                <i class="bi bi-safari"></i>
                                            </div>
                                            <div class="browser-content">
                                                <h6>Safari</h6>
                                                <p><?php echo Translation::get('cookies_browser_safari'); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="browser-item">
                                            <div class="browser-icon">
                                                <i class="bi bi-edge"></i>
                                            </div>
                                            <div class="browser-content">
                                                <h6>Microsoft Edge</h6>
                                                <p><?php echo Translation::get('cookies_browser_edge'); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Consentement -->
                <div class="cookies-section">
                    <h2 class="cookies-section-title"><?php echo Translation::get('cookies_consent_title'); ?></h2>
                    <div class="cookies-card">
                        <div class="cookies-content text-center">
                            <div class="consent-icon mb-3">
                                <i class="bi bi-hand-thumbs-up"></i>
                            </div>
                            <h4><?php echo Translation::get('cookies_consent_subtitle'); ?></h4>
                            <p><?php echo Translation::get('cookies_consent_text'); ?></p>
                            
                            <div class="consent-actions mt-4">
                                <button type="button" class="btn btn-success me-2" onclick="acceptAllCookies()">
                                    <i class="bi bi-check-circle me-2"></i>
                                    <?php echo Translation::get('cookies_accept_all'); ?>
                                </button>
                                <button type="button" class="btn btn-outline-primary me-2" onclick="configureCookies()">
                                    <i class="bi bi-gear me-2"></i>
                                    <?php echo Translation::get('cookies_configure'); ?>
                                </button>
                                <button type="button" class="btn btn-outline-secondary" onclick="rejectAllCookies()">
                                    <i class="bi bi-x-circle me-2"></i>
                                    <?php echo Translation::get('cookies_reject_all'); ?>
                                </button>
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
    background: linear-gradient(135deg, rgba(37, 99, 235, 0.85) 0%, rgba(59, 130, 246, 0.75) 100%), url('https://images.unsplash.com/photo-1593642702821-c8da6771f0c6?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80') no-repeat center center/cover;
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

.cookies-section {
    margin-bottom: 3rem;
}

.cookies-section-title {
    font-family: var(--font-title);
    color: var(--color-primary);
    font-size: 1.8rem;
    margin-bottom: 1.5rem;
    padding-bottom: 0.5rem;
    border-bottom: 3px solid var(--color-primary);
}

.cookies-card {
    background: var(--color-white);
    border-radius: var(--radius-lg);
    padding: 2.5rem;
    box-shadow: var(--shadow-md);
    border: 2px solid var(--color-border);
    transition: var(--transition);
}

.cookies-card:hover {
    box-shadow: var(--shadow-lg);
    border-color: var(--color-primary);
}

.cookie-icon-large {
    font-size: 6rem;
    color: var(--color-primary);
    opacity: 0.7;
}

.cookie-type-card {
    background: var(--color-white);
    border-radius: var(--radius-lg);
    padding: 2rem;
    border: 2px solid var(--color-border);
    transition: var(--transition);
    height: 100%;
}

.cookie-type-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
}

.cookie-type-card.essential {
    border-color: #10b981;
}

.cookie-type-card.analytics {
    border-color: #3b82f6;
}

.cookie-type-card.functional {
    border-color: #f59e0b;
}

.cookie-type-card.preferences {
    border-color: #8b5cf6;
}

.cookie-type-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1rem;
}

.cookie-type-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: var(--color-white);
}

.cookie-type-card.essential .cookie-type-icon {
    background: #10b981;
}

.cookie-type-card.analytics .cookie-type-icon {
    background: #3b82f6;
}

.cookie-type-card.functional .cookie-type-icon {
    background: #f59e0b;
}

.cookie-type-card.preferences .cookie-type-icon {
    background: #8b5cf6;
}

.cookie-type-header h5 {
    color: var(--color-dark);
    margin: 0;
    font-size: 1.2rem;
}

.cookie-type-body p {
    color: var(--color-text);
    line-height: 1.6;
    margin-bottom: 1rem;
}

.cookie-duration {
    color: var(--color-text-light);
    font-size: 0.9rem;
}

.browser-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: var(--color-surface);
    border-radius: var(--radius-lg);
    margin-bottom: 1rem;
    border: 1px solid var(--color-border);
}

.browser-icon {
    width: 40px;
    height: 40px;
    background: var(--color-primary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--color-white);
    font-size: 1.2rem;
    flex-shrink: 0;
}

.browser-content h6 {
    color: var(--color-dark);
    margin: 0 0 0.25rem 0;
    font-size: 1.1rem;
}

.browser-content p {
    color: var(--color-text);
    margin: 0;
    font-size: 0.9rem;
}

.consent-icon {
    font-size: 4rem;
    color: var(--color-primary);
    opacity: 0.8;
}

.consent-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

@media (max-width: 768px) {
    .page-hero-section {
        height: 40vh;
        min-height: 300px;
        padding-top: 120px;
    }
    
    .cookies-card {
        padding: 2rem 1.5rem;
    }
    
    .cookie-type-header {
        flex-direction: column;
        text-align: center;
    }
    
    .consent-actions {
        flex-direction: column;
        align-items: center;
    }
    
    .consent-actions .btn {
        width: 100%;
        max-width: 250px;
    }
}
</style>

<script>
// Gestion des cookies
const COOKIE_CONSENT_KEY = 'cookie_consent';
const COOKIE_PREFERENCES_KEY = 'cookie_preferences';

// Fonction pour accepter tous les cookies
function acceptAllCookies() {
    const preferences = {
        essential: true,
        analytics: true,
        functional: true,
        preferences: true,
        timestamp: new Date().getTime()
    };
    
    // Sauvegarder les préférences
    setCookie(COOKIE_CONSENT_KEY, 'accepted', 365);
    setCookie(COOKIE_PREFERENCES_KEY, JSON.stringify(preferences), 365);
    
    // Activer tous les scripts de tracking
    enableAllTracking();
    
    // Afficher la confirmation
    showCookieMessage('<?php echo Translation::get("cookies_accept_message"); ?>', 'success');
    
    // Masquer la bannière si elle existe
    hideCookieBanner();
}

// Fonction pour refuser tous les cookies non-essentiels
function rejectAllCookies() {
    const preferences = {
        essential: true, // Toujours accepter les cookies essentiels
        analytics: false,
        functional: false,
        preferences: false,
        timestamp: new Date().getTime()
    };
    
    // Sauvegarder les préférences
    setCookie(COOKIE_CONSENT_KEY, 'rejected', 365);
    setCookie(COOKIE_PREFERENCES_KEY, JSON.stringify(preferences), 365);
    
    // Désactiver les scripts de tracking
    disableNonEssentialTracking();
    
    // Afficher la confirmation
    showCookieMessage('<?php echo Translation::get("cookies_reject_message"); ?>', 'info');
    
    // Masquer la bannière si elle existe
    hideCookieBanner();
}

// Fonction pour configurer les cookies
function configureCookies() {
    // Ouvrir un modal de configuration
    showConfigurationModal();
}

// Fonction pour définir un cookie
function setCookie(name, value, days) {
    const date = new Date();
    date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
    const expires = "expires=" + date.toUTCString();
    document.cookie = name + "=" + value + ";" + expires + ";path=/;SameSite=Lax";
}

// Fonction pour lire un cookie
function getCookie(name) {
    const nameEQ = name + "=";
    const ca = document.cookie.split(';');
    for(let i = 0; i < ca.length; i++) {
        let c = ca[i];
        while (c.charAt(0) === ' ') c = c.substring(1, c.length);
        if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
    }
    return null;
}

// Activer tous les scripts de tracking
function enableAllTracking() {
    // Google Analytics (exemple)
    if (typeof gtag !== 'undefined') {
        gtag('consent', 'update', {
            'analytics_storage': 'granted',
            'ad_storage': 'granted'
        });
    }
    
    // Facebook Pixel (exemple)
    if (typeof fbq !== 'undefined') {
        fbq('consent', 'grant');
    }
    
    // Autres scripts d'analyse
    loadAnalyticsScripts();
    
    console.log('Tous les scripts de tracking ont été activés');
}

// Désactiver les scripts non-essentiels
function disableNonEssentialTracking() {
    // Google Analytics
    if (typeof gtag !== 'undefined') {
        gtag('consent', 'update', {
            'analytics_storage': 'denied',
            'ad_storage': 'denied'
        });
    }
    
    // Facebook Pixel
    if (typeof fbq !== 'undefined') {
        fbq('consent', 'revoke');
    }
    
    console.log('Scripts non-essentiels désactivés');
}

// Charger les scripts d'analyse (à appeler après consentement)
function loadAnalyticsScripts() {
    // Exemple: Google Analytics
    const gaScript = document.createElement('script');
    gaScript.async = true;
    gaScript.src = 'https://www.googletagmanager.com/gtag/js?id=GA_MEASUREMENT_ID';
    document.head.appendChild(gaScript);
    
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'GA_MEASUREMENT_ID', {
        anonymize_ip: true,
        allow_google_signals: false,
        allow_ad_personalization_signals: false
    });
}

// Afficher un message de confirmation
function showCookieMessage(message, type) {
    // Créer ou mettre à jour une bannière de notification
    let notification = document.getElementById('cookie-notification');
    
    if (!notification) {
        notification = document.createElement('div');
        notification.id = 'cookie-notification';
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: ${type === 'success' ? '#10b981' : '#3b82f6'};
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 10000;
            max-width: 300px;
            animation: slideIn 0.3s ease;
        `;
        document.body.appendChild(notification);
    }
    
    notification.innerHTML = `
        <div style="display: flex; align-items: center; justify-content: space-between;">
            <span>${message}</span>
            <button onclick="this.parentElement.parentElement.remove()" 
                    style="background: none; border: none; color: white; font-size: 1.2rem; cursor: pointer; margin-left: 1rem;">
                ×
            </button>
        </div>
    `;
    
    // Auto-suppression après 5 secondes
    setTimeout(() => {
        if (notification && notification.parentElement) {
            notification.remove();
        }
    }, 5000);
}

// Masquer la bannière de cookies
function hideCookieBanner() {
    const banner = document.getElementById('cookie-banner');
    if (banner) {
        banner.style.display = 'none';
    }
}

// Afficher le modal de configuration
function showConfigurationModal() {
    // Créer le modal de configuration
    const modalHTML = `
        <div class="cookie-modal" id="cookie-config-modal" style="
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
        ">
            <div style="
                background: white;
                padding: 2rem;
                border-radius: 12px;
                max-width: 500px;
                width: 90%;
                max-height: 80vh;
                overflow-y: auto;
            ">
                <h3 style="margin-bottom: 1.5rem;"><?php echo Translation::get('cookies_configure_modal_title'); ?></h3>
                
                <div class="cookie-option" style="margin-bottom: 1rem; padding: 1rem; border: 1px solid #e5e7eb; border-radius: 8px;">
                    <div style="display: flex; justify-content: between; align-items: center;">
                        <div>
                            <h4 style="margin: 0 0 0.5rem 0;"><?php echo Translation::get('cookie_type_1_title'); ?></h4>
                            <p style="margin: 0; color: #6b7280; font-size: 0.9rem;"><?php echo Translation::get('cookie_type_1_text'); ?></p>
                        </div>
                        <input type="checkbox" checked disabled style="transform: scale(1.2);">
                    </div>
                </div>
                
                <div class="cookie-option" style="margin-bottom: 1rem; padding: 1rem; border: 1px solid #e5e7eb; border-radius: 8px;">
                    <div style="display: flex; justify-content: between; align-items: center;">
                        <div>
                            <h4 style="margin: 0 0 0.5rem 0;"><?php echo Translation::get('cookie_type_2_title'); ?></h4>
                            <p style="margin: 0; color: #6b7280; font-size: 0.9rem;"><?php echo Translation::get('cookie_type_2_text'); ?></p>
                        </div>
                        <input type="checkbox" id="analytics-cookies" checked style="transform: scale(1.2);">
                    </div>
                </div>
                
                <div class="cookie-option" style="margin-bottom: 1rem; padding: 1rem; border: 1px solid #e5e7eb; border-radius: 8px;">
                    <div style="display: flex; justify-content: between; align-items: center;">
                        <div>
                            <h4 style="margin: 0 0 0.5rem 0;"><?php echo Translation::get('cookie_type_3_title'); ?></h4>
                            <p style="margin: 0; color: #6b7280; font-size: 0.9rem;"><?php echo Translation::get('cookie_type_3_text'); ?></p>
                        </div>
                        <input type="checkbox" id="functional-cookies" checked style="transform: scale(1.2);">
                    </div>
                </div>
                
                <div class="cookie-option" style="margin-bottom: 1.5rem; padding: 1rem; border: 1px solid #e5e7eb; border-radius: 8px;">
                    <div style="display: flex; justify-content: between; align-items: center;">
                        <div>
                            <h4 style="margin: 0 0 0.5rem 0;"><?php echo Translation::get('cookie_type_4_title'); ?></h4>
                            <p style="margin: 0; color: #6b7280; font-size: 0.9rem;"><?php echo Translation::get('cookie_type_4_text'); ?></p>
                        </div>
                        <input type="checkbox" id="preference-cookies" checked style="transform: scale(1.2);">
                    </div>
                </div>
                
                <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                    <button onclick="saveCookiePreferences()" style="
                        background: #3b82f6;
                        color: white;
                        border: none;
                        padding: 0.75rem 1.5rem;
                        border-radius: 6px;
                        cursor: pointer;
                    "><?php echo Translation::get('cookies_save_preferences'); ?></button>
                    <button onclick="closeConfigurationModal()" style="
                        background: #6b7280;
                        color: white;
                        border: none;
                        padding: 0.75rem 1.5rem;
                        border-radius: 6px;
                        cursor: pointer;
                    "><?php echo Translation::get('cookies_cancel'); ?></button>
                </div>
            </div>
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', modalHTML);
}

// Fermer le modal de configuration
function closeConfigurationModal() {
    const modal = document.getElementById('cookie-config-modal');
    if (modal) {
        modal.remove();
    }
}

// Sauvegarder les préférences de cookies
function saveCookiePreferences() {
    const analytics = document.getElementById('analytics-cookies').checked;
    const functional = document.getElementById('functional-cookies').checked;
    const preferences = document.getElementById('preference-cookies').checked;
    
    const cookiePreferences = {
        essential: true, // Toujours vrai
        analytics: analytics,
        functional: functional,
        preferences: preferences,
        timestamp: new Date().getTime()
    };
    
    // Sauvegarder les préférences
    setCookie(COOKIE_CONSENT_KEY, 'custom', 365);
    setCookie(COOKIE_PREFERENCES_KEY, JSON.stringify(cookiePreferences), 365);
    
    // Appliquer les préférences
    if (analytics) {
        enableAnalyticsTracking();
    } else {
        disableAnalyticsTracking();
    }
    
    if (functional) {
        enableFunctionalCookies();
    } else {
        disableFunctionalCookies();
    }
    
    // Afficher la confirmation
    showCookieMessage('<?php echo Translation::get("cookies_preferences_saved"); ?>', 'success');
    
    // Fermer le modal
    closeConfigurationModal();
    
    // Masquer la bannière si elle existe
    hideCookieBanner();
}

// Vérifier le consentement au chargement de la page
document.addEventListener('DOMContentLoaded', function() {
    const consent = getCookie(COOKIE_CONSENT_KEY);
    
    if (!consent) {
        // Aucun consentement donné, afficher la bannière
        showCookieBanner();
    } else {
        // Consentement déjà donné, appliquer les préférences
        applySavedPreferences();
    }
});

// Afficher la bannière de cookies (si elle n'existe pas déjà)
function showCookieBanner() {
    // Vérifier si la bannière existe déjà
    if (document.getElementById('cookie-banner')) {
        return;
    }
    
    const bannerHTML = `
        <div id="cookie-banner" style="
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #1f2937;
            color: white;
            padding: 1.5rem;
            z-index: 9999;
            box-shadow: 0 -4px 12px rgba(0,0,0,0.15);
        ">
            <div style="max-width: 1200px; margin: 0 auto;">
                <div style="display: flex; align-items: center; justify-content: between; flex-wrap: wrap; gap: 1rem;">
                    <div style="flex: 1; min-width: 300px;">
                        <h4 style="margin: 0 0 0.5rem 0; color: white;"><?php echo Translation::get('cookies_banner_title'); ?></h4>
                        <p style="margin: 0; color: #d1d5db; font-size: 0.9rem;">
                            <?php echo Translation::get('cookies_banner_text'); ?>
                            <a href="?page=cookies" style="color: #60a5fa; text-decoration: underline;"><?php echo Translation::get('cookies_learn_more'); ?></a>
                        </p>
                    </div>
                    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                        <button onclick="acceptAllCookies()" style="
                            background: #10b981;
                            color: white;
                            border: none;
                            padding: 0.75rem 1.5rem;
                            border-radius: 6px;
                            cursor: pointer;
                            font-weight: 500;
                        "><?php echo Translation::get('cookies_accept_all'); ?></button>
                        <button onclick="configureCookies()" style="
                            background: #3b82f6;
                            color: white;
                            border: none;
                            padding: 0.75rem 1.5rem;
                            border-radius: 6px;
                            cursor: pointer;
                            font-weight: 500;
                        "><?php echo Translation::get('cookies_configure'); ?></button>
                        <button onclick="rejectAllCookies()" style="
                            background: #6b7280;
                            color: white;
                            border: none;
                            padding: 0.75rem 1.5rem;
                            border-radius: 6px;
                            cursor: pointer;
                            font-weight: 500;
                        "><?php echo Translation::get('cookies_reject_all'); ?></button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', bannerHTML);
}

// Appliquer les préférences sauvegardées
function applySavedPreferences() {
    const preferencesCookie = getCookie(COOKIE_PREFERENCES_KEY);
    
    if (preferencesCookie) {
        try {
            const preferences = JSON.parse(preferencesCookie);
            
            if (preferences.analytics) {
                enableAnalyticsTracking();
            }
            
            if (preferences.functional) {
                enableFunctionalCookies();
            }
            
            console.log('Préférences de cookies appliquées:', preferences);
        } catch (e) {
            console.error('Erreur lors du parsing des préférences:', e);
        }
    }
}

// Fonctions spécifiques pour différents types de cookies
function enableAnalyticsTracking() {
    // Activer Google Analytics, Facebook Pixel, etc.
    console.log('Tracking analytique activé');
}

function disableAnalyticsTracking() {
    // Désactiver les scripts d'analyse
    console.log('Tracking analytique désactivé');
}

function enableFunctionalCookies() {
    // Activer les cookies fonctionnels
    console.log('Cookies fonctionnels activés');
}

function disableFunctionalCookies() {
    // Désactiver les cookies fonctionnels
    console.log('Cookies fonctionnels désactivés');
}

// Animation CSS
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
`;
document.head.appendChild(style);
</script>