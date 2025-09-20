<?php

/**
 * Fired when the plugin is uninstalled.
 *
 * When populating this file, consider the following flow
 * of control:
 *
 * - This method should be static
 * - Check if the $_REQUEST content actually is the plugin name
 * - Run an admin referrer check to make sure it goes through authentication
 * - Verify the output of $_GET makes sense
 * - Repeat with other user roles. Best directly by using the links/query string parameters.
 * - Repeat things for multisite. Once for a single site in the network, once sitewide.
 *
 * This file may be updated more in future version of the Boilerplate; however, this is the
 * general skeleton and outline for how the file should work.
 *
 * For more information, see the following discussion:
 * https://github.com/tommcfarlin/WordPress-Plugin-Boilerplate/pull/123#issuecomment-28541913
 *
 * @link       https://matheusjardim.com
 * @since      1.0.0
 *
 * @package    Ai_Blog_Seo
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Delete plugin options
 */
delete_option( 'ai_blog_seo_settings' );
delete_option( 'ai_blog_seo_defaults' );
delete_option( 'ai_blog_seo_api_keys' );
delete_option( 'ai_blog_seo_version' );

/**
 * Drop custom tables
 */
global $wpdb;

$tables = array(
	$wpdb->prefix . 'ai_autores',
	$wpdb->prefix . 'ai_logs',
	$wpdb->prefix . 'ai_campanhas_meta'
);

foreach ( $tables as $table ) {
	$wpdb->query( "DROP TABLE IF EXISTS $table" );
}

/**
 * Clear any cached data that has been removed
 */
wp_cache_flush();