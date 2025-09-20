<?php
/**
 * Campaign configuration view with comprehensive accordion interface
 */

if ( ! defined( 'WPINC' ) ) {
        die;
}
?>

<div class="wrap">
        <h1><?php _e( 'Configuração da Campanha', 'ai-blog-seo' ); ?></h1>
        
        <!-- Gamification Badges Placeholder -->
        <div class="bg-gradient-to-r from-blue-50 to-purple-50 border border-blue-200 rounded-lg p-4 mb-6">
                <div class="flex items-center justify-between">
                        <div>
                                <h3 class="text-lg font-semibold text-gray-800">🎯 Progresso da Campanha</h3>
                                <p class="text-sm text-gray-600">Complete as configurações para desbloquear badges</p>
                        </div>
                        <div class="flex space-x-2" id="badge-container">
                                <span class="px-3 py-1 bg-gray-200 text-gray-600 rounded-full text-xs" data-badge="quick-starter">🚀 Quick Starter</span>
                                <span class="px-3 py-1 bg-gray-200 text-gray-600 rounded-full text-xs" data-badge="configurator">⚙️ Configurator</span>
                                <span class="px-3 py-1 bg-gray-200 text-gray-600 rounded-full text-xs" data-badge="ai-master">🤖 AI Master</span>
                        </div>
                </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm">
                <form method="post" id="campaign-form">
                        <?php wp_nonce_field( 'ai_save_campanha' ); ?>
                        
                        <!-- ESSENTIAL SECTIONS (Open by default) -->
                        
                        <!-- 1. Basic Information -->
                        <div class="border border-gray-200 rounded-lg mb-4 ai-accordion active">
                                <div class="ai-accordion-header bg-blue-50 px-6 py-4 cursor-pointer flex justify-between items-center">
                                        <h3 class="text-lg font-semibold text-gray-800">📋 Informações Básicas</h3>
                                        <span class="text-blue-600 transform transition-transform duration-200">▼</span>
                                </div>
                                <div class="ai-accordion-content p-6 space-y-4">
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div>
                                                        <label class="block text-sm font-medium mb-2"><?php _e( 'Nome da Campanha', 'ai-blog-seo' ); ?> *</label>
                                                        <input type="text" name="nome" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Ex: Blog Tech 2024" required>
                                                </div>
                                                <div>
                                                        <label class="block text-sm font-medium mb-2"><?php _e( 'Objetivo da Campanha', 'ai-blog-seo' ); ?></label>
                                                        <input type="text" name="objetivo" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Ex: Aumentar tráfego orgânico">
                                                </div>
                                        </div>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div>
                                                        <label class="block text-sm font-medium mb-2"><?php _e( 'Idioma', 'ai-blog-seo' ); ?></label>
                                                        <select name="idioma" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                                                <option value="pt-BR">🇧🇷 Português (Brasil)</option>
                                                                <option value="en-US">🇺🇸 English (US)</option>
                                                                <option value="es-ES">🇪🇸 Español</option>
                                                                <option value="fr-FR">🇫🇷 Français</option>
                                                        </select>
                                                </div>
                                                <div>
                                                        <label class="block text-sm font-medium mb-2"><?php _e( 'Categoria Principal', 'ai-blog-seo' ); ?></label>
                                                        <select name="categoria_principal" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                                                <option value="">Selecionar categoria</option>
                                                                <?php
                                                                $categories = get_categories();
                                                                foreach ( $categories as $category ) {
                                                                        echo '<option value="' . $category->term_id . '">' . $category->name . '</option>';
                                                                }
                                                                ?>
                                                        </select>
                                                </div>
                                        </div>
                                        <div>
                                                <label class="block text-sm font-medium mb-2"><?php _e( 'Palavras-chave Principais', 'ai-blog-seo' ); ?></label>
                                                <textarea name="keywords" rows="3" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Ex: marketing digital, SEO, automação, IA"></textarea>
                                                <p class="text-sm text-gray-500 mt-1">Separe as palavras-chave por vírgula</p>
                                        </div>
                                </div>
                        </div>

                        <!-- 2. Initial Engine -->
                        <div class="border border-gray-200 rounded-lg mb-4 ai-accordion active">
                                <div class="ai-accordion-header bg-green-50 px-6 py-4 cursor-pointer flex justify-between items-center">
                                        <h3 class="text-lg font-semibold text-gray-800">🤖 Motor de IA Inicial</h3>
                                        <span class="text-green-600 transform transition-transform duration-200">▼</span>
                                </div>
                                <div class="ai-accordion-content p-6 space-y-4">
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div>
                                                        <label class="block text-sm font-medium mb-2"><?php _e( 'Modelo de IA', 'ai-blog-seo' ); ?></label>
                                                        <select name="modelo_ia" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                                                <option value="gpt-4">GPT-4 (Recomendado)</option>
                                                                <option value="gpt-3.5-turbo">GPT-3.5 Turbo</option>
                                                                <option value="claude-3-opus">Claude 3 Opus</option>
                                                                <option value="claude-3-sonnet">Claude 3 Sonnet</option>
                                                                <option value="gemini-pro">Gemini Pro</option>
                                                        </select>
                                                </div>
                                                <div>
                                                        <label class="block text-sm font-medium mb-2"><?php _e( 'Temperatura (Criatividade)', 'ai-blog-seo' ); ?></label>
                                                        <input type="range" name="temperatura" min="0.1" max="1.0" step="0.1" value="0.7" class="w-full" oninput="this.nextElementSibling.value = this.value">
                                                        <output class="text-sm text-gray-600">0.7</output>
                                                </div>
                                        </div>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div>
                                                        <label class="block text-sm font-medium mb-2"><?php _e( 'Tokens Máximos', 'ai-blog-seo' ); ?></label>
                                                        <select name="max_tokens" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                                                <option value="2000">2.000 tokens (~1.500 palavras)</option>
                                                                <option value="3000">3.000 tokens (~2.250 palavras)</option>
                                                                <option value="4000">4.000 tokens (~3.000 palavras)</option>
                                                        </select>
                                                </div>
                                                <div>
                                                        <label class="block text-sm font-medium mb-2"><?php _e( 'Tom de Escrita', 'ai-blog-seo' ); ?></label>
                                                        <select name="tom_escrita" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                                                <option value="profissional">Profissional</option>
                                                                <option value="casual">Casual</option>
                                                                <option value="técnico">Técnico</option>
                                                                <option value="conversacional">Conversacional</option>
                                                        </select>
                                                </div>
                                        </div>
                                </div>
                        </div>

                        <!-- 3. Frequency/Limits -->
                        <div class="border border-gray-200 rounded-lg mb-4 ai-accordion active">
                                <div class="ai-accordion-header bg-yellow-50 px-6 py-4 cursor-pointer flex justify-between items-center">
                                        <h3 class="text-lg font-semibold text-gray-800">⏰ Frequência e Limites</h3>
                                        <span class="text-yellow-600 transform transition-transform duration-200">▼</span>
                                </div>
                                <div class="ai-accordion-content p-6 space-y-4">
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                                <div>
                                                        <label class="block text-sm font-medium mb-2"><?php _e( 'Frequência de Publicação', 'ai-blog-seo' ); ?></label>
                                                        <select name="frequencia" id="frequencia" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                                                <option value="daily"><?php _e( 'Diário', 'ai-blog-seo' ); ?></option>
                                                                <option value="twice_daily"><?php _e( 'Duas vezes por dia', 'ai-blog-seo' ); ?></option>
                                                                <option value="weekly"><?php _e( 'Semanal', 'ai-blog-seo' ); ?></option>
                                                                <option value="monthly"><?php _e( 'Mensal', 'ai-blog-seo' ); ?></option>
                                                        </select>
                                                </div>
                                                <div>
                                                        <label class="block text-sm font-medium mb-2"><?php _e( 'Pilares de Conteúdo', 'ai-blog-seo' ); ?></label>
                                                        <input type="number" name="pilares" id="pilares" min="1" max="10" value="3" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                                </div>
                                                <div>
                                                        <label class="block text-sm font-medium mb-2"><?php _e( 'Limite Mensal (Posts)', 'ai-blog-seo' ); ?></label>
                                                        <input type="number" name="limite_mensal" min="1" max="100" value="30" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                                </div>
                                        </div>
                                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                                <h4 class="font-semibold text-blue-800 mb-2">📊 Estimativa de Consumo</h4>
                                                <div class="flex items-center space-x-4">
                                                        <div class="text-sm text-blue-700">
                                                                <span>Tokens estimados por dia: <strong id="estimated-tokens">~6.000</strong></span>
                                                        </div>
                                                        <button type="button" id="estimate-consumo" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">
                                                                Recalcular
                                                        </button>
                                                </div>
                                        </div>
                                </div>
                        </div>

                        <!-- 4. Images/Author -->
                        <div class="border border-gray-200 rounded-lg mb-4 ai-accordion active">
                                <div class="ai-accordion-header bg-purple-50 px-6 py-4 cursor-pointer flex justify-between items-center">
                                        <h3 class="text-lg font-semibold text-gray-800">🎨 Imagens e Autor</h3>
                                        <span class="text-purple-600 transform transition-transform duration-200">▼</span>
                                </div>
                                <div class="ai-accordion-content p-6 space-y-4">
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div>
                                                        <label class="block text-sm font-medium mb-2"><?php _e( 'Gerar Imagens Automaticamente', 'ai-blog-seo' ); ?></label>
                                                        <div class="flex items-center space-x-3">
                                                                <input type="checkbox" name="gerar_imagens" value="1" class="h-4 w-4 text-blue-600 rounded">
                                                                <span class="text-sm text-gray-700">Usar IA para criar imagens destacadas</span>
                                                        </div>
                                                </div>
                                                <div>
                                                        <label class="block text-sm font-medium mb-2"><?php _e( 'Estilo de Imagem', 'ai-blog-seo' ); ?></label>
                                                        <select name="estilo_imagem" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                                                <option value="profissional">Profissional</option>
                                                                <option value="moderno">Moderno</option>
                                                                <option value="minimalista">Minimalista</option>
                                                                <option value="colorido">Colorido</option>
                                                        </select>
                                                </div>
                                        </div>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div>
                                                        <label class="block text-sm font-medium mb-2"><?php _e( 'Usar Autores IA', 'ai-blog-seo' ); ?></label>
                                                        <div class="flex items-center space-x-3">
                                                                <input type="checkbox" name="usar_autores_ia" value="1" class="h-4 w-4 text-blue-600 rounded">
                                                                <span class="text-sm text-gray-700">Atribuir posts a autores fictícios</span>
                                                        </div>
                                                </div>
                                                <div>
                                                        <label class="block text-sm font-medium mb-2"><?php _e( 'Autor Padrão', 'ai-blog-seo' ); ?></label>
                                                        <select name="autor_padrao" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                                                <option value=""><?php _e( 'Usuário atual', 'ai-blog-seo' ); ?></option>
                                                                <?php
                                                                global $wpdb;
                                                                $autores = $wpdb->get_results( "SELECT * FROM {$wpdb->prefix}ai_autores LIMIT 10" );
                                                                foreach ( $autores as $autor ) {
                                                                        echo '<option value="' . $autor->id . '">' . esc_html( $autor->nome ) . '</option>';
                                                                }
                                                                ?>
                                                        </select>
                                                </div>
                                        </div>
                                </div>
                        </div>

                        <!-- ADVANCED SECTIONS (Closed by default) -->
                        
                        <!-- 5. Idea Bank -->
                        <div class="border border-gray-200 rounded-lg mb-4 ai-accordion">
                                <div class="ai-accordion-header bg-gray-50 px-6 py-4 cursor-pointer flex justify-between items-center">
                                        <h3 class="text-lg font-semibold text-gray-800">💡 Banco de Ideias</h3>
                                        <span class="text-gray-600 transform transition-transform duration-200">▶</span>
                                </div>
                                <div class="ai-accordion-content p-6 space-y-4">
                                        <div>
                                                <label class="block text-sm font-medium mb-2"><?php _e( 'Fontes de Inspiração', 'ai-blog-seo' ); ?></label>
                                                <textarea name="fontes_inspiracao" rows="4" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="URLs de blogs, feeds RSS, tópicos específicos..."></textarea>
                                        </div>
                                        <div>
                                                <label class="block text-sm font-medium mb-2"><?php _e( 'Temas Proibidos', 'ai-blog-seo' ); ?></label>
                                                <input type="text" name="temas_proibidos" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Ex: política, religião, questões controversas">
                                        </div>
                                </div>
                        </div>

                        <!-- 6. Google Integrations -->
                        <div class="border border-gray-200 rounded-lg mb-4 ai-accordion">
                                <div class="ai-accordion-header bg-gray-50 px-6 py-4 cursor-pointer flex justify-between items-center">
                                        <h3 class="text-lg font-semibold text-gray-800">📊 Integrações Google</h3>
                                        <span class="text-gray-600 transform transition-transform duration-200">▶</span>
                                </div>
                                <div class="ai-accordion-content p-6 space-y-4">
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div>
                                                        <label class="block text-sm font-medium mb-2"><?php _e( 'Google Trends', 'ai-blog-seo' ); ?></label>
                                                        <div class="flex items-center space-x-3">
                                                                <input type="checkbox" name="usar_google_trends" value="1" class="h-4 w-4 text-blue-600 rounded">
                                                                <span class="text-sm text-gray-700">Usar tendências para sugerir tópicos</span>
                                                        </div>
                                                </div>
                                                <div>
                                                        <label class="block text-sm font-medium mb-2"><?php _e( 'Search Console', 'ai-blog-seo' ); ?></label>
                                                        <div class="flex items-center space-x-3">
                                                                <input type="checkbox" name="usar_search_console" value="1" class="h-4 w-4 text-blue-600 rounded">
                                                                <span class="text-sm text-gray-700">Integrar métricas de SEO</span>
                                                        </div>
                                                </div>
                                        </div>
                                </div>
                        </div>

                        <!-- 7. Social Media -->
                        <div class="border border-gray-200 rounded-lg mb-4 ai-accordion">
                                <div class="ai-accordion-header bg-gray-50 px-6 py-4 cursor-pointer flex justify-between items-center">
                                        <h3 class="text-lg font-semibold text-gray-800">📱 Redes Sociais</h3>
                                        <span class="text-gray-600 transform transition-transform duration-200">▶</span>
                                </div>
                                <div class="ai-accordion-content p-6 space-y-4">
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div>
                                                        <label class="block text-sm font-medium mb-2"><?php _e( 'Análise de Hashtags (X/Twitter)', 'ai-blog-seo' ); ?></label>
                                                        <div class="flex items-center space-x-3">
                                                                <input type="checkbox" name="analisar_hashtags" value="1" class="h-4 w-4 text-blue-600 rounded">
                                                                <span class="text-sm text-gray-700">Usar hashtags em alta</span>
                                                        </div>
                                                </div>
                                                <div>
                                                        <label class="block text-sm font-medium mb-2"><?php _e( 'Hashtags Base', 'ai-blog-seo' ); ?></label>
                                                        <input type="text" name="hashtags_base" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="#tech #ai #marketing">
                                                </div>
                                        </div>
                                </div>
                        </div>

                        <!-- 8. SEO Advanced -->
                        <div class="border border-gray-200 rounded-lg mb-4 ai-accordion">
                                <div class="ai-accordion-header bg-gray-50 px-6 py-4 cursor-pointer flex justify-between items-center">
                                        <h3 class="text-lg font-semibold text-gray-800">🔍 SEO Avançado</h3>
                                        <span class="text-gray-600 transform transition-transform duration-200">▶</span>
                                </div>
                                <div class="ai-accordion-content p-6 space-y-4">
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div>
                                                        <label class="block text-sm font-medium mb-2"><?php _e( 'Densidade de Palavras-chave (%)', 'ai-blog-seo' ); ?></label>
                                                        <input type="number" name="densidade_keywords" min="1" max="5" step="0.1" value="2.5" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                                </div>
                                                <div>
                                                        <label class="block text-sm font-medium mb-2"><?php _e( 'Tamanho Mínimo (palavras)', 'ai-blog-seo' ); ?></label>
                                                        <input type="number" name="tamanho_minimo" min="300" max="3000" value="800" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                                </div>
                                        </div>
                                        <div>
                                                <label class="block text-sm font-medium mb-2"><?php _e( 'Estrutura de Cabeçalhos', 'ai-blog-seo' ); ?></label>
                                                <select name="estrutura_cabecalhos" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                                        <option value="simples">Simples (H2 + H3)</option>
                                                        <option value="detalhada">Detalhada (H2 + H3 + H4)</option>
                                                        <option value="completa">Completa (Todos os níveis)</option>
                                                </select>
                                        </div>
                                </div>
                        </div>

                        <!-- 9. Content Optimization -->
                        <div class="border border-gray-200 rounded-lg mb-4 ai-accordion">
                                <div class="ai-accordion-header bg-gray-50 px-6 py-4 cursor-pointer flex justify-between items-center">
                                        <h3 class="text-lg font-semibold text-gray-800">✨ Otimização de Conteúdo</h3>
                                        <span class="text-gray-600 transform transition-transform duration-200">▶</span>
                                </div>
                                <div class="ai-accordion-content p-6 space-y-4">
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div>
                                                        <label class="block text-sm font-medium mb-2"><?php _e( 'Call-to-Action', 'ai-blog-seo' ); ?></label>
                                                        <input type="text" name="cta_padrao" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Ex: Deixe seu comentário abaixo!">
                                                </div>
                                                <div>
                                                        <label class="block text-sm font-medium mb-2"><?php _e( 'Links Internos (por post)', 'ai-blog-seo' ); ?></label>
                                                        <input type="number" name="links_internos" min="0" max="10" value="3" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                                </div>
                                        </div>
                                        <div>
                                                <label class="block text-sm font-medium mb-2"><?php _e( 'Incluir FAQ', 'ai-blog-seo' ); ?></label>
                                                <div class="flex items-center space-x-3">
                                                        <input type="checkbox" name="incluir_faq" value="1" class="h-4 w-4 text-blue-600 rounded">
                                                        <span class="text-sm text-gray-700">Adicionar seção de perguntas frequentes</span>
                                                </div>
                                        </div>
                                </div>
                        </div>

                        <!-- 10. Publishing -->
                        <div class="border border-gray-200 rounded-lg mb-4 ai-accordion">
                                <div class="ai-accordion-header bg-gray-50 px-6 py-4 cursor-pointer flex justify-between items-center">
                                        <h3 class="text-lg font-semibold text-gray-800">📝 Publicação</h3>
                                        <span class="text-gray-600 transform transition-transform duration-200">▶</span>
                                </div>
                                <div class="ai-accordion-content p-6 space-y-4">
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div>
                                                        <label class="block text-sm font-medium mb-2"><?php _e( 'Status Inicial', 'ai-blog-seo' ); ?></label>
                                                        <select name="status_inicial" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                                                <option value="draft">Rascunho</option>
                                                                <option value="pending">Pendente de revisão</option>
                                                                <option value="publish">Publicar automaticamente</option>
                                                        </select>
                                                </div>
                                                <div>
                                                        <label class="block text-sm font-medium mb-2"><?php _e( 'Horário de Publicação', 'ai-blog-seo' ); ?></label>
                                                        <input type="time" name="horario_publicacao" value="09:00" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                                </div>
                                        </div>
                                </div>
                        </div>

                        <!-- Continue with remaining sections 11-18 -->
                        <!-- 11. Analytics -->
                        <div class="border border-gray-200 rounded-lg mb-4 ai-accordion">
                                <div class="ai-accordion-header bg-gray-50 px-6 py-4 cursor-pointer flex justify-between items-center">
                                        <h3 class="text-lg font-semibold text-gray-800">📈 Analytics</h3>
                                        <span class="text-gray-600 transform transition-transform duration-200">▶</span>
                                </div>
                                <div class="ai-accordion-content p-6 space-y-4">
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div>
                                                        <label class="block text-sm font-medium mb-2"><?php _e( 'Tracking de Performance', 'ai-blog-seo' ); ?></label>
                                                        <div class="flex items-center space-x-3">
                                                                <input type="checkbox" name="tracking_performance" value="1" class="h-4 w-4 text-blue-600 rounded">
                                                                <span class="text-sm text-gray-700">Monitorar métricas automaticamente</span>
                                                        </div>
                                                </div>
                                                <div>
                                                        <label class="block text-sm font-medium mb-2"><?php _e( 'Relatórios Semanais', 'ai-blog-seo' ); ?></label>
                                                        <div class="flex items-center space-x-3">
                                                                <input type="checkbox" name="relatorios_semanais" value="1" class="h-4 w-4 text-blue-600 rounded">
                                                                <span class="text-sm text-gray-700">Enviar relatórios por email</span>
                                                        </div>
                                                </div>
                                        </div>
                                </div>
                        </div>

                        <!-- 12. A/B Testing -->
                        <div class="border border-gray-200 rounded-lg mb-4 ai-accordion">
                                <div class="ai-accordion-header bg-gray-50 px-6 py-4 cursor-pointer flex justify-between items-center">
                                        <h3 class="text-lg font-semibold text-gray-800">🧪 Testes A/B</h3>
                                        <span class="text-gray-600 transform transition-transform duration-200">▶</span>
                                </div>
                                <div class="ai-accordion-content p-6 space-y-4">
                                        <div>
                                                <label class="block text-sm font-medium mb-2"><?php _e( 'Testar Títulos', 'ai-blog-seo' ); ?></label>
                                                <div class="flex items-center space-x-3">
                                                        <input type="checkbox" name="testar_titulos" value="1" class="h-4 w-4 text-blue-600 rounded">
                                                        <span class="text-sm text-gray-700">Gerar variações de títulos para teste</span>
                                                </div>
                                        </div>
                                </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="bg-gray-50 px-6 py-4 flex justify-between items-center">
                                <button type="button" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 px-6 rounded-lg">
                                        <?php _e( 'Salvar Rascunho', 'ai-blog-seo' ); ?>
                                </button>
                                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg">
                                        <?php _e( 'Salvar e Ativar Campanha', 'ai-blog-seo' ); ?>
                                </button>
                        </div>
                </form>
        </div>
