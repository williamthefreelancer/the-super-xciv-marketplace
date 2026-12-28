<?php
/**
 * Custom Taxonomy registration for Super Ninety Four.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register all Super Ninety Four custom taxonomies.
 */
function super_ninety_four_register_taxonomies() {
    $taxonomies = array();

    $taxonomies['settings'] = array(
        'label'               => __( 'Settings', 'super-ninety-four' ),
        'labels'              => array(
            'name'                       => __( 'Settings', 'super-ninety-four' ),
            'singular_name'              => __( 'Setting', 'super-ninety-four' ),
            'search_items'               => __( 'Search Settings', 'super-ninety-four' ),
            'popular_items'              => __( 'Popular Settings', 'super-ninety-four' ),
            'all_items'                  => __( 'All Settings', 'super-ninety-four' ),
            'parent_item'                => __( 'Parent Setting', 'super-ninety-four' ),
            'parent_item_colon'          => __( 'Parent Setting:', 'super-ninety-four' ),
            'edit_item'                  => __( 'Edit Setting', 'super-ninety-four' ),
            'update_item'                => __( 'Update Setting', 'super-ninety-four' ),
            'add_new_item'               => __( 'Add New Setting', 'super-ninety-four' ),
            'new_item_name'              => __( 'New Setting Name', 'super-ninety-four' ),
            'separate_items_with_commas' => __( 'Separate settings with commas', 'super-ninety-four' ),
            'add_or_remove_items'        => __( 'Add or remove settings', 'super-ninety-four' ),
            'choose_from_most_used'      => __( 'Choose from most used settings', 'super-ninety-four' ),
            'not_found'                  => __( 'No settings found.', 'super-ninety-four' ),
            'no_terms'                   => __( 'No settings', 'super-ninety-four' ),
            'menu_name'                  => __( 'Settings', 'super-ninety-four' ),
        ),
        'object_types'         => array( 'events', 'bookings', 'ticket-addons', 'upsells', 'vendors', 'directories', 'memberships' ),
        'public'               => true,
        'show_ui'              => true,
        'show_in_menu'         => true,
        'show_in_nav_menus'    => false,
        'show_tagcloud'        => false,
        'show_in_quick_edit'   => true,
        'show_admin_column'    => true,
        'hierarchical'         => true,
        'rewrite'              => array(
            'slug'       => 'settings',
            'with_front' => false,
            'hierarchical' => true,
        ),
        'query_var'            => 'settings',
        'capabilities'         => array(
            'manage_terms' => 'manage_options',
            'edit_terms'   => 'manage_options',
            'delete_terms' => 'manage_options',
            'assign_terms' => 'edit_posts',
        ),
    );

    $taxonomies['addons'] = array(
        'label'               => __( 'Addons', 'super-ninety-four' ),
        'labels'              => array(
            'name'                       => __( 'Addons', 'super-ninety-four' ),
            'singular_name'              => __( 'Addon', 'super-ninety-four' ),
            'search_items'               => __( 'Search Addons', 'super-ninety-four' ),
            'popular_items'              => __( 'Popular Addons', 'super-ninety-four' ),
            'all_items'                  => __( 'All Addons', 'super-ninety-four' ),
            'parent_item'                => __( 'Parent Addon', 'super-ninety-four' ),
            'parent_item_colon'          => __( 'Parent Addon:', 'super-ninety-four' ),
            'edit_item'                  => __( 'Edit Addon', 'super-ninety-four' ),
            'update_item'                => __( 'Update Addon', 'super-ninety-four' ),
            'add_new_item'               => __( 'Add New Addon', 'super-ninety-four' ),
            'new_item_name'              => __( 'New Addon Name', 'super-ninety-four' ),
            'separate_items_with_commas' => __( 'Separate addons with commas', 'super-ninety-four' ),
            'add_or_remove_items'        => __( 'Add or remove addons', 'super-ninety-four' ),
            'choose_from_most_used'      => __( 'Choose from most used addons', 'super-ninety-four' ),
            'not_found'                  => __( 'No addons found.', 'super-ninety-four' ),
            'no_terms'                   => __( 'No addons', 'super-ninety-four' ),
            'menu_name'                  => __( 'Addons', 'super-ninety-four' ),
        ),
        'object_types'         => array( 'ticket-addons', 'upsells', 'events' ),
        'public'               => true,
        'show_ui'              => true,
        'show_in_menu'         => true,
        'show_in_nav_menus'    => false,
        'show_tagcloud'        => true,
        'show_in_quick_edit'   => true,
        'show_admin_column'    => true,
        'hierarchical'         => true,
        'rewrite'              => array(
            'slug'       => 'addons',
            'with_front' => false,
            'hierarchical' => true,
        ),
        'query_var'            => 'addons',
        'capabilities'         => array(
            'manage_terms' => 'manage_options',
            'edit_terms'   => 'manage_options',
            'delete_terms' => 'manage_options',
            'assign_terms' => 'edit_posts',
        ),
    );

    $taxonomies['membership-levels'] = array(
        'label'               => __( 'Membership Levels', 'super-ninety-four' ),
        'labels'              => array(
            'name'                       => __( 'Membership Levels', 'super-ninety-four' ),
            'singular_name'              => __( 'Membership Level', 'super-ninety-four' ),
            'search_items'               => __( 'Search Membership Levels', 'super-ninety-four' ),
            'popular_items'              => __( 'Popular Membership Levels', 'super-ninety-four' ),
            'all_items'                  => __( 'All Membership Levels', 'super-ninety-four' ),
            'parent_item'                => __( 'Parent Membership Level', 'super-ninety-four' ),
            'parent_item_colon'          => __( 'Parent Membership Level:', 'super-ninety-four' ),
            'edit_item'                  => __( 'Edit Membership Level', 'super-ninety-four' ),
            'update_item'                => __( 'Update Membership Level', 'super-ninety-four' ),
            'add_new_item'               => __( 'Add New Membership Level', 'super-ninety-four' ),
            'new_item_name'              => __( 'New Membership Level Name', 'super-ninety-four' ),
            'separate_items_with_commas' => __( 'Separate membership levels with commas', 'super-ninety-four' ),
            'add_or_remove_items'        => __( 'Add or remove membership levels', 'super-ninety-four' ),
            'choose_from_most_used'      => __( 'Choose from most used membership levels', 'super-ninety-four' ),
            'not_found'                  => __( 'No membership levels found.', 'super-ninety-four' ),
            'no_terms'                   => __( 'No membership levels', 'super-ninety-four' ),
            'menu_name'                  => __( 'Membership Levels', 'super-ninety-four' ),
        ),
        'object_types'         => array( 'memberships' ),
        'public'               => true,
        'show_ui'              => true,
        'show_in_menu'         => true,
        'show_in_nav_menus'    => false,
        'show_tagcloud'        => true,
        'show_in_quick_edit'   => true,
        'show_admin_column'    => true,
        'hierarchical'         => true,
        'rewrite'              => array(
            'slug'       => 'membership-levels',
            'with_front' => false,
            'hierarchical' => true,
        ),
        'query_var'            => 'membership-levels',
        'capabilities'         => array(
            'manage_terms' => 'manage_options',
            'edit_terms'   => 'manage_options',
            'delete_terms' => 'manage_options',
            'assign_terms' => 'edit_posts',
        ),
    );

    foreach ( $taxonomies as $taxonomy => $args ) {
        register_taxonomy( $taxonomy, $args['object_types'], array_diff_key( $args, array( 'object_types' => 1 ) ) );
    }
}
add_action( 'init', 'super_ninety_four_register_taxonomies' );
