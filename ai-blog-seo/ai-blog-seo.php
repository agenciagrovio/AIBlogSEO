<?php
/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://matheusjardim.com
 * @since             1.0.0
 * @package           Ai_Blog_Seo
 *
 * @wordpress-plugin
 * Plugin Name:       AI Blog & SEO
 * Plugin URI:        https://matheusjardim.com/ai-blog-seo
 * Description:       Automação IA para blogs SEO. Gera conteúdo otimizado automaticamente usando inteligência artificial.
 * Version:           1.0.0
 * Author:            Matheus Jardim
 * Author URI:        https://matheusjardim.com
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       ai-blog-seo
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define( 'AI_BLOG_SEO_VERSION', '1.0.0' );

/**
 * Plugin constants
 */
define( 'AI_BLOG_SEO_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'AI_BLOG_SEO_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'AI_BLOG_SEO_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Autoload vendor dependencies
 */
require_once AI_BLOG_SEO_PLUGIN_DIR . 'vendor/autoload.php';

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-ai-blog-seo-activator.php
 */
function activate_ai_blog_seo() {
	require_once AI_BLOG_SEO_PLUGIN_DIR . 'includes/class-ai-blog-seo-activator.php';
	Ai_Blog_Seo_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-ai-blog-seo-deactivator.php
 */
function deactivate_ai_blog_seo() {
	require_once AI_BLOG_SEO_PLUGIN_DIR . 'includes/class-ai-blog-seo-deactivator.php';
	Ai_Blog_Seo_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_ai_blog_seo' );
register_deactivation_hook( __FILE__, 'deactivate_ai_blog_seo' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require AI_BLOG_SEO_PLUGIN_DIR . 'includes/class-ai-blog-seo.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_ai_blog_seo() {

	$plugin = new Ai_Blog_Seo();
	$plugin->run();

}
run_ai_blog_seo();