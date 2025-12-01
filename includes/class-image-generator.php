<?php
/**
 * Clase para generar imágenes destacadas
 */

if (!defined('ABSPATH')) {
    exit;
}

class AIFGP_Image_Generator {
    
    /**
     * Generar imagen destacada cuando se publica un post
     */
    public function generate_featured_image_on_publish($post_id, $post) {
        // Verificar que no sea una revisión
        if (wp_is_post_revision($post_id)) {
            return;
        }
        
        // Verificar que no tenga ya una imagen destacada
        if (has_post_thumbnail($post_id)) {
            return;
        }
        
        // Verificar que sea un post
        if ($post->post_type !== 'post') {
            return;
        }
        
        // Generar la imagen
        $this->generate_and_attach_featured_image($post_id, $post);
    }
    
    /**
     * Generar y adjuntar la imagen destacada
     */
    private function generate_and_attach_featured_image($post_id, $post) {
        $post_title = $post->post_title;
        $enable_ai = get_option('aifgp_enable_ai', '1');
        
        $image_path = null;
        
        // Intentar generar con IA si está habilitado
        $is_fallback = false;
        if ($enable_ai === '1') {
            $ai_connector = new AIFGP_AI_Connector();
            $image_path = $ai_connector->generate_image($post_title, $post_id);
        }
        
        // Si la IA falló o está deshabilitada, usar fallback
        if (!$image_path || !file_exists($image_path)) {
            $image_path = $this->generate_fallback_image($post_title, $post_id);
            $is_fallback = true;
        }
        
        // Si no se pudo generar ninguna imagen, salir
        if (!$image_path || !file_exists($image_path)) {
            error_log('AIFGP: No se pudo generar imagen para el post ' . $post_id);
            return;
        }
        
        // Aplicar modificaciones anti-duplicación
        if (get_option('aifgp_enable_modifications', '1') === '1') {
            $modifier = new AIFGP_Image_Modifier();
            // Desactivar espejo si es fallback (porque tiene texto)
            $mod_options = [
                'allow_mirror' => !$is_fallback
            ];
            $image_path = $modifier->apply_modifications($image_path, $mod_options);
        }
        
        // Adjuntar la imagen al post
        $this->attach_image_to_post($image_path, $post_id, $post_title);
    }
    
    /**
     * Generar imagen de fallback
     */
    private function generate_fallback_image($title, $post_id) {
        $width = intval(get_option('aifgp_image_width', 1200));
        $height = intval(get_option('aifgp_image_height', 628));
        
        // Crear imagen
        $image = imagecreatetruecolor($width, $height);
        
        // Crear degradado (usando colores más brillantes)
        for ($i = 0; $i < $height; $i++) {
            // Mejor: Start #3498db -> End #8e44ad
            $r = intval(52 + ($i / $height) * (142 - 52));
            $g = intval(152 + ($i / $height) * (68 - 152));
            $b = intval(219 + ($i / $height) * (173 - 219));

            $color = imagecolorallocate($image, $r, $g, $b);
            imagefilledrectangle($image, 0, $i, $width, $i + 1, $color);
        }
        
        // Añadir logo si existe
        $this->add_logo_to_image($image, $width, $height);
        
        // Añadir título si está habilitado
        if (get_option('aifgp_add_title', '1') === '1') {
            $this->add_title_to_image($image, $title, $width, $height);
        }
        
        // Guardar imagen
        $upload_dir = wp_upload_dir();
        $autoimages_dir = $upload_dir['basedir'] . '/autoimages';
        $filename = 'post-' . $post_id . '-' . time() . '.jpg';
        $filepath = $autoimages_dir . '/' . $filename;
        
        imagejpeg($image, $filepath, 95);
        imagedestroy($image);
        
        return $filepath;
    }
    
