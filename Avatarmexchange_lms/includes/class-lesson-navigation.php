<?php
/**
 * Handles Lesson Navigation UI.
 *
 * @package Avatarmexchange_LMS/Includes
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Avatarmexchange_LMS_Lesson_Navigation {

    public function __construct() {
        // Using a high priority to run after LearnPress has processed the content.
        add_filter( 'the_content', array( $this, 'add_navigation_to_lesson' ), 99 );
    }

    /**
     * Appends the navigation bar to the lesson content.
     *
     * @param string $content The original lesson content.
     * @return string The modified content with the navigation bar.
     */
    public function add_navigation_to_lesson( $content ) {
        // Ensure this is a single lesson page and the user is enrolled.
        if ( ! is_singular( 'lp_lesson' ) || ! function_exists( 'learn_press_get_current_course' ) ) {
            return $content;
        }

        $course = learn_press_get_current_course();
        $user   = learn_press_get_current_user();
        $lesson = LP_Global::course_item();

        if ( ! $course || ! $user || ! $lesson || ! $user->has_enrolled_course( $course->get_id() ) ) {
            return $content;
        }

        // Get navigation links
        $prev_lesson_url = $this->get_prev_lesson_url( $course, $lesson );
        $next_lesson_url = $this->get_next_lesson_url( $course, $lesson );
        $menu_url        = $course->get_permalink();

        // Build the HTML
        $nav_html = '<div class="avatarmexchange-lms-lesson-nav">';

        if ( $prev_lesson_url ) {
            $nav_html .= '<a href="' . esc_url( $prev_lesson_url ) . '" class="nav-button prev-button">' . __( '&larr; Anterior', 'avatarmexchange-lms' ) . '</a>';
        } else {
            $nav_html .= '<span class="nav-button disabled">' . __( '&larr; Anterior', 'avatarmexchange-lms' ) . '</span>';
        }

        if ( $menu_url ) {
            $nav_html .= '<a href="' . esc_url( $menu_url ) . '" class="nav-button menu-button">' . __( 'Menú Completo', 'avatarmexchange-lms' ) . '</a>';
        }

        if ( $next_lesson_url ) {
            $nav_html .= '<a href="' . esc_url( $next_lesson_url ) . '" class="nav-button next-button">' . __( 'Siguiente &rarr;', 'avatarmexchange-lms' ) . '</a>';
        } else {
            $nav_html .= '<span class="nav-button disabled">' . __( 'Siguiente &rarr;', 'avatarmexchange-lms' ) . '</span>';
        }

        $nav_html .= '</div>';

        return $content . $nav_html;
    }

    private function get_prev_lesson_url( $course, $lesson ) {
        $prev_lesson_id = $course->get_prev_item( $lesson->get_id() );
        return $prev_lesson_id ? get_permalink( $prev_lesson_id ) : false;
    }

    private function get_next_lesson_url( $course, $lesson ) {
        $next_lesson_id = $course->get_next_item( $lesson->get_id() );
        return $next_lesson_id ? get_permalink( $next_lesson_id ) : false;
    }
}

new Avatarmexchange_LMS_Lesson_Navigation();
