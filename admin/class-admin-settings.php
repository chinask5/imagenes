<?php
/**
 * Clase para el panel de administración
 */

if (!defined('ABSPATH')) {
    exit;
}

class AIFGP_Admin_Settings {

    /**
     * Añadir menú de administración
     */
    public function add_admin_menu() {
        add_options_page(
            'AutoImage Featured Generator Pro',
            'AutoImage Pro',
            'manage_options',
            'autoimagefeaturedgeneratorpro',
            [$this, 'render_settings_page']
        );
    }

    /**
     * Registrar ajustes
     */
    public function register_settings() {
        // Sección de API
        add_settings_section(
            'aifgp_api_section',
            'Configuración de IA',
            [$this, 'render_api_section'],
            'autoimagefeaturedgeneratorpro'
        );

        // Campo: Habilitar IA
        register_setting('aifgp_settings', 'aifgp_enable_ai');
        add_settings_field(
            'aifgp_enable_ai',
            'Habilitar Generación con IA',
            [$this, 'render_enable_ai_field'],
            'autoimagefeaturedgeneratorpro',
            'aifgp_api_section'
        );

        // Campo: Proveedor de API
        register_setting('aifgp_settings', 'aifgp_api_provider', [
            'sanitize_callback' => [$this, 'sanitize_api_provider']
        ]);
        add_settings_field(
            'aifgp_api_provider',
            'Proveedor de IA',
            [$this, 'render_api_provider_field'],
            'autoimagefeaturedgeneratorpro',
            'aifgp_api_section'
        );

        // Campo: API Key
        register_setting('aifgp_settings', 'aifgp_api_key', [
            'sanitize_callback' => [$this, 'sanitize_api_key']
        ]);
        add_settings_field(
            'aifgp_api_key',
            'Clave API',
            [$this, 'render_api_key_field'],
            'autoimagefeaturedgeneratorpro',
            'aifgp_api_section'
        );

        // Sección de modificaciones
        add_settings_section(
            'aifgp_modifications_section',
            'Modificaciones Anti-Duplicación',
            [$this, 'render_modifications_section'],
            'autoimagefeaturedgeneratorpro'
        );

        // Campo: Habilitar modificaciones
        register_setting('aifgp_settings', 'aifgp_enable_modifications');
        add_settings_field(
            'aifgp_enable_modifications',
            'Habilitar Modificaciones',
            [$this, 'render_enable_modifications_field'],
            'autoimagefeaturedgeneratorpro',
            'aifgp_modifications_section'
        );

        // Campo: Nivel de modificación
        register_setting('aifgp_settings', 'aifgp_modification_level');
        add_settings_field(
            'aifgp_modification_level',
            'Nivel de Modificación',
            [$this, 'render_modification_level_field'],
            'autoimagefeaturedgeneratorpro',
            'aifgp_modifications_section'
        );

        // Sección de imagen
        add_settings_section(
            'aifgp_image_section',
            'Configuración de Imagen',
            [$this, 'render_image_section'],
            'autoimagefeaturedgeneratorpro'
        );

        // Campo: Ancho
        register_setting('aifgp_settings', 'aifgp_image_width');
        add_settings_field(
            'aifgp_image_width',
            'Ancho de Imagen (px)',
            [$this, 'render_image_width_field'],
            'autoimagefeaturedgeneratorpro',
            'aifgp_image_section'
        );

        // Campo: Alto
        register_setting('aifgp_settings', 'aifgp_image_height');
        add_settings_field(
            'aifgp_image_height',
            'Alto de Imagen (px)',
            [$this, 'render_image_height_field'],
            'autoimagefeaturedgeneratorpro',
            'aifgp_image_section'
        );

        // Campo: Añadir título
        register_setting('aifgp_settings', 'aifgp_add_title');
        add_settings_field(
            'aifgp_add_title',
            'Añadir Título del Post',
            [$this, 'render_add_title_field'],
            'autoimagefeaturedgeneratorpro',
            'aifgp_image_section'
        );

        // Campo: Logo personalizado
        register_setting('aifgp_settings', 'aifgp_logo_path', [$this, 'sanitize_logo_upload']);
        add_settings_field(
            'aifgp_logo_path',
            'Logo Personalizado',
            [$this, 'render_logo_path_field'],
            'autoimagefeaturedgeneratorpro',
            'aifgp_image_section'
        );
    }

