<?php
/**
 * Admin Student Manager Page
 *
 * @package Avatarmexchange_LMS/Admin
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

// Load WP_List_Table if it's not already loaded
if ( ! class_exists( 'WP_List_Table' ) ) {
    require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
}

class Avatarmexchange_LMS_Students_List_Table extends WP_List_Table {

    function get_columns() {
        return [
            'cb'           => '<input type="checkbox" />',
            'username'     => __( 'Username', 'avatarmexchange-lms' ),
            'email'        => __( 'Email', 'avatarmexchange-lms' ),
            'registered'   => __( 'Registered', 'avatarmexchange-lms' ),
            'enrolled_courses' => __( 'Enrolled Courses', 'avatarmexchange-lms' ),
        ];
    }

    function prepare_items() {
        $columns  = $this->get_columns();
        $hidden   = [];
        $sortable = [];
        $this->_column_headers = [ $columns, $hidden, $sortable ];

        $paged = $this->get_pagenum();
        $per_page = 20;

        $args = [
            'role'    => 'student', // Assuming LearnPress uses 'student' role
            'number'  => $per_page,
            'paged'   => $paged,
        ];
        $user_query = new WP_User_Query( $args );

        $this->items = $user_query->get_results();

        $this->set_pagination_args( [
            'total_items' => $user_query->get_total(),
            'per_page'    => $per_page,
        ] );
    }

    function column_default( $item, $column_name ) {
        switch ( $column_name ) {
            case 'username':
                return $item->user_login;
            case 'email':
                return $item->user_email;
            case 'registered':
                return date( 'Y/m/d', strtotime( $item->user_registered ) );
            case 'enrolled_courses':
                 if ( function_exists( 'learn_press_get_user_courses' ) ) {
                    $user_courses = learn_press_get_user_courses( $item->ID, ['status' => 'enrolled'] );
                    return $user_courses ? count( $user_courses ) : 0;
                }
                return 'N/A';
            default:
                return print_r( $item, true );
        }
    }

    function column_cb( $item ) {
        return sprintf(
            '<input type="checkbox" name="student_id[]" value="%s" />', $item->ID
        );
    }
}


class Avatarmexchange_LMS_Student_Manager_Page {

    private $list_table;

    public function __construct() {
        add_action( 'admin_menu', array( $this, 'add_student_manager_page' ) );
    }

    public function add_student_manager_page() {
        add_submenu_page(
            'avatarmexchange-lms',
            __( 'Students', 'avatarmexchange-lms' ),
            __( 'Students', 'avatarmexchange-lms' ),
            'manage_options',
            'avatarmexchange-lms-students',
            array( $this, 'render_page' )
        );
    }

    public function render_page() {
        $this->list_table = new Avatarmexchange_LMS_Students_List_Table();
        $this->list_table->prepare_items();
        ?>
        <div class="wrap">
            <h1 class="wp-heading-inline"><?php esc_html_e( 'Students', 'avatarmexchange-lms' ); ?></h1>
            <form method="post">
                <?php $this->list_table->display(); ?>
            </form>
        </div>
        <?php
    }
}

new Avatarmexchange_LMS_Student_Manager_Page();
