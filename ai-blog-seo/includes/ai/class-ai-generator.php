<?php

/**
 * AI content generator using OpenRouter API.
 *
 * @link       https://matheusjardim.com
 * @since      1.0.0
 *
 * @package    Ai_Blog_Seo
 * @subpackage Ai_Blog_Seo/includes/ai
 */

// Include the OpenRouter client
require_once AI_BLOG_SEO_PLUGIN_DIR . 'includes/ai/class-openrouter-client.php';

/**
 * AI content generator class.
 *
 * @package    Ai_Blog_Seo
 * @subpackage Ai_Blog_Seo/includes/ai
 * @author     Matheus Jardim <contato@matheusjardim.com>
 */
class Ai_Generator {

        /**
         * OpenRouter API client
         *
         * @since    1.0.0
         * @access   private
         * @var      OpenRouter_Client    $client    The OpenRouter API client.
         */
        private $client;

        /**
         * Initialize the class and set its properties.
         *
         * @since    1.0.0
         */
        public function __construct() {
                $this->client = new OpenRouter_Client();
        }

        /**
         * Generate a blog post using AI.
         *
         * @since    1.0.0
         * @param    array    $campaign_config    Campaign configuration.
         * @param    array    $author_config      Author configuration.
         * @return   array|WP_Error              Generated post data or error.
         */
        public function generate_post( $campaign_config, $author_config = null ) {
                $prompt = $this->build_post_prompt( $campaign_config, $author_config );

                $model = $author_config['motor_ia'] ?? 'gpt-4';
                $options = array(
                        'max_tokens' => 3000,
                        'temperature' => 0.7
                );

                $response = $this->client->generate_text( $prompt, $model, $options );

                if ( is_wp_error( $response ) ) {
                        return $response;
                }

                // Log usage
                if ( isset( $response['usage'] ) ) {
                        $this->client->log_usage( $response['usage'], 'text' );
                }

                $parsed_content = $this->parse_generated_content( $response['content'] );

                return array(
                        'title' => $parsed_content['title'],
                        'content' => $parsed_content['content'],
                        'excerpt' => $parsed_content['excerpt'],
                        'tags' => $parsed_content['tags'],
                        'meta_description' => $parsed_content['meta_description'],
                        'raw_response' => $response['content'],
                        'model_used' => $response['model'],
                        'usage' => $response['usage']
                );
        }

        /**
         * Generate featured image using AI.
         *
         * @since    1.0.0
         * @param    string    $title        Post title.
         * @param    string    $content      Post content.
         * @param    array     $options      Image options.
         * @return   array|WP_Error          Generated image data or error.
         */
        public function generate_featured_image( $title, $content, $options = array() ) {
                $image_prompt = $this->build_image_prompt( $title, $content );

                $response = $this->client->generate_image( $image_prompt, $options );

                if ( is_wp_error( $response ) ) {
                        return $response;
                }

                // Log usage
                if ( isset( $response['usage'] ) ) {
                        $this->client->log_usage( $response['usage'], 'image' );
                }

                return $response;
        }

        /**
         * Build prompt for post generation.
         *
         * @since    1.0.0
         * @param    array    $campaign_config    Campaign configuration.
         * @param    array    $author_config      Author configuration.
         * @return   string                       Generated prompt.
         */
        private function build_post_prompt( $campaign_config, $author_config = null ) {
                $prompt = "Você é um redator especializado em SEO. ";

                // Add author personality if provided
                if ( $author_config ) {
                        $prompt .= sprintf(
                                "Você está escrevendo como %s, %s. Seu tom é %s. ",
                                $author_config['nome'] ?? 'Autor IA',
                                $author_config['bio'] ?? 'especialista em conteúdo',
                                $author_config['tom'] ?? 'profissional'
                        );
                }

                $prompt .= "\n\nEscreva um artigo completo de blog seguindo estas especificações:\n\n";

                // Campaign specifications
                if ( isset( $campaign_config['objetivo'] ) ) {
                        $prompt .= "Objetivo: " . $campaign_config['objetivo'] . "\n";
                }

                if ( isset( $campaign_config['keywords'] ) ) {
                        $prompt .= "Palavras-chave principais: " . implode( ', ', (array) $campaign_config['keywords'] ) . "\n";
                }

                if ( isset( $campaign_config['idioma'] ) ) {
                        $prompt .= "Idioma: " . $campaign_config['idioma'] . "\n";
                }

                $prompt .= "\nEstruture a resposta EXATAMENTE neste formato:\n\n";
                $prompt .= "[TÍTULO]\n";
                $prompt .= "(Título otimizado para SEO)\n\n";
                $prompt .= "[RESUMO]\n";
                $prompt .= "(Resumo de 2-3 frases)\n\n";
                $prompt .= "[CONTEÚDO]\n";
                $prompt .= "(Artigo completo com cabeçalhos H2 e H3, mínimo 800 palavras)\n\n";
                $prompt .= "[TAGS]\n";
                $prompt .= "(5-8 tags separadas por vírgula)\n\n";
                $prompt .= "[META_DESCRIPTION]\n";
                $prompt .= "(Meta descrição de 150-160 caracteres)";

                return $prompt;
        }

