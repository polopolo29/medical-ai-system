<?php
/**
 * WooCommerce Product Metabox
 *
 * @package Avatarmexchange_LMS/Admin
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Avatarmexchange_LMS_Product_Metabox {

    public function __construct() {
        add_action( 'add_meta_boxes', array( $this, 'add_metabox' ) );
        add_action( 'woocommerce_process_product_meta', array( $this, 'save_metabox' ) );
    }

    /**
     * Add the metabox to the product edit screen.
     */
    public function add_metabox() {
        add_meta_box(
            'avatarmexchange_lms_course_link',
            __( 'Link to Course', 'avatarmexchange-lms' ),
            array( $this, 'render_metabox' ),
            'product',
            'side',
            'default'
        );
    }

    /**
     * Render the metabox content.
     *
     * @param WP_Post $post The post object.
     */
    public function render_metabox( $post ) {
        wp_nonce_field( 'avatarmexchange_lms_save_course_link', 'avatarmexchange_lms_nonce' );

        $linked_course_id = get_post_meta( $post->ID, '_avatarmexchange_lms_linked_course', true );

        // Get all courses (assuming they are a custom post type, e.g., 'lp_course')
        $courses = get_posts( array(
            'post_type'   => 'lp_course',
            'post_status' => 'publish',
            'numberposts' => -1,
            'orderby'     => 'title',
            'order'       => 'ASC',
        ) );

        if ( empty( $courses ) ) {
            echo '<p>' . esc_html__( 'No courses found. Please create a course first.', 'avatarmexchange-lms' ) . '</p>';
            return;
        }

        echo '<p>';
        echo '<label for="avatarmexchange_lms_course_select">' . esc_html__( 'Select a course to link to this product:', 'avatarmexchange-lms' ) . '</label>';
        echo '<select id="avatarmexchange_lms_course_select" name="_avatarmexchange_lms_linked_course" style="width:100%;">';
        echo '<option value="">' . esc_html__( 'None', 'avatarmexchange-lms' ) . '</option>';

        foreach ( $courses as $course ) {
            printf(
                '<option value="%s" %s>%s</option>',
                esc_attr( $course->ID ),
                selected( $linked_course_id, $course->ID, false ),
                esc_html( $course->post_title )
            );
        }

        echo '</select>';
        echo '</p>';
    }

    /**
     * Save the metabox data.
     *
     * @param int $post_id The post ID.
     */
    public function save_metabox( $post_id ) {
        if ( ! isset( $_POST['avatarmexchange_lms_nonce'] ) || ! wp_verify_nonce( $_POST['avatarmexchange_lms_nonce'], 'avatarmexchange_lms_save_course_link' ) ) {
            return;
        }

        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }

        if ( ! current_user_can( 'edit_product', $post_id ) ) {
            return;
        }

        $course_id = isset( $_POST['_avatarmexchange_lms_linked_course'] ) ? intval( $_POST['_avatarmexchange_lms_linked_course'] ) : 0;

        if ( $course_id > 0 ) {
            update_post_meta( $post_id, '_avatarmexchange_lms_linked_course', $course_id );
        } else {
            delete_post_meta( $post_id, '_avatarmexchange_lms_linked_course' );
        }
    }
}

new Avatarmexchange_LMS_Product_Metabox();
