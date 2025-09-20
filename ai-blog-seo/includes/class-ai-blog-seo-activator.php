<?php

/**
 * Fired during plugin activation
 *
 * @link       https://matheusjardim.com
 * @since      1.0.0
 *
 * @package    Ai_Blog_Seo
 * @subpackage Ai_Blog_Seo/includes
 */

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    Ai_Blog_Seo
 * @subpackage Ai_Blog_Seo/includes
 * @author     Matheus Jardim <contato@matheusjardim.com>
 */
class Ai_Blog_Seo_Activator {

        /**
         * Plugin activation.
         *
         * Creates necessary database tables and sets default options.
         *
         * @since    1.0.0
         */
        public static function activate() {
                self::create_tables();
                self::set_default_options();
                self::set_capabilities();
        }

        /**
         * Create custom database tables.
         *
         * @since    1.0.0
         */
        private static function create_tables() {
                global $wpdb;

                $charset_collate = $wpdb->get_charset_collate();

                // Table for AI Authors
                $table_autores = $wpdb->prefix . 'ai_autores';
                $sql_autores = "CREATE TABLE $table_autores (
                        id mediumint(9) NOT NULL AUTO_INCREMENT,
                        nome varchar(255) NOT NULL,
                        bio text,
                        especialidade varchar(255),
                        tom varchar(100) DEFAULT 'profissional',
                        motor_ia varchar(50) DEFAULT 'gpt-4',
                        avatar_url varchar(500),
                        personalidade text,
                        idioma_principal varchar(10) DEFAULT 'pt-BR',
                        expertise_areas text,
                        writing_style varchar(100) DEFAULT 'informativo',
                        temperatura decimal(2,1) DEFAULT 0.7,
                        max_tokens int DEFAULT 2000,
                        posts_gerados int DEFAULT 0,
                        ultima_utilizacao datetime NULL,
                        status varchar(20) DEFAULT 'ativo',
                        meta_config longtext,
                        data_criacao datetime DEFAULT CURRENT_TIMESTAMP,
                        data_atualizacao datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                        PRIMARY KEY (id),
                        KEY idx_status (status),
                        KEY idx_motor_ia (motor_ia),
                        KEY idx_idioma (idioma_principal)
                ) $charset_collate;";

                // Table for AI Logs
                $table_logs = $wpdb->prefix . 'ai_logs';
                $sql_logs = "CREATE TABLE $table_logs (
                        id mediumint(9) NOT NULL AUTO_INCREMENT,
                        tipo varchar(50) NOT NULL,
                        mensagem text NOT NULL,
                        campanha_id mediumint(9) NULL,
                        autor_id mediumint(9) NULL,
                        post_id bigint(20) NULL,
                        user_id bigint(20) NULL,
                        nivel varchar(20) DEFAULT 'info',
                        modelo_ia varchar(50) NULL,
                        tokens_consumidos int DEFAULT 0,
                        custo_estimado decimal(10,6) DEFAULT 0.000000,
                        tempo_execucao decimal(8,3) DEFAULT 0.000,
                        status varchar(20) DEFAULT 'success',
                        error_code varchar(100) NULL,
                        ip_address varchar(45) NULL,
                        user_agent text NULL,
                        contexto_adicional longtext NULL,
                        data_criacao datetime DEFAULT CURRENT_TIMESTAMP,
                        PRIMARY KEY (id),
                        KEY idx_tipo (tipo),
                        KEY idx_campanha (campanha_id),
                        KEY idx_autor (autor_id),
                        KEY idx_post (post_id),
                        KEY idx_user (user_id),
                        KEY idx_nivel (nivel),
                        KEY idx_status (status),
                        KEY idx_data (data_criacao),
                        KEY idx_modelo (modelo_ia)
                ) $charset_collate;";

                // Table for Campaign Metadata
                $table_campanhas_meta = $wpdb->prefix . 'ai_campanhas_meta';
                $sql_campanhas_meta = "CREATE TABLE $table_campanhas_meta (
                        id mediumint(9) NOT NULL AUTO_INCREMENT,
                        nome varchar(255) NOT NULL,
                        config_json longtext,
                        status varchar(50) DEFAULT 'ativa',
                        data_criacao datetime DEFAULT CURRENT_TIMESTAMP,
                        data_atualizacao datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                        PRIMARY KEY (id)
                ) $charset_collate;";

                require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
                dbDelta( $sql_autores );
                dbDelta( $sql_logs );
                dbDelta( $sql_campanhas_meta );
        }

        /**
         * Set default plugin options.
         *
         * @since    1.0.0
         */
        private static function set_default_options() {
                // Default settings
                $default_settings = array(
                        'openrouter_api_key' => '',
                        'google_sheets_credentials' => '',
                        'google_search_console_credentials' => '',
                        'x_api_credentials' => '',
                        'default_language' => 'pt-BR',
                        'seo_noindex_ai_posts' => false,
                        'seo_nofollow_ai_links' => false,
                        'detect_duplicates' => true,
                        'max_tokens_per_day' => 10000,
                        'cron_frequency' => 'daily',
                        'user_roles_allowed' => array( 'administrator', 'editor' ),
                );

                add_option( 'ai_blog_seo_settings', $default_settings );

                // Version
                add_option( 'ai_blog_seo_version', AI_BLOG_SEO_VERSION );

                // Gamification badges
                $default_badges = array(
                        'visao_geral' => array( 'name' => 'Visão Geral', 'description' => 'Visitou o dashboard mais de 5 vezes', 'unlocked' => false ),
                        'gerente_campanhas' => array( 'name' => 'Gerente de Campanhas', 'description' => 'Criou mais de 10 campanhas ativas', 'unlocked' => false ),
                        'iniciante_rapido' => array( 'name' => 'Iniciante Rápido', 'description' => 'Criou sua primeira campanha', 'unlocked' => false ),
                        'gestor' => array( 'name' => 'Gestor', 'description' => 'Salvou mais de 5 campanhas', 'unlocked' => false ),
                        'equipe_diversa' => array( 'name' => 'Equipe Diversa', 'description' => 'Criou mais de 5 autores IA', 'unlocked' => false ),
                        'config_mestre' => array( 'name' => 'Config Mestre', 'description' => 'Configurou todas as APIs', 'unlocked' => false ),
                        'aprendiz_visual' => array( 'name' => 'Aprendiz Visual', 'description' => 'Assistiu mais de 3 vídeos tutoriais', 'unlocked' => false ),
                );

                add_option( 'ai_blog_seo_badges', $default_badges );
        }

        /**
         * Set plugin capabilities.
         *
         * @since    1.0.0
         */
        private static function set_capabilities() {
                $admin_role = get_role( 'administrator' );
                $editor_role = get_role( 'editor' );

                if ( $admin_role ) {
                        $admin_role->add_cap( 'manage_ai_blog_seo' );
                        $admin_role->add_cap( 'edit_ai_campaigns' );
                        $admin_role->add_cap( 'delete_ai_campaigns' );
                }

                if ( $editor_role ) {
                        $editor_role->add_cap( 'edit_ai_campaigns' );
                }
        }
}