        /**
         * Build prompt for image generation.
         *
         * @since    1.0.0
         * @param    string    $title      Post title.
         * @param    string    $content    Post content.
         * @return   string                Image prompt.
         */
        private function build_image_prompt( $title, $content ) {
                // Extract key concepts from title and content
                $keywords = $this->extract_image_keywords( $title, $content );

                $prompt = "Create a professional, high-quality image for a blog post. ";
                $prompt .= "The image should be relevant to: " . implode( ', ', $keywords ) . ". ";
                $prompt .= "Style: modern, clean, professional, suitable for web use. ";
                $prompt .= "No text overlays, focus on visual impact.";

                return $prompt;
        }

        /**
         * Parse generated content into structured data.
         *
         * @since    1.0.0
         * @param    string    $content    Raw generated content.
         * @return   array                 Parsed content data.
         */
        private function parse_generated_content( $content ) {
                $parsed = array(
                        'title' => '',
                        'content' => '',
                        'excerpt' => '',
                        'tags' => array(),
                        'meta_description' => ''
                );

                // Extract title
                if ( preg_match( '/\[TÍTULO\]\s*\n(.+?)\n/s', $content, $matches ) ) {
                        $parsed['title'] = trim( $matches[1] );
                }

                // Extract excerpt/summary
                if ( preg_match( '/\[RESUMO\]\s*\n(.+?)\n\n/s', $content, $matches ) ) {
                        $parsed['excerpt'] = trim( $matches[1] );
                }

                // Extract main content
                if ( preg_match( '/\[CONTEÚDO\]\s*\n(.+?)\n\n\[/s', $content, $matches ) ) {
                        $parsed['content'] = trim( $matches[1] );
                } elseif ( preg_match( '/\[CONTEÚDO\]\s*\n(.+?)$/s', $content, $matches ) ) {
                        $parsed['content'] = trim( $matches[1] );
                }

                // Extract tags
                if ( preg_match( '/\[TAGS\]\s*\n(.+?)\n/s', $content, $matches ) ) {
                        $tags_string = trim( $matches[1] );
                        $parsed['tags'] = array_map( 'trim', explode( ',', $tags_string ) );
                }

                // Extract meta description
                if ( preg_match( '/\[META_DESCRIPTION\]\s*\n(.+?)(?:\n|$)/s', $content, $matches ) ) {
                        $parsed['meta_description'] = trim( $matches[1] );
                }

                // Fallbacks if parsing fails
                if ( empty( $parsed['title'] ) ) {
                        $lines = explode( "\n", $content );
                        $parsed['title'] = trim( $lines[0] ) ?: 'Post Gerado por IA';
                }

                if ( empty( $parsed['content'] ) ) {
                        $parsed['content'] = $content;
                }

                if ( empty( $parsed['excerpt'] ) ) {
                        $parsed['excerpt'] = wp_trim_words( strip_tags( $parsed['content'] ), 30 );
                }

                return $parsed;
        }

        /**
         * Extract keywords for image generation.
         *
         * @since    1.0.0
         * @param    string    $title      Post title.
         * @param    string    $content    Post content.
         * @return   array                 Keywords for image.
         */
        private function extract_image_keywords( $title, $content ) {
                $text = $title . ' ' . wp_strip_all_tags( $content );
                $words = str_word_count( strtolower( $text ), 1, 'áàâãéèêíìîóòôõúùûç' );

                // Filter out common words
                $stop_words = array( 'o', 'a', 'de', 'para', 'com', 'em', 'por', 'do', 'da', 'no', 'na', 'um', 'uma', 'que', 'se', 'é', 'ou', 'as', 'os', 'the', 'and', 'or', 'but', 'in', 'on', 'at', 'to', 'for', 'of', 'with', 'by' );
                $keywords = array_diff( $words, $stop_words );

                // Get most frequent words
                $word_count = array_count_values( $keywords );
                arsort( $word_count );

                return array_slice( array_keys( $word_count ), 0, 5 );
        }

