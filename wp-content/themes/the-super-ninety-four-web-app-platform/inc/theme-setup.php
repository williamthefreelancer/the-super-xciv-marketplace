<?php
/**
 * Theme setup include.
 *
 * @package the-super-ninety-four-web-app-platform
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once __DIR__ . '/roles.php';
require_once __DIR__ . '/woocommerce.php';
require_once __DIR__ . '/cors.php';

/**
 * Theme setup.
 */
function the_super_ninety_four_web_app_platform_setup() {
    load_theme_textdomain( 'the-super-ninety-four-web-app-platform', get_template_directory() . '/languages' );

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
    add_theme_support( 'woocommerce' );

    add_theme_support( 'custom-logo' );
    add_theme_support( 'editor-styles' );
    add_theme_support( 'align-wide' );
    add_editor_style( 'assets/css/editor.css' );

    register_nav_menus(
        array(
            'primary' => esc_html__( 'Primary Menu', 'the-super-ninety-four-web-app-platform' ),
            'footer'  => esc_html__( 'Footer Menu', 'the-super-ninety-four-web-app-platform' ),
        )
    );

    register_sidebar(
        array(
            'name'          => esc_html__( 'Primary Sidebar', 'the-super-ninety-four-web-app-platform' ),
            'id'            => 'sidebar-primary',
            'description'   => esc_html__( 'Widgets added here will appear in the sidebar.', 'the-super-ninety-four-web-app-platform' ),
            'before_widget' => '<section class="widget %2$s">',
            'after_widget'  => '</section>',
            'before_title'  => '<h2 class="widget-title">',
            'after_title'   => '</h2>',
        )
    );
    register_sidebar(
        array(
            'name' => esc_html__( 'Footer Widgets', 'the-super-ninety-four-web-app-platform' ),
            'id'   => 'sidebar-footer',
        )
    );

    add_image_size( 'tsn-card', 400, 300, true );
    add_image_size( 'tsn-hero', 1920, 800, true );
}
add_action( 'after_setup_theme', 'the_super_ninety_four_web_app_platform_setup' );

/**
 * Register block styles and patterns.
 */
function the_super_ninety_four_web_app_platform_register_blocks_extra() {
    register_block_style(
        'core/button',
        array( 'name' => 'tsn-primary', 'label' => 'TSN Primary' )
    );
    register_block_pattern_category( 'tsn', array( 'label' => 'TSN' ) );
    register_block_pattern(
        'the-super-ninety-four/hero',
        array(
            'title'       => 'TSN Hero',
            'categories'  => array( 'tsn' ),
            'content'     => '<!-- wp:paragraph --><p>Hero</p><!-- /wp:paragraph -->',
        )
    );
}
add_action( 'init', 'the_super_ninety_four_web_app_platform_register_blocks_extra' );

/**
 * Shortcode.
 */
function the_super_ninety_four_web_app_platform_shortcode( $atts ) {
    return '<span class="tsn-shortcode">Hello</span>';
}
add_shortcode( 'tsn_hello', 'the_super_ninety_four_web_app_platform_shortcode' );

/**
 * Block variation.
 */
function the_super_ninety_four_web_app_platform_block_variation() {
    register_block_style( 'core/paragraph', array( 'name' => 'tsn-lead', 'label' => 'TSN Lead' ) );
}
add_action( 'init', 'the_super_ninety_four_web_app_platform_block_variation' );

/**
 * Register template part.
 */
function the_super_ninety_four_web_app_platform_template_parts() {
    if ( ! function_exists( 'register_block_template_part' ) ) {
        return;
    }
    register_block_template_part( 'header', array( 'title' => 'Header' ) );
}
add_action( 'init', 'the_super_ninety_four_web_app_platform_template_parts' );

/**
 * Navigation fallback.
 */
function the_super_ninety_four_web_app_platform_nav_fallback() {
    wp_nav_menu( array( 'theme_location' => 'primary', 'fallback_cb' => '__return_empty_string' ) );
}

/**
 * Block binding source.
 */
function the_super_ninety_four_web_app_platform_block_bindings() {
    register_block_bindings_source( 'tsn/meta', array( 'get_value_callback' => function () { return 'bound'; } ) );
}

/**
 * Marketplace listing meta.
 */
function the_super_ninety_four_web_app_platform_listing_meta() {
    foreach ( array( 'price', 'location', 'condition', 'seller_id' ) as $key ) {
        register_post_meta( 'listing', $key, array( 'show_in_rest' => true, 'single' => true, 'type' => 'string' ) );
    }
}
add_action( 'init', 'the_super_ninety_four_web_app_platform_listing_meta' );
