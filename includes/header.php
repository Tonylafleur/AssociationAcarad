<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/lang.php';
?>
<!DOCTYPE html>
<html lang="<?php echo Translation::getCurrentLang(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo Translation::get('site_name'); ?> - <?php echo Translation::get('page_' . (isset($_GET['page']) ? $_GET['page'] : 'home')); ?></title>
    <!-- Favicon avec chemin absolu -->
    <link rel="icon" href="/assets/images/favicon.ico?v=2">
    <link rel="apple-touch-icon" href="/assets/images/apple-touch-icon.png?v=2">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- header.php - Partie CSS mise à jour -->
<style>
    @font-face {
        font-family: 'TOMMYHILFIGERAF';
        src: url('/assets/fonts/TOMMYHILFIGERAF.ttf') format('truetype'),
            url('/assets/fonts/TOMMYHILFIGERAF.woff') format('woff'),
            url('/assets/fonts/TOMMYHILFIGERAF.woff2') format('woff2');
        font-weight: normal;
        font-style: normal;
        font-display: swap;
    }

    .logo {
        font-family: 'TOMMYHILFIGERAF', var(--font-title);

    }

    :root {
        --gold-primary: #D4AF37;
        --gold-dark: #B8860B;
        --gold-light: #F5E8C8;
        --gray-dark: #2C2C2C;
        --gray-medium: #4A4A4A;
        --gray-light: #F5F5F5;
        --white: #FFFFFF;
        --black: #000000;
    }

    .main-header {
        background: var(--white);
        box-shadow: 0 2px 20px rgba(0,0,0,0.08);
        border-bottom: 2px solid var(--gold-primary);
    }

    .main-header.scrolled {
        background: rgba(255,255,255,0.95);
        backdrop-filter: blur(10px);
    }

    .logo {
        color: var(--gray-dark);
        font-weight: 700;
        font-size: 1.8rem;
        position: relative;
    }

    .logo::after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 0;
        width: 100%;
        height: 2px;
        background: linear-gradient(90deg, var(--gold-primary), transparent);
    }

    .nav-link {
        color: var(--gray-medium) !important;
        font-weight: 500;
        padding: 0.5rem 1rem !important;
        border-radius: 6px;
        transition: all 0.3s ease;
        position: relative;
    }

    .nav-link::before {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 1rem;
        right: 1rem;
        height: 2px;
        background: var(--gold-primary);
        border-radius: 2px;
        transform: scaleX(0);
        transition: all 0.3s ease;
    }

    .nav-link:hover,
    .nav-link.active {
        color: var(--gold-primary) !important;
        background: var(--gold-light);
    }

    .nav-link:hover::before,
    .nav-link.active::before {
        transform: scaleX(1);
    }

    .dropdown-menu {
        border: 1px solid var(--gray-light);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        border-radius: 8px;
        border-top: 2px solid var(--gold-primary);
    }

    .dropdown-item {
        color: var(--gray-medium);
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
    }

    .dropdown-item:hover {
        background: var(--gold-light);
        color: var(--gold-dark);
    }

    .lang-btn {
        border: 1px solid var(--gray-light);
        color: var(--gray-medium);
        background: var(--white);
    }

    .lang-btn:hover {
        border-color: var(--gold-primary);
        color: var(--gold-primary);
        background: var(--gold-light);
    }

    .dropdown-item.active {
        background: var(--gold-light);
        color: var(--gold-dark);
        font-weight: 600;
    }
