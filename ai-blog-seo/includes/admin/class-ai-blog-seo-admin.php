<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://matheusjardim.com
 * @since      1.0.0
 *
 * @package    Ai_Blog_Seo
 * @subpackage Ai_Blog_Seo/includes/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Ai_Blog_Seo
 * @subpackage Ai_Blog_Seo/includes/admin
 * @author     Matheus Jardim <contato@matheusjardim.com>
 */
class Ai_Blog_Seo_Admin {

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
	 * @param      string    $plugin_name       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

		// Load admin dependencies
		$this->load_dependencies();

		// Add AJAX hooks
		add_action( 'wp_ajax_ai_get_metrics', array( $this, 'ajax_get_metrics' ) );
		add_action( 'wp_ajax_ai_estimate_consumo', array( $this, 'ajax_estimate_consumo' ) );
		add_action( 'wp_ajax_ai_test_autor', array( $this, 'ajax_test_autor' ) );
		add_action( 'wp_ajax_ai_test_api', array( $this, 'ajax_test_api' ) );
	}

	/**
	 * Load admin dependencies.
	 *
	 * @since    1.0.0
	 */
	private function load_dependencies() {
		require_once AI_BLOG_SEO_PLUGIN_DIR . 'includes/admin/class-ai-blog-seo-dashboard.php';
		require_once AI_BLOG_SEO_PLUGIN_DIR . 'includes/admin/class-ai-blog-seo-campanhas.php';
		require_once AI_BLOG_SEO_PLUGIN_DIR . 'includes/admin/class-ai-blog-seo-autores.php';
		require_once AI_BLOG_SEO_PLUGIN_DIR . 'includes/admin/class-ai-blog-seo-configs.php';
	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {

		wp_enqueue_style( 
			$this->plugin_name, 
			AI_BLOG_SEO_PLUGIN_URL . 'admin/css/ai-blog-seo-admin.css', 
			array(), 
			$this->version, 
			'all' 
		);

		// Tailwind CSS via CDN
		wp_enqueue_style( 
			'tailwindcss', 
			'https://cdn.tailwindcss.com', 
			array(), 
			'3.3.0' 
		);
	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

		wp_enqueue_script( 
			$this->plugin_name, 
			AI_BLOG_SEO_PLUGIN_URL . 'admin/js/ai-blog-seo-admin.js', 
			array( 'jquery' ), 
			$this->version, 
			false 
		);

		// Chart.js via CDN
		wp_enqueue_script( 
			'chartjs', 
			'https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js', 
			array(), 
			'3.9.1', 
			false 
		);

		// Localize script for AJAX
		wp_localize_script( $this->plugin_name, 'ai_blog_seo_ajax', array(
			'ajax_url' => admin_url( 'admin-ajax.php' ),
			'nonce' => wp_create_nonce( 'ai_blog_seo_nonce' ),
			'strings' => array(
				'loading' => __( 'Carregando...', 'ai-blog-seo' ),
				'error' => __( 'Erro ao processar solicitação.', 'ai-blog-seo' ),
				'success' => __( 'Operação realizada com sucesso.', 'ai-blog-seo' ),
			)
		) );
	}

	/**
	 * Add plugin admin menu.
	 *
	 * @since    1.0.0
	 */
	public function admin_menu() {
		
		// Main menu
		add_menu_page(
			__( 'AI Blog & SEO', 'ai-blog-seo' ),
			__( 'AI Blog & SEO', 'ai-blog-seo' ),
			'manage_options',
			'ai-blog-seo',
			array( $this, 'display_dashboard' ),
			'dashicons-robot',
			30
		);

		// Dashboard submenu
		add_submenu_page(
			'ai-blog-seo',
			__( 'Dashboard', 'ai-blog-seo' ),
			__( 'Dashboard', 'ai-blog-seo' ),
			'manage_options',
			'ai-blog-seo',
			array( $this, 'display_dashboard' )
		);

		// Campanhas submenu
		add_submenu_page(
			'ai-blog-seo',
			__( 'Campanhas', 'ai-blog-seo' ),
			__( 'Campanhas', 'ai-blog-seo' ),
			'edit_ai_campaigns',
			'ai-blog-seo-campanhas',
			array( $this, 'display_campanhas' )
		);

		// Configuração da Campanha submenu
		add_submenu_page(
			'ai-blog-seo',
			__( 'Configuração da Campanha', 'ai-blog-seo' ),
			__( 'Nova Campanha', 'ai-blog-seo' ),
			'edit_ai_campaigns',
			'ai-blog-seo-nova-campanha',
			array( $this, 'display_nova_campanha' )
		);

		// Autores IA submenu
		add_submenu_page(
			'ai-blog-seo',
			__( 'Autores IA', 'ai-blog-seo' ),
			__( 'Autores IA', 'ai-blog-seo' ),
			'edit_ai_campaigns',
			'ai-blog-seo-autores',
			array( $this, 'display_autores' )
		);

		// Configurações submenu
		add_submenu_page(
			'ai-blog-seo',
			__( 'Configurações', 'ai-blog-seo' ),
			__( 'Configurações', 'ai-blog-seo' ),
			'manage_options',
			'ai-blog-seo-configs',
			array( $this, 'display_configs' )
		);

		// Ajuda submenu
		add_submenu_page(
			'ai-blog-seo',
			__( 'Ajuda', 'ai-blog-seo' ),
			__( 'Ajuda', 'ai-blog-seo' ),
			'edit_ai_campaigns',
			'ai-blog-seo-ajuda',
			array( $this, 'display_ajuda' )
		);
	}

	/**
	 * Display dashboard page.
	 *
	 * @since    1.0.0
	 */
	public function display_dashboard() {
		$dashboard = new Ai_Blog_Seo_Dashboard();
		$dashboard->display();
	}

	/**
	 * Display campanhas page.
	 *
	 * @since    1.0.0
	 */
	public function display_campanhas() {
		$campanhas = new Ai_Blog_Seo_Campanhas();
		$campanhas->display();
	}

	/**
	 * Display nova campanha page.
	 *
	 * @since    1.0.0
	 */
	public function display_nova_campanha() {
		$campanhas = new Ai_Blog_Seo_Campanhas();
		$campanhas->display_config();
	}

	/**
	 * Display autores page.
	 *
	 * @since    1.0.0
	 */
	public function display_autores() {
		$autores = new Ai_Blog_Seo_Autores();
		$autores->display();
	}

	/**
	 * Display configs page.
	 *
	 * @since    1.0.0
	 */
	public function display_configs() {
		$configs = new Ai_Blog_Seo_Configs();
		$configs->display();
	}

	/**
	 * Display ajuda page.
	 *
	 * @since    1.0.0
	 */
	public function display_ajuda() {
		include AI_BLOG_SEO_PLUGIN_DIR . 'admin/partials/admin-ajuda.php';
	}

	/**
	 * AJAX handler for getting metrics.
	 *
	 * @since    1.0.0
	 */
	public function ajax_get_metrics() {
		check_ajax_referer( 'ai_blog_seo_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( __( 'Acesso negado.', 'ai-blog-seo' ) );
		}

		global $wpdb;

		$metrics = array(
			'posts_gerados' => $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'post' AND post_status = 'publish' AND meta_value = '1'" ),
			'campanhas_ativas' => $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}ai_campanhas_meta WHERE status = 'ativa'" ),
			'autores_criados' => $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}ai_autores" ),
			'logs_recentes' => $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}ai_logs WHERE data_criacao > DATE_SUB(NOW(), INTERVAL 7 DAY)" ),
		);

		wp_send_json_success( $metrics );
	}

	/**
	 * AJAX handler for estimating consumption.
	 *
	 * @since    1.0.0
	 */
	public function ajax_estimate_consumo() {
		check_ajax_referer( 'ai_blog_seo_nonce', 'nonce' );

		if ( ! current_user_can( 'edit_ai_campaigns' ) ) {
			wp_die( __( 'Acesso negado.', 'ai-blog-seo' ) );
		}

		$pilares = intval( $_POST['pilares'] ?? 0 );
		$frequencia = sanitize_text_field( $_POST['frequencia'] ?? 'daily' );

		// Basic token estimation logic
		$tokens_por_post = 1500; // Estimate
		$multiplicador = 1;

		switch ( $frequencia ) {
			case 'hourly':
				$multiplicador = 24;
				break;
			case 'twice_daily':
				$multiplicador = 2;
				break;
			case 'daily':
				$multiplicador = 1;
				break;
			case 'weekly':
				$multiplicador = 0.14;
				break;
		}

		$tokens_por_dia = $pilares * $tokens_por_post * $multiplicador;

		wp_send_json_success( array( 'tokens_por_dia' => $tokens_por_dia ) );
	}

	/**
	 * AJAX handler for testing author.
	 *
	 * @since    1.0.0
	 */
	public function ajax_test_autor() {
		check_ajax_referer( 'ai_blog_seo_nonce', 'nonce' );

		if ( ! current_user_can( 'edit_ai_campaigns' ) ) {
			wp_die( __( 'Acesso negado.', 'ai-blog-seo' ) );
		}

		$autor_id = intval( $_POST['autor_id'] ?? 0 );

		// Mock response for now
		$sample_text = __( 'Este é um exemplo de texto gerado pelo autor IA selecionado. O tom e estilo refletem a personalidade configurada.', 'ai-blog-seo' );

		wp_send_json_success( array( 'sample_text' => $sample_text ) );
	}

	/**
	 * AJAX handler for testing API.
	 *
	 * @since    1.0.0
	 */
	public function ajax_test_api() {
		check_ajax_referer( 'ai_blog_seo_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( __( 'Acesso negado.', 'ai-blog-seo' ) );
		}

		$api_type = sanitize_text_field( $_POST['api_type'] ?? '' );

		// Mock API test response
		$test_result = array(
			'success' => true,
			'message' => sprintf( __( 'Conexão com %s bem-sucedida!', 'ai-blog-seo' ), $api_type )
		);

		wp_send_json_success( $test_result );
	}
}