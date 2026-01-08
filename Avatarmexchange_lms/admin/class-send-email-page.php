<?php
/**
 * Admin Send Email Page
 *
 * @package Avatarmexchange_LMS/Admin
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Avatarmexchange_LMS_Send_Email_Page {

    public function __construct() {
        add_action( 'admin_menu', array( $this, 'add_send_email_page' ) );
        add_action( 'admin_init', array( $this, 'handle_send_email' ) );
    }

    public function add_send_email_page() {
        add_submenu_page(
            'avatarmexchange-lms',
            __( 'Send Email', 'avatarmexchange-lms' ),
            __( 'Send Email', 'avatarmexchange-lms' ),
            'manage_options',
            'avatarmexchange-lms-send-email',
            array( $this, 'render_page' )
        );
    }

    public function render_page() {
        ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'Send Email to Students', 'avatarmexchange-lms' ); ?></h1>
            <form method="POST">
                <?php wp_nonce_field( 'send_student_email', 'send_email_nonce' ); ?>

                <table class="form-table">
                    <tr valign="top">
                        <th scope="row"><?php esc_html_e( 'Recipients', 'avatarmexchange-lms' ); ?></th>
                        <td>
                            <select name="recipient_group" required>
                                <option value="all"><?php esc_html_e( 'All Students', 'avatarmexchange-lms' ); ?></option>
                                <?php // Add options for each course ?>
                            </select>
                        </td>
                    </tr>
                    <tr valign="top">
                        <th scope="row"><?php esc_html_e( 'Email Template', 'avatarmexchange-lms' ); ?></th>
                        <td>
                            <select name="email_template_id" required>
                                <option value=""><?php esc_html_e( 'Select a template', 'avatarmexchange-lms' ); ?></option>
                                <?php
                                $templates = get_posts( ['post_type' => 'lms_email_template', 'numberposts' => -1] );
                                foreach ($templates as $template) {
                                    echo '<option value="' . esc_attr($template->ID) . '">' . esc_html($template->post_title) . '</option>';
                                }
                                ?>
                            </select>
                        </td>
                    </tr>
                     <tr valign="top">
                        <th scope="row"><?php esc_html_e( 'Email Subject', 'avatarmexchange-lms' ); ?></th>
                        <td><input type="text" name="email_subject" class="regular-text" required /></td>
                    </tr>
                </table>

                <?php submit_button( __( 'Send Email', 'avatarmexchange-lms' ) ); ?>
            </form>
        </div>
        <?php
    }

    public function handle_send_email() {
        if ( ! isset( $_POST['send_email_nonce'] ) || ! wp_verify_nonce( $_POST['send_email_nonce'], 'send_student_email' ) ) {
            return;
        }

        // Simplified for now: add proper user capability checks

        $recipient_group = sanitize_key( $_POST['recipient_group'] );
        $template_id = intval( $_POST['email_template_id'] );
        $subject = sanitize_text_field( $_POST['email_subject'] );

        // Get users
        $users = get_users(['role' => 'student']); // Simplified

        $template = get_post($template_id);
        $content = apply_filters('the_content', $template->post_content);

        $email_manager = new Avatarmexchange_LMS_Email_Manager();

        foreach ($users as $user) {
            // In a real plugin, this should be a background process
            $email_manager->send_custom_email($user->user_email, $subject, $content);
        }

        add_action('admin_notices', function() {
            echo '<div class="notice notice-success is-dismissible"><p>' . __( 'Email sending process started.', 'avatarmexchange-lms' ) . '</p></div>';
        });
    }
}

new Avatarmexchange_LMS_Send_Email_Page();
