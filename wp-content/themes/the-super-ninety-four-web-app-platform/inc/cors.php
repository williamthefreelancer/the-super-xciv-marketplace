<?php
/**
 * CORS headers include for headless Nuxt frontend.
 *
 * @package the-super-ninety-four-web-app-platform
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Enable CORS for the headless Nuxt frontend.
 */
function the_super_ninety_four_web_app_platform_cors_headers() {
    $allowed_origins = array(
        'http://localhost:3000',
        'http://127.0.0.1:3000',
    );

    $origin = isset( $_SERVER['HTTP_ORIGIN'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_ORIGIN'] ) ) : '';

    if ( in_array( $origin, $allowed_origins, true ) ) {
        header( 'Access-Control-Allow-Origin: ' . $origin );
        header( 'Vary: Origin' );
        header( 'Access-Control-Allow-Credentials: true' );
        header( 'Access-Control-Allow-Methods: GET, POST, OPTIONS' );
        header( 'Access-Control-Allow-Headers: Content-Type, Authorization, X-WP-Nonce' );
        header( 'Access-Control-Max-Age: 86400' );
    }

    if ( 'OPTIONS' === ( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : '' ) ) {
        status_header( 204 );
        exit;
    }
}
add_action( 'init', 'the_super_ninety_four_web_app_platform_cors_headers' );
