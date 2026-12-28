<?php
/**
 * Database setup for Super Ninety Four plugin.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Create custom database tables.
 */
function super_ninety_four_create_tables() {
    global $wpdb;

    $charset_collate = $wpdb->get_charset_collate();
    $meta_table = $wpdb->prefix . 'super_ninety_four_meta';
    $terms_table = $wpdb->prefix . 'super_ninety_four_terms';
    $post_types_table = $wpdb->prefix . 'super_ninety_four_post_types';

    $sql = "CREATE TABLE {$meta_table} (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        post_id bigint(20) unsigned NOT NULL,
        post_type varchar(50) NOT NULL,
        meta_key varchar(191) NOT NULL,
        meta_value longtext NULL,
        created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY  (id),
        KEY post_id (post_id),
        KEY post_type (post_type),
        KEY meta_key (meta_key)
    ) {$charset_collate};

    CREATE TABLE {$terms_table} (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        term_id bigint(20) unsigned NOT NULL,
        taxonomy varchar(50) NOT NULL,
        term_key varchar(191) NOT NULL,
        term_value longtext NULL,
        dynamic tinyint(1) NOT NULL DEFAULT 0,
        created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY  (id),
        KEY term_id (term_id),
        KEY taxonomy (taxonomy),
        KEY term_key (term_key)
    ) {$charset_collate};

    CREATE TABLE {$post_types_table} (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        post_type varchar(50) NOT NULL,
        label varchar(191) NOT NULL,
        args longtext NULL,
        dynamic tinyint(1) NOT NULL DEFAULT 0,
        created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY  (id),
        UNIQUE KEY post_type (post_type)
    ) {$charset_collate};";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta( $sql );
}

register_activation_hook( plugin_basename( __FILE__ ), 'super_ninety_four_create_tables' );
add_action( 'plugins_loaded', 'super_ninety_four_create_tables' );
