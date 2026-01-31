<?php
// Chemin relatif pour config.php
$config_path = __DIR__ . '/includes/config.php';
if (!file_exists($config_path)) {
    $includes_dir = realpath(__DIR__ . '/includes');
    $files = is_dir($includes_dir) ? scandir($includes_dir) : [];
    $debug_info = [
        'Chemin testé' => $config_path,
        'Dossier includes/' => $includes_dir ?: 'introuvable',
        'Fichiers dans includes/' => implode(', ', $files),
        'Utilisateur PHP' => get_current_user(),
        'DocumentRoot' => $_SERVER['DOCUMENT_ROOT']
    ];
    die('Erreur dans index.php : config.php introuvable à ' . $config_path . '<br>Détails : <pre>' . print_r($debug_info, true) . '</pre>');
}
require_once $config_path;

// Définir le chemin CSS par défaut
define('CSS_PATH', '/css/style.css');

// Chemins relatifs pour les includes
$banner_path = __DIR__ . '/includes/banner.php';
$header_path = __DIR__ . '/includes/header.php';
$footer_path = __DIR__ . '/includes/footer.php';

if (!file_exists($banner_path)) {
    die('Erreur : banner.php introuvable');
}

if (!file_exists($header_path)) {
    die('Erreur : header.php introuvable');
}

//Routage des pages
$valid_pages = [
    'home' => 'pages/home.php',
    'qui-sommes-nous' => 'pages/qui-sommes-nous.php',
    'objectifs' => 'pages/objectifs.php',
    'missions' => 'pages/missions.php',
    'cibles' => 'pages/cibles.php',
    'activites' => 'pages/activites.php',
    'perspectives' => 'pages/perspectives.php',
    'dons' => 'pages/dons.php',
    'proceder-au-paiement' => 'pages/proceder-au-paiement.php',
    'nous-soutenir' => 'pages/nous-soutenir.php',
    'benevole' => 'pages/benevole.php',
    'partenariat' => 'pages/partenariat.php',
    'contact' => 'pages/contact.php',
    'mentions-legales' => 'pages/mentions-legales.php',      
    'confidentialite' => 'pages/confidentialite.php',        
    'cookies' => 'pages/cookies.php'                         
];

// Récupérer la page demandée et inclusion
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

require_once $banner_path;
require_once $header_path;

// Ajouter une classe spécifique à la page body pour le style
echo '<body class="page-' . htmlspecialchars($page) . '">';

// Vérifier si la page est valide
if (array_key_exists($page, $valid_pages) && file_exists($valid_pages[$page])) {
    require_once $valid_pages[$page];
} else {
    // Page par défaut ou erreur 404
    require_once 'pages/home.php';
}

// Vérifier si le footer existe
if (!file_exists($footer_path)) {
    die('Erreur : footer.php introuvable');
}

// Inclure le footer
require_once $footer_path;

// Fermer la balise body
echo '</body>';
?>