<?php

/**
 * Autores functionality for the plugin.
 *
 * @link       https://matheusjardim.com
 * @since      1.0.0
 *
 * @package    Ai_Blog_Seo
 * @subpackage Ai_Blog_Seo/includes/admin
 */

/**
 * Autores functionality for the plugin.
 *
 * @package    Ai_Blog_Seo
 * @subpackage Ai_Blog_Seo/includes/admin
 * @author     Matheus Jardim <contato@matheusjardim.com>
 */
class Ai_Blog_Seo_Autores {

        /**
         * Display autores page.
         *
         * @since    1.0.0
         */
        public function display() {
                include AI_BLOG_SEO_PLUGIN_DIR . 'admin/partials/admin-autores.php';
        }

        /**
         * Get all authors.
         *
         * @since    1.0.0
         * @return   array    All authors data.
         */
        public function get_autores() {
                global $wpdb;

                $autores = $wpdb->get_results( 
                        "SELECT * FROM {$wpdb->prefix}ai_autores ORDER BY data_criacao DESC"
                );

                return $autores;
        }

        /**
         * Save author.
         *
         * @since    1.0.0
         * @param    array    $data    Author data.
         * @return   int|bool          Author ID or false on failure.
         */
        public function save_autor( $data ) {
                global $wpdb;

                $result = $wpdb->insert(
                        $wpdb->prefix . 'ai_autores',
                        array(
                                'nome' => sanitize_text_field( $data['nome'] ),
                                'bio' => sanitize_textarea_field( $data['bio'] ),
                                'especialidade' => sanitize_text_field( $data['especialidade'] ),
                                'tom' => sanitize_text_field( $data['tom'] ),
                                'motor_ia' => sanitize_text_field( $data['motor_ia'] ),
                                'avatar_url' => esc_url( $data['avatar_url'] )
                        ),
                        array( '%s', '%s', '%s', '%s', '%s', '%s' )
                );

                return $result ? $wpdb->insert_id : false;
        }
}