    /**
     * Añadir logo a la imagen
     */
    private function add_logo_to_image($image, $width, $height) {
        $logo_path = get_option('aifgp_logo_path', '');
        
        // Si no hay logo personalizado, buscar el logo por defecto
        if (empty($logo_path)) {
            $upload_dir = wp_upload_dir();
            $default_logo = $upload_dir['basedir'] . '/logo.png';
            if (file_exists($default_logo)) {
                $logo_path = $default_logo;
            }
        }
        
        if (!empty($logo_path) && file_exists($logo_path)) {
            $logo_info = getimagesize($logo_path);
            if ($logo_info) {
                // Crear imagen del logo según su tipo
                switch ($logo_info[2]) {
                    case IMAGETYPE_PNG:
                        $logo = imagecreatefrompng($logo_path);
                        break;
                    case IMAGETYPE_JPEG:
                        $logo = imagecreatefromjpeg($logo_path);
                        break;
                    case IMAGETYPE_GIF:
                        $logo = imagecreatefromgif($logo_path);
                        break;
                    default:
                        return;
                }
                
                // Redimensionar logo si es necesario (máximo 200px de ancho)
                $logo_width = imagesx($logo);
                $logo_height = imagesy($logo);
                $max_logo_width = 200;
                
                if ($logo_width > $max_logo_width) {
                    $ratio = $max_logo_width / $logo_width;
                    $new_logo_width = $max_logo_width;
                    $new_logo_height = intval($logo_height * $ratio);
                    
                    $logo_resized = imagecreatetruecolor($new_logo_width, $new_logo_height);
                    imagealphablending($logo_resized, false);
                    imagesavealpha($logo_resized, true);
                    imagecopyresampled($logo_resized, $logo, 0, 0, 0, 0, $new_logo_width, $new_logo_height, $logo_width, $logo_height);
                    imagedestroy($logo);
                    $logo = $logo_resized;
                    $logo_width = $new_logo_width;
                    $logo_height = $new_logo_height;
                }
                
                // Posicionar logo en la esquina superior izquierda
                $logo_x = 40;
                $logo_y = 40;
                
                imagecopy($image, $logo, $logo_x, $logo_y, 0, 0, $logo_width, $logo_height);
                imagedestroy($logo);
            }
        }
    }
    
    /**
     * Añadir título a la imagen
     */
    private function add_title_to_image($image, $title, $width, $height) {
        $white = imagecolorallocate($image, 255, 255, 255);
        $black = imagecolorallocate($image, 0, 0, 0);
        
        // Truncar título si es muy largo
        $max_length = 60;
        if (strlen($title) > $max_length) {
            $title = substr($title, 0, $max_length) . '...';
        }
        
        // Usar fuente del sistema
        $font_size = 5;
        
        // Calcular posición centrada
        $text_width = imagefontwidth($font_size) * strlen($title);
        $text_height = imagefontheight($font_size);
        $x = ($width - $text_width) / 2;
        $y = ($height - $text_height) / 2;
        
        // Añadir sombra
        imagestring($image, $font_size, $x + 2, $y + 2, $title, $black);
        // Añadir texto
        imagestring($image, $font_size, $x, $y, $title, $white);
    }
    
    /**
     * Adjuntar imagen al post
     */
    private function attach_image_to_post($filepath, $post_id, $title) {
        $upload_dir = wp_upload_dir();
        $filename = basename($filepath);
        
        // Preparar el attachment
        $attachment = [
            'post_mime_type' => 'image/jpeg',
            'post_title' => 'Featured Image - ' . $title,
            'post_content' => '',
            'post_status' => 'inherit'
        ];
        
        // Insertar el attachment
        $attach_id = wp_insert_attachment($attachment, $filepath, $post_id);
        
        if (!is_wp_error($attach_id)) {
            // Generar metadata
            require_once(ABSPATH . 'wp-admin/includes/image.php');
            $attach_data = wp_generate_attachment_metadata($attach_id, $filepath);
            wp_update_attachment_metadata($attach_id, $attach_data);
            
            // Establecer como imagen destacada
            set_post_thumbnail($post_id, $attach_id);
        }
    }
}
