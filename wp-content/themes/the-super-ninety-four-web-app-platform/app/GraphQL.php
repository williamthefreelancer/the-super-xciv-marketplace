<?php
/**
 * GraphQL schema extensions for headless WooCommerce.
 *
 * @package the-super-ninety-four-web-app-platform
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register custom GraphQL fields for products and orders.
 */
function the_super_ninety_four_web_app_platform_graphql_fields( $fields ) {
    if ( class_exists( 'WPGraphQL' ) ) {
        // Custom product fields can be exposed here for the Nuxt frontend
    }
    return $fields;
}
add_filter( 'graphql_product_fields', 'the_super_ninety_four_web_app_platform_graphql_fields' );
add_filter( 'graphql_product_variation_fields', 'the_super_ninety_four_web_app_platform_graphql_fields' );

/**
 * Expose vendor/customer role data via GraphQL.
 */
function the_super_ninety_four_web_app_platform_graphql_user_roles( $fields, $user ) {
    $fields['roles'] = array(
        'type' => 'String',
        'resolve' => function( $user ) {
            return implode( ', ', $user->roles );
        },
    );
    return $fields;
}
add_filter( 'graphql_user_fields', 'the_super_ninety_four_web_app_platform_graphql_user_roles', 10, 2 );
