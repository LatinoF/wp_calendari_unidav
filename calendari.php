<?php
/**
 * Plugin Name: Calendari
 * Description: Importa i calendari accademici e visualizza calendari filtrabili tramite shortcode.
 * Version: 4.18.5
 * Update URI: https://github.com/LatinoF/wp_calendari_unidav
 * Requires at least: 6.0
 * Requires PHP: 8.0
 * Author: LatinoF
 * Author URI: https://www.linkedin.com/in/latinof
 * Text Domain: calendari
 */

defined('ABSPATH') || exit;

if (defined('CALENDARI_FILE')) {
    if (is_admin()) {
        add_action('admin_notices', static function (): void {
            echo '<div class="notice notice-error"><p>' . esc_html__('Può essere attiva una sola copia di Calendari. Disattiva le altre copie e mantieni attiva la versione più recente.', 'calendari') . '</p></div>';
        });
    }
    return;
}

define('CALENDARI_VERSION', '4.18.5');
define('CALENDARI_DB_SCHEMA_VERSION', '1.0.3');
define('CALENDARI_DEGREE_DB_SCHEMA_VERSION', '1.0.0');
define('CALENDARI_FILE', __FILE__);
define('CALENDARI_DIR', plugin_dir_path(__FILE__));
define('CALENDARI_URL', plugin_dir_url(__FILE__));

require_once CALENDARI_DIR . 'includes/class-calendari-db.php';
require_once CALENDARI_DIR . 'includes/class-calendari-updater.php';
require_once CALENDARI_DIR . 'includes/class-calendari-degree-db.php';
require_once CALENDARI_DIR . 'includes/class-calendari-log.php';
require_once CALENDARI_DIR . 'includes/class-calendari-importer.php';
require_once CALENDARI_DIR . 'includes/class-calendari-degree-importer.php';
require_once CALENDARI_DIR . 'includes/class-calendari-degree-importer.php';
require_once CALENDARI_DIR . 'includes/class-calendari-colors.php';
require_once CALENDARI_DIR . 'includes/class-calendari-format.php';
require_once CALENDARI_DIR . 'includes/class-calendari-shortcode.php';
require_once CALENDARI_DIR . 'includes/class-calendari-launcher.php';
require_once CALENDARI_DIR . 'includes/class-calendari-admin.php';
require_once CALENDARI_DIR . 'includes/class-calendari-plugin.php';

register_activation_hook(CALENDARI_FILE, static function () {
    Calendari_DB::maybe_upgrade();
    Calendari_Degree_DB::maybe_upgrade();
    Calendari_Log::maybe_upgrade();
});

add_action('plugins_loaded', static function () {
    Calendari_Plugin::instance()->boot();
    new Calendari_Updater('LatinoF/wp_calendari_unidav', CALENDARI_FILE);
});
