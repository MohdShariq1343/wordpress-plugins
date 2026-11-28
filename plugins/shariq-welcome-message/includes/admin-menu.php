<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Add the plugin's settings page to the WordPress dashboard.
 */
function swm_add_admin_menu() {
    add_menu_page(
        __( 'Shariq Welcome Message', 'shariq-welcome-message' ),
        __( 'Shariq Welcome Message', 'shariq-welcome-message' ),
        'manage_options',
        'shariq-welcome-message',
        'swm_render_settings_page',
        'dashicons-format-image',
        60
    );
}
add_action( 'admin_menu', 'swm_add_admin_menu' );

/**
 * Register the option and its settings fields.
 */
function swm_register_settings() {
    register_setting(
        'swm_settings_group',
        'swm_options',
        array(
            'type'              => 'array',
            'sanitize_callback' => 'swm_sanitize_options',  // callback function below, for input validation.
            'default'           => array(),
        )
    );

    add_settings_section(
        'swm_main_section',                                            //id
        __( 'Welcome Message Settings', 'shariq-welcome-message' ),    // title
        'swm_settings_section_description',                            // callback function
        'shariq-welcome-message'                                      //
    );

    add_settings_field(
        'swm_welcome_text',
        __( 'Welcome Message', 'shariq-welcome-message' ),
        'swm_welcome_text_field',
        'shariq-welcome-message',
        'swm_main_section'
    );

    add_settings_field(
        'swm_button_text',
        __( 'Dismiss button text', 'shariq-welcome-message' ),
        'swm_button_text_field',
        'shariq-welcome-message',
        'swm_main_section'
    );

    add_settings_field(
        'swm_background_color',
        __( 'Background Color', 'shariq-welcome-message' ),
        'swm_background_color_text_field',
        'shariq-welcome-message',
        'swm_main_section'
    );
}
add_action( 'admin_init', 'swm_register_settings' );

/**
 * Validate and sanitize all values before saving them.
 */
function swm_sanitize_options( $input ) {
    $input  = is_array( $input ) ? $input : array();
    $output = array();

    $output['welcome_text'] = isset( $input['welcome_text'] )
        ? sanitize_text_field( $input['welcome_text'] )
        : '';

    $output['button_text'] = isset( $input['button_text'] )
        ? sanitize_text_field( $input['button_text'] )
        : '';

    $color = isset( $input['background_color'] )
        ? sanitize_hex_color( $input['background_color'] )
        : '';

    $output['background_color'] = $color ? $color : '#1d4ed8';

    return $output;
}

function swm_get_options() {
    $default = array(
        'welcome_text'  => 'Welcome! Thanks for visiting our website.',
        'button_text'      => 'Dismiss',
        'background_color'   => '#1d4ed8',
    );

    $saved = get_option( 'swm_options', array() );

    return wp_parse_args( is_array( $saved ) ? $saved : array(), $default );
}

function swm_settings_section_description() {
    echo '<p>' . esc_html__( 'Change the message and appearance of the front-end welcome message.', 'shariq-welcome-message' ) . '</p>';
}

function swm_welcome_text_field() {
    $options = swm_get_options();
    ?>
    <textarea id="swm_welcome_text" name="swm_options[welcome_text]" rows="3" class="large-text" maxlength="200"><?php echo esc_textarea( $options['welcome_text'] ); ?></textarea>
    <p class="description">
        <?php esc_html_e( 'Enter the message visitors will see. Maximum 200 characters.', 'shariq-welcome-message' ); ?>
        <span id="swm-character-count"></span>
    </p>
    <?php
}

function swm_button_text_field() {
    $options = swm_get_options();
    ?>
    <input type="text" id="swm_button_text" name="swm_options[button_text]" value="<?php echo esc_attr( $options['button_text'] ); ?>" class="regular-text">
    <?php
}

function swm_background_color_text_field() {
    $options = swm_get_options();
    ?>
    <input type="color" id="swm_background_color" name="swm_options[background_color]" value="<?php echo esc_attr( $options['background_color'] ); ?>" class="regular-text">
    <?php
}

function swm_render_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    ?>
    <div class="wrap swm_admin_wrap">
        <h1>
            <?php esc_html_e( 'Shariq Welcome Message', 'shariq-welcome-message' ); ?>
        </h1>
        <?php settings_errors(); ?>

        <p>
            <?php esc_html_e( 'Configure the Welcome Message, then add [shariq_welcome_message] to a page.', 'shariq-welcome-message' ); ?>
        </p>

        <form method="post" action="options.php">
            <?php
            settings_fields( 'swm_settings_group' );

            do_settings_sections( 'shariq-welcome-message' );

            submit_button( __( 'Save Message Settings', 'shariq-welcome-message' ) );
            ?>
        </form>
    </div>
    <?php
}

/**
 * Load admin CSS and JavaScript only on this plugin's.
 */
function swm_enqueue_admin_assets( $hook_suffix ) {
    if ( 'toplevel_page_shariq-welcome-message' !== $hook_suffix ) {
        return;
    }

    wp_enqueue_style(
        'swm-admin-style',
        SWM_PLUGIN_URL . 'assets/css/admin.css',
        array(),
        SWM_VERSION
    );

    wp_enqueue_script(
        'swm-admin-script',
        SWM_PLUGIN_URL . 'assets/js/admin.js',
        array(),
        SWM_VERSION,
        true
    );
}
add_action( 'admin_enqueue_scripts', 'swm_enqueue_admin_assets' );