        /**
         * Create WordPress post from generated content.
         *
         * @since    1.0.0
         * @param    array    $generated_data    Generated post data.
         * @param    array    $campaign_config   Campaign configuration.
         * @param    array    $author_config     Author configuration.
         * @return   int|WP_Error               Post ID or error.
         */
        public function create_wordpress_post( $generated_data, $campaign_config, $author_config = null ) {
                $post_data = array(
                        'post_title' => $generated_data['title'],
                        'post_content' => $generated_data['content'],
                        'post_excerpt' => $generated_data['excerpt'],
                        'post_status' => $campaign_config['auto_publish'] ?? false ? 'publish' : 'draft',
                        'post_type' => 'post',
                        'post_author' => get_current_user_id(),
                        'meta_input' => array(
                                '_ai_generated' => '1',
                                '_ai_campaign_id' => $campaign_config['id'] ?? '',
                                '_ai_author_name' => $author_config['nome'] ?? 'IA',
                                '_ai_model_used' => $generated_data['model_used'] ?? '',
                                '_ai_raw_response' => $generated_data['raw_response'] ?? '',
                                '_yoast_wpseo_metadesc' => $generated_data['meta_description'] ?? ''
                        )
                );

                // Set category if specified
                if ( isset( $campaign_config['categorias'] ) && ! empty( $campaign_config['categorias'] ) ) {
                        $post_data['post_category'] = (array) $campaign_config['categorias'];
                }

                $post_id = wp_insert_post( $post_data );

                if ( is_wp_error( $post_id ) ) {
                        return $post_id;
                }

                // Add tags
                if ( ! empty( $generated_data['tags'] ) ) {
                        wp_set_post_tags( $post_id, $generated_data['tags'] );
                }

                // Log successful generation
                global $wpdb;
                $wpdb->insert(
                        $wpdb->prefix . 'ai_logs',
                        array(
                                'tipo' => 'post_generated',
                                'mensagem' => sprintf( 'Post "%s" gerado com sucesso (ID: %d)', $generated_data['title'], $post_id ),
                                'campanha_id' => $campaign_config['id'] ?? null
                        ),
                        array( '%s', '%s', '%d' )
                );

                return $post_id;
        }

        /**
         * Schedule post generation via WP Cron.
         *
         * @since    1.0.0
         * @param    int       $campaign_id    Campaign ID.
         * @param    string    $frequency      Frequency (daily, twice_daily, etc.).
         */
        public function schedule_generation( $campaign_id, $frequency = 'daily' ) {
                $hook = 'ai_blog_seo_generate_post_' . $campaign_id;

                // Clear existing schedule
                wp_clear_scheduled_hook( $hook, array( $campaign_id ) );

                // Schedule new generation
                wp_schedule_event( time(), $frequency, $hook, array( $campaign_id ) );

                // Add action hook
                add_action( $hook, array( $this, 'cron_generate_post' ) );
        }

        /**
         * Cron job callback for generating posts.
         *
         * @since    1.0.0
         * @param    int    $campaign_id    Campaign ID.
         */
        public function cron_generate_post( $campaign_id ) {
                global $wpdb;

                // Get campaign configuration
                $campaign = $wpdb->get_row(
                        $wpdb->prepare(
                                "SELECT * FROM {$wpdb->prefix}ai_campanhas_meta WHERE id = %d AND status = 'ativa'",
                                $campaign_id
                        )
                );

                if ( ! $campaign ) {
                        return;
                }

                $config = json_decode( $campaign->config_json, true );

                // Get random author if configured
                $author_config = null;
                if ( isset( $config['use_ai_authors'] ) && $config['use_ai_authors'] ) {
                        $authors = $wpdb->get_results( "SELECT * FROM {$wpdb->prefix}ai_autores ORDER BY RAND() LIMIT 1" );
                        if ( ! empty( $authors ) ) {
                                $author_config = (array) $authors[0];
                        }
                }

                // Generate post
                $result = $this->generate_post( $config, $author_config );

                if ( is_wp_error( $result ) ) {
                        // Log error
                        $wpdb->insert(
                                $wpdb->prefix . 'ai_logs',
                                array(
                                        'tipo' => 'error',
                                        'mensagem' => 'Erro na geração automática: ' . $result->get_error_message(),
                                        'campanha_id' => $campaign_id
                                ),
                                array( '%s', '%s', '%d' )
                        );
                        return;
                }

                // Create WordPress post
                $post_id = $this->create_wordpress_post( $result, $config, $author_config );

                if ( is_wp_error( $post_id ) ) {
                        // Log error
                        $wpdb->insert(
                                $wpdb->prefix . 'ai_logs',
                                array(
                                        'tipo' => 'error',
                                        'mensagem' => 'Erro ao criar post: ' . $post_id->get_error_message(),
                                        'campanha_id' => $campaign_id
                                ),
                                array( '%s', '%s', '%d' )
                        );
                }
        }
}