    /**
     * Renderizar página de ajustes
     */
    public function render_settings_page() {
        if (!current_user_can('manage_options')) {
            return;
        }

        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>

            <div class="aifgp-admin-header">
                <p>Plugin profesional para generar automáticamente imágenes destacadas con IA y modificaciones anti-duplicación para Google Discover.</p>
            </div>

            <form method="post" action="options.php" enctype="multipart/form-data">
                <?php settings_fields('aifgp_settings'); ?>
                <?php do_settings_sections('autoimagefeaturedgeneratorpro'); ?>

                <?php submit_button('Guardar Configuración'); ?>
            </form>

            <div class="aifgp-admin-footer">
                <h3>📚 Documentación</h3>
                <ul>
                    <li><strong>Stable Diffusion:</strong> Obtén tu API key en <a href="https://platform.stability.ai/" target="_blank">platform.stability.ai</a></li>
                    <li><strong>OpenAI DALL-E:</strong> Obtén tu API key en <a href="https://platform.openai.com/" target="_blank">platform.openai.com</a></li>
                    <li><strong>Replicate:</strong> Obtén tu API key en <a href="https://replicate.com/" target="_blank">replicate.com</a></li>
                    <li><strong>HuggingFace:</strong> Obtén tu API key en <a href="https://huggingface.co/settings/tokens" target="_blank">huggingface.co/settings/tokens</a></li>
                </ul>

                <h3>⚙️ Configuración Recomendada para Google Discover</h3>
                <ul>
                    <li><strong>Tamaño:</strong> 1200x628 px (óptimo para Discover)</li>
                    <li><strong>Nivel de modificación:</strong> Medium o High</li>
                    <li><strong>Logo:</strong> Subir logo transparente en PNG (máx. 200px ancho)</li>
                </ul>

                <h3>🚀 Funcionamiento</h3>
                <p>Cuando publiques un nuevo post, el plugin automáticamente:</p>
                <ol>
                    <li>Generará una imagen con IA basada en el título (si está habilitado)</li>
                    <li>Si falla, creará una imagen de fallback con degradado</li>
                    <li>Aplicará modificaciones anti-duplicación según el nivel configurado</li>
                    <li>Establecerá la imagen como imagen destacada del post</li>
                </ol>
            </div>
        </div>

        <style>
            .aifgp-admin-header {
                background: #f0f0f1;
                padding: 15px 20px;
                margin: 20px 0;
                border-left: 4px solid #2271b1;
            }
            .aifgp-admin-footer {
                margin-top: 30px;
                padding: 20px;
                background: #fff;
                border: 1px solid #ddd;
            }
            .aifgp-admin-footer h3 {
                margin-top: 20px;
                color: #2271b1;
            }
            .aifgp-admin-footer ul {
                list-style: disc;
                margin-left: 25px;
            }
        </style>
        <?php
    }

    /**
     * Secciones
     */
    public function render_api_section() {
        echo '<p>Configura la conexión con tu proveedor de IA para generar imágenes automáticamente.</p>';
    }

    public function render_modifications_section() {
        echo '<p>Las modificaciones ayudan a evitar que Google detecte imágenes duplicadas.</p>';
    }

    public function render_image_section() {
        echo '<p>Personaliza el tamaño y apariencia de las imágenes generadas.</p>';
    }

    /**
     * Campos
     */
    public function render_enable_ai_field() {
        $value = get_option('aifgp_enable_ai', '1');
        ?>
        <label>
            <input type="checkbox" name="aifgp_enable_ai" value="1" <?php checked($value, '1'); ?>>
            Activar generación con IA (si está desactivado, solo usará fallback)
        </label>
        <?php
    }

