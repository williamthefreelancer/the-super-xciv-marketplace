<?php
/**
 * WooCommerce integration for Super Ninety Four plugin.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Super Ninety Four WooCommerce Integration class.
 */
class Super_Ninety_Four_WooCommerce_Integration {

    public function __construct() {
        add_action( 'init', array( $this, 'sync_post_types_to_products' ) );
        add_action( 'woocommerce_order_status_changed', array( $this, 'handle_order_status_change' ), 10, 4 );
        add_filter( 'woocommerce_product_data_tabs', array( $this, 'add_product_data_tab' ) );
        add_action( 'woocommerce_product_data_panels', array( $this, 'render_product_data_panel' ) );
        add_action( 'woocommerce_admin_process_product_object', array( $this, 'save_product_data' ) );
    }

    /**
     * Sync Super Ninety Four CPTs to WooCommerce products.
     */
    public function sync_post_types_to_products() {
        $post_types = array( 'events', 'ticket-addons', 'upsells', 'memberships' );

        foreach ( $post_types as $post_type ) {
            $args = array(
                'post_type'   => $post_type,
                'post_status' => 'publish',
                'posts_per_page' => -1,
                'fields'      => 'ids',
                'meta_query'  => array(
                    array(
                        'key'     => '_synced_to_woocommerce',
                        'value'   => '1',
                        'compare' => '!=',
                    ),
                ),
            );

            $posts = get_posts( $args );

            foreach ( $posts as $post_id ) {
                $this->create_or_update_product( $post_id, $post_type );
            }
        }
    }

    /**
     * Create or update a WooCommerce product from a CPT post.
     */
    private function create_or_update_product( $post_id, $post_type ) {
        $post = get_post( $post_id );
        if ( ! $post ) return;

        $product_id = get_post_meta( $post_id, '_woocommerce_product_id', true );

        if ( $product_id && post_exists( $product_id ) ) {
            $product = wc_get_product( $product_id );
        } else {
            $product = new WC_Product_Simple();
        }

        $product->set_name( $post->post_title );
        $product->set_description( $post->post_content );
        $product->set_status( 'publish' );
        $product->set_catalog_visibility( 'visible' );

        $price = get_post_meta( $post_id, '_price', true );
        if ( '' !== $price ) {
            $product->set_regular_price( $price );
            $product->set_price( $price );
        }

        $product_id = $product->save();

        update_post_meta( $post_id, '_woocommerce_product_id', $product_id );
        update_post_meta( $post_id, '_synced_to_woocommerce', '1' );
    }

    /**
     * Handle WooCommerce order status changes.
     */
    public function handle_order_status_change( $order_id, $status_from, $status_to, $order ) {
        if ( ! $order instanceof WC_Order ) return;

        foreach ( $order->get_items() as $item ) {
            $product_id = $item->get_product_id();
            foreach ( array( 'events', 'bookings', 'ticket-addons', 'upsells', 'memberships' ) as $cpt ) {
                $linked_post = get_posts( array(
                    'meta_key'     => '_woocommerce_product_id',
                    'meta_value'   => $product_id,
                    'post_type'    => $cpt,
                    'posts_per_page' => 1,
                    'fields'       => 'ids',
                ) );

                if ( ! empty( $linked_post ) ) {
                    $linked_id = $linked_post[0];
                    if ( 'completed' === $status_to || 'processing' === $status_to ) {
                        update_post_meta( $linked_id, '_order_confirmed', true );
                        update_post_meta( $linked_id, '_order_confirmed_at', current_time( 'mysql' ) );
                    }
                }
            }
        }
    }

    /**
     * Add custom data tab to WooCommerce product editor.
     */
    public function add_product_data_tab( $tabs ) {
        $tabs['super-ninety-four'] = array(
            'label'    => __( 'Super Ninety Four', 'super-ninety-four' ),
            'target'   => 'super-ninety-four-product-data',
            'class'    => array( 'show-if-simple' ),
        );
        return $tabs;
    }

    /**
     * Render custom data panel for WooCommerce products.
     */
    public function render_product_data_panel() {
        ?>
        <div id="super-ninety-four-product-data" class="panel woocommerce_options_panel hidden">
            <p class="form-field">
                <label><?php esc_html_e( 'Link to Super Ninety Four Post Type', 'super-ninety-four' ); ?></label>
                <select class="sntn-super-ninety-four-post-type-select" name="sntn_super_ninety_four_post_type">
                    <option value=""><?php esc_html_e( 'None', 'super-ninety-four' ); ?></option>
                    <option value="events"><?php esc_html_e( 'Event', 'super-ninety-four' ); ?></option>
                    <option value="ticket-addons"><?php esc_html_e( 'Ticket Addon', 'super-ninety-four' ); ?></option>
                    <option value="upsells"><?php esc_html_e( 'Upsell', 'super-ninety-four' ); ?></option>
                    <option value="memberships"><?php esc_html_e( 'Membership', 'super-ninety-four' ); ?></option>
                </select>
            </p>
        </div>
        <?php
    }

    /**
     * Save custom product data.
     */
    public function save_product_data( $product ) {
        $post_type = isset( $_POST['sntn_super_ninety_four_post_type'] ) ? sanitize_text_field( $_POST['sntn_super_ninety_four_post_type'] ) : '';
        if ( $post_type ) {
            update_post_meta( $product->get_id(), '_super_ninety_four_post_type', $post_type );
        }
    }
}

new Super_Ninety_Four_WooCommerce_Integration();
