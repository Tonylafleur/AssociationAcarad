<?php
// includes/config.php

define('SITE_NAME', 'ACARAD');
define('SITE_URL', 'http://localhost/acarad');

if (!defined('CONTACT_EMAIL')) {
    define('CONTACT_EMAIL', 'contact@acarad.org');
}

// Configuration des langues
$available_languages = ['fr' => 'Français', 'en' => 'English', 'ru' => 'Русский'];
$default_language = 'fr';

// Déterminer la langue courante
if (isset($_GET['lang']) && array_key_exists($_GET['lang'], $available_languages)) {
    $current_lang = $_GET['lang'];
    setcookie('user_lang', $current_lang, time() + (365 * 24 * 60 * 60), '/');
} elseif (isset($_COOKIE['user_lang']) && array_key_exists($_COOKIE['user_lang'], $available_languages)) {
    $current_lang = $_COOKIE['user_lang'];
} else {
    $current_lang = $default_language;
}

// Définir la locale
setlocale(LC_TIME, $current_lang . '_' . strtoupper($current_lang) . '.UTF-8');

// Charger les traductions
function load_translations($lang) {
    $lang_file = __DIR__ . '/languages/' . $lang . '.json';
    
    if (file_exists($lang_file)) {
        $json_content = file_get_contents($lang_file);
        return json_decode($json_content, true);
    }
    
    // Fallback au français si la langue n'existe pas
    $fallback_file = __DIR__ . '/languages/fr.json';
    if (file_exists($fallback_file)) {
        $json_content = file_get_contents($fallback_file);
        return json_decode($json_content, true);
    }
    
    return [];
}

$translations = load_translations($current_lang);

// Fonction de traduction
function t($key, $default = null) {
    global $translations;
    
    // Support pour les clés nested (ex: "nav.home")
    $keys = explode('.', $key);
    $value = $translations;
    
    foreach ($keys as $k) {
        if (isset($value[$k])) {
            $value = $value[$k];
        } else {
            return $default ?? $key;
        }
    }
    
    return $value;
}
?>