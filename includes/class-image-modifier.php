<?php
/**
 * Clase para modificar imágenes y evitar duplicación
 */

if (!defined('ABSPATH')) {
    exit;
}

class AIFGP_Image_Modifier {
    
    /**
     * Aplicar modificaciones a la imagen
     */
    public function apply_modifications($image_path, $options = []) {
        if (!file_exists($image_path)) {
            return $image_path;
        }

        // Opciones por defecto
        $default_options = [
            'allow_mirror' => true
        ];
        $options = array_merge($default_options, $options);
        
        $modification_level = get_option('aifgp_modification_level', 'medium');
        
        // Cargar imagen
        $image_info = getimagesize($image_path);
        if (!$image_info) {
            return $image_path;
        }
        
        switch ($image_info[2]) {
            case IMAGETYPE_JPEG:
                $image = imagecreatefromjpeg($image_path);
                break;
            case IMAGETYPE_PNG:
                $image = imagecreatefrompng($image_path);
                break;
            case IMAGETYPE_GIF:
                $image = imagecreatefromgif($image_path);
                break;
            default:
                return $image_path;
        }
        
        if (!$image) {
            return $image_path;
        }
        
        $width = imagesx($image);
        $height = imagesy($image);
        
        // Aplicar modificaciones según el nivel
        $modifications = $this->get_modifications_by_level($modification_level);
        
        // 1. Efecto espejo horizontal (50% probabilidad)
        if ($options['allow_mirror'] && $modifications['mirror'] && rand(0, 1) === 1) {
            $image = $this->apply_horizontal_flip($image, $width, $height);
        }
        
        // 2. Rotación leve
        if ($modifications['rotation']) {
            $angle = $this->get_random_rotation_angle($modification_level);
            $image = $this->apply_rotation($image, $angle);
            // Actualizar dimensiones después de la rotación
            $width = imagesx($image);
            $height = imagesy($image);
        }
        
        // 3. Bordes con viñeta
        if ($modifications['vignette']) {
            $image = $this->apply_vignette($image, $width, $height, $modification_level);
        }
        
        // 4. Textura overlay (ruido)
        if ($modifications['noise']) {
            $image = $this->apply_noise($image, $width, $height, $modification_level);
        }
        
        // 5. Ajuste de brillo/contraste
        if ($modifications['brightness_contrast']) {
            $image = $this->apply_brightness_contrast($image, $modification_level);
        }
        
        // Guardar imagen modificada
        $new_path = $this->get_modified_path($image_path);
        imagejpeg($image, $new_path, 95);
        imagedestroy($image);
        
        // Eliminar imagen original si es diferente
        if ($new_path !== $image_path && file_exists($image_path)) {
            unlink($image_path);
        }
        
        return $new_path;
    }
    
    /**
     * Obtener modificaciones según el nivel
     */
    private function get_modifications_by_level($level) {
        $modifications = [
            'low' => [
                'mirror' => true,
                'rotation' => false,
                'vignette' => false,
                'noise' => false,
                'brightness_contrast' => false
            ],
            'medium' => [
                'mirror' => true,
                'rotation' => true,
                'vignette' => true,
                'noise' => false,
                'brightness_contrast' => true
            ],
            'high' => [
                'mirror' => true,
                'rotation' => true,
                'vignette' => true,
                'noise' => true,
                'brightness_contrast' => true
            ]
        ];
        
        return $modifications[$level] ?? $modifications['medium'];
    }
    
    /**
     * Aplicar flip horizontal
     */
    private function apply_horizontal_flip($image, $width, $height) {
        $flipped = imagecreatetruecolor($width, $height);
        
        for ($x = 0; $x < $width; $x++) {
            imagecopy($flipped, $image, $width - $x - 1, 0, $x, 0, 1, $height);
        }
        
        imagedestroy($image);
        return $flipped;
    }
    
