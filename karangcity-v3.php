<?php
/**
 * Plugin Name: KarangCity v3
 * Plugin URI:  https://karangcity.com
 * Description: Plateforme complète PWA: Application publique + Espace Agence professionnel
 * Version:     3.0.0
 * Author:      BibPro Digital (Abib Ndiaye)
 * Text Domain: karangcity
 */

if (!defined('ABSPATH')) { exit; }

// =========================================================
// CONSTANTS & AUTOLOADER
// =========================================================
define('KCV3_VER', '3.0.0');
define('KCV3_DIR', plugin_dir_path(__FILE__));
define('KCV3_URL', plugin_dir_url(__FILE__));

// Autoloader simple
spl_autoload_register(function($class) {
    if (strpos($class, 'KCV3\\') === 0) {
        $path = KCV3_DIR . 'classes/' . str_replace(['KCV3\\', '\\'], ['', '/'], $class) . '.php';
        if (file_exists($path)) {
            require_once $path;
        }
    }
});

// =========================================================
// CORE: INSTALLATION & ACTIVATION
// =========================================================
require_once KCV3_DIR . 'core/install.php';
require_once KCV3_DIR . 'core/database.php';

// =========================================================
// CORE: FRAMEWORK
// =========================================================
require_once KCV3_DIR . 'core/auth.php';
require_once KCV3_DIR . 'core/permissions.php';
require_once KCV3_DIR . 'core/api.php';

// =========================================================
// PUBLIC: Application client
// =========================================================
require_once KCV3_DIR . 'public/app.php';
require_once KCV3_DIR . 'public/shop.php';
require_once KCV3_DIR . 'public/activity.php';

// =========================================================
// AGENCY: Espace professionnel
// =========================================================
require_once KCV3_DIR . 'agency/dashboard.php';
require_once KCV3_DIR . 'agency/shops.php';
require_once KCV3_DIR . 'agency/tasks.php';
require_once KCV3_DIR . 'agency/team.php';
require_once KCV3_DIR . 'agency/accounting.php';
require_once KCV3_DIR . 'agency/reports.php';
require_once KCV3_DIR . 'agency/settings.php';

// =========================================================
// INITIALIZATION
// =========================================================
class KCV3 {
    public static function init() {
        register_activation_hook(__FILE__, [__CLASS__, 'activate']);
        add_action('plugins_loaded', [__CLASS__, 'load']);
    }

    public static function activate() {
        \KCV3\Install::run();
    }

    public static function load() {
        \KCV3\Database::maybe_upgrade();
        \KCV3\Auth::init();
        \KCV3\API::init();
        
        if (is_admin()) {
            \KCV3\Settings::init();
        }
    }
}

KCV3::init();
?>
