<?php

/**
 * Campanhas functionality for the plugin.
 *
 * @link       https://matheusjardim.com
 * @since      1.0.0
 *
 * @package    Ai_Blog_Seo
 * @subpackage Ai_Blog_Seo/includes/admin
 */

/**
 * Campanhas functionality for the plugin.
 *
 * @package    Ai_Blog_Seo
 * @subpackage Ai_Blog_Seo/includes/admin
 * @author     Matheus Jardim <contato@matheusjardim.com>
 */
class Ai_Blog_Seo_Campanhas {

	/**
	 * Display campanhas list page.
	 *
	 * @since    1.0.0
	 */
	public function display() {
		include AI_BLOG_SEO_PLUGIN_DIR . 'admin/partials/admin-campanhas.php';
	}

	/**
	 * Display campaign configuration page.
	 *
	 * @since    1.0.0
	 */
	public function display_config() {
		include AI_BLOG_SEO_PLUGIN_DIR . 'admin/partials/admin-config-campanha.php';
	}

	/**
	 * Get all campaigns.
	 *
	 * @since    1.0.0
	 * @return   array    All campaigns data.
	 */
	public function get_campanhas() {
		global $wpdb;

		$campanhas = $wpdb->get_results( 
			"SELECT * FROM {$wpdb->prefix}ai_campanhas_meta ORDER BY data_criacao DESC"
		);

		return $campanhas;
	}

	/**
	 * Save campaign.
	 *
	 * @since    1.0.0
	 * @param    array    $data    Campaign data.
	 * @return   int|bool          Campaign ID or false on failure.
	 */
	public function save_campanha( $data ) {
		global $wpdb;

		$config_json = wp_json_encode( $data );

		$result = $wpdb->insert(
			$wpdb->prefix . 'ai_campanhas_meta',
			array(
				'nome' => sanitize_text_field( $data['nome'] ),
				'config_json' => $config_json,
				'status' => 'ativa'
			),
			array( '%s', '%s', '%s' )
		);

		return $result ? $wpdb->insert_id : false;
	}
}