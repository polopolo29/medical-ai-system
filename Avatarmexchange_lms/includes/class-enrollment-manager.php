<?php
/**
 * Handles automatic enrollment on purchase.
 *
 * @package Avatarmexchange_LMS/Includes
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Avatarmexchange_LMS_Enrollment_Manager {

    public function __construct() {
        add_action( 'woocommerce_order_status_completed', array( $this, 'process_enrollment' ), 10, 1 );
    }

    /**
     * Process enrollment after an order is marked as complete.
     *
     * @param int $order_id The ID of the completed order.
     */
    public function process_enrollment( $order_id ) {
        $order = wc_get_order( $order_id );

        if ( ! $order ) {
            return;
        }

        $user_id = $order->get_user_id();
        $customer_email = $order->get_billing_email();

        // 1. Ensure a user exists for this order.
        if ( ! $user_id && $customer_email ) {
            $user = get_user_by( 'email', $customer_email );
            if ( $user ) {
                $user_id = $user->ID;
            } else {
                // User doesn't exist, create a new account.
                $password = wp_generate_password();
                $username = wc_create_new_customer_username( $customer_email, $order );
                $user_id = wc_create_new_customer( $customer_email, $username, $password );

                if ( is_wp_error( $user_id ) ) {
                    // Handle error: Could not create user.
                    $order->add_order_note( sprintf( __( 'ERROR: Could not create new user account for email %s.', 'avatarmexchange-lms' ), $customer_email ) );
                    return;
                }

                // A new user was created. Send the welcome email.
                $email_manager = new Avatarmexchange_LMS_Email_Manager();
                $email_manager->send_welcome_email( $customer_email, $username, $password );

                $order->add_order_note( sprintf( __( 'New user account created with username: %s and welcome email sent.', 'avatarmexchange-lms' ), $username ) );
            }
        }

        if ( ! $user_id ) {
            return; // Cannot proceed without a user.
        }

        // 2. Iterate through order items and enroll user in linked courses.
        foreach ( $order->get_items() as $item ) {
            $product_id = $item->get_product_id();
            $linked_course_id = get_post_meta( $product_id, '_avatarmexchange_lms_linked_course', true );

            if ( $linked_course_id ) {
                // Check if the LearnPress function exists before calling it.
                if ( function_exists( 'learn_press_enroll_user_to_course' ) ) {
                    learn_press_enroll_user_to_course( $user_id, $linked_course_id );
                    $order->add_order_note( sprintf( __( 'User %d enrolled in course %d.', 'avatarmexchange-lms' ), $user_id, $linked_course_id ) );
                } else {
                     $order->add_order_note( sprintf( __( 'Enrollment failed: LearnPress function not found for course %d.', 'avatarmexchange-lms' ), $linked_course_id ) );
                }
            }
        }
    }
}

new Avatarmexchange_LMS_Enrollment_Manager();
