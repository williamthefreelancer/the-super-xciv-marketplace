<?php
/**
 * Asset enqueuing for CSS and JS.
 *
 * @package the-super-ninety-four-web-app-platform
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Enqueue frontend styles and scripts.
 */
function tsn_enqueue_frontend_assets() {
    wp_enqueue_style(
        'tsn-frontend',
        get_template_directory_uri() . '/assets/css/frontend.css',
        array(),
        '1.0.0'
    );

    wp_enqueue_style(
        'tsn-google-fonts',
        'https://fonts.googleapis.com/css2?family=League+Script&family=Open+Sans:wght@400;700&display=swap',
        array(),
        null
    );

    wp_enqueue_script(
        'tsn-frontend',
        get_template_directory_uri() . '/assets/js/frontend.js',
        array( 'jquery' ),
        '1.0.0',
        true
    );

    wp_localize_script( 'tsn-frontend', 'tsnFrontend', array(
        'apiRoot'         => esc_url_raw( rest_url() ),
        'ajaxUrl'         => esc_url_raw( admin_url( 'admin-ajax.php' ) ),
        'nonce'           => wp_create_nonce( 'tsn_nonce' ),
        'cartUrl'         => esc_url_raw( wc_get_cart_url() ),
        'checkoutUrl'     => esc_url_raw( wc_get_checkout_url() ),
    ) );
}
add_action( 'wp_enqueue_scripts', 'tsn_enqueue_frontend_assets', 10 );

/**
 * Enqueue block editor assets.
 */
function tsn_enqueue_block_editor_assets() {
    wp_enqueue_style(
        'tsn-editor',
        get_template_directory_uri() . '/assets/css/editor.css',
        array(),
        '1.0.0'
    );
}
add_action( 'enqueue_block_editor_assets', 'tsn_enqueue_block_editor_assets' );

/**
 * Enqueue WooCommerce-specific styles.
 */
function tsn_enqueue_woocommerce_assets() {
    if ( ! class_exists( 'WooCommerce' ) ) {
        return;
    }

    if ( is_cart() || is_checkout() ) {
        wp_enqueue_style(
            'tsn-woocommerce-cart',
            get_template_directory_uri() . '/assets/css/woocommerce-cart.css',
            array( 'tsn-frontend' ),
            '1.0.0'
        );

        wp_enqueue_script(
            'tsn-woocommerce-cart',
            get_template_directory_uri() . '/assets/js/woocommerce-cart.js',
            array( 'jquery', 'tsn-frontend' ),
            '1.0.0',
            true
        );

        wp_localize_script( 'tsn-woocommerce-cart', 'tsnWooCommerce', array(
            'cartUrl'      => esc_url_raw( wc_get_cart_url() ),
            'checkoutUrl'  => esc_url_raw( wc_get_checkout_url() ),
            'updateCartNonce' => wp_create_nonce( 'tsn_update_cart' ),
        ) );
    }
}
add_action( 'wp_enqueue_scripts', 'tsn_enqueue_woocommerce_assets', 15 );
