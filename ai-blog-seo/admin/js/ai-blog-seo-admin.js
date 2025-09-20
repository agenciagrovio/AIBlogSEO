/**
 * Admin JavaScript for AI Blog SEO
 */

(function($) {
        'use strict';

        // Initialize when document is ready
        $(document).ready(function() {
                initAccordions();
                initAjaxHandlers();
                initProgressBars();
        });

        // Initialize accordion functionality
        function initAccordions() {
                $('.ai-accordion-header').click(function() {
                        $(this).parent('.ai-accordion').toggleClass('active');
                });
        }

        // Initialize AJAX handlers
        function initAjaxHandlers() {
                // Get metrics for dashboard
                $('#refresh-metrics').click(function() {
                        refreshMetrics();
                });

                // Estimate consumption
                $('#estimate-consumo').click(function() {
                        estimateConsumo();
                });
        }

        // Initialize progress bars
        function initProgressBars() {
                $('.ai-progress-bar').each(function() {
                        var percentage = $(this).data('percentage') || 0;
                        $(this).find('.ai-progress-fill').css('width', percentage + '%');
                });
        }

        // Refresh dashboard metrics
        function refreshMetrics() {
                $.ajax({
                        url: ai_blog_seo_ajax.ajax_url,
                        type: 'POST',
                        data: {
                                action: 'ai_get_metrics',
                                nonce: ai_blog_seo_ajax.nonce
                        },
                        success: function(response) {
                                if (response.success) {
                                        updateMetricsDisplay(response.data);
                                }
                        },
                        error: function() {
                                alert(ai_blog_seo_ajax.strings.error);
                        }
                });
        }

        // Estimate consumption
        function estimateConsumo() {
                var pilares = $('#pilares').val();
                var frequencia = $('#frequencia').val();

                $.ajax({
                        url: ai_blog_seo_ajax.ajax_url,
                        type: 'POST',
                        data: {
                                action: 'ai_estimate_consumo',
                                nonce: ai_blog_seo_ajax.nonce,
                                pilares: pilares,
                                frequencia: frequencia
                        },
                        success: function(response) {
                                if (response.success) {
                                        $('#estimated-tokens').text(response.data.tokens_por_dia);
                                }
                        }
                });
        }

        // Update metrics display
        function updateMetricsDisplay(data) {
                $('#posts-gerados').text(data.posts_gerados);
                $('#campanhas-ativas').text(data.campanhas_ativas);
                $('#posts-revisao').text(data.posts_revisao);
                $('#autores-criados').text(data.autores_criados);
        }

        // Show gamification badge
        function showBadge(badgeName, badgeDescription) {
                var modal = '<div id="badge-modal" style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 20px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,0.5); z-index: 9999;">';
                modal += '<h3>🏆 Badge Desbloqueado!</h3>';
                modal += '<p><strong>' + badgeName + '</strong></p>';
                modal += '<p>' + badgeDescription + '</p>';
                modal += '<button onclick="$(\`#badge-modal\`).remove()">Fechar</button>';
                modal += '</div>';
                $('body').append(modal);
                
                setTimeout(function() {
                        $('#badge-modal').remove();
                }, 5000);
        }

})(jQuery);