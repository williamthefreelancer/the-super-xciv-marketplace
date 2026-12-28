<?php
/**
 * REST API endpoints for the TSN theme.
 *
 * @package the-super-ninety-four-web-app-platform
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * TSN REST API class.
 */
class TSN_REST_API {

    public function __construct() {
        add_action( 'rest_api_init', array( $this, 'register_routes' ) );
    }

    /**
     * Register all custom REST routes.
     */
    public function register_routes() {
        // Cart summary endpoint
        register_rest_route( 'tsn/v1', '/cart', array(
            'methods'             => WP_REST_Server::READABLE,
            'callback'            => array( $this, 'get_cart_summary' ),
            'permission_callback' => '__return_true',
        ) );

        // Checkout session endpoint
        register_rest_route( 'tsn/v1', '/checkout', array(
            'methods'             => WP_REST_Server::READABLE,
            'callback'            => array( $this, 'get_checkout_session' ),
            'permission_callback' => array( $this, 'checkout_permission' ),
        ) );

        // Membership status endpoint
        register_rest_route( 'tsn/v1', '/memberships/(?P<id>\d+)', array(
            'methods'             => WP_REST_Server::READABLE,
            'callback'            => array( $this, 'get_membership_status' ),
            'permission_callback' => '__return_true',
            'args'                => array(
                'id' => array(
                    'description' => __( 'Membership post ID.', 'the-super-ninety-four-web-app-platform' ),
                    'type'        => 'integer',
                    'required'    => true,
                ),
            ),
        ) );

        // Subscription status endpoint
        register_rest_route( 'tsn/v1', '/subscriptions/(?P<id>\d+)', array(
            'methods'             => WP_REST_Server::READABLE,
            'callback'            => array( $this, 'get_subscription_status' ),
            'permission_callback' => '__return_true',
            'args'                => array(
                'id' => array(
                    'description' => __( 'Subscription post ID.', 'the-super-ninety-four-web-app-platform' ),
                    'type'        => 'integer',
                    'required'    => true,
                ),
            ),
        ) );

        // User memberships endpoint
        register_rest_route( 'tsn/v1', '/users/(?P<user_id>\d+)/memberships', array(
            'methods'             => WP_REST_Server::READABLE,
            'callback'            => array( $this, 'get_user_memberships' ),
            'permission_callback' => array( $this, 'user_memberships_permission' ),
            'args'                => array(
                'user_id' => array(
                    'description' => __( 'User ID.', 'the-super-ninety-four-web-app-platform' ),
                    'type'        => 'integer',
                    'required'    => true,
                ),
            ),
        ) );

        // Theme settings endpoint
        register_rest_route( 'tsn/v1', '/settings', array(
            'methods'             => WP_REST_Server::READABLE,
            'callback'            => array( $this, 'get_theme_settings' ),
            'permission_callback' => '__return_true',
        ) );
    }

    /**
     * Get cart summary data.
     */
    public function get_cart_summary() {
        if ( ! class_exists( 'WC_Cart' ) ) {
            return new WP_Error( 'woocommerce_not_active', __( 'WooCommerce is not active.', 'the-super-ninety-four-web-app-platform' ), array( 'status' => 503 ) );
        }

        global $woocommerce;

        return rest_ensure_response( array(
            'cart_contents_count' => $woocommerce->cart->get_cart_contents_count(),
            'cart_contents_weight' => $woocommerce->cart->get_cart_contents_weight(),
            'cart_subtotal'       => $woocommerce->cart->get_cart_subtotal(),
            'cart_total'          => $woocommerce->cart->get_cart_total(),
            'cart_url'            => wc_get_cart_url(),
            'checkout_url'        => wc_get_checkout_url(),
            'is_empty'            => $woocommerce->cart->is_empty(),
        ) );
    }

    /**
     * Get checkout session data.
     */
    public function get_checkout_session() {
        if ( ! is_user_logged_in() ) {
            return new WP_Error( 'auth_required', __( 'Authentication required.', 'the-super-ninety-four-web-app-platform' ), array( 'status' => 401 ) );
        }

        $user = wp_get_current_user();

        return rest_ensure_response( array(
            'user_id'       => $user->ID,
            'user_email'    => $user->user_email,
            'user_name'     => $user->display_name,
            'cart_url'      => wc_get_cart_url(),
            'checkout_url'  => wc_get_checkout_url(),
            'countries'     => WC()->countries->get_allowed_countries(),
        ) );
    }