    /**
     * Obtener ángulo de rotación aleatorio
     */
    private function get_random_rotation_angle($level) {
        $ranges = [
            'low' => [0.3, 0.8],
            'medium' => [0.5, 1.5],
            'high' => [0.5, 2.0]
        ];
        
        $range = $ranges[$level] ?? $ranges['medium'];
        $angle = $range[0] + (mt_rand() / mt_getrandmax()) * ($range[1] - $range[0]);
        
        // Aleatoriamente positivo o negativo
        return rand(0, 1) ? $angle : -$angle;
    }
    
    /**
     * Aplicar rotación
     */
    private function apply_rotation($image, $angle) {
        $bg_color = imagecolorallocate($image, 0, 0, 0);
        $rotated = imagerotate($image, $angle, $bg_color);
        imagedestroy($image);
        return $rotated;
    }
    
    /**
     * Aplicar viñeta
     */
    private function apply_vignette($image, $width, $height, $level) {
        $intensity = [
            'low' => 0.1,
            'medium' => 0.2,
            'high' => 0.3
        ];
        
        $vignette_strength = $intensity[$level] ?? $intensity['medium'];
        
        $center_x = $width / 2;
        $center_y = $height / 2;
        $max_distance = sqrt($center_x * $center_x + $center_y * $center_y);
        
        for ($y = 0; $y < $height; $y++) {
            for ($x = 0; $x < $width; $x++) {
                $distance = sqrt(pow($x - $center_x, 2) + pow($y - $center_y, 2));
                $factor = 1 - ($distance / $max_distance) * $vignette_strength;
                
                $rgb = imagecolorat($image, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;
                
                $r = intval($r * $factor);
                $g = intval($g * $factor);
                $b = intval($b * $factor);
                
                $new_color = imagecolorallocate($image, $r, $g, $b);
                imagesetpixel($image, $x, $y, $new_color);
            }
        }
        
        return $image;
    }
    
    /**
     * Aplicar ruido
     */
    private function apply_noise($image, $width, $height, $level) {
        $noise_levels = [
            'low' => 0.02,
            'medium' => 0.03,
            'high' => 0.04
        ];
        
        $noise_amount = $noise_levels[$level] ?? $noise_levels['medium'];
        $pixels_to_modify = intval($width * $height * $noise_amount);
        
        for ($i = 0; $i < $pixels_to_modify; $i++) {
            $x = rand(0, $width - 1);
            $y = rand(0, $height - 1);
            
            $rgb = imagecolorat($image, $x, $y);
            $r = ($rgb >> 16) & 0xFF;
            $g = ($rgb >> 8) & 0xFF;
            $b = $rgb & 0xFF;
            
            $noise = rand(-15, 15);
            $r = max(0, min(255, $r + $noise));
            $g = max(0, min(255, $g + $noise));
            $b = max(0, min(255, $b + $noise));
            
            $new_color = imagecolorallocate($image, $r, $g, $b);
            imagesetpixel($image, $x, $y, $new_color);
        }
        
        return $image;
    }
    
    /**
     * Aplicar ajuste de brillo/contraste
     */
    private function apply_brightness_contrast($image, $level) {
        $adjustments = [
            'low' => ['brightness' => 2, 'contrast' => 1],
            'medium' => ['brightness' => 5, 'contrast' => 2],
            'high' => ['brightness' => 8, 'contrast' => 3]
        ];
        
        $adjustment = $adjustments[$level] ?? $adjustments['medium'];
        
        // Aplicar brillo aleatorio
        $brightness = rand(-$adjustment['brightness'], $adjustment['brightness']);
        imagefilter($image, IMG_FILTER_BRIGHTNESS, $brightness);
        
        // Aplicar contraste aleatorio
        $contrast = rand(-$adjustment['contrast'], $adjustment['contrast']);
        imagefilter($image, IMG_FILTER_CONTRAST, $contrast);
        
        return $image;
    }
    
    /**
     * Obtener ruta para imagen modificada
     */
    private function get_modified_path($original_path) {
        $path_info = pathinfo($original_path);
        return $path_info['dirname'] . '/' . $path_info['filename'] . '-modified.' . $path_info['extension'];
    }
}
