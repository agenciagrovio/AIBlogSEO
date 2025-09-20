<?php
/**
 * Provide a admin area view for campaigns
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

$campanhas = new Ai_Blog_Seo_Campanhas();
$lista_campanhas = $campanhas->get_campanhas();
?>

<div class="wrap">
        <h1 class="wp-heading-inline"><?php echo esc_html( get_admin_page_title() ); ?></h1>
        <a href="<?php echo admin_url( 'admin.php?page=ai-blog-seo-nova-campanha' ); ?>" class="page-title-action"><?php _e( 'Nova Campanha', 'ai-blog-seo' ); ?></a>
        
        <div class="bg-white p-6 mt-6">
                <div class="mb-4">
                        <input type="text" placeholder="<?php _e( 'Buscar campanhas...', 'ai-blog-seo' ); ?>" class="w-full max-w-md p-2 border rounded">
                </div>
                
                <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                                <thead class="bg-gray-50">
                                        <tr>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php _e( 'Nome', 'ai-blog-seo' ); ?></th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php _e( 'Status', 'ai-blog-seo' ); ?></th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php _e( 'Data Criação', 'ai-blog-seo' ); ?></th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php _e( 'Ações', 'ai-blog-seo' ); ?></th>
                                        </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                        <?php if ( ! empty( $lista_campanhas ) ) : ?>
                                                <?php foreach ( $lista_campanhas as $campanha ) : ?>
                                                        <tr>
                                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                                        <?php echo esc_html( $campanha->nome ); ?>
                                                                </td>
                                                                <td class="px-6 py-4 whitespace-nowrap">
                                                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                                                <?php echo esc_html( ucfirst( $campanha->status ) ); ?>
                                                                        </span>
                                                                </td>
                                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                                        <?php echo esc_html( date( 'd/m/Y', strtotime( $campanha->data_criacao ) ) ); ?>
                                                                </td>
                                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                                        <a href="#" class="text-indigo-600 hover:text-indigo-900 mr-4"><?php _e( 'Editar', 'ai-blog-seo' ); ?></a>
                                                                        <a href="#" class="text-red-600 hover:text-red-900"><?php _e( 'Excluir', 'ai-blog-seo' ); ?></a>
                                                                </td>
                                                        </tr>
                                                <?php endforeach; ?>
                                        <?php else : ?>
                                                <tr>
                                                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                                                <?php _e( 'Nenhuma campanha encontrada. Crie sua primeira campanha!', 'ai-blog-seo' ); ?>
                                                        </td>
                                                </tr>
                                        <?php endif; ?>
                                </tbody>
                        </table>
                </div>
        </div>
</div>