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
    }

    public function includes() {
        require_once plugin_dir_path( __FILE__ ) . 'includes/class-enrollment-manager.php';
        require_once plugin_dir_path( __FILE__ ) . 'includes/class-email-manager.php';

        if ( is_admin() ) {
            require_once plugin_dir_path( __FILE__ ) . 'admin/class-wc-product-metabox.php';
            require_once plugin_dir_path( __FILE__ ) . 'admin/class-settings-page.php';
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
