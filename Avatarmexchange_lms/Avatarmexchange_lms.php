<?php
/**
 * Plugin Name:       Avatarmexchange LMS
 * Plugin URI:        https://avatarmexchange.com/
 * Description:       A complete solution for course management, student communication, and customer support, integrated with WooCommerce.
 * Version:           1.0.0
 * Author:            Jules
 * Author URI:        https://avatarmexchange.com/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       avatarmexchange-lms
 * Domain Path:       /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Avatarmexchange_LMS {

    public function __construct() {
        $this->includes();
        add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_chat_assets' ) );
    }

    /**
     * Enqueue chat widget assets for the frontend.
     */
    public function enqueue_chat_assets() {
        wp_enqueue_style(
            'avatarmexchange-lms-chat',
            plugin_dir_url( __FILE__ ) . 'assets/css/chat-widget.css',
            array(),
            '1.0.0'
        );

        // Enqueue lesson navigation styles only on lesson pages
        if ( is_singular( 'lp_lesson' ) ) {
            wp_enqueue_style(
                'avatarmexchange-lms-lesson-nav',
                plugin_dir_url( __FILE__ ) . 'assets/css/lesson-navigation.css',
                array(),
                '1.0.0'
            );
        }

        wp_enqueue_script(
            'avatarmexchange-lms-chat',
            plugin_dir_url( __FILE__ ) . 'assets/js/chat-widget.js',
            array(),
            '1.0.0',
            true
        );

        // Localize the script with chat data
        $chat_flow_json = get_option( 'avatarmexchange_lms_chat_flow' );
        $chat_flow = json_decode( $chat_flow_json, true );
        if ( json_last_error() !== JSON_ERROR_NONE ) {
            // Handle error or provide a default
            $chat_flow = [];
        }

        wp_localize_script( 'avatarmexchange-lms-chat', 'chatWidgetData', array(
            'flow'      => $chat_flow,
            'ajax_url'  => admin_url( 'admin-ajax.php' ),
            'security'  => wp_create_nonce( 'chat_analytics_nonce' ),
        ) );
    }

    public function includes() {
        require_once plugin_dir_path( __FILE__ ) . 'includes/class-enrollment-manager.php';
        require_once plugin_dir_path( __FILE__ ) . 'includes/class-email-manager.php';
        require_once plugin_dir_path( __FILE__ ) . 'includes/class-chat-analytics.php';
        require_once plugin_dir_path( __FILE__ ) . 'includes/class-lesson-navigation.php';
        require_once plugin_dir_path( __FILE__ ) . 'includes/class-inactivity-tracker.php';
        require_once plugin_dir_path( __FILE__ ) . 'includes/class-new-lesson-notifier.php';


        if ( is_admin() ) {
            require_once plugin_dir_path( __FILE__ ) . 'admin/class-wc-product-metabox.php';
            require_once plugin_dir_path( __FILE__ ) . 'admin/class-settings-page.php';
            require_once plugin_dir_path( __FILE__ ) . 'admin/class-chat-settings-page.php';
            require_once plugin_dir_path( __FILE__ ) . 'admin/class-chat-analytics-report-page.php';
            require_once plugin_dir_path( __FILE__ ) . 'admin/class-student-manager-page.php';
            require_once plugin_dir_path( __FILE__ ) . 'admin/class-email-templates-page.php';
            require_once plugin_dir_path( __FILE__ ) . 'admin/class-send-email-page.php';
        }
    }

    public function add_admin_menu() {
        add_menu_page(
            __( 'Avatarmexchange LMS', 'avatarmexchange-lms' ),
            __( 'Avatarmexchange LMS', 'avatarmexchange-lms' ),
            'manage_options',
            'avatarmexchange-lms',
            array( $this, 'admin_page' ),
            'dashicons-welcome-learn-more',
            20
        );
    }

    public function admin_page() {
        ?>
        <div class="wrap">
            <h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
            <p><?php esc_html_e( 'Welcome to the Avatarmexchange LMS dashboard. All settings and reports will be available here.', 'avatarmexchange-lms' ); ?></p>
        </div>
        <?php
    }

}

new Avatarmexchange_LMS();
