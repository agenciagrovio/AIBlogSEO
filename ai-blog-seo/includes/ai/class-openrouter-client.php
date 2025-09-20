<?php

/**
 * OpenRouter API client for AI content generation.
 *
 * @link       https://matheusjardim.com
 * @since      1.0.0
 *
 * @package    Ai_Blog_Seo
 * @subpackage Ai_Blog_Seo/includes/ai
 */

/**
 * OpenRouter API client class.
 *
 * @package    Ai_Blog_Seo
 * @subpackage Ai_Blog_Seo/includes/ai
 * @author     Matheus Jardim <contato@matheusjardim.com>
 */
class OpenRouter_Client {

        /**
         * OpenRouter API base URL
         *
         * @since    1.0.0
         * @access   private
         * @var      string    $api_base    The OpenRouter API base URL.
         */
        private $api_base = 'https://openrouter.ai/api/v1';

        /**
         * API key for OpenRouter
         *
         * @since    1.0.0
         * @access   private
         * @var      string    $api_key    The OpenRouter API key.
         */
        private $api_key;

        /**
         * Initialize the class and set its properties.
         *
         * @since    1.0.0
         * @param    string    $api_key    The OpenRouter API key.
         */
        public function __construct( $api_key = null ) {
                $this->api_key = $api_key ?: $this->get_api_key_from_settings();
        }

        /**
         * Get API key from WordPress settings.
         *
         * @since    1.0.0
         * @return   string    The API key.
         */
        private function get_api_key_from_settings() {
                $settings = get_option( 'ai_blog_seo_settings', array() );
                return $settings['openrouter_api_key'] ?? '';
        }

        /**
         * Generate text content using OpenRouter API.
         *
         * @since    1.0.0
         * @param    string    $prompt    The prompt for content generation.
         * @param    string    $model     The AI model to use.
         * @param    array     $options   Additional options.
         * @return   array|WP_Error       Response data or error.
         */
        public function generate_text( $prompt, $model = 'gpt-4', $options = array() ) {
                if ( empty( $this->api_key ) ) {
                        return new WP_Error( 'no_api_key', __( 'Chave da API OpenRouter não configurada.', 'ai-blog-seo' ) );
                }

                $defaults = array(
                        'max_tokens' => 2000,
                        'temperature' => 0.7,
                        'top_p' => 1,
                        'frequency_penalty' => 0,
                        'presence_penalty' => 0
                );

                $options = array_merge( $defaults, $options );

                $body = array(
                        'model' => $model,
                        'messages' => array(
                                array(
                                        'role' => 'user',
                                        'content' => $prompt
                                )
                        ),
                        'max_tokens' => $options['max_tokens'],
                        'temperature' => $options['temperature'],
                        'top_p' => $options['top_p'],
                        'frequency_penalty' => $options['frequency_penalty'],
                        'presence_penalty' => $options['presence_penalty']
                );

                $response = $this->make_request( '/chat/completions', $body );

                if ( is_wp_error( $response ) ) {
                        return $response;
                }

                $body = wp_remote_retrieve_body( $response );
                $data = json_decode( $body, true );

                if ( json_last_error() !== JSON_ERROR_NONE ) {
                        return new WP_Error( 'json_decode_error', __( 'Erro ao decodificar resposta da API.', 'ai-blog-seo' ) );
                }

                if ( isset( $data['error'] ) ) {
                        return new WP_Error( 'api_error', $data['error']['message'] ?? __( 'Erro na API OpenRouter.', 'ai-blog-seo' ) );
                }

                if ( ! isset( $data['choices'][0]['message']['content'] ) ) {
                        return new WP_Error( 'no_content', __( 'Nenhum conteúdo retornado pela API.', 'ai-blog-seo' ) );
                }

                return array(
                        'content' => $data['choices'][0]['message']['content'],
                        'usage' => $data['usage'] ?? array(),
                        'model' => $data['model'] ?? $model
                );
        }

