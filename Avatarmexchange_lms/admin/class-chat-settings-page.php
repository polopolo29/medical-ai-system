<?php
/**
 * Admin Chat Settings Page
 *
 * @package Avatarmexchange_LMS/Admin
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Avatarmexchange_LMS_Chat_Settings_Page {

    public function __construct() {
        add_action( 'admin_init', array( $this, 'register_chat_settings' ) );
        add_action( 'admin_menu', array( $this, 'add_chat_submenu_page' ) );
    }

    /**
     * Add a submenu page under the main LMS menu for chat settings.
     */
    public function add_chat_submenu_page() {
        add_submenu_page(
            'avatarmexchange-lms',
            __( 'Chat Settings', 'avatarmexchange-lms' ),
            __( 'Chat Settings', 'avatarmexchange-lms' ),
            'manage_options',
            'avatarmexchange-lms-chat-settings',
            array( $this, 'render_chat_settings_page' )
        );
    }

    /**
     * Register the settings, section, and field for the chat flow.
     */
    public function register_chat_settings() {
        register_setting( 'avatarmexchange_lms_chat_settings', 'avatarmexchange_lms_chat_flow', array( $this, 'sanitize_chat_flow' ) );

        add_settings_section(
            'avatarmexchange_lms_chat_flow_section',
            __( 'Chat Conversation Flow', 'avatarmexchange-lms' ),
            array( $this, 'chat_flow_section_callback' ),
            'avatarmexchange-lms-chat-settings'
        );

        add_settings_field(
            'chat_flow_json',
            __( 'Chat Flow (JSON)', 'avatarmexchange-lms' ),
            array( $this, 'render_chat_flow_field' ),
            'avatarmexchange-lms-chat-settings',
            'avatarmexchange_lms_chat_flow_section'
        );
    }

    /**
     * Render the settings page wrapper.
     */
    public function render_chat_settings_page() {
        ?>
        <div class="wrap">
            <h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
            <form action="options.php" method="post">
                <?php
                settings_fields( 'avatarmexchange_lms_chat_settings' );
                do_settings_sections( 'avatarmexchange-lms-chat-settings' );
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }

    public function chat_flow_section_callback() {
        echo '<p>' . esc_html__( 'Edit the conversational flow of the chat widget below. This must be a valid JSON format.', 'avatarmexchange-lms' ) . '</p>';
    }

    /**
     * Render the textarea for the chat flow JSON.
     */
    public function render_chat_flow_field() {
        $chat_flow_json = get_option( 'avatarmexchange_lms_chat_flow', $this->get_default_chat_flow() );
        echo '<textarea name="avatarmexchange_lms_chat_flow" rows="25" cols="80" class="large-text">' . esc_textarea( $chat_flow_json ) . '</textarea>';
    }

    /**
     * Sanitize the chat flow JSON.
     */
    public function sanitize_chat_flow( $input ) {
        $decoded = json_decode( stripslashes( $input ), true );
        if ( json_last_error() === JSON_ERROR_NONE ) {
            // It's valid JSON, so return the original (slashed) string.
            // WordPress will handle the unslashing.
            return $input;
        }
        // It's not valid JSON, return the default.
        add_settings_error( 'avatarmexchange_lms_chat_flow', 'invalid_json', __( 'The provided text was not valid JSON and was not saved. The default flow has been restored.', 'avatarmexchange-lms' ), 'error' );
        return $this->get_default_chat_flow();
    }

    /**
     * Get the default chat flow JSON.
     */
    private function get_default_chat_flow() {
        $default_flow = [
            'start' => [
                'message' => "¡Hola! 🌟 Soy tu asistente de AvatarM Exchange. Estoy aquí para guiarte hacia tu bienestar integral con información clara sobre nuestros productos y servicios.\n\n¿En qué puedo ayudarte hoy? Elige una opción:",
                'options' => [
                    ['text' => "1️⃣ Terapia Online Personalizada", 'nextBlock' => "terapia"],
                    ['text' => "2️⃣ Curso: Medicina de Quinta Dimensión", 'nextBlock' => "curso"],
                    ['text' => "3️⃣ Productos Naturistas y Suplementos", 'nextBlock' => "productos"],
                    ['text' => "4️⃣ Cómo Comprar y Métodos de Pago", 'nextBlock' => "pagos"],
                    ['text' => "5️⃣ Otras preguntas", 'nextBlock' => "otras_preguntas"]
                ]
            ],
            'terapia' => [
                'message' => "Ofrecer terapia personalizada es un honor para nosotros. 💫\n\n¿Qué incluye?\n• Sesiones online completamente personalizadas\n• Duración flexible según tus necesidades (generalmente 1 hora)\n• Enfoque espiritual-científico integral\n• Agenda preferentemente el mismo día\n\nProceso sencillo:\n1. Adquieres la terapia en nuestra tienda\n2. Nuestro equipo te contacta por WhatsApp en menos de 4 horas\n3. Agendamos tu consulta según tu disponibilidad\n\nEste es tu primer paso hacia la transformación personalizada que tu ser necesita.\n\nEnlace directo: https://avatarmexchange.com/product/terapia-online/?currency=mxn\n\n¿Te gustaría que te guíe paso a paso para completar tu compra ahora? 🙏",
                'options' => [
                    ['text' => "Sí, por favor guíame", 'nextBlock' => "guia_compra"],
                    ['text' => "Tengo preguntas específicas", 'nextBlock' => "preguntas_especificas"],
                    ['text' => "Volver al menú principal", 'nextBlock' => "start"]
                ]
            ],
            'curso' => [
                'message' => "El curso 'Medicina de Quinta Dimensión' es un viaje transformador hacia tu máximo potencial. 🌌\n\nAprenderás a:\n• Identificar venenos ocultos en alimentos modernos\n• Sanar enfermedades con lógica científica alineada a Dios\n• Mantener tu cuerpo joven y revertir el envejecimiento\n• Activar tu multidimensionalidad y tercer ojo\n• Descubrir tu propósito de vida y ayudar a otros\n\nAcceso inmediato: Una vez comprado, entras directamente a nuestra plataforma educativa (WordPress LMS).\n\nInversión en tu evolución espiritual y física.\n\nEnlace directo: https://avatarmexchange.com/product/medicina-de-quinta-dimension/?currency=mxn\n\n¿Deseas comenzar hoy mismo tu transformación? ✨",
                'options' => [
                    ['text' => "Quiero inscribirme", 'nextBlock' => "link_curso"],
                    ['text' => "¿Hay demostración gratuita?", 'nextBlock' => "demo_gratuita"],
                    ['text' => "Volver al menú principal", 'nextBlock' => "start"]
                ]
            ],
            'productos' => [
                'message' => "Nuestros productos naturales están diseñados para apoyar tu camino hacia el equilibrio integral. 🌿 https://avatarmexchange.com/7091-2/?currency=mxn\n\nTenemos disponibles:",
                'options' => [
                    ['text' => "A) Suplementos alimenticios naturales", 'nextBlock' => "productos_suplementos"],
                    ['text' => "B) Productos naturistas para la salud", 'nextBlock' => "productos_naturistas"],
                    ['text' => "C) Extractores de jugo", 'nextBlock' => "productos_extractores"],
                    ['text' => "D) Utensilios de cobre", 'nextBlock' => "productos_cobre"],
                    ['text' => "E) Libro físico y ebook del curso", 'nextBlock' => "productos_libro"],
                    ['text' => "Volver al menú principal", 'nextBlock' => "start"]
                ]
            ],
            'pagos' => [
                'message' => "El proceso de compra es seguro y sencillo. 🔒\n\nPasos:\n1. Agrega el producto a tu carrito\n2. Procede al checkout\n3. Elige tu pasarela preferida\n\nPasarelas disponibles:\n• Mercado Pago (tarjeta débito/crédito o efectivo en OXXO)\n• PayPal (tarjetas internacionales)\n\n¿Pagos en efectivo? ¡Sí! Selecciona Mercado Pago y luego 'Pagar en OXXO'. Recibirás un código para pagar en cualquier sucursal.\n\n¿Tienes algún producto en mente o necesitas ayuda con el proceso? Estoy aquí para acompañarte. 🤲",
                'options' => [
                    ['text' => "Ver productos disponibles", 'nextBlock' => "productos"],
                    ['text' => "Volver al menú principal", 'nextBlock' => "start"]
                ]
            ],
            'otras_preguntas' => [ 'message' => "Por favor, contáctanos directamente por WhatsApp para resolver cualquier otra duda. Estamos para ayudarte.", 'options' => [ ['text' => "Volver al menú principal", 'nextBlock' => "start"] ] ],
            'guia_compra' => [ 'message' => "¡Claro! Haz clic en el enlace del producto, añádelo a tu carrito y sigue los pasos. Si tienes alguna duda durante el proceso, aquí estaré.", 'options' => [ ['text' => "Volver al menú principal", 'nextBlock' => "start"] ] ],
            'preguntas_especificas' => [ 'message' => "Por favor, contáctanos directamente por WhatsApp para darte una atención más personalizada.", 'options' => [ ['text' => "Volver al menú principal", 'nextBlock' => "start"] ] ],
            'link_curso' => [ 'message' => "¡Excelente decisión! Haz clic en el enlace para ir directamente a la página del curso y comenzar tu inscripción.", 'options' => [ ['text' => "Volver al menú principal", 'nextBlock' => "start"] ] ],
            'demo_gratuita' => [ 'message' => "Actualmente no ofrecemos una demostración gratuita, pero puedes ver testimonios y más detalles en la página del curso. ¡Estamos seguros de que te encantará!", 'options' => [ ['text' => "Ver el curso", 'nextBlock' => "link_curso"], ['text' => "Volver al menú principal", 'nextBlock' => "start"] ] ],
            'productos_suplementos' => [ 'message' => "Aquí tienes nuestros suplementos: [URL_PLACEHOLDER]", 'options' => [['text' => "Ver otras categorías", 'nextBlock' => "productos"], ['text' => "Volver al menú principal", 'nextBlock' => "start"]] ],
            'productos_naturistas' => [ 'message' => "Aquí tienes nuestros productos naturistas: [URL_PLACEHOLDER]", 'options' => [['text' => "Ver otras categorías", 'nextBlock' => "productos"], ['text' => "Volver al menú principal", 'nextBlock' => "start"]] ],
            'productos_extractores' => [ 'message' => "Aquí tienes nuestros extractores de jugo: [URL_PLACEHOLDER]", 'options' => [['text' => "Ver otras categorías", 'nextBlock' => "productos"], ['text' => "Volver al menú principal", 'nextBlock' => "start"]] ],
            'productos_cobre' => [ 'message' => "Aquí tienes nuestros utensilios de cobre: [URL_PLACEHOLDER]", 'options' => [['text' => "Ver otras categorías", 'nextBlock' => "productos"], ['text' => "Volver al menú principal", 'nextBlock' => "start"]] ],
            'productos_libro' => [ 'message' => "Aquí tienes nuestro libro y ebook: [URL_PLACEHOLDER]", 'options' => [['text' => "Ver otras categorías", 'nextBlock' => "productos"], ['text' => "Volver al menú principal", 'nextBlock' => "start"]] ]
        ];
        return json_encode( $default_flow, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE );
    }
}

new Avatarmexchange_LMS_Chat_Settings_Page();
