<?php
/**
 * Block registration for custom blocks.
 *
 * @package the-super-ninety-four-web-app-platform
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register custom blocks.
 */
function the_super_ninety_four_web_app_platform_register_blocks() {
    // Product Card block
    register_block_type( __DIR__ . '/product-card' );
    register_block_type( __DIR__ . '/marketplace-listing' );
    register_block_type( __DIR__ . '/user-profile-icon' );
    register_block_type( __DIR__ . '/svg-logo' );
    foreach ( array( 'listings-card','events-card','services-card','member-profile','directory','account-fields' ) as $b ) {
        register_block_type( __DIR__ . '/' . $b );
    }
    register_block_type( __DIR__ . '/order-form' );
    foreach ( array( 'header-nav','footer-nav','invite-form' ) as $b ) {
        register_block_type( __DIR__ . '/' . $b );
    }
    register_block_type( __DIR__ . '/membership-fields' );
    register_block_type( __DIR__ . '/dashboard' );
}
add_action( 'init', 'the_super_ninety_four_web_app_platform_register_blocks' );