        /**
         * Generate images using OpenRouter API.
         *
         * @since    1.0.0
         * @param    string    $prompt    The prompt for image generation.
         * @param    array     $options   Additional options.
         * @return   array|WP_Error       Response data or error.
         */
        public function generate_image( $prompt, $options = array() ) {
                if ( empty( $this->api_key ) ) {
                        return new WP_Error( 'no_api_key', __( 'Chave da API OpenRouter não configurada.', 'ai-blog-seo' ) );
                }

                $defaults = array(
                        'model' => 'dall-e-3',
                        'size' => '1024x1024',
                        'quality' => 'standard',
                        'n' => 1
                );

                $options = array_merge( $defaults, $options );

                $body = array(
                        'model' => $options['model'],
                        'prompt' => $prompt,
                        'size' => $options['size'],
                        'quality' => $options['quality'],
                        'n' => $options['n']
                );

                $response = $this->make_request( '/images/generations', $body );

                if ( is_wp_error( $response ) ) {
                        return $response;
                }

                $body = wp_remote_retrieve_body( $response );
                $data = json_decode( $body, true );

                if ( json_last_error() !== JSON_ERROR_NONE ) {
                        return new WP_Error( 'json_decode_error', __( 'Erro ao decodificar resposta da API.', 'ai-blog-seo' ) );
                }

                if ( isset( $data['error'] ) ) {
                        return new WP_Error( 'api_error', $data['error']['message'] ?? __( 'Erro na API OpenRouter.', 'ai-blog-seo' ) );
                }

                if ( ! isset( $data['data'][0]['url'] ) ) {
                        return new WP_Error( 'no_image', __( 'Nenhuma imagem retornada pela API.', 'ai-blog-seo' ) );
                }

                return array(
                        'images' => $data['data'],
                        'usage' => $data['usage'] ?? array()
                );
        }

        /**
         * Test API connection.
         *
         * @since    1.0.0
         * @return   bool|WP_Error    True if connection successful, error otherwise.
         */
        public function test_connection() {
                $response = $this->generate_text( 'Test connection', 'gpt-3.5-turbo', array( 'max_tokens' => 10 ) );
                
                if ( is_wp_error( $response ) ) {
                        return $response;
                }

                return true;
        }

        /**
         * Make HTTP request to OpenRouter API.
         *
         * @since    1.0.0
         * @param    string    $endpoint    The API endpoint.
         * @param    array     $body        Request body data.
         * @return   array|WP_Error         Response or error.
         */
        private function make_request( $endpoint, $body = array() ) {
                $url = $this->api_base . $endpoint;

                $headers = array(
                        'Authorization' => 'Bearer ' . $this->api_key,
                        'Content-Type' => 'application/json',
                        'HTTP-Referer' => home_url(),
                        'X-Title' => get_bloginfo( 'name' )
                );

                $args = array(
                        'method' => 'POST',
                        'headers' => $headers,
                        'body' => wp_json_encode( $body ),
                        'timeout' => 60,
                        'sslverify' => true
                );

                $response = wp_remote_request( $url, $args );

                if ( is_wp_error( $response ) ) {
                        return $response;
                }

                $response_code = wp_remote_retrieve_response_code( $response );

                if ( $response_code < 200 || $response_code >= 300 ) {
                        return new WP_Error( 'http_error', sprintf( __( 'Erro HTTP: %d', 'ai-blog-seo' ), $response_code ) );
                }

                return $response;
        }

        /**
         * Log API usage for monitoring.
         *
         * @since    1.0.0
         * @param    array    $usage    Usage data from API response.
         * @param    string   $type     Type of request (text, image).
         */
        public function log_usage( $usage, $type = 'text' ) {
                global $wpdb;

                $wpdb->insert(
                        $wpdb->prefix . 'ai_logs',
                        array(
                                'tipo' => 'usage',
                                'mensagem' => wp_json_encode( array(
                                        'type' => $type,
                                        'usage' => $usage,
                                        'timestamp' => current_time( 'timestamp' )
                                ) )
                        ),
                        array( '%s', '%s' )
                );
        }
}