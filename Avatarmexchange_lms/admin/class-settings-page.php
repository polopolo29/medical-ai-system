<?php
/**
 * Admin Settings Page
 *
 * @package Avatarmexchange_LMS/Admin
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Avatarmexchange_LMS_Settings_Page {

    public function __construct() {
        // Hook into the parent admin menu of the plugin
        add_action( 'admin_init', array( $this, 'register_settings' ) );
        add_action( 'admin_menu', array( $this, 'add_submenu_page' ) );
    }

    /**
     * Add a submenu page under the main LMS menu.
     */
    public function add_submenu_page() {
        add_submenu_page(
            'avatarmexchange-lms',
            __( 'Settings', 'avatarmexchange-lms' ),
            __( 'Settings', 'avatarmexchange-lms' ),
            'manage_options',
            'avatarmexchange-lms-settings',
            array( $this, 'render_settings_page' )
        );
    }

    /**
     * Register the settings, sections, and fields.
     */
    public function register_settings() {
        register_setting( 'avatarmexchange_lms_smtp_settings', 'avatarmexchange_lms_smtp_options', array( $this, 'sanitize_smtp_options' ) );

        add_settings_section(
            'avatarmexchange_lms_smtp_section',
            __( 'SMTP Configuration', 'avatarmexchange-lms' ),
            array( $this, 'smtp_section_callback' ),
            'avatarmexchange-lms-settings'
        );

        add_settings_field( 'smtp_host', __( 'SMTP Host', 'avatarmexchange-lms' ), array( $this, 'render_smtp_host_field' ), 'avatarmexchange-lms-settings', 'avatarmexchange_lms_smtp_section' );
        add_settings_field( 'smtp_port', __( 'SMTP Port', 'avatarmexchange-lms' ), array( $this, 'render_smtp_port_field' ), 'avatarmexchange-lms-settings', 'avatarmexchange_lms_smtp_section' );
        add_settings_field( 'smtp_encryption', __( 'Encryption', 'avatarmexchange-lms' ), array( $this, 'render_smtp_encryption_field' ), 'avatarmexchange-lms-settings', 'avatarmexchange_lms_smtp_section' );
        add_settings_field( 'smtp_username', __( 'SMTP Username', 'avatarmexchange-lms' ), array( $this, 'render_smtp_username_field' ), 'avatarmexchange-lms-settings', 'avatarmexchange_lms_smtp_section' );
        add_settings_field( 'smtp_password', __( 'SMTP Password', 'avatarmexchange-lms' ), array( $this, 'render_smtp_password_field' ), 'avatarmexchange-lms-settings', 'avatarmexchange_lms_smtp_section' );
        add_settings_field( 'from_name', __( 'From Name', 'avatarmexchange-lms' ), array( $this, 'render_from_name_field' ), 'avatarmexchange-lms-settings', 'avatarmexchange_lms_smtp_section' );
        add_settings_field( 'from_email', __( 'From Email', 'avatarmexchange-lms' ), array( $this, 'render_from_email_field' ), 'avatarmexchange-lms-settings', 'avatarmexchange_lms_smtp_section' );
    }

    /**
     * Render the settings page wrapper.
     */
    public function render_settings_page() {
        ?>
        <div class="wrap">
            <h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
            <form action="options.php" method="post">
                <?php
                settings_fields( 'avatarmexchange_lms_smtp_settings' );
                do_settings_sections( 'avatarmexchange-lms-settings' );
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }

    public function smtp_section_callback() {
        echo '<p>' . esc_html__( 'Configure the SMTP settings to ensure reliable email delivery.', 'avatarmexchange-lms' ) . '</p>';
    }

    // Render functions for each field
    public function render_smtp_host_field() {
        $options = get_option( 'avatarmexchange_lms_smtp_options' );
        $value = isset( $options['smtp_host'] ) ? $options['smtp_host'] : '';
        echo '<input type="text" name="avatarmexchange_lms_smtp_options[smtp_host]" value="' . esc_attr( $value ) . '" class="regular-text">';
    }

    public function render_smtp_port_field() {
        $options = get_option( 'avatarmexchange_lms_smtp_options' );
        $value = isset( $options['smtp_port'] ) ? $options['smtp_port'] : '';
        echo '<input type="number" name="avatarmexchange_lms_smtp_options[smtp_port]" value="' . esc_attr( $value ) . '" class="small-text">';
    }

    public function render_smtp_encryption_field() {
        $options = get_option( 'avatarmexchange_lms_smtp_options' );
        $value = isset( $options['smtp_encryption'] ) ? $options['smtp_encryption'] : 'none';
        ?>
        <select name="avatarmexchange_lms_smtp_options[smtp_encryption]">
            <option value="none" <?php selected( $value, 'none' ); ?>><?php esc_html_e( 'None', 'avatarmexchange-lms' ); ?></option>
            <option value="ssl" <?php selected( $value, 'ssl' ); ?>><?php esc_html_e( 'SSL', 'avatarmexchange-lms' ); ?></option>
            <option value="tls" <?php selected( $value, 'tls' ); ?>><?php esc_html_e( 'TLS', 'avatarmexchange-lms' ); ?></option>
        </select>
        <?php
    }

    public function render_smtp_username_field() {
        $options = get_option( 'avatarmexchange_lms_smtp_options' );
        $value = isset( $options['smtp_username'] ) ? $options['smtp_username'] : '';
        echo '<input type="text" name="avatarmexchange_lms_smtp_options[smtp_username]" value="' . esc_attr( $value ) . '" class="regular-text">';
    }

    public function render_smtp_password_field() {
        $options = get_option( 'avatarmexchange_lms_smtp_options' );
        $value = isset( $options['smtp_password'] ) ? $options['smtp_password'] : '';
        echo '<input type="password" name="avatarmexchange_lms_smtp_options[smtp_password]" value="' . esc_attr( $value ) . '" class="regular-text">';
    }

     public function render_from_name_field() {
        $options = get_option( 'avatarmexchange_lms_smtp_options' );
        $value = isset( $options['from_name'] ) ? $options['from_name'] : '';
        echo '<input type="text" name="avatarmexchange_lms_smtp_options[from_name]" value="' . esc_attr( $value ) . '" class="regular-text">';
    }

    public function render_from_email_field() {
        $options = get_option( 'avatarmexchange_lms_smtp_options' );
        $value = isset( $options['from_email'] ) ? $options['from_email'] : '';
        echo '<input type="email" name="avatarmexchange_lms_smtp_options[from_email]" value="' . esc_attr( $value ) . '" class="regular-text">';
    }


    /**
     * Sanitize the SMTP options.
     *
     * @param array $input The input options.
     * @return array The sanitized options.
     */
    public function sanitize_smtp_options( $input ) {
        $sanitized_input = array();
        if ( isset( $input['smtp_host'] ) ) {
            $sanitized_input['smtp_host'] = sanitize_text_field( $input['smtp_host'] );
        }
        if ( isset( $input['smtp_port'] ) ) {
            $sanitized_input['smtp_port'] = absint( $input['smtp_port'] );
        }
        if ( isset( $input['smtp_encryption'] ) ) {
            $sanitized_input['smtp_encryption'] = sanitize_key( $input['smtp_encryption'] );
        }
        if ( isset( $input['smtp_username'] ) ) {
            $sanitized_input['smtp_username'] = sanitize_text_field( $input['smtp_username'] );
        }
        if ( isset( $input['smtp_password'] ) ) {
            $sanitized_input['smtp_password'] = esc_attr( $input['smtp_password'] );
        }
        if ( isset( $input['from_name'] ) ) {
            $sanitized_input['from_name'] = sanitize_text_field( $input['from_name'] );
        }
        if ( isset( $input['from_email'] ) ) {
            $sanitized_input['from_email'] = sanitize_email( $input['from_email'] );
        }
        return $sanitized_input;
    }
}

new Avatarmexchange_LMS_Settings_Page();
