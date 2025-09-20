<?php

/**
 * Dashboard functionality for the plugin.
 *
 * @link       https://matheusjardim.com
 * @since      1.0.0
 *
 * @package    Ai_Blog_Seo
 * @subpackage Ai_Blog_Seo/includes/admin
 */

/**
 * Dashboard functionality for the plugin.
 *
 * @package    Ai_Blog_Seo
 * @subpackage Ai_Blog_Seo/includes/admin
 * @author     Matheus Jardim <contato@matheusjardim.com>
 */
class Ai_Blog_Seo_Dashboard {

	/**
	 * Display dashboard page.
	 *
	 * @since    1.0.0
	 */
	public function display() {
		include AI_BLOG_SEO_PLUGIN_DIR . 'admin/partials/admin-dashboard.php';
	}

	/**
	 * Get dashboard metrics.
	 *
	 * @since    1.0.0
	 * @return   array    Dashboard metrics data.
	 */
	public function get_metrics() {
		global $wpdb;

		// Posts gerados por IA
		$posts_gerados = $wpdb->get_var( 
			"SELECT COUNT(*) FROM {$wpdb->posts} p 
			INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id 
			WHERE p.post_type = 'post' 
			AND p.post_status = 'publish' 
			AND pm.meta_key = '_ai_generated' 
			AND pm.meta_value = '1'"
		);

		// Campanhas ativas
		$campanhas_ativas = $wpdb->get_var( 
			"SELECT COUNT(*) FROM {$wpdb->prefix}ai_campanhas_meta WHERE status = 'ativa'"
		);

		// Posts pendentes de revisão
		$posts_revisao = $wpdb->get_var( 
			"SELECT COUNT(*) FROM {$wpdb->posts} p 
			INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id 
			WHERE p.post_type = 'post' 
			AND p.post_status = 'draft' 
			AND pm.meta_key = '_ai_generated' 
			AND pm.meta_value = '1'"
		);

		// Autores IA criados
		$autores_criados = $wpdb->get_var( 
			"SELECT COUNT(*) FROM {$wpdb->prefix}ai_autores"
		);

		// Logs de erro recentes (últimos 7 dias)
		$logs_erro = $wpdb->get_var( 
			"SELECT COUNT(*) FROM {$wpdb->prefix}ai_logs 
			WHERE tipo = 'error' 
			AND data_criacao > DATE_SUB(NOW(), INTERVAL 7 DAY)"
		);

		// Posts criados por mês (últimos 6 meses)
		$posts_por_mes = $wpdb->get_results( 
			"SELECT DATE_FORMAT(post_date, '%Y-%m') as mes, COUNT(*) as total 
			FROM {$wpdb->posts} p 
			INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id 
			WHERE p.post_type = 'post' 
			AND p.post_status = 'publish' 
			AND pm.meta_key = '_ai_generated' 
			AND pm.meta_value = '1' 
			AND p.post_date > DATE_SUB(NOW(), INTERVAL 6 MONTH) 
			GROUP BY DATE_FORMAT(post_date, '%Y-%m') 
			ORDER BY mes ASC"
		);

		return array(
			'posts_gerados' => intval( $posts_gerados ),
			'campanhas_ativas' => intval( $campanhas_ativas ),
			'posts_revisao' => intval( $posts_revisao ),
			'autores_criados' => intval( $autores_criados ),
			'logs_erro' => intval( $logs_erro ),
			'posts_por_mes' => $posts_por_mes,
		);
	}

	/**
	 * Get recent posts.
	 *
	 * @since    1.0.0
	 * @return   array    Recent AI generated posts.
	 */
	public function get_recent_posts() {
		$query = new WP_Query( array(
			'post_type' => 'post',
			'posts_per_page' => 10,
			'meta_query' => array(
				array(
					'key' => '_ai_generated',
					'value' => '1',
					'compare' => '='
				)
			),
			'orderby' => 'date',
			'order' => 'DESC'
		) );

		$posts = array();
		while ( $query->have_posts() ) {
			$query->the_post();
			$posts[] = array(
				'id' => get_the_ID(),
				'title' => get_the_title(),
				'date' => get_the_date(),
				'status' => get_post_status(),
				'author' => get_post_meta( get_the_ID(), '_ai_author_name', true ),
				'url' => get_permalink()
			);
		}
		wp_reset_postdata();

		return $posts;
	}

	/**
	 * Get recent alerts.
	 *
	 * @since    1.0.0
	 * @return   array    Recent system alerts.
	 */
	public function get_alerts() {
		global $wpdb;

		$alerts = $wpdb->get_results( 
			"SELECT * FROM {$wpdb->prefix}ai_logs 
			WHERE tipo IN ('warning', 'error') 
			ORDER BY data_criacao DESC 
			LIMIT 5"
		);

		return $alerts;
	}

	/**
	 * Check API health.
	 *
	 * @since    1.0.0
	 * @return   array    API health status.
	 */
	public function check_api_health() {
		$settings = get_option( 'ai_blog_seo_settings', array() );
		
		$health = array(
			'openrouter' => array(
				'status' => ! empty( $settings['openrouter_api_key'] ) ? 'configured' : 'not_configured',
				'message' => ! empty( $settings['openrouter_api_key'] ) ? 
					__( 'API configurada', 'ai-blog-seo' ) : 
					__( 'Chave API não configurada', 'ai-blog-seo' )
			),
			'google_sheets' => array(
				'status' => ! empty( $settings['google_sheets_credentials'] ) ? 'configured' : 'not_configured',
				'message' => ! empty( $settings['google_sheets_credentials'] ) ? 
					__( 'Credenciais configuradas', 'ai-blog-seo' ) : 
					__( 'Credenciais não configuradas', 'ai-blog-seo' )
			),
			'google_search_console' => array(
				'status' => ! empty( $settings['google_search_console_credentials'] ) ? 'configured' : 'not_configured',
				'message' => ! empty( $settings['google_search_console_credentials'] ) ? 
					__( 'Credenciais configuradas', 'ai-blog-seo' ) : 
					__( 'Credenciais não configuradas', 'ai-blog-seo' )
			)
		);

		return $health;
	}

	/**
	 * Update dashboard view badge.
	 *
	 * @since    1.0.0
	 */
	public function update_view_badge() {
		$badges = get_option( 'ai_blog_seo_badges', array() );
		$current_user_id = get_current_user_id();
		$view_count = get_user_meta( $current_user_id, 'ai_dashboard_views', true );
		$view_count = intval( $view_count ) + 1;
		
		update_user_meta( $current_user_id, 'ai_dashboard_views', $view_count );

		// Unlock "Visão Geral" badge after 5 views
		if ( $view_count >= 5 && ! $badges['visao_geral']['unlocked'] ) {
			$badges['visao_geral']['unlocked'] = true;
			update_option( 'ai_blog_seo_badges', $badges );
			
			// Show notification
			add_action( 'admin_notices', function() {
				echo '<div class="notice notice-success is-dismissible">';
				echo '<p><strong>' . __( 'Badge Desbloqueado!', 'ai-blog-seo' ) . '</strong> ' . __( 'Visão Geral - Você visitou o dashboard 5 vezes.', 'ai-blog-seo' ) . '</p>';
				echo '</div>';
			} );
		}
	}
}