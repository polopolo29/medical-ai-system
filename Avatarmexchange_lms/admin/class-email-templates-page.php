<?php
/**
 * Admin Email Templates CPT
 *
 * @package Avatarmexchange_LMS/Admin
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Avatarmexchange_LMS_Email_Templates_Page {

    const CPT_SLUG = 'lms_email_template';

    public function __construct() {
        add_action( 'init', array( $this, 'register_cpt' ) );
        add_action( 'admin_menu', array( $this, 'add_submenu' ) );
    }

    /**
     * Register the Custom Post Type for email templates.
     */
    public function register_cpt() {
        $labels = array(
            'name'               => _x( 'Email Templates', 'post type general name', 'avatarmexchange-lms' ),
            'singular_name'      => _x( 'Email Template', 'post type singular name', 'avatarmexchange-lms' ),
            'add_new'            => _x( 'Add New', 'email template', 'avatarmexchange-lms' ),
            'add_new_item'       => __( 'Add New Email Template', 'avatarmexchange-lms' ),
            'edit_item'          => __( 'Edit Email Template', 'avatarmexchange-lms' ),
            'new_item'           => __( 'New Email Template', 'avatarmexchange-lms' ),
            'all_items'          => __( 'Email Templates', 'avatarmexchange-lms' ),
            'view_item'          => __( 'View Email Template', 'avatarmexchange-lms' ),
            'search_items'       => __( 'Search Email Templates', 'avatarmexchange-lms' ),
            'not_found'          => __( 'No email templates found', 'avatarmexchange-lms' ),
            'not_found_in_trash' => __( 'No email templates found in the Trash', 'avatarmexchange-lms' ),
        );

        $args = array(
            'labels'             => $labels,
            'public'             => false,
            'publicly_queryable' => false,
            'show_ui'            => true,
            'show_in_menu'       => false, // We will add it manually to our submenu
            'query_var'          => false,
            'rewrite'            => false,
            'capability_type'    => 'post',
            'has_archive'        => false,
            'hierarchical'       => false,
            'supports'           => array( 'title', 'editor' ),
        );

        register_post_type( self::CPT_SLUG, $args );
    }

    /**
     * Add the submenu page that links to the CPT screen.
     */
    public function add_submenu() {
        add_submenu_page(
            'avatarmexchange-lms',
            __( 'Email Templates', 'avatarmexchange-lms' ),
            __( 'Email Templates', 'avatarmexchange-lms' ),
            'manage_options',
            'edit.php?post_type=' . self::CPT_SLUG
        );
    }
}

new Avatarmexchange_LMS_Email_Templates_Page();
