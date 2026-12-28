<?php
/**
 * Theme functions and definitions.
 *
 * @package the-super-ninety-four-web-app-platform
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once __DIR__ . '/app/bootstrap.php';

/**
 * Set the front page to display a static page and the homepage template.
 */
function the_super_ninety_four_web_app_platform_front_page() {
    update_option( 'show_on_front', 'page' );
    update_option( 'page_on_front', 0 );
    update_option( 'template', 'the-super-ninety-four-web-app-platform' );
    update_option( 'stylesheet', 'the-super-ninety-four-web-app-platform' );
}
add_action( 'after_switch_theme', 'the_super_ninety_four_web_app_platform_flush_rewrite' );
function the_super_ninety_four_web_app_platform_flush_rewrite() {
    flush_rewrite_rules();
}

add_action( 'login_head', 'the_super_ninety_four_sso_button' );
function the_super_ninety_four_sso_button() {
    echo '<style>.sso-btn{display:block;margin:1rem auto;padding:.75rem 1.5rem;background:#D4AF37;color:#0F172A;border:none;border-radius:.5rem;font-weight:700;cursor:pointer;}</style>';
}
add_action( 'login_form', 'the_super_ninety_four_sso_form' );
function the_super_ninety_four_sso_form() {
    $redirect = urlencode( home_url( '/sso/consume/' ) );
    echo '<a class="sso-btn" href="https://xcivsocial.com/sso/handoff/?aud=snf-club-circuit&redirect_to=' . $redirect . '">Continue with XCIV Social</a>';
}
