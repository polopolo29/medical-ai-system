<?php
/**
 * Admin Chat Analytics Report Page
 *
 * @package Avatarmexchange_LMS/Admin
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Avatarmexchange_LMS_Chat_Analytics_Report_Page {

    public function __construct() {
        add_action( 'admin_menu', array( $this, 'add_analytics_submenu_page' ) );
    }

    /**
     * Add a submenu page under the main LMS menu for chat analytics.
     */
    public function add_analytics_submenu_page() {
        add_submenu_page(
            'avatarmexchange-lms',
            __( 'Chat Analytics', 'avatarmexchange-lms' ),
            __( 'Chat Analytics', 'avatarmexchange-lms' ),
            'manage_options',
            'avatarmexchange-lms-chat-analytics',
            array( $this, 'render_analytics_page' )
        );
    }

    /**
     * Render the analytics report page.
     */
    public function render_analytics_page() {
        $analytics_data = get_option( 'avatarmexchange_lms_chat_analytics', array() );
        arsort( $analytics_data ); // Sort by click count descending
        ?>
        <div class="wrap">
            <h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
            <p><?php esc_html_e( 'This report shows the number of times users have clicked on product links from the chat widget.', 'avatarmexchange-lms' ); ?></p>

            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th scope="col"><?php esc_html_e( 'Product URL', 'avatarmexchange-lms' ); ?></th>
                        <th scope="col" style="width: 120px;"><?php esc_html_e( 'Click Count', 'avatarmexchange-lms' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ( ! empty( $analytics_data ) ) : ?>
                        <?php foreach ( $analytics_data as $url => $count ) : ?>
                            <tr>
                                <td><a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $url ); ?></a></td>
                                <td><?php echo esc_html( $count ); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="2"><?php esc_html_e( 'No conversion data has been recorded yet.', 'avatarmexchange-lms' ); ?></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php
    }
}

new Avatarmexchange_LMS_Chat_Analytics_Report_Page();
