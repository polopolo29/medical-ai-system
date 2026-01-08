<?php
/**
 * Handles Chat Analytics.
 *
 * @package Avatarmexchange_LMS/Includes
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Avatarmexchange_LMS_Chat_Analytics {

    public function __construct() {
        // Register AJAX action for both logged-in and non-logged-in users.
        add_action( 'wp_ajax_track_chat_conversion', array( $this, 'track_conversion_callback' ) );
        add_action( 'wp_ajax_nopriv_track_chat_conversion', array( $this, 'track_conversion_callback' ) );
    }

    /**
     * AJAX callback to handle the tracking request.
     */
    public function track_conversion_callback() {
        // Check for nonce for security
        check_ajax_referer( 'chat_analytics_nonce', 'security' );

        if ( ! isset( $_POST['product_url'] ) ) {
            wp_send_json_error( 'Missing product URL.' );
        }

        $product_url = esc_url_raw( $_POST['product_url'] );

        if ( ! filter_var( $product_url, FILTER_VALIDATE_URL ) ) {
            wp_send_json_error( 'Invalid product URL.' );
        }

        // Get the existing analytics data.
        $analytics_data = get_option( 'avatarmexchange_lms_chat_analytics', array() );

        // Increment the count for the given URL.
        if ( isset( $analytics_data[ $product_url ] ) ) {
            $analytics_data[ $product_url ]++;
        } else {
            $analytics_data[ $product_url ] = 1;
        }

        // Save the updated data.
        update_option( 'avatarmexchange_lms_chat_analytics', $analytics_data );

        wp_send_json_success( 'Conversion tracked.' );
    }
}

new Avatarmexchange_LMS_Chat_Analytics();
