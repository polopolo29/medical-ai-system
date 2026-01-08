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
     * Send a custom email using the main template.
     *
     * @param string $to_email The recipient's email address.
     * @param string $subject The email subject.
     * @param string $content The raw HTML content for the email body.
     */
    public function send_custom_email( $to_email, $subject, $content ) {
        $email_html = $this->get_email_template( $subject, $subject, $content );

        $headers = array('Content-Type: text/html; charset=UTF-8');

        wp_mail( $to_email, $subject, $email_html, $headers );
    }

    /**
     * Send a notification about a new lesson.
     *
     * @param string $to_email The recipient's email address.
     * @param string $display_name The user's display name.
     * @param string $lesson_title The title of the new lesson.
     * @param string $lesson_url The URL of the new lesson.
     * @param string $course_title The title of the course.
     */
    public function send_new_lesson_email( $to_email, $display_name, $lesson_title, $lesson_url, $course_title ) {
        $subject = sprintf( __( 'New Lesson Published: %s', 'avatarmexchange-lms' ), $lesson_title );
        $header_title = __( 'New Content Available!', 'avatarmexchange-lms' );

        $message_body = '<h3>' . sprintf( __( 'Hello %s,', 'avatarmexchange-lms' ), esc_html( $display_name ) ) . '</h3>';
        $message_body .= '<p>' . sprintf( __( 'A new lesson has just been published in your course, "%s".', 'avatarmexchange-lms' ), esc_html( $course_title ) ) . '</p>';
        $message_body .= '<p><strong>' . esc_html( $lesson_title ) . '</strong></p>';
        $message_body .= '<p>' . __( 'Click the button below to view the new lesson now.', 'avatarmexchange-lms' ) . '</p>';
        $message_body .= '<p><a href="' . esc_url( $lesson_url ) . '" class="button">' . __( 'View Lesson', 'avatarmexchange-lms' ) . '</a></p>';

        $email_html = $this->get_email_template( $subject, $header_title, $message_body );

        $headers = array('Content-Type: text/html; charset=UTF-8');

        wp_mail( $to_email, $subject, $email_html, $headers );
    }

    /**
     * Send an inactivity reminder email.
     *
     * @param string $to_email The recipient's email address.
     * @param string $display_name The user's display name.
     */
    public function send_inactivity_reminder_email( $to_email, $display_name ) {
        $subject = __( 'We miss you!', 'avatarmexchange-lms' );
        $header_title = __( 'Time to Continue Your Journey', 'avatarmexchange-lms' );

        $message_body = '<h3>' . sprintf( __( 'Hello %s,', 'avatarmexchange-lms' ), esc_html( $display_name ) ) . '</h3>';
        $message_body .= '<p>' . __( 'It\'s been a while since we last saw you. We wanted to check in and encourage you to continue with your course.', 'avatarmexchange-lms' ) . '</p>';
        $message_body .= '<p>' . __( 'Every lesson is a step towards your transformation. Don\'t lose the momentum!', 'avatarmexchange-lms' ) . '</p>';
        $message_body .= '<p><a href="' . esc_url( get_home_url() ) . '" class="button">' . __( 'Continue Learning', 'avatarmexchange-lms' ) . '</a></p>'; // Ideally, this would link to their last lesson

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
