<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       https://matheusjardim.com
 * @since      1.0.0
 *
 * @package    Ai_Blog_Seo
 * @subpackage Ai_Blog_Seo/includes
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    Ai_Blog_Seo
 * @subpackage Ai_Blog_Seo/includes
 * @author     Matheus Jardim <contato@matheusjardim.com>
 */
class Ai_Blog_Seo_Public {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

		add_shortcode( 'ai_blog_posts', array( $this, 'ai_blog_posts_shortcode' ) );
	}

	/**
	 * Register the stylesheets for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {

		wp_enqueue_style( $this->plugin_name, AI_BLOG_SEO_PLUGIN_URL . 'admin/css/ai-blog-seo-admin.css', array(), $this->version, 'all' );
	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

		wp_enqueue_script( $this->plugin_name, AI_BLOG_SEO_PLUGIN_URL . 'admin/js/ai-blog-seo-admin.js', array( 'jquery' ), $this->version, false );
	}

	/**
	 * Shortcode to display AI generated posts.
	 *
	 * @since    1.0.0
	 * @param    array    $atts    Shortcode attributes.
	 * @return   string            HTML output.
	 */
	public function ai_blog_posts_shortcode( $atts ) {
		$atts = shortcode_atts( array(
			'limit' => 5,
			'category' => '',
			'author' => '',
		), $atts );

		$query_args = array(
			'post_type' => 'post',
			'posts_per_page' => intval( $atts['limit'] ),
			'meta_query' => array(
				array(
					'key' => '_ai_generated',
					'value' => '1',
					'compare' => '='
				)
			)
		);

		if ( ! empty( $atts['category'] ) ) {
			$query_args['category_name'] = sanitize_text_field( $atts['category'] );
		}

		if ( ! empty( $atts['author'] ) ) {
			$query_args['meta_query'][] = array(
				'key' => '_ai_author_name',
				'value' => sanitize_text_field( $atts['author'] ),
				'compare' => '='
			);
		}

		$posts = new WP_Query( $query_args );

		if ( ! $posts->have_posts() ) {
			return '<p>' . __( 'Nenhum post gerado por IA encontrado.', 'ai-blog-seo' ) . '</p>';
		}

		$output = '<div class="ai-blog-posts">';
		
		while ( $posts->have_posts() ) {
			$posts->the_post();
			$output .= '<article class="ai-post">';
			$output .= '<h3><a href="' . get_permalink() . '">' . get_the_title() . '</a></h3>';
			$output .= '<div class="ai-meta">';
			$output .= '<span class="ai-author">' . get_post_meta( get_the_ID(), '_ai_author_name', true ) . '</span>';
			$output .= '<span class="ai-date">' . get_the_date() . '</span>';
			$output .= '</div>';
			$output .= '<div class="ai-excerpt">' . get_the_excerpt() . '</div>';
			$output .= '</article>';
		}
		
		$output .= '</div>';

		wp_reset_postdata();

		return $output;
	}
}