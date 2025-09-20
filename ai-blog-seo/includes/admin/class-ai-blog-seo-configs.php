<?php

/**
 * Configs functionality for the plugin.
 *
 * @link       https://matheusjardim.com
 * @since      1.0.0
 *
 * @package    Ai_Blog_Seo
 * @subpackage Ai_Blog_Seo/includes/admin
 */

/**
 * Configs functionality for the plugin.
 *
 * @package    Ai_Blog_Seo
 * @subpackage Ai_Blog_Seo/includes/admin
 * @author     Matheus Jardim <contato@matheusjardim.com>
 */
class Ai_Blog_Seo_Configs {

        /**
         * Display configs page.
         *
         * @since    1.0.0
         */
        public function display() {
                include AI_BLOG_SEO_PLUGIN_DIR . 'admin/partials/admin-configs.php';
        }

        /**
         * Get settings.
         *
         * @since    1.0.0
         * @return   array    Plugin settings.
         */
        public function get_settings() {
                return get_option( 'ai_blog_seo_settings', array() );
        }

        /**
         * Save settings.
         *
         * @since    1.0.0
         * @param    array    $settings    Settings data.
         * @return   bool                   True on success.
         */
        public function save_settings( $settings ) {
                return update_option( 'ai_blog_seo_settings', $settings );
        }
}