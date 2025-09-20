<?php

/**
 * Fired during plugin deactivation
 *
 * @link       https://matheusjardim.com
 * @since      1.0.0
 *
 * @package    Ai_Blog_Seo
 * @subpackage Ai_Blog_Seo/includes
 */

/**
 * Fired during plugin deactivation.
 *
 * This class defines all code necessary to run during the plugin's deactivation.
 *
 * @since      1.0.0
 * @package    Ai_Blog_Seo
 * @subpackage Ai_Blog_Seo/includes
 * @author     Matheus Jardim <contato@matheusjardim.com>
 */
class Ai_Blog_Seo_Deactivator {

	/**
	 * Plugin deactivation.
	 *
	 * Cleans up scheduled cron jobs and temporary data.
	 *
	 * @since    1.0.0
	 */
	public static function deactivate() {
		self::clear_cron_jobs();
		self::clear_transients();
	}

	/**
	 * Clear scheduled cron jobs.
	 *
	 * @since    1.0.0
	 */
	private static function clear_cron_jobs() {
		// Clear all AI Blog SEO cron jobs
		wp_clear_scheduled_hook( 'ai_blog_seo_generate_posts' );
		wp_clear_scheduled_hook( 'ai_blog_seo_cleanup_logs' );
		wp_clear_scheduled_hook( 'ai_blog_seo_check_api_limits' );
	}

	/**
	 * Clear cached transients.
	 *
	 * @since    1.0.0
	 */
	private static function clear_transients() {
		global $wpdb;

		// Delete all transients related to the plugin
		$wpdb->query(
			$wpdb->prepare(
				"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
				'%_transient_ai_blog_seo_%',
				'%_transient_timeout_ai_blog_seo_%'
			)
		);
	}
}