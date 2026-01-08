<?php
/**
 * Handles Student Inactivity Tracking and Emailing.
 *
 * @package Avatarmexchange_LMS/Includes
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Avatarmexchange_LMS_Inactivity_Tracker {

    const CRON_HOOK = 'avatarmexchange_lms_check_inactivity';
    const USER_META_KEY = '_avatarmexchange_lms_last_activity';

    public function __construct() {
        // Track user activity on lessons
        add_action( 'template_redirect', array( $this, 'track_lesson_view' ) );

        // Schedule the cron job
        if ( ! wp_next_scheduled( self::CRON_HOOK ) ) {
            wp_schedule_event( time(), 'daily', self::CRON_HOOK );
        }

        // Hook the function to the cron event
        add_action( self::CRON_HOOK, array( $this, 'send_inactivity_emails' ) );

        // Add settings field for inactivity days
        add_action( 'admin_init', array( $this, 'register_inactivity_settings' ) );

    }

    /**
     * Track when a user views a lesson page.
     */
    public function track_lesson_view() {
        if ( is_user_logged_in() && is_singular( 'lp_lesson' ) ) {
            $user_id = get_current_user_id();
            // Update the user meta with the current timestamp
            update_user_meta( $user_id, self::USER_META_KEY, time() );
        }
    }

    /**
     * Send emails to inactive students.
     * This is triggered by the daily cron job.
     */
    public function send_inactivity_emails() {
        $inactivity_days = $this->get_inactivity_days_setting();
        if ( $inactivity_days <= 0 ) {
            return; // Feature is disabled
        }

        $threshold_timestamp = time() - ( $inactivity_days * DAY_IN_SECONDS );

        $inactive_users = get_users( array(
            'meta_key'     => self::USER_META_KEY,
            'meta_value'   => $threshold_timestamp,
            'meta_compare' => '<=',
        ) );

        $email_manager = new Avatarmexchange_LMS_Email_Manager();

        foreach ( $inactive_users as $user ) {
             // Here you would get the last viewed lesson and course, this is a simplified example
            // For a full implementation, you'd also store the last lesson ID.

            // For now, send a generic reminder.
            $email_manager->send_inactivity_reminder_email( $user->user_email, $user->display_name );

            // Update their last activity to now to avoid sending emails every day
            update_user_meta( $user->ID, self::USER_META_KEY, time() );
        }
    }

     /**
     * Register the settings field in the main settings page.
     */
    public function register_inactivity_settings() {
        add_settings_section(
            'avatarmexchange_lms_inactivity_section',
            __( 'Inactivity Email Settings', 'avatarmexchange-lms' ),
            null,
            'avatarmexchange-lms-settings' // Add to our existing settings page
        );

        add_settings_field(
            'inactivity_days',
            __( 'Days Until Inactive', 'avatarmexchange-lms' ),
            array( $this, 'render_inactivity_days_field' ),
            'avatarmexchange-lms-settings',
            'avatarmexchange_lms_inactivity_section'
        );

        register_setting( 'avatarmexchange_lms_smtp_settings', 'avatarmexchange_lms_inactivity_days' );
    }

    /**
     * Render the input field for inactivity days.
     */
    public function render_inactivity_days_field() {
        $days = $this->get_inactivity_days_setting();
        echo '<input type="number" name="avatarmexchange_lms_inactivity_days" value="' . esc_attr( $days ) . '" min="0" class="small-text">';
        echo '<p class="description">' . __( 'Number of days without visiting a lesson to be considered inactive. Set to 0 to disable.', 'avatarmexchange-lms' ) . '</p>';
    }

    private function get_inactivity_days_setting() {
        return (int) get_option( 'avatarmexchange_lms_inactivity_days', 4 ); // Default to 4
    }

}

new Avatarmexchange_LMS_Inactivity_Tracker();
