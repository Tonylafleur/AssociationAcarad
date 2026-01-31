<?php
class Translation {
    private static $translations = [];
    private static $currentLang = 'fr';
    
    public static function init($lang = 'fr') {
        self::$currentLang = in_array($lang, ['fr', 'en', 'ru']) ? $lang : 'fr';
        
        $langFile = __DIR__ . '/../languages/' . self::$currentLang . '.json';
        
        if (file_exists($langFile)) {
            $jsonContent = file_get_contents($langFile);
            self::$translations = json_decode($jsonContent, true);
        }
        
        // Si le fichier n'existe pas ou erreur, charger le français par défaut
        if (empty(self::$translations)) {
            $defaultFile = __DIR__ . '/../languages/fr.json';
            if (file_exists($defaultFile)) {
                $jsonContent = file_get_contents($defaultFile);
                self::$translations = json_decode($jsonContent, true);
            }
        }
    }
    
    public static function get($key, $default = '') {
        return isset(self::$translations[$key]) ? self::$translations[$key] : $default;
    }
    
    public static function getCurrentLang() {
        return self::$currentLang;
    }
    
    public static function getAvailableLanguages() {
        return [
            'fr' => 'Français',
            'en' => 'English', 
            'ru' => 'Русский'
        ];
    }
}

// Détection automatique de la langue
$lang = 'fr';
if (isset($_GET['lang']) && in_array($_GET['lang'], ['fr', 'en', 'ru'])) {
    $lang = $_GET['lang'];
    setcookie('site_lang', $lang, time() + (86400 * 30), "/"); // 30 jours
} elseif (isset($_COOKIE['site_lang'])) {
    $lang = $_COOKIE['site_lang'];
} elseif (isset($_SERVER['HTTP_ACCEPT_LANGUAGE'])) {
    $browserLang = substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 2);
    if (in_array($browserLang, ['fr', 'en', 'ru'])) {
        $lang = $browserLang;
    }
}

// Initialisation
Translation::init($lang);
?>