<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register the [shariq_welcome_message] shortcode.
 */
function swm_register_shariq_shortcode() {
    add_shortcode( 'shariq_welcome_message', 'swm_render_shariq_shortcode' );
}
add_action( 'init', 'swm_register_shariq_shortcode' );

/**
 * Render the banner and load its assets only when the shortcode is used.
 */
function swm_render_shariq_shortcode() {
    $options = swm_get_options();

    wp_enqueue_style(
        'swm-frontend-style',
        SWM_PLUGIN_URL . 'assets/css/frontend.css',
        array(),
        SWM_VERSION
    );

    wp_enqueue_script(
        'swm-frontend-script',
        SWM_PLUGIN_URL . 'assets/js/frontend.js',
        array(),
        SWM_VERSION,
        true
    );

    $welcome_text = isset( $options['welcome_text'] ) ? trim( $options['welcome_text'] ) : '';
    if ( '' === $welcome_text ) {
        return '';
    }

    $button_text      = isset( $options['button_text'] ) ? $options['button_text'] : 'Dismiss';
    $background_color = isset( $options['background_color'] ) ? $options['background_color'] : '#1d4ed8';

    ob_start();
    ?>
    <div class="swm-message" style="background-color: <?php echo esc_attr( $background_color ); ?>;">
        <p class="swm-message__text"><?php echo esc_html( $welcome_text ); ?></p>
        <button type="button" class="swm-welcome__dismiss">
            <?php echo esc_html( $button_text ); ?>
        </button>
    </div>
    <?php
    return ob_get_clean();
}