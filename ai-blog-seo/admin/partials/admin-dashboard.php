<?php
/**
 * Provide a admin area view for the dashboard
 *
 * @link       https://matheusjardim.com
 * @since      1.0.0
 *
 * @package    Ai_Blog_Seo
 * @subpackage Ai_Blog_Seo/admin/partials
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
        die;
}

$dashboard = new Ai_Blog_Seo_Dashboard();
$metrics = $dashboard->get_metrics();
$dashboard->update_view_badge();
?>

<div class="wrap">
        <h1 class="wp-heading-inline"><?php echo esc_html( get_admin_page_title() ); ?></h1>
        
        <div class="bg-white p-6 mt-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Posts Gerados Card -->
                        <div class="bg-blue-50 p-6 rounded-lg">
                                <h3 class="text-lg font-semibold text-blue-800"><?php _e( 'Posts Gerados', 'ai-blog-seo' ); ?></h3>
                                <p class="text-3xl font-bold text-blue-900"><?php echo esc_html( $metrics['posts_gerados'] ); ?></p>
                                <p class="text-sm text-blue-600"><?php _e( 'Posts publicados com IA', 'ai-blog-seo' ); ?></p>
                        </div>
                        
                        <!-- Campanhas Ativas Card -->
                        <div class="bg-green-50 p-6 rounded-lg">
                                <h3 class="text-lg font-semibold text-green-800"><?php _e( 'Campanhas Ativas', 'ai-blog-seo' ); ?></h3>
                                <p class="text-3xl font-bold text-green-900"><?php echo esc_html( $metrics['campanhas_ativas'] ); ?></p>
                                <p class="text-sm text-green-600"><?php _e( 'Gerando conteúdo automaticamente', 'ai-blog-seo' ); ?></p>
                        </div>
                        
                        <!-- Posts em Revisão Card -->
                        <div class="bg-yellow-50 p-6 rounded-lg">
                                <h3 class="text-lg font-semibold text-yellow-800"><?php _e( 'Posts em Revisão', 'ai-blog-seo' ); ?></h3>
                                <p class="text-3xl font-bold text-yellow-900"><?php echo esc_html( $metrics['posts_revisao'] ); ?></p>
                                <p class="text-sm text-yellow-600"><?php _e( 'Aguardando aprovação', 'ai-blog-seo' ); ?></p>
                        </div>
                </div>
                
                <div class="mt-8">
                        <h2 class="text-xl font-semibold mb-4"><?php _e( 'Posts Gerados por Mês', 'ai-blog-seo' ); ?></h2>
                        <canvas id="postsChart" width="400" height="200"></canvas>
                </div>
                
                <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                                <h2 class="text-xl font-semibold mb-4"><?php _e( 'Posts Recentes', 'ai-blog-seo' ); ?></h2>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                        <?php
                                        $recent_posts = $dashboard->get_recent_posts();
                                        if ( ! empty( $recent_posts ) ) {
                                                foreach ( array_slice( $recent_posts, 0, 5 ) as $post ) {
                                                        echo '<div class="mb-2 p-2 bg-white rounded">';
                                                        echo '<strong>' . esc_html( $post['title'] ) . '</strong><br>';
                                                        echo '<small class="text-gray-600">' . esc_html( $post['date'] ) . ' - ' . esc_html( $post['author'] ) . '</small>';
                                                        echo '</div>';
                                                }
                                        } else {
                                                echo '<p class="text-gray-500">' . __( 'Nenhum post encontrado.', 'ai-blog-seo' ) . '</p>';
                                        }
                                        ?>
                                </div>
                        </div>
                        
                        <div>
                                <h2 class="text-xl font-semibold mb-4"><?php _e( 'Alertas Recentes', 'ai-blog-seo' ); ?></h2>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                        <?php
                                        $alerts = $dashboard->get_alerts();
                                        if ( ! empty( $alerts ) ) {
                                                foreach ( $alerts as $alert ) {
                                                        $color_class = $alert->tipo === 'error' ? 'text-red-600' : 'text-yellow-600';
                                                        echo '<div class="mb-2 p-2 bg-white rounded">';
                                                        echo '<span class="' . $color_class . ' font-semibold">' . esc_html( ucfirst( $alert->tipo ) ) . ':</span> ';
                                                        echo esc_html( $alert->mensagem );
                                                        echo '</div>';
                                                }
                                        } else {
                                                echo '<p class="text-gray-500">' . __( 'Nenhum alerta encontrado.', 'ai-blog-seo' ) . '</p>';
                                        }
                                        ?>
                                </div>
                        </div>
                </div>
        </div>
</div>

<script>
// Chart.js implementation
document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('postsChart').getContext('2d');
        const chart = new Chart(ctx, {
                type: 'line',
                data: {
                        labels: <?php echo wp_json_encode( array_column( $metrics['posts_por_mes'], 'mes' ) ); ?>,
                        datasets: [{
                                label: '<?php _e( 'Posts Gerados', 'ai-blog-seo' ); ?>',
                                data: <?php echo wp_json_encode( array_column( $metrics['posts_por_mes'], 'total' ) ); ?>,
                                borderColor: 'rgb(59, 130, 246)',
                                tension: 0.1
                        }]
                },
                options: {
                        responsive: true,
                        plugins: {
                                legend: {
                                        position: 'top',
                                }
                        }
                }
        });
});
</script>