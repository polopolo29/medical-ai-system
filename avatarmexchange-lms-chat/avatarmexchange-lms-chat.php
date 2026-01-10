<?php
/**
 * Plugin Name:       Avatar MExchange LMS Chat
 * Plugin URI:        https://avatarmexchange.com/
 * Description:       Un chat conversacional avanzado para guiar a los usuarios a través de los productos y servicios.
 * Version:           1.0.0
 * Author:            Jules
 * Author URI:        https://avatarmexchange.com/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       avatarmexchange-lms-chat
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

// Activation hook for creating the database table
register_activation_hook( __FILE__, [ 'AvatarMExchange_LMS_Chat', 'on_activation' ] );

class AvatarMExchange_LMS_Chat {

    public function __construct() {
        // Enqueue scripts and styles
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_assets' ] );

        // Add chat container to footer
        add_action( 'wp_footer', [ $this, 'add_chat_container' ] );

        // Add admin menu
        add_action( 'admin_menu', [ $this, 'add_admin_menu' ] );

        // Register REST API endpoint
        add_action( 'rest_api_init', [ $this, 'register_rest_endpoint' ] );

        // Handle CSV export
        add_action( 'admin_init', [ $this, 'export_csv' ] );
    }

    public static function on_activation() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'ame_chat_analytics';
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            timestamp datetime DEFAULT '0000-00-00 00:00:00' NOT NULL,
            session_id varchar(255) NOT NULL,
            block_id varchar(255) NOT NULL,
            selected_option varchar(255) NOT NULL,
            time_spent int(11) NOT NULL,
            exit_point tinyint(1) DEFAULT 0 NOT NULL,
            PRIMARY KEY  (id)
        ) $charset_collate;";

        require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
        dbDelta( $sql );
    }

    public function enqueue_assets() {
        wp_enqueue_style(
            'avatarmexchange-chat-css',
            plugin_dir_url( __FILE__ ) . 'css/chat.css',
            [],
            '1.0.0',
            'all'
        );

        wp_enqueue_script(
            'avatarmexchange-chat-js',
            plugin_dir_url( __FILE__ ) . 'js/chat.js',
            [],
            '1.0.0',
            true
        );

        // Pass data to JavaScript
        wp_localize_script(
            'avatarmexchange-chat-js',
            'ameChat',
            [
                'apiUrl' => esc_url_raw( rest_url( 'ame-chat/v1/log' ) ),
                'nonce'  => wp_create_nonce( 'wp_rest' )
            ]
        );
    }

    public function add_chat_container() {
        echo '<div id="ame-chat-container"></div>';
    }

    public function register_rest_endpoint() {
        register_rest_route( 'ame-chat/v1', '/log', [
            'methods'  => 'POST',
            'callback' => [ $this, 'handle_log_request' ],
            'permission_callback' => [ $this, 'verify_nonce' ]
        ] );
    }

    public function verify_nonce( $request ) {
        $nonce = $request->get_header( 'X-WP-Nonce' );
        return wp_verify_nonce( $nonce, 'wp_rest' );
    }

    public function handle_log_request( $request ) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'ame_chat_analytics';

        $params = $request->get_json_params();

        $wpdb->insert(
            $table_name,
            [
                'timestamp'       => current_time( 'mysql' ),
                'session_id'      => sanitize_text_field( $params['sessionId'] ),
                'block_id'        => sanitize_text_field( $params['blockId'] ),
                'selected_option' => sanitize_text_field( $params['option'] ),
                'time_spent'      => intval( $params['timeSpent'] ),
                'exit_point'      => isset($params['exitPoint']) ? 1 : 0,
            ]
        );

        return new WP_REST_Response( 'Data logged', 200 );
    }

    public function add_admin_menu() {
        add_menu_page(
            'Chat Analytics',
            'Chat Analytics',
            'manage_options',
            'ame-chat-analytics',
            [ $this, 'admin_page_content' ],
            'dashicons-format-chat',
            25
        );
    }

    public function admin_page_content() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'ame_chat_analytics';
        $results = $wpdb->get_results( "SELECT * FROM $table_name ORDER BY timestamp DESC" );
        ?>
        <div class="wrap">
            <h1>Chat Analytics</h1>
            <p>Aquí puedes ver las interacciones de los usuarios con el chat.</p>

            <form method="post">
                <input type="hidden" name="export_csv" value="1" />
                <?php submit_button('Exportar a CSV'); ?>
            </form>

            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th>Timestamp</th>
                        <th>Session ID</th>
                        <th>Block ID</th>
                        <th>Selected Option</th>
                        <th>Time Spent (s)</th>
                        <th>Exit Point</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ( ! empty( $results ) ) : ?>
                        <?php foreach ( $results as $row ) : ?>
                            <tr>
                                <td><?php echo esc_html( $row->timestamp ); ?></td>
                                <td><?php echo esc_html( $row->session_id ); ?></td>
                                <td><?php echo esc_html( $row->block_id ); ?></td>
                                <td><?php echo esc_html( $row->selected_option ); ?></td>
                                <td><?php echo esc_html( $row->time_spent ); ?></td>
                                <td><?php echo $row->exit_point ? 'Yes' : 'No'; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6">No data found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php
    }

    public function export_csv() {
        if ( isset( $_POST['export_csv'] ) ) {
            global $wpdb;
            $table_name = $wpdb->prefix . 'ame_chat_analytics';
            $results = $wpdb->get_results( "SELECT * FROM $table_name ORDER BY timestamp DESC", ARRAY_A );

            if ($results) {
                header('Content-Type: text/csv; charset=utf-8');
                header('Content-Disposition: attachment; filename=chat-analytics-' . date('Y-m-d') . '.csv');

                $output = fopen('php://output', 'w');

                // Add header row
                fputcsv($output, array_keys($results[0]));

                // Add data rows
                foreach ($results as $row) {
                    fputcsv($output, $row);
                }

                fclose($output);
                exit();
            }
        }
    }
}

// Initialize the plugin
new AvatarMExchange_LMS_Chat();
