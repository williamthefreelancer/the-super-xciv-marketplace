<?php
/**
 * Custom admin columns for Super Ninety Four post type listings.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Super Ninety Four Admin Columns class.
 */
class Super_Ninety_Four_Admin_Columns {

    public function __construct() {
        $post_types = array( 'events', 'bookings', 'ticket-addons', 'upsells', 'vendors', 'directories', 'memberships' );

        foreach ( $post_types as $post_type ) {
            add_filter( "manage_{$post_type}_posts_columns", array( $this, 'add_columns' ), 10, 1 );
            add_action( "manage_{$post_type}_posts_custom_column", array( $this, 'render_column' ), 10, 2 );
        }
    }

    /**
     * Add custom columns to the post type listing.
     */
    public function add_columns( $columns ) {
        $custom = array();

        foreach ( $columns as $key => $label ) {
            $custom[ $key ] = $label;

            if ( 'title' === $key ) {
                $custom['snf_date']  = __( 'Date', 'super-ninety-four' );
                $custom['snf_status']= __( 'Status', 'super-ninety-four' );
            }
        }

        return $custom;
    }

    /**
     * Render custom column values.
     */
    public function render_column( $column, $post_id ) {
        switch ( $column ) {
            case 'snf_date':
                echo esc_html( get_post_time( 'Y-m-d', false, $post_id ) );
                break;
            case 'snf_status':
                $status = get_post_status( $post_id );
                echo '<span class="snf-status snf-status-' . esc_attr( $status ) . '">' . esc_html( ucfirst( $status ) ) . '</span>';
                break;
        }
    }
}

new Super_Ninety_Four_Admin_Columns();

/**
 * Add status badge styling to admin columns.
 */
add_action( 'admin_head', function () {
    ?>
    <style>
        .snf-status { display: inline-block; padding: 0.2rem 0.6rem; border-radius: 0.25rem; font-size: 0.8rem; font-weight: 600; text-transform: capitalize; }
        .snf-status-publish { background: #D1FAE5; color: #065F46; }
        .snf-status-pending { background: #FEF3C7; color: #92400E; }
        .snf-status-draft { background: #E2E8F0; color: #334155; }
        .snf-status-private { background: #FCE7F3; color: #9D174D; }
        .snf-status-trash { background: #FEE2E2; color: #991B1B; }
    </style>
    <?php
} );
