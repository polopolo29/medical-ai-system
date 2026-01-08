<?php
/**
 * Handles all email-related functionality.
 *
 * @package Avatarmexchange_LMS/Includes
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Avatarmexchange_LMS_Email_Manager {

    private $smtp_options;

    public function __construct() {
        $this->smtp_options = get_option( 'avatarmexchange_lms_smtp_options' );
        add_action( 'phpmailer_init', array( $this, 'configure_smtp' ) );
    }

    /**
     * Configure PHPMailer to use the saved SMTP settings.
     *
     * @param PHPMailer $phpmailer The PHPMailer object.
     */
    public function configure_smtp( $phpmailer ) {
        // Only configure if SMTP host is set.
        if ( empty( $this->smtp_options['smtp_host'] ) ) {
            return;
        }

        $phpmailer->isSMTP();
        $phpmailer->Host       = $this->smtp_options['smtp_host'];
        $phpmailer->SMTPAuth   = true;
        $phpmailer->Port       = ! empty( $this->smtp_options['smtp_port'] ) ? (int) $this->smtp_options['smtp_port'] : 587;
        $phpmailer->Username   = ! empty( $this->smtp_options['smtp_username'] ) ? $this->smtp_options['smtp_username'] : '';
        $phpmailer->Password   = ! empty( $this->smtp_options['smtp_password'] ) ? $this->smtp_options['smtp_password'] : '';

        if ( ! empty( $this->smtp_options['smtp_encryption'] ) && $this->smtp_options['smtp_encryption'] !== 'none' ) {
            $phpmailer->SMTPSecure = $this->smtp_options['smtp_encryption'];
        }

        // Set From address
        if ( ! empty( $this->smtp_options['from_email'] ) && ! empty( $this->smtp_options['from_name'] ) ) {
             $phpmailer->From = $this->smtp_options['from_email'];
             $phpmailer->FromName = $this->smtp_options['from_name'];
        }
    }

    /**
     * Send the welcome email to a new user.
     *
     * @param string $to_email The recipient's email address.
     * @param string $username The user's username.
     * @param string $password The user's plain-text password.
     */
    public function send_welcome_email( $to_email, $username, $password ) {
        $subject = __( 'Welcome to Avatarmexchange!', 'avatarmexchange-lms' );
        $header_title = __( 'Your Account is Ready', 'avatarmexchange-lms' );

        $message_body = '<h3>' . __( 'Hello and welcome!', 'avatarmexchange-lms' ) . '</h3>';
        $message_body .= '<p>' . __( 'Your account has been successfully created. You can now log in to access your course content.', 'avatarmexchange-lms' ) . '</p>';
        $message_body .= '<ul>';
        $message_body .= '<li><strong>' . __( 'Username:', 'avatarmexchange-lms' ) . '</strong> ' . esc_html( $username ) . '</li>';
        $message_body .= '<li><strong>' . __( 'Password:', 'avatarmexchange-lms' ) . '</strong> ' . esc_html( $password ) . '</li>';
        $message_body .= '</ul>';
        $message_body .= '<p><a href="' . esc_url( wp_login_url() ) . '" class="button">' . __( 'Login Now', 'avatarmexchange-lms' ) . '</a></p>';
        $message_body .= '<p>' . __( 'We recommend changing your password after your first login.', 'avatarmexchange-lms' ) . '</p>';

        $email_html = $this->get_email_template( $subject, $header_title, $message_body );

        $headers = array('Content-Type: text/html; charset=UTF-8');

        wp_mail( $to_email, $subject, $email_html, $headers );
    }

    /**
     * Load and populate the main email template.
     *
     * @param string $subject The email subject.
     * @param string $header_title The title to display in the email header.
     * @param string $content The main content of the email.
     * @return string The processed HTML email content.
     */
    private function get_email_template( $subject, $header_title, $content ) {
        ob_start();
        include plugin_dir_path( dirname( __FILE__ ) ) . 'templates/emails/main-email-template.php';
        $template = ob_get_clean();

        $template = str_replace( '{{subject}}', $subject, $template );
        $template = str_replace( '{{header_title}}', $header_title, $template );
        $template = str_replace( '{{email_content}}', $content, $template );

        return $template;
    }
}

new Avatarmexchange_LMS_Email_Manager();
