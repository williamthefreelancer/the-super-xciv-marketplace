<?php
/**
 * WooCommerce integration include.
 *
 * @package the-super-ninety-four-web-app-platform
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * WooCommerce setup.
 */
function the_super_ninety_four_web_app_platform_woocommerce_setup() {
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'the_super_ninety_four_web_app_platform_woocommerce_setup', 11 );

/**
 * Remove WooCommerce default stylesheet to use theme styles.
 */
function the_super_ninety_four_web_app_platform_woocommerce_styles() {
    if ( class_exists( 'woocommerce' ) ) {
        // WooCommerce styles are handled via theme.json and assets/css/frontend.css
    }
}
add_action( 'wp_enqueue_scripts', 'the_super_ninety_four_web_app_platform_woocommerce_styles', 20 );

/**
 * WooCommerce product per page.
 */
function the_super_ninety_four_web_app_platform_woocommerce_products_per_page( $cols ) {
    return 4;
}
add_filter( 'loop_shop_per_page', 'the_super_ninety_four_web_app_platform_woocommerce_products_per_page', 20 );