</div>

<script>
// Enhanced accordion functionality
document.addEventListener('DOMContentLoaded', function() {
        const accordions = document.querySelectorAll('.ai-accordion');
        
        accordions.forEach(accordion => {
                const header = accordion.querySelector('.ai-accordion-header');
                const content = accordion.querySelector('.ai-accordion-content');
                const arrow = header.querySelector('span:last-child');
                
                header.addEventListener('click', function() {
                        const isActive = accordion.classList.contains('active');
                        
                        if (isActive) {
                                accordion.classList.remove('active');
                                content.style.display = 'none';
                                arrow.textContent = '▶';
                        } else {
                                accordion.classList.add('active');
                                content.style.display = 'block';
                                arrow.textContent = '▼';
                        }
                });
                
                // Initialize state
                if (accordion.classList.contains('active')) {
                        content.style.display = 'block';
                        arrow.textContent = '▼';
                } else {
                        content.style.display = 'none';
                        arrow.textContent = '▶';
                }
        });
        
        // Badge unlock simulation
        const form = document.getElementById('campaign-form');
        const badges = document.querySelectorAll('#badge-container [data-badge]');
        
        form.addEventListener('input', function() {
                // Simulate badge unlocking based on form completion
                const filledInputs = form.querySelectorAll('input:not([type="checkbox"]):valid, select:valid, textarea:valid').length;
                
                if (filledInputs >= 3) {
                        unlockBadge('quick-starter');
                }
                if (filledInputs >= 8) {
                        unlockBadge('configurator');
                }
                if (filledInputs >= 15) {
                        unlockBadge('ai-master');
                }
        });
        
        function unlockBadge(badgeId) {
                const badge = document.querySelector(`[data-badge="${badgeId}"]`);
                if (badge && badge.classList.contains('bg-gray-200')) {
                        badge.classList.remove('bg-gray-200', 'text-gray-600');
                        badge.classList.add('bg-green-100', 'text-green-800');
                }
        }
});
</script>