    /**
     * Get membership status by post ID.
     */
    public function get_membership_status( $request ) {
        $id = absint( $request->get_param( 'id' ) );

        $post = get_post( $id );
        if ( ! $post || 'memberships' !== $post->post_type ) {
            return new WP_Error( 'not_found', __( 'Membership not found.', 'the-super-ninety-four-web-app-platform' ), array( 'status' => 404 ) );
        }

        return rest_ensure_response( array(
            'id'           => $post->ID,
            'title'        => $post->post_title,
            'price'        => get_post_meta( $id, '_tsn_membership_price', true ),
            'duration'     => get_post_meta( $id, '_tsn_membership_duration', true ),
            'duration_unit'=> get_post_meta( $id, '_tsn_membership_duration_unit', true ),
            'level'        => get_post_meta( $id, '_tsn_membership_level', true ),
            'benefits'     => get_post_meta( $id, '_tsn_membership_benefits', true ),
            'permalink'    => get_permalink( $id ),
        ) );
    }

    /**
     * Get subscription status by post ID.
     */
    public function get_subscription_status( $request ) {
        $id = absint( $request->get_param( 'id' ) );

        $post = get_post( $id );
        if ( ! $post || 'product' !== $post->post_type ) {
            return new WP_Error( 'not_found', __( 'Subscription product not found.', 'the-super-ninety-four-web-app-platform' ), array( 'status' => 404 ) );
        }

        $product_type = get_post_meta( $id, '_tsn_product_type', true );
        if ( 'tsn_subscription' !== $product_type ) {
            return new WP_Error( 'invalid_type', __( 'Product is not a subscription.', 'the-super-ninety-four-web-app-platform' ), array( 'status' => 400 ) );
        }

        return rest_ensure_response( array(
            'id'                 => $post->ID,
            'title'              => $post->post_title,
            'price'              => get_post_meta( $id, '_tsn_subscription_price', true ),
            'billing_interval'   => get_post_meta( $id, '_tsn_subscription_billing_interval', true ),
            'billing_period'     => get_post_meta( $id, '_tsn_subscription_billing_period', true ),
            'trial_period'       => get_post_meta( $id, '_tsn_subscription_trial_period', true ),
            'trial_price'        => get_post_meta( $id, '_tsn_subscription_trial_price', true ),
            'signup_fee'         => get_post_meta( $id, '_tsn_subscription_signup_fee', true ),
            'permalink'          => get_permalink( $id ),
        ) );
    }

    /**
     * Get user memberships.
     */
    public function get_user_memberships( $request ) {
        $user_id = absint( $request->get_param( 'user_id' ) );

        $user = get_userdata( $user_id );
        if ( ! $user ) {
            return new WP_Error( 'not_found', __( 'User not found.', 'the-super-ninety-four-web-app-platform' ), array( 'status' => 404 ) );
        }

        $membership_ids = get_user_meta( $user_id, '_tsn_user_memberships', true );
        if ( empty( $membership_ids ) ) {
            $membership_ids = array();
        }

        $memberships = array();
        foreach ( $membership_ids as $membership_id ) {
            $post = get_post( absint( $membership_id ) );
            if ( $post && 'memberships' === $post->post_type ) {
                $memberships[] = array(
                    'id'    => $post->ID,
                    'title' => $post->post_title,
                    'level' => get_post_meta( $post->ID, '_tsn_membership_level', true ),
                );
            }
        }

        return rest_ensure_response( array(
            'user_id'       => $user_id,
            'memberships'   => $memberships,
        ) );
    }

    /**
     * Get theme settings.
     */
    public function get_theme_settings() {
        return rest_ensure_response( array(
            'site_name'      => get_bloginfo( 'name' ),
            'site_description' => get_bloginfo( 'description' ),
            'site_url'       => home_url(),
            'currency'       => get_woocommerce_currency(),
            'timezone'       => get_option( 'timezone_string' ),
            'date_format'    => get_option( 'date_format' ),
            'time_format'    => get_option( 'time_format' ),
        ) );
    }

    /**
     * Permission callback for checkout.
     */
    public function checkout_permission() {
        return class_exists( 'WooCommerce' ) && ! is_cart();
    }

    /**
     * Permission callback for user memberships.
     */
    public function user_memberships_permission( $request ) {
        $user_id = absint( $request->get_param( 'user_id' ) );
        $current_user = wp_get_current_user();

        return $current_user->ID === $user_id || current_user_can( 'edit_users' );
    }
}

new TSN_REST_API();
