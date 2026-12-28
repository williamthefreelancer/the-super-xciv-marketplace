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
}
add_action( 'init', 'the_super_ninety_four_web_app_platform_register_blocks' );
