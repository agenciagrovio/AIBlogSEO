<?php

/**
 * Define the internationalization functionality
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @link       https://matheusjardim.com
 * @since      1.0.0
 *
 * @package    Ai_Blog_Seo
 * @subpackage Ai_Blog_Seo/includes
 */

/**
 * Define the internationalization functionality.
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @since      1.0.0
 * @package    Ai_Blog_Seo
 * @subpackage Ai_Blog_Seo/includes
 * @author     Matheus Jardim <contato@matheusjardim.com>
 */
class Ai_Blog_Seo_i18n {

	/**
	 * Load the plugin text domain for translation.
	 *
	 * @since    1.0.0
	 */
	public function load_plugin_textdomain() {

		load_plugin_textdomain(
			'ai-blog-seo',
			false,
			dirname( dirname( plugin_basename( __FILE__ ) ) ) . '/languages/'
		);
	}
}