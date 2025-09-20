<?php
/**
 * Campaign configuration view
 */

if ( ! defined( 'WPINC' ) ) {
        die;
}
?>

<div class="wrap">
        <h1><?php _e( 'Configuração da Campanha', 'ai-blog-seo' ); ?></h1>
        <div class="bg-white p-6 mt-6">
                <form method="post">
                        <?php wp_nonce_field( 'ai_save_campanha' ); ?>
                        
                        <div class="mb-6">
                                <label class="block text-sm font-medium mb-2"><?php _e( 'Nome da Campanha', 'ai-blog-seo' ); ?></label>
                                <input type="text" name="nome" class="w-full p-2 border rounded" required>
                        </div>
                        
                        <div class="mb-6">
                                <label class="block text-sm font-medium mb-2"><?php _e( 'Idioma', 'ai-blog-seo' ); ?></label>
                                <select name="idioma" class="w-full p-2 border rounded">
                                        <option value="pt-BR">Português (Brasil)</option>
                                        <option value="en-US">English (US)</option>
                                        <option value="es-ES">Español</option>
                                </select>
                        </div>
                        
                        <div class="mb-6">
                                <label class="block text-sm font-medium mb-2"><?php _e( 'Frequência', 'ai-blog-seo' ); ?></label>
                                <select name="frequencia" class="w-full p-2 border rounded">
                                        <option value="daily"><?php _e( 'Diário', 'ai-blog-seo' ); ?></option>
                                        <option value="twice_daily"><?php _e( 'Duas vezes por dia', 'ai-blog-seo' ); ?></option>
                                        <option value="weekly"><?php _e( 'Semanal', 'ai-blog-seo' ); ?></option>
                                </select>
                        </div>
                        
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                <?php _e( 'Salvar Campanha', 'ai-blog-seo' ); ?>
                        </button>
                </form>
        </div>
</div>