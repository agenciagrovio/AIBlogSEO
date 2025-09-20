<?php

/**
 * Register all actions and filters for the plugin
 *
 * @link       https://matheusjardim.com
 * @since      1.0.0
 *
 * @package    Ai_Blog_Seo
 * @subpackage Ai_Blog_Seo/includes
 */

/**
 * Register all actions and filters for the plugin.
 *
 * Maintain a list of all hooks that are registered throughout
 * the plugin, and register them with the WordPress API. Call the
 * run function to execute the list of actions and filters.
 *
 * @package    Ai_Blog_Seo
 * @subpackage Ai_Blog_Seo/includes
 * @author     Matheus Jardim <contato@matheusjardim.com>
 */
class Ai_Blog_Seo_Loader {

        /**
         * The array of actions registered with WordPress.
         *
         * @since    1.0.0
         * @access   protected
         * @var      array    $actions    The actions registered with WordPress to fire when the plugin loads.
         */
        protected $actions;

        /**
         * The array of filters registered with WordPress.
         *
         * @since    1.0.0
         * @access   protected
         * @var      array    $filters    The filters registered with WordPress to fire when the plugin loads.
         */
        protected $filters;

        /**
         * Initialize the collections used to maintain the actions and filters.
         *
         * @since    1.0.0
         */
        public function __construct() {

                $this->actions = array();
                $this->filters = array();
        }

        /**
         * Add a new action to the collection to be registered with WordPress.
         *
         * @since    1.0.0
         * @param    string               $hook             The name of the WordPress action that is being registered.
         * @param    object               $component        A reference to the instance of the object on which the action is defined.
         * @param    string               $callback         The name of the function definition on the $component.
         * @param    int                  $priority         Optional. The priority at which the function should be fired. Default is 10.
         * @param    int                  $accepted_args    Optional. The number of arguments that should be passed to the $callback. Default is 1.
         */
        public function add_action( $hook, $component, $callback, $priority = 10, $accepted_args = 1 ) {
                $this->actions = $this->add( $this->actions, $hook, $component, $callback, $priority, $accepted_args );
        }

        /**
         * Add a new filter to the collection to be registered with WordPress.
         *
         * @since    1.0.0
         * @param    string               $hook             The name of the WordPress filter that is being registered.
         * @param    object               $component        A reference to the instance of the object on which the filter is defined.
         * @param    string               $callback         The name of the function definition on the $component.
         * @param    int                  $priority         Optional. The priority at which the function should be fired. Default is 10.
         * @param    int                  $accepted_args    Optional. The number of arguments that should be passed to the $callback. Default is 1.
         */
        public function add_filter( $hook, $component, $callback, $priority = 10, $accepted_args = 1 ) {
                $this->filters = $this->add( $this->filters, $hook, $component, $callback, $priority, $accepted_args );
        }

        /**
         * A utility function that is used to register the actions and hooks into a single
         * collection.
         *
         * @since    1.0.0
         * @access   private
         * @param    array                $hooks            The collection of hooks that is being registered (that is, actions or filters).
         * @param    string               $hook             The name of the WordPress filter that is being registered.
         * @param    object               $component        A reference to the instance of the object on which the filter is defined.
         * @param    string               $callback         The name of the function definition on the $component.
         * @param    int                  $priority         The priority at which the function should be fired.
         * @param    int                  $accepted_args    The number of arguments that should be passed to the $callback.
         * @return   array                                  The collection of actions and filters registered with WordPress.
         */
        private function add( $hooks, $hook, $component, $callback, $priority, $accepted_args ) {

                $hooks[] = array(
                        'hook'          => $hook,
                        'component'     => $component,
                        'callback'      => $callback,
                        'priority'      => $priority,
                        'accepted_args' => $accepted_args
                );

                return $hooks;
        }

        /**
         * Register the filters and actions with WordPress.
         *
         * @since    1.0.0
         */
        public function run() {

                foreach ( $this->filters as $hook ) {
                        add_filter( $hook['hook'], array( $hook['component'], $hook['callback'] ), $hook['priority'], $hook['accepted_args'] );
                }

                foreach ( $this->actions as $hook ) {
                        add_action( $hook['hook'], array( $hook['component'], $hook['callback'] ), $hook['priority'], $hook['accepted_args'] );
                }

                // Initialize gamification system
                $this->init_gamification();

                // Schedule daily campaign cron
                $this->init_campaign_cron();
        }

