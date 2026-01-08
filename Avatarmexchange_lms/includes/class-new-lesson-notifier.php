<?php
/**
 * Handles New Lesson Notifications.
 *
 * @package Avatarmexchange_LMS/Includes
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Avatarmexchange_LMS_New_Lesson_Notifier {

    public function __construct() {
        // This hook is triggered when a lesson post type is published.
        add_action( 'transition_post_status', array( $this, 'on_lesson_publish' ), 10, 3 );
    }

    /**
     * Send notifications when a new lesson is published.
     *
     * @param string  $new_status New post status.
     * @param string  $old_status Old post status.
     * @param WP_Post $post       Post object.
     */
    public function on_lesson_publish( $new_status, $old_status, $post ) {
        // Trigger only when a 'lp_lesson' goes from a non-published state to 'publish'.
        if ( 'lp_lesson' !== $post->post_type || 'publish' !== $new_status || 'publish' === $old_status ) {
            return;
        }

        if ( ! function_exists( 'learn_press_get_course_by_lesson' ) ) {
            return;
        }

        $lesson_id = $post->ID;
        $course_id = learn_press_get_course_by_lesson( $lesson_id );

        if ( ! $course_id ) {
            return;
        }

        $course = learn_press_get_course( $course_id );
        if ( ! $course ) {
            return;
        }

        $students = $course->get_students();
        if ( empty( $students ) ) {
            return;
        }

        $email_manager = new Avatarmexchange_LMS_Email_Manager();
        $lesson_title = $post->post_title;
        $lesson_url = get_permalink( $lesson_id );
        $course_title = $course->get_title();


        foreach ( $students->records as $student ) {
            $user_data = get_userdata( $student->id );
            if ( $user_data ) {
                 $email_manager->send_new_lesson_email( $user_data->user_email, $user_data->display_name, $lesson_title, $lesson_url, $course_title );
            }
        }
    }
}

new Avatarmexchange_LMS_New_Lesson_Notifier();
