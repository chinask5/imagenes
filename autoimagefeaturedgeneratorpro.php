<?php
/**
 * Plugin Name: AutoImage Featured Generator Pro
 * Plugin URI: https://ejemplo.com/autoimagefeaturedgeneratorpro
 * Description: Genera automáticamente imágenes destacadas con IA para tus posts, con modificaciones anti-duplicación para Google Discover
 * Version: 1.0.0
 * Author: Tu Nombre
 * Author URI: https://ejemplo.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: autoimagefeaturedgeneratorpro
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 8.2
 */

// Si este archivo es llamado directamente, abortar
if (!defined('WPINC')) {
    die;
}

// Definir constantes del plugin
define('AIFGP_VERSION', '1.0.0');
define('AIFGP_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('AIFGP_PLUGIN_URL', plugin_dir_url(__FILE__));
define('AIFGP_PLUGIN_BASENAME', plugin_basename(__FILE__));

/**
 * Clase principal del plugin
 */
class AutoImageFeaturedGeneratorPro {
    
    /**
     * Instancia única del plugin
     */
    private static $instance = null;
    
    /**
     * Obtener instancia única
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Constructor
     */
    private function __construct() {
        $this->load_dependencies();
        $this->define_admin_hooks();
        $this->define_public_hooks();
    }
    
    /**
     * Cargar dependencias
     */
    private function load_dependencies() {
        require_once AIFGP_PLUGIN_DIR . 'includes/class-image-generator.php';
        require_once AIFGP_PLUGIN_DIR . 'includes/class-image-modifier.php';
        require_once AIFGP_PLUGIN_DIR . 'includes/class-ai-connector.php';
        require_once AIFGP_PLUGIN_DIR . 'admin/class-admin-settings.php';
    }
    
    /**
     * Definir hooks del admin
     */
    private function define_admin_hooks() {
        $admin_settings = new AIFGP_Admin_Settings();
        add_action('admin_menu', [$admin_settings, 'add_admin_menu']);
        add_action('admin_init', [$admin_settings, 'register_settings']);
        add_action('admin_enqueue_scripts', [$admin_settings, 'enqueue_admin_styles']);

        // AJAX hook for API testing
        add_action('wp_ajax_aifgp_test_api', [$admin_settings, 'handle_api_test']);
    }
    
    /**
     * Definir hooks públicos
     */
    private function define_public_hooks() {
        $image_generator = new AIFGP_Image_Generator();
        add_action('publish_post', [$image_generator, 'generate_featured_image_on_publish'], 10, 2);
    }
}

/**
 * Iniciar el plugin
 */
function run_autoimagefeaturedgeneratorpro() {
    return AutoImageFeaturedGeneratorPro::get_instance();
}

// Iniciar el plugin
run_autoimagefeaturedgeneratorpro();

/**
 * Activación del plugin
 */
register_activation_hook(__FILE__, 'aifgp_activate_plugin');
function aifgp_activate_plugin() {
    // Crear directorio de uploads si no existe
    $upload_dir = wp_upload_dir();
    $autoimages_dir = $upload_dir['basedir'] . '/autoimages';
    
    if (!file_exists($autoimages_dir)) {
        wp_mkdir_p($autoimages_dir);
    }
    
    // Establecer opciones por defecto
    $defaults = [
        'aifgp_enable_ai' => '1',
        'aifgp_api_key' => '',
        'aifgp_api_provider' => 'stable-diffusion',
        'aifgp_enable_modifications' => '1',
        'aifgp_modification_level' => 'medium',
        'aifgp_image_width' => '1200',
        'aifgp_image_height' => '628',
        'aifgp_add_title' => '1',
        'aifgp_logo_path' => ''
    ];
    
    foreach ($defaults as $key => $value) {
        if (get_option($key) === false) {
            add_option($key, $value);
        }
    }
}

/**
 * Desactivación del plugin
 */
register_deactivation_hook(__FILE__, 'aifgp_deactivate_plugin');
function aifgp_deactivate_plugin() {
    // Limpiar caché si es necesario
    wp_cache_flush();
}