        /**
         * Initialize gamification system with badges and achievements.
         *
         * @since    1.0.0
         */
        private function init_gamification() {
                // Check if gamification is already initialized
                $gamification = get_option( 'ai_gamification', false );

                if ( false === $gamification ) {
                        $default_gamification = array(
                                'badges' => array(
                                        'quick_starter' => array(
                                                'name' => 'Quick Starter',
                                                'description' => 'Criou sua primeira campanha',
                                                'icon' => '🚀',
                                                'unlocked' => false,
                                                'date_unlocked' => null,
                                                'requirement' => 'create_first_campaign'
                                        ),
                                        'configurator' => array(
                                                'name' => 'Configurator',
                                                'description' => 'Configurou mais de 8 opções em uma campanha',
                                                'icon' => '⚙️',
                                                'unlocked' => false,
                                                'date_unlocked' => null,
                                                'requirement' => 'advanced_configuration'
                                        ),
                                        'ai_master' => array(
                                                'name' => 'AI Master',
                                                'description' => 'Configurou todas as opções avançadas',
                                                'icon' => '🤖',
                                                'unlocked' => false,
                                                'date_unlocked' => null,
                                                'requirement' => 'complete_configuration'
                                        ),
                                        'content_creator' => array(
                                                'name' => 'Content Creator',
                                                'description' => 'Gerou 10 posts com IA',
                                                'icon' => '✍️',
                                                'unlocked' => false,
                                                'date_unlocked' => null,
                                                'requirement' => 'generate_10_posts'
                                        ),
                                        'prolific_writer' => array(
                                                'name' => 'Prolific Writer',
                                                'description' => 'Gerou 50 posts com IA',
                                                'icon' => '📚',
                                                'unlocked' => false,
                                                'date_unlocked' => null,
                                                'requirement' => 'generate_50_posts'
                                        ),
                                        'seo_expert' => array(
                                                'name' => 'SEO Expert',
                                                'description' => 'Configurou otimizações SEO avançadas',
                                                'icon' => '🔍',
                                                'unlocked' => false,
                                                'date_unlocked' => null,
                                                'requirement' => 'configure_seo_advanced'
                                        ),
                                        'automation_guru' => array(
                                                'name' => 'Automation Guru',
                                                'description' => 'Configurou publicação automática',
                                                'icon' => '🔄',
                                                'unlocked' => false,
                                                'date_unlocked' => null,
                                                'requirement' => 'setup_automation'
                                        ),
                                        'social_connector' => array(
                                                'name' => 'Social Connector',
                                                'description' => 'Integrou com redes sociais',
                                                'icon' => '📱',
                                                'unlocked' => false,
                                                'date_unlocked' => null,
                                                'requirement' => 'connect_social_media'
                                        ),
                                        'analytics_master' => array(
                                                'name' => 'Analytics Master',
                                                'description' => 'Configurou tracking de performance',
                                                'icon' => '📊',
                                                'unlocked' => false,
                                                'date_unlocked' => null,
                                                'requirement' => 'setup_analytics'
                                        ),
                                        'campaign_veteran' => array(
                                                'name' => 'Campaign Veteran',
                                                'description' => 'Criou 5 campanhas ativas',
                                                'icon' => '🎯',
                                                'unlocked' => false,
                                                'date_unlocked' => null,
                                                'requirement' => 'create_5_campaigns'
                                        )
                                ),
                                'achievements' => array(
                                        'total_posts_generated' => 0,
                                        'total_campaigns_created' => 0,
                                        'total_tokens_consumed' => 0,
                                        'first_post_date' => null,
                                        'streak_days' => 0,
                                        'last_activity_date' => null,
                                        'favorite_ai_model' => null,
                                        'most_used_language' => null
                                ),
                                'levels' => array(
                                        'current_level' => 1,
                                        'current_xp' => 0,
                                        'xp_to_next_level' => 100,
                                        'level_names' => array(
                                                1 => 'Novato em IA',
                                                2 => 'Criador Iniciante',
                                                3 => 'Escritor Automático',
                                                4 => 'Expert em Conteúdo',
                                                5 => 'Mestre da IA',
                                                6 => 'Guru da Automação',
                                                7 => 'Lenda do SEO'
                                        )
                                )
                        );

                        update_option( 'ai_gamification', $default_gamification );
                }

                // Hook gamification events
                add_action( 'ai_blog_seo_campaign_created', array( $this, 'handle_campaign_created' ) );
                add_action( 'ai_blog_seo_post_generated', array( $this, 'handle_post_generated' ) );
                add_action( 'ai_blog_seo_advanced_config', array( $this, 'handle_advanced_config' ) );
        }

        /**
         * Initialize campaign cron scheduling.
         *
         * @since    1.0.0
         */
        private function init_campaign_cron() {
                // Register custom cron intervals
                add_filter( 'cron_schedules', array( $this, 'add_cron_intervals' ) );

                // Schedule daily maintenance if not already scheduled
                if ( ! wp_next_scheduled( 'ai_blog_seo_daily_maintenance' ) ) {
                        wp_schedule_event( time(), 'daily', 'ai_blog_seo_daily_maintenance' );
                }

                // Hook maintenance function
                add_action( 'ai_blog_seo_daily_maintenance', array( $this, 'daily_maintenance' ) );

                // Hook individual campaign cron handlers
                add_action( 'init', array( $this, 'register_campaign_crons' ) );
        }