</style>
</head>
<body>
    <!-- Bannière Top -->
    <?php include __DIR__ . '/banner.php'; ?>

    <!-- Header Moderne -->
    <header class="main-header">
        <div class="container">
            <div class="header-container">
                <!-- Logo -->
                <a href="<?php echo htmlspecialchars(SITE_URL); ?>" class="logo">
                    <?php echo Translation::get('site_name'); ?>
                </a>

                <!-- Navigation -->
                <nav class="nav-main">
                    <ul class="nav-menu">
                        <li class="nav-item">
                            <a href="?page=home" class="nav-link <?php echo (!isset($_GET['page']) || $_GET['page'] == 'home') ? 'active' : ''; ?>">
                                <?php echo Translation::get('menu_home'); ?>
                            </a>
                        </li>

                        <!-- Dropdown Objectifs -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle <?php echo (isset($_GET['page']) && in_array($_GET['page'], ['objectifs', 'missions', 'cibles'])) ? 'active' : ''; ?>" 
                               href="#" role="button" data-bs-toggle="dropdown">
                                <?php echo Translation::get('menu_strategic_goals'); ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item <?php echo (isset($_GET['page']) && $_GET['page'] == 'objectifs') ? 'active' : ''; ?>" href="?page=objectifs"><?php echo Translation::get('menu_goals'); ?></a></li>
                                <li><a class="dropdown-item <?php echo (isset($_GET['page']) && $_GET['page'] == 'missions') ? 'active' : ''; ?>" href="?page=missions"><?php echo Translation::get('menu_missions'); ?></a></li>
                                <li><a class="dropdown-item <?php echo (isset($_GET['page']) && $_GET['page'] == 'cibles') ? 'active' : ''; ?>" href="?page=cibles"><?php echo Translation::get('menu_targets'); ?></a></li>
                            </ul>
                        </li>

                        <!-- Dropdown Événements -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle <?php echo (isset($_GET['page']) && in_array($_GET['page'], ['activites', 'perspectives'])) ? 'active' : ''; ?>" 
                               href="#" role="button" data-bs-toggle="dropdown">
                                <?php echo Translation::get('menu_events'); ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item <?php echo (isset($_GET['page']) && $_GET['page'] == 'activites') ? 'active' : ''; ?>" href="?page=activites"><?php echo Translation::get('menu_activities'); ?></a></li>
                                <li><a class="dropdown-item <?php echo (isset($_GET['page']) && $_GET['page'] == 'perspectives') ? 'active' : ''; ?>" href="?page=perspectives"><?php echo Translation::get('menu_perspectives'); ?></a></li>
                            </ul>
                        </li>

                        <!-- Dropdown Partenariat -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle <?php echo (isset($_GET['page']) && in_array($_GET['page'], ['dons', 'nous-soutenir'])) ? 'active' : ''; ?>" 
                               href="#" role="button" data-bs-toggle="dropdown">
                                <?php echo Translation::get('menu_partnership'); ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item <?php echo (isset($_GET['page']) && $_GET['page'] == 'dons') ? 'active' : ''; ?>" href="?page=dons"><?php echo Translation::get('menu_donations'); ?></a></li>
                                <li><a class="dropdown-item <?php echo (isset($_GET['page']) && $_GET['page'] == 'nous-soutenir') ? 'active' : ''; ?>" href="?page=nous-soutenir"><?php echo Translation::get('menu_support_us'); ?></a></li>
                            </ul>
                        </li>

                        <!-- Contact -->
                        <li class="nav-item">
                            <a href="?page=contact" class="nav-link <?php echo (isset($_GET['page']) && $_GET['page'] == 'contact') ? 'active' : ''; ?>">
                                <?php echo Translation::get('menu_contact'); ?>
                            </a>
                        </li>
                    </ul>

                    <!-- Sélecteur de Langue -->
                    <div class="language-selector">
                        <div class="dropdown">
                            <button class="lang-btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <span class="flag flag-<?php echo Translation::getCurrentLang(); ?>"></span>
                                <span><?php echo strtoupper(Translation::getCurrentLang()); ?></span>
                            </button>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item <?php echo Translation::getCurrentLang() === 'fr' ? 'active' : ''; ?>" 
                                       href="?<?php echo http_build_query(array_merge($_GET, ['lang' => 'fr'])); ?>">
                                        <span class="flag flag-fr"></span> Français
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item <?php echo Translation::getCurrentLang() === 'en' ? 'active' : ''; ?>" 
                                       href="?<?php echo http_build_query(array_merge($_GET, ['lang' => 'en'])); ?>">
                                        <span class="flag flag-en"></span> English
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item <?php echo Translation::getCurrentLang() === 'ru' ? 'active' : ''; ?>" 
                                       href="?<?php echo http_build_query(array_merge($_GET, ['lang' => 'ru'])); ?>">
                                        <span class="flag flag-ru"></span> Русский
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>

                <!-- Menu Mobile Toggle -->
                <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle navigation">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </header>

    <!-- Espace réservé pour le header fixe -->
    <div class="header-space"></div>

    <script>
        // Gestion du header scroll
        const header = document.querySelector('.main-header');
        const mobileToggle = document.getElementById('mobileToggle');
        const navMain = document.querySelector('.nav-main');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Toggle menu mobile
        if (mobileToggle) {
            mobileToggle.addEventListener('click', () => {
                mobileToggle.classList.toggle('active');
                if (navMain) {
                    navMain.classList.toggle('active');
                }
            });
        }

        // Fermer le menu mobile au clic sur un lien
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', () => {
                if (mobileToggle) {
                    mobileToggle.classList.remove('active');
                }
                if (navMain) {
                    navMain.classList.remove('active');
                }
            });
        });
    </script>