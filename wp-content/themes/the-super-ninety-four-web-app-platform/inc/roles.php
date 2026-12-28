<?php
/**
 * Custom user roles for the marketplace web application.
 *
 * @package the-super-ninety-four-web-app-platform
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register custom user roles.
 *
 * - vendor: can manage their own products and view orders
 * - customer: can purchase products and view their own orders
 */
function the_super_ninety_four_web_app_platform_marketplace_roles() {
    $base_caps = array(
        'read'         => true,
        'edit_posts'   => true,
        'delete_posts' => true,
        'upload_files' => true,
    );

    add_role(
        'vendor',
        __( 'Vendor', 'the-super-ninety-four-web-app-platform' ),
        array_merge(
            $base_caps,
            array(
                'manage_own_products'   => true,
                'edit_own_products'     => true,
                'delete_own_products'   => true,
                'publish_products'      => true,
                'edit_products'         => true,
                'read_products'         => true,
                'delete_products'       => true,
                'manage_own_orders'     => true,
                'read_own_orders'       => true,
            )
        )
    );

    add_role(
        'customer',
        __( 'Customer', 'the-super-ninety-four-web-app-platform' ),
        array_merge(
            $base_caps,
            array(
                'manage_own_orders' => true,
                'read_own_orders'   => true,
                'purchase_products' => true,
            )
        )
    );
}
add_action( 'init', 'the_super_ninety_four_web_app_platform_marketplace_roles' );
