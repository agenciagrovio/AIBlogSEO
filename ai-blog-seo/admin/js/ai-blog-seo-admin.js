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

        // Estimate consumption with enhanced metrics
        function estimateConsumo() {
                var pilares = $('#pilares').val() || 3;
                var frequencia = $('#frequencia').val() || 'daily';
                var modelo_ia = $('select[name="modelo_ia"]').val() || 'gpt-4';
                var max_tokens = $('select[name="max_tokens"]').val() || 2000;
                var gerar_imagens = $('input[name="gerar_imagens"]').is(':checked') ? 1 : 0;

                // Show loading state
                $('#estimate-consumo').prop('disabled', true).text('Calculando...');
                
                $.ajax({
                        url: ai_blog_seo_ajax.ajax_url,
                        type: 'POST',
                        data: {
                                action: 'ai_estimate_consumo',
                                nonce: ai_blog_seo_ajax.nonce,
                                pilares: pilares,
                                frequencia: frequencia,
                                modelo_ia: modelo_ia,
                                max_tokens: max_tokens,
                                gerar_imagens: gerar_imagens
                        },
                        success: function(response) {
                                if (response.success) {
                                        updateConsumptionDisplay(response.data);
                                } else {
                                        alert('Erro ao calcular consumo: ' + (response.data || 'Erro desconhecido'));
                                }
                        },
                        error: function() {
                                alert('Erro de conexão ao calcular consumo.');
                        },
                        complete: function() {
                                $('#estimate-consumo').prop('disabled', false).text('Recalcular');
                        }
                });
        }

        // Update consumption display with enhanced metrics
        function updateConsumptionDisplay(data) {
                // Update basic token display
                $('#estimated-tokens').text(data.tokens_por_dia);
                
                // Update detailed metrics if elements exist
                if ($('#tokens-texto').length) {
                        $('#tokens-texto').text(data.tokens_texto);
                }
                if ($('#tokens-imagem').length) {
                        $('#tokens-imagem').text(data.tokens_imagem);
                }
                if ($('#custo-dia').length) {
                        $('#custo-dia').text('$' + data.custo_dia);
                }
                if ($('#custo-mes').length) {
                        $('#custo-mes').text('$' + data.custo_mes);
                }
                if ($('#posts-dia').length) {
                        $('#posts-dia').text(data.posts_dia);
                }
                if ($('#posts-mes').length) {
                        $('#posts-mes').text(data.posts_mes);
                }

                // Update consumption gauge
                updateConsumptionGauge(data.gauge_level);
                
                // Update recommendations
                updateRecommendations(data.recommendations);
                
                // Show comprehensive metrics panel
                showAdvancedMetrics(data);
        }

        // Update consumption gauge visual indicator
        function updateConsumptionGauge(level) {
                var gaugeElement = $('#consumption-gauge');
                if (!gaugeElement.length) return;

                // Remove all level classes
                gaugeElement.removeClass('gauge-low gauge-medium gauge-high gauge-extreme');
                
                // Add appropriate level class
                gaugeElement.addClass('gauge-' + level);
                
                // Update gauge text and icon
                var gaugeTexts = {
                        'low': { text: 'Baixo Consumo', icon: '🟢', color: 'text-green-600' },
                        'medium': { text: 'Consumo Moderado', icon: '🟡', color: 'text-yellow-600' },
                        'high': { text: 'Alto Consumo', icon: '🟠', color: 'text-orange-600' },
                        'extreme': { text: 'Consumo Extremo', icon: '🔴', color: 'text-red-600' }
                };
                
                var gaugeInfo = gaugeTexts[level] || gaugeTexts.low;
                gaugeElement.find('.gauge-text').text(gaugeInfo.text);
                gaugeElement.find('.gauge-icon').text(gaugeInfo.icon);
                gaugeElement.find('.gauge-label').removeClass('text-green-600 text-yellow-600 text-orange-600 text-red-600').addClass(gaugeInfo.color);
        }

        // Update recommendations list
        function updateRecommendations(recommendations) {
                var recElement = $('#consumption-recommendations');
                if (!recElement.length || !recommendations) return;

                var html = '<div class="space-y-2">';
                recommendations.forEach(function(rec) {
                        html += '<div class="text-sm p-2 bg-blue-50 border-l-4 border-blue-400 rounded">' + rec + '</div>';
                });
                html += '</div>';
                
                recElement.html(html);
        }

        // Show advanced metrics in a expandable panel
        function showAdvancedMetrics(data) {
                var container = $('#advanced-metrics-container');
                if (!container.length) {
                        // Create advanced metrics container if it doesn't exist
                        var metricsHtml = `
                                <div id="advanced-metrics-container" class="mt-4 p-4 bg-gray-50 border border-gray-200 rounded-lg">
                                        <h4 class="font-semibold text-gray-800 mb-3">📊 Métricas Detalhadas</h4>
                                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                                                <div class="text-center">
                                                        <div class="font-semibold text-blue-600" id="metric-tokens">${data.tokens_por_dia}</div>
                                                        <div class="text-gray-600">Tokens/dia</div>
                                                </div>
                                                <div class="text-center">
                                                        <div class="font-semibold text-green-600" id="metric-posts">${data.posts_dia}</div>
                                                        <div class="text-gray-600">Posts/dia</div>
                                                </div>
                                                <div class="text-center">
                                                        <div class="font-semibold text-purple-600" id="metric-cost-day">$${data.custo_dia}</div>
                                                        <div class="text-gray-600">Custo/dia</div>
                                                </div>
                                                <div class="text-center">
                                                        <div class="font-semibold text-orange-600" id="metric-cost-month">$${data.custo_mes}</div>
                                                        <div class="text-gray-600">Custo/mês</div>
                                                </div>
                                        </div>
                                        <div class="mt-4">
                                                <div class="flex items-center justify-between mb-2">
                                                        <span class="text-sm font-medium text-gray-700">Nível de Consumo:</span>
                                                        <div id="consumption-gauge" class="flex items-center space-x-2">
                                                                <span class="gauge-icon">🟢</span>
                                                                <span class="gauge-label text-green-600 font-medium gauge-text">Baixo Consumo</span>
                                                        </div>
                                                </div>
                                                <div id="consumption-recommendations" class="mt-3"></div>
                                        </div>
                                </div>
                        `;
                        
                        $('#estimated-tokens').closest('.bg-blue-50').after(metricsHtml);
                        container = $('#advanced-metrics-container');
                } else {
                        // Update existing metrics
                        container.find('#metric-tokens').text(data.tokens_por_dia);
                        container.find('#metric-posts').text(data.posts_dia);
                        container.find('#metric-cost-day').text('$' + data.custo_dia);
                        container.find('#metric-cost-month').text('$' + data.custo_mes);
                }

                // Update gauge and recommendations
                updateConsumptionGauge(data.gauge_level);
                updateRecommendations(data.recommendations);
                
                // Show the container with a nice animation
                container.slideDown();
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