        /**
         * Add custom cron intervals.
         *
         * @since    1.0.0
         * @param    array    $schedules    Existing cron schedules.
         * @return   array                  Modified cron schedules.
         */
        public function add_cron_intervals( $schedules ) {
                $schedules['twice_daily'] = array(
                        'interval' => 12 * HOUR_IN_SECONDS,
                        'display'  => __( 'Twice Daily', 'ai-blog-seo' )
                );

                $schedules['every_six_hours'] = array(
                        'interval' => 6 * HOUR_IN_SECONDS,
                        'display'  => __( 'Every 6 Hours', 'ai-blog-seo' )
                );

                return $schedules;
        }

        /**
         * Register campaign-specific cron jobs.
         *
         * @since    1.0.0
         */
        public function register_campaign_crons() {
                global $wpdb;

                // Get active campaigns
                $campaigns = $wpdb->get_results(
                        "SELECT id, nome, frequencia FROM {$wpdb->prefix}ai_campanhas_meta WHERE status = 'ativa'"
                );

                foreach ( $campaigns as $campaign ) {
                        $hook = 'ai_blog_seo_generate_post_' . $campaign->id;
                        
                        // Schedule if not already scheduled
                        if ( ! wp_next_scheduled( $hook, array( $campaign->id ) ) ) {
                                $frequency = $campaign->frequencia ?: 'daily';
                                wp_schedule_event( time(), $frequency, $hook, array( $campaign->id ) );
                        }

                        // Register the hook handler
                        add_action( $hook, array( $this, 'execute_campaign_generation' ) );
                }
        }

        /**
         * Execute campaign content generation.
         *
         * @since    1.0.0
         * @param    int    $campaign_id    Campaign ID.
         */
        public function execute_campaign_generation( $campaign_id ) {
                // Include AI generator
                require_once AI_BLOG_SEO_PLUGIN_DIR . 'includes/ai/class-ai-generator.php';
                
                $generator = new Ai_Generator();
                $generator->cron_generate_post( $campaign_id );

                // Update activity tracking
                $this->update_activity_tracking();
        }

        /**
         * Daily maintenance routine.
         *
         * @since    1.0.0
         */
        public function daily_maintenance() {
                // Clean up old logs (keep last 30 days)
                global $wpdb;
                $wpdb->query(
                        $wpdb->prepare(
                                "DELETE FROM {$wpdb->prefix}ai_logs WHERE data_criacao < %s",
                                date( 'Y-m-d H:i:s', strtotime( '-30 days' ) )
                        )
                );

                // Update streak tracking
                $this->update_streak_tracking();

                // Check for badge achievements
                $this->check_badge_achievements();
        }

        /**
         * Handle campaign creation for gamification.
         *
         * @since    1.0.0
         * @param    int    $campaign_id    Campaign ID.
         */
        public function handle_campaign_created( $campaign_id ) {
                $this->unlock_badge( 'quick_starter' );
                $this->add_xp( 50, 'campaign_created' );
                $this->increment_achievement( 'total_campaigns_created' );
        }

        /**
         * Handle post generation for gamification.
         *
         * @since    1.0.0
         * @param    array    $post_data    Generated post data.
         */
        public function handle_post_generated( $post_data ) {
                $this->add_xp( 25, 'post_generated' );
                $this->increment_achievement( 'total_posts_generated' );

                // Check for post milestones
                $gamification = get_option( 'ai_gamification', array() );
                $total_posts = $gamification['achievements']['total_posts_generated'] ?? 0;

                if ( $total_posts >= 10 ) {
                        $this->unlock_badge( 'content_creator' );
                }

                if ( $total_posts >= 50 ) {
                        $this->unlock_badge( 'prolific_writer' );
                }

                // Set first post date if not set
                if ( empty( $gamification['achievements']['first_post_date'] ) ) {
                        $gamification['achievements']['first_post_date'] = current_time( 'mysql' );
                        update_option( 'ai_gamification', $gamification );
                }

                $this->update_activity_tracking();
        }

        /**
         * Handle advanced configuration for gamification.
         *
         * @since    1.0.0
         * @param    array    $config_data    Configuration data.
         */
        public function handle_advanced_config( $config_data ) {
                $this->unlock_badge( 'configurator' );
                $this->add_xp( 30, 'advanced_config' );
        }

        /**
         * Unlock a badge for the user.
         *
         * @since    1.0.0
         * @param    string    $badge_id    Badge identifier.
         */
        public function unlock_badge( $badge_id ) {
                $gamification = get_option( 'ai_gamification', array() );

                if ( isset( $gamification['badges'][ $badge_id ] ) && ! $gamification['badges'][ $badge_id ]['unlocked'] ) {
                        $gamification['badges'][ $badge_id ]['unlocked'] = true;
                        $gamification['badges'][ $badge_id ]['date_unlocked'] = current_time( 'mysql' );

                        update_option( 'ai_gamification', $gamification );

                        // Trigger badge notification
                        do_action( 'ai_blog_seo_badge_unlocked', $badge_id, $gamification['badges'][ $badge_id ] );
                }
        }

        /**
         * Add experience points and handle level progression.
         *
         * @since    1.0.0
         * @param    int       $xp         XP to add.
         * @param    string    $reason     Reason for XP gain.
         */
        public function add_xp( $xp, $reason ) {
                $gamification = get_option( 'ai_gamification', array() );

                $gamification['levels']['current_xp'] += $xp;

                // Check for level up
                while ( $gamification['levels']['current_xp'] >= $gamification['levels']['xp_to_next_level'] ) {
                        $gamification['levels']['current_xp'] -= $gamification['levels']['xp_to_next_level'];
                        $gamification['levels']['current_level']++;
                        $gamification['levels']['xp_to_next_level'] = $this->calculate_xp_for_level( $gamification['levels']['current_level'] );

                        // Trigger level up event
                        do_action( 'ai_blog_seo_level_up', $gamification['levels']['current_level'] );
                }

                update_option( 'ai_gamification', $gamification );

                // Log XP gain
                global $wpdb;
                $wpdb->insert(
                        $wpdb->prefix . 'ai_logs',
                        array(
                                'tipo' => 'xp_gained',
                                'mensagem' => sprintf( 'Ganhou %d XP por: %s', $xp, $reason )
                        ),
                        array( '%s', '%s' )
                );
        }

        /**
         * Calculate XP required for a specific level.
         *
         * @since    1.0.0
         * @param    int    $level    Target level.
         * @return   int              XP required.
         */
        private function calculate_xp_for_level( $level ) {
                return 100 * pow( 1.5, $level - 1 );
        }

        /**
         * Increment an achievement counter.
         *
         * @since    1.0.0
         * @param    string    $achievement    Achievement key.
         * @param    int       $amount         Amount to increment.
         */
        public function increment_achievement( $achievement, $amount = 1 ) {
                $gamification = get_option( 'ai_gamification', array() );

                if ( isset( $gamification['achievements'][ $achievement ] ) ) {
                        $gamification['achievements'][ $achievement ] += $amount;
                        update_option( 'ai_gamification', $gamification );
                }
        }

        /**
         * Update activity tracking for streak calculation.
         *
         * @since    1.0.0
         */
        private function update_activity_tracking() {
                $gamification = get_option( 'ai_gamification', array() );
                $today = current_time( 'Y-m-d' );
                $last_activity = $gamification['achievements']['last_activity_date'] ?? null;

                if ( $last_activity !== $today ) {
                        if ( $last_activity === date( 'Y-m-d', strtotime( 'yesterday' ) ) ) {
                                // Consecutive day - increment streak
                                $gamification['achievements']['streak_days']++;
                        } else {
                                // Reset streak
                                $gamification['achievements']['streak_days'] = 1;
                        }

                        $gamification['achievements']['last_activity_date'] = $today;
                        update_option( 'ai_gamification', $gamification );
                }
        }

        /**
         * Update streak tracking.
         *
         * @since    1.0.0
         */
        private function update_streak_tracking() {
                $gamification = get_option( 'ai_gamification', array() );
                $today = current_time( 'Y-m-d' );
                $last_activity = $gamification['achievements']['last_activity_date'] ?? null;

                // If no activity yesterday, reset streak
                if ( $last_activity && $last_activity < date( 'Y-m-d', strtotime( 'yesterday' ) ) ) {
                        $gamification['achievements']['streak_days'] = 0;
                        update_option( 'ai_gamification', $gamification );
                }
        }

        /**
         * Check and unlock achievements based on current stats.
         *
         * @since    1.0.0
         */
        private function check_badge_achievements() {
                $gamification = get_option( 'ai_gamification', array() );

                // Check campaign count badges
                $campaign_count = $gamification['achievements']['total_campaigns_created'] ?? 0;
                if ( $campaign_count >= 5 ) {
                        $this->unlock_badge( 'campaign_veteran' );
                }

                // Check streak badges (could add streak-based badges here)
                $streak = $gamification['achievements']['streak_days'] ?? 0;
                if ( $streak >= 7 ) {
                        // Could add a "Week Warrior" badge
                }
        }
}
}