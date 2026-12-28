<?php
/**
 * Plugin Name: Super Ninety Four
 * Description: Custom post types, taxonomies, admin dashboard, and WooCommerce integration for the Super Ninety Four platform.
 * Version: 1.0.0
 * Author: Super Ninety Four
 * Text Domain: super-ninety-four
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'SUPER_NINETY_FOUR_VERSION', '1.0.0' );
define( 'SUPER_NINETY_FOUR_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'SUPER_NINETY_FOUR_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once SUPER_NINETY_FOUR_PLUGIN_PATH . 'includes/database.php';
require_once SUPER_NINETY_FOUR_PLUGIN_PATH . 'includes/post-types.php';
require_once SUPER_NINETY_FOUR_PLUGIN_PATH . 'includes/taxonomies.php';
require_once SUPER_NINETY_FOUR_PLUGIN_PATH . 'includes/admin-dashboard.php';
require_once SUPER_NINETY_FOUR_PLUGIN_PATH . 'includes/notifications.php';
require_once SUPER_NINETY_FOUR_PLUGIN_PATH . 'includes/rest-api.php';
require_once SUPER_NINETY_FOUR_PLUGIN_PATH . 'includes/shortcodes.php';
require_once SUPER_NINETY_FOUR_PLUGIN_PATH . 'includes/admin-columns.php';
require_once SUPER_NINETY_FOUR_PLUGIN_PATH . 'includes/widgets.php';

add_action( 'init', function () {
    register_block_type( __DIR__ . '/blocks/multi-step-form' );
} );

if ( class_exists( 'WooCommerce' ) ) {
    require_once SUPER_NINETY_FOUR_PLUGIN_PATH . 'includes/woocommerce-integration.php';
}