    public function render_api_provider_field() {
        $value = get_option('aifgp_api_provider', 'stable-diffusion');
        ?>
        <select name="aifgp_api_provider">
            <option value="stable-diffusion" <?php selected($value, 'stable-diffusion'); ?>>Stable Diffusion (Stability AI)</option>
            <option value="openai" <?php selected($value, 'openai'); ?>>OpenAI DALL-E 3</option>
            <option value="replicate" <?php selected($value, 'replicate'); ?>>Replicate</option>
            <option value="huggingface" <?php selected($value, 'huggingface'); ?>>HuggingFace</option>
        </select>
        <?php
    }

    public function render_api_key_field() {
        $value = get_option('aifgp_api_key', '');
        ?>
        <input type="password" name="aifgp_api_key" value="<?php echo esc_attr($value); ?>" class="regular-text" id="aifgp_api_key">
        <button type="button" class="button button-secondary" id="aifgp-test-api">Probar Conexión</button>
        <span id="aifgp-test-result" style="margin-left: 10px;"></span>
        <p class="description">Introduce tu clave API del proveedor seleccionado.</p>

        <?php $nonce = wp_create_nonce('aifgp_test_api_nonce'); ?>
        <script>
        jQuery(document).ready(function($) {
            $('#aifgp-test-api').on('click', function() {
                var btn = $(this);
                var result = $('#aifgp-test-result');
                var apiKey = $('#aifgp_api_key').val();
                var provider = $('select[name="aifgp_api_provider"]').val();
                var nonce = '<?php echo esc_js($nonce); ?>';

                if (!apiKey) {
                    result.css('color', 'red').text('Por favor introduce una API Key');
                    return;
                }

                btn.prop('disabled', true).text('Probando...');
                result.text('');

                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'aifgp_test_api',
                        api_key: apiKey,
                        provider: provider,
                        _ajax_nonce: nonce
                    },
                    success: function(response) {
                        if (response.success) {
                            result.css('color', 'green').text('¡Conexión exitosa! ' + response.data);
                        } else {
                            result.css('color', 'red').text('Error: ' + response.data);
                        }
                    },
                    error: function() {
                        result.css('color', 'red').text('Error de conexión con el servidor');
                    },
                    complete: function() {
                        btn.prop('disabled', false).text('Probar Conexión');
                    }
                });
            });
        });
        </script>
        <?php
    }

    public function render_enable_modifications_field() {
        $value = get_option('aifgp_enable_modifications', '1');
        ?>
        <label>
            <input type="checkbox" name="aifgp_enable_modifications" value="1" <?php checked($value, '1'); ?>>
            Aplicar modificaciones anti-duplicación a las imágenes
        </label>
        <?php
    }

    public function render_modification_level_field() {
        $value = get_option('aifgp_modification_level', 'medium');
        ?>
        <select name="aifgp_modification_level">
            <option value="low" <?php selected($value, 'low'); ?>>Bajo (solo espejo)</option>
            <option value="medium" <?php selected($value, 'medium'); ?>>Medio (recomendado)</option>
            <option value="high" <?php selected($value, 'high'); ?>>Alto (máxima modificación)</option>
        </select>
        <p class="description">
            <strong>Bajo:</strong> Efecto espejo horizontal<br>
            <strong>Medio:</strong> Espejo + rotación + viñeta + brillo/contraste<br>
            <strong>Alto:</strong> Todas las modificaciones incluido ruido
        </p>
        <?php
    }

    public function render_image_width_field() {
        $value = get_option('aifgp_image_width', 1200);
        ?>
        <input type="number" name="aifgp_image_width" value="<?php echo esc_attr($value); ?>" min="400" max="2000" step="1">
        <p class="description">Ancho recomendado para Google Discover: 1200px</p>
        <?php
    }

    public function render_image_height_field() {
        $value = get_option('aifgp_image_height', 628);
        ?>
        <input type="number" name="aifgp_image_height" value="<?php echo esc_attr($value); ?>" min="300" max="2000" step="1">
        <p class="description">Alto recomendado para Google Discover: 628px</p>
        <?php
    }

    public function render_add_title_field() {
        $value = get_option('aifgp_add_title', '1');
        ?>
        <label>
            <input type="checkbox" name="aifgp_add_title" value="1" <?php checked($value, '1'); ?>>
            Añadir el título del post en la imagen de fallback
        </label>
        <?php
    }

    public function render_logo_path_field() {
        $value = get_option('aifgp_logo_path', '');
        ?>
        <input type="file" name="aifgp_logo" accept="image/png,image/jpeg,image/jpg">
        <?php if (!empty($value) && file_exists($value)): ?>
            <p class="description">Logo actual: <code><?php echo esc_html(basename($value)); ?></code></p>
        <?php else: ?>
            <p class="description">No hay logo personalizado. Se usará /wp-content/uploads/logo.png si existe.</p>
        <?php endif; ?>
        <p class="description">Formato recomendado: PNG transparente, máximo 200px de ancho</p>
        <?php
    }

    /**
     * Sanitization callback for logo upload.
     *
     * @param string $input The existing database value.
     * @return string The new value to save.
     */
    public function sanitize_logo_upload($input) {
        // Check if a new logo has been uploaded
        if (isset($_FILES['aifgp_logo']) && !empty($_FILES['aifgp_logo']['name'])) {
            if (!function_exists('wp_handle_upload')) {
                require_once(ABSPATH . 'wp-admin/includes/file.php');
            }

            $uploadedfile = $_FILES['aifgp_logo'];
            $upload_overrides = ['test_form' => false];
            $movefile = wp_handle_upload($uploadedfile, $upload_overrides);

            if ($movefile && !isset($movefile['error'])) {
                // Return the file path of the newly uploaded logo
                return $movefile['file'];
            } else {
                // If there was an error, add a settings error to notify the user
                add_settings_error(
                    'aifgp_logo_path',
                    'aifgp_logo_upload_error',
                    'Error al subir el logo: ' . $movefile['error'],
                    'error'
                );
                // Return the old value to prevent it from being overwritten
                return $input;
            }
        }

        // If no new logo was uploaded, return the existing value.
        return $input;
    }

    /**
     * Sanitization callback for API Key.
     */
    public function sanitize_api_key($value) {
        // Preserve all characters except whitespace and tags
        return trim(strip_tags($value));
    }

    /**
     * Sanitization callback for API Provider.
     */
    public function sanitize_api_provider($value) {
        $allowed = ['stable-diffusion', 'openai', 'replicate', 'huggingface'];
        if (in_array($value, $allowed)) {
            return $value;
        }
        return 'stable-diffusion';
    }

    /**
     * Cargar estilos del admin
     */
    public function enqueue_admin_styles($hook) {
        if ($hook !== 'settings_page_autoimagefeaturedgeneratorpro') {
            return;
        }

        wp_enqueue_style('aifgp-admin', AIFGP_PLUGIN_URL . 'admin/css/admin-styles.css', [], AIFGP_VERSION);
    }

    /**
     * Manejar prueba de API vía AJAX
     */
    public function handle_api_test() {
        check_ajax_referer('aifgp_test_api_nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permisos insuficientes');
        }

        $api_key = isset($_POST['api_key']) ? sanitize_text_field($_POST['api_key']) : '';
        $provider = isset($_POST['provider']) ? sanitize_text_field($_POST['provider']) : '';

        if (empty($api_key)) {
            wp_send_json_error('API Key requerida');
        }

        // Instanciar conector pasando credenciales temporales
        $connector = new AIFGP_AI_Connector($api_key, $provider);
        $result = $connector->test_connection();

        if ($result === true) {
            wp_send_json_success('Conexión verificada correctamente.');
        } else {
            wp_send_json_error($result);
        }
    }
}
