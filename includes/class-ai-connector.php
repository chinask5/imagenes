<?php
/**
 * Clase para conectar con APIs de IA
 */

if (!defined('ABSPATH')) {
    exit;
}

class AIFGP_AI_Connector {
    
    private $api_key;
    private $api_provider;
    
    public function __construct() {
        $this->api_key = get_option('aifgp_api_key', '');
        $this->api_provider = get_option('aifgp_api_provider', 'stable-diffusion');
    }
    
    /**
     * Generar imagen con IA
     */
    public function generate_image($prompt, $post_id) {
        if (empty($this->api_key)) {
            error_log('AIFGP: API key no configurada');
            return null;
        }
        
        // Mejorar el prompt
        $enhanced_prompt = $this->enhance_prompt($prompt);
        
        // Generar según el proveedor
        switch ($this->api_provider) {
            case 'stable-diffusion':
                return $this->generate_with_stable_diffusion($enhanced_prompt, $post_id);
            case 'openai':
                return $this->generate_with_openai($enhanced_prompt, $post_id);
            case 'replicate':
                return $this->generate_with_replicate($enhanced_prompt, $post_id);
            case 'huggingface':
                return $this->generate_with_huggingface($enhanced_prompt, $post_id);
            default:
                error_log('AIFGP: Proveedor de IA no reconocido: ' . $this->api_provider);
                return null;
        }
    }
    
    /**
     * Mejorar el prompt para mejores resultados
     */
    private function enhance_prompt($prompt) {
        $base_prompt = "Professional blog post featured image, modern design, high quality, ";
        $base_prompt .= "clean composition, vibrant colors, ";
        $base_prompt .= "about: " . $prompt;
        return $base_prompt;
    }
    
    /**
     * Generar con Stable Diffusion
     */
    private function generate_with_stable_diffusion($prompt, $post_id) {
        $width = intval(get_option('aifgp_image_width', 1200));
        $height = intval(get_option('aifgp_image_height', 628));
        
        $api_url = 'https://api.stability.ai/v1/generation/stable-diffusion-xl-1024-v1-0/text-to-image';
        
        $body = [
            'text_prompts' => [
                [
                    'text' => $prompt,
                    'weight' => 1
                ]
            ],
            'cfg_scale' => 7,
            'height' => $height,
            'width' => $width,
            'samples' => 1,
            'steps' => 30
        ];
        
        $response = wp_remote_post($api_url, [
            'headers' => [
                'Authorization' => 'Bearer ' . $this->api_key,
                'Content-Type' => 'application/json'
            ],
            'body' => json_encode($body),
            'timeout' => 60
        ]);
        
        if (is_wp_error($response)) {
            error_log('AIFGP: Error en Stable Diffusion - ' . $response->get_error_message());
            return null;
        }
        
        $body = json_decode(wp_remote_retrieve_body($response), true);
        
        if (isset($body['artifacts'][0]['base64'])) {
            return $this->save_base64_image($body['artifacts'][0]['base64'], $post_id);
        }
        
        return null;
    }
    
    /**
     * Generar con OpenAI DALL-E
     */
    private function generate_with_openai($prompt, $post_id) {
        $api_url = 'https://api.openai.com/v1/images/generations';
        
        $body = [
            'prompt' => $prompt,
            'n' => 1,
            'size' => '1024x1024',
            'model' => 'dall-e-3'
        ];
        
        $response = wp_remote_post($api_url, [
            'headers' => [
                'Authorization' => 'Bearer ' . $this->api_key,
                'Content-Type' => 'application/json'
            ],
            'body' => json_encode($body),
            'timeout' => 60
        ]);
        
        if (is_wp_error($response)) {
            error_log('AIFGP: Error en OpenAI - ' . $response->get_error_message());
            return null;
        }
        
        $body = json_decode(wp_remote_retrieve_body($response), true);
        
        if (isset($body['data'][0]['url'])) {
            return $this->download_image_from_url($body['data'][0]['url'], $post_id);
        }
        
        return null;
    }
    
    /**
     * Generar con Replicate
     */
    private function generate_with_replicate($prompt, $post_id) {
        $api_url = 'https://api.replicate.com/v1/predictions';
        
        $body = [
            'version' => 'stability-ai/sdxl:39ed52f2a78e934b3ba6e2a89f5b1c712de7dfea535525255b1aa35c5565e08b',
            'input' => [
                'prompt' => $prompt,
                'negative_prompt' => 'low quality, blurry, distorted',
                'width' => intval(get_option('aifgp_image_width', 1200)),
                'height' => intval(get_option('aifgp_image_height', 628))
            ]
        ];
        
        $response = wp_remote_post($api_url, [
            'headers' => [
                'Authorization' => 'Token ' . $this->api_key,
                'Content-Type' => 'application/json'
            ],
            'body' => json_encode($body),
            'timeout' => 60
        ]);
        
        if (is_wp_error($response)) {
            error_log('AIFGP: Error en Replicate - ' . $response->get_error_message());
            return null;
        }
        
        $body = json_decode(wp_remote_retrieve_body($response), true);
        
        // Replicate es asíncrono, necesitaría polling, por simplicidad retornamos null
        // En producción se implementaría el polling
        error_log('AIFGP: Replicate requiere implementación asíncrona completa');
        return null;
    }
    
    /**
     * Generar con HuggingFace
     */
    private function generate_with_huggingface($prompt, $post_id) {
        $api_url = 'https://api-inference.huggingface.co/models/stabilityai/stable-diffusion-xl-base-1.0';
        
        $body = [
            'inputs' => $prompt
        ];
        
        $response = wp_remote_post($api_url, [
            'headers' => [
                'Authorization' => 'Bearer ' . $this->api_key,
                'Content-Type' => 'application/json'
            ],
            'body' => json_encode($body),
            'timeout' => 60
        ]);
        
        if (is_wp_error($response)) {
            error_log('AIFGP: Error en HuggingFace - ' . $response->get_error_message());
            return null;
        }
        
        $image_data = wp_remote_retrieve_body($response);
        
        if (!empty($image_data)) {
            return $this->save_binary_image($image_data, $post_id);
        }
        
        return null;
    }
    
    /**
     * Guardar imagen desde base64
     */
    private function save_base64_image($base64_data, $post_id) {
        $upload_dir = wp_upload_dir();
        $autoimages_dir = $upload_dir['basedir'] . '/autoimages';
        $filename = 'ai-post-' . $post_id . '-' . time() . '.jpg';
        $filepath = $autoimages_dir . '/' . $filename;
        
        $image_data = base64_decode($base64_data);
        
        if (file_put_contents($filepath, $image_data)) {
            return $filepath;
        }
        
        return null;
    }
    
    /**
     * Descargar imagen desde URL
     */
    private function download_image_from_url($url, $post_id) {
        $response = wp_remote_get($url, ['timeout' => 30]);
        
        if (is_wp_error($response)) {
            return null;
        }
        
        $image_data = wp_remote_retrieve_body($response);
        
        return $this->save_binary_image($image_data, $post_id);
    }
    
    /**
     * Guardar imagen binaria
     */
    private function save_binary_image($image_data, $post_id) {
        $upload_dir = wp_upload_dir();
        $autoimages_dir = $upload_dir['basedir'] . '/autoimages';
        $filename = 'ai-post-' . $post_id . '-' . time() . '.jpg';
        $filepath = $autoimages_dir . '/' . $filename;
        
        if (file_put_contents($filepath, $image_data)) {
            return $filepath;
        }
        
        return null;
    }
}
