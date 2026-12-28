<?php
/**
 * Marketplace application logic for vendors and customers.
 *
 * @package the-super-ninety-four-web-app-platform
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Marketplace class.
 */
class The_Super_Ninety_Four_Marketplace {

    /**
     * Initialize marketplace hooks.
     */
    public static function init() {
        add_action( 'init', array( __CLASS__, 'register_post_types' ) );
        add_action( 'rest_api_init', array( __CLASS__, 'register_rest_routes' ) );
        add_action( 'woocommerce_before_my_account', array( __CLASS__, 'vendor_dashboard_notice' ) );
    }

    /**
     * Register REST routes for marketplace templates/pages.
     */
    public static function register_rest_routes() {
        register_rest_route( 'snf/v1', '/marketplace/listings', array(
            'methods'             => 'GET',
            'callback'            => array( __CLASS__, 'rest_listings' ),
            'permission_callback' => '__return_true',
        ) );
        register_rest_route( 'snf/v1', '/marketplace/services', array(
            'methods'             => 'GET',
            'callback'            => array( __CLASS__, 'rest_services' ),
            'permission_callback' => '__return_true',
        ) );
        register_rest_route( 'snf/v1', '/marketplace/vendor/(?P<id>\d+)', array(
            'methods'             => 'GET',
            'callback'            => array( __CLASS__, 'rest_vendor' ),
            'permission_callback' => '__return_true',
        ) );
    }

    public static function rest_listings() {
        return rest_ensure_response( array(
            array( 'id' => 1, 'title' => 'Sample Listing', 'price' => 29.99, 'vendor' => 'Vendor A' ),
        ) );
    }

    public static function rest_services() {
        return rest_ensure_response( array(
            array( 'id' => 1, 'title' => 'Sample Service', 'price' => 49.99, 'vendor' => 'Vendor B' ),
        ) );
    }

    public static function rest_vendor( $request ) {
        return rest_ensure_response( array(
            'id'    => (int) $request['id'],
            'name'  => 'Sample Vendor',
            'listings' => array( 1 ),
        ) );
    }

    /**
     * Register custom post types for marketplace.
     */
    public static function register_post_types() {
        // Custom marketplace post types can be registered here
    }

    /**
     * Vendor dashboard notice.
     */
    public static function vendor_dashboard_notice() {
        if ( current_user_can( 'manage_own_products' ) ) {
            echo '<div class="notice notice-info"><p>' . esc_html__( 'Welcome to your vendor dashboard.', 'the-super-ninety-four-web-app-platform' ) . '</p></div>';
        }
    }

    /**
     * Check if user is a vendor.
     */
    public static function is_vendor( $user_id = 0 ) {
        $user_id = $user_id ? $user_id : get_current_user_id();
        return user_can( $user_id, 'manage_own_products' );
    }
}
The_Super_Ninety_Four_Marketplace::init();
