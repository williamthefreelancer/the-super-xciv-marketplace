<?php
/**
 * WooCommerce hook integrations for cart and checkout.
 *
 * @package the-super-ninety-four-web-app-platform
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! class_exists( 'WooCommerce' ) ) {
    return;
}

/**
 * TSN WooCommerce Hooks class.
 */
class TSN_WooCommerce_Hooks {

    public function __construct() {
        // Cart hooks
        add_action( 'woocommerce_before_cart', array( $this, 'cart_before_notice' ) );
        add_action( 'woocommerce_after_cart_table', array( $this, 'cart_after_table' ) );
        add_action( 'woocommerce_proceed_to_checkout', array( $this, 'cart_proceed_button' ) );

        // Checkout hooks
        add_action( 'woocommerce_before_checkout_form', array( $this, 'checkout_before_form' ) );
        add_action( 'woocommerce_after_checkout_form', array( $this, 'checkout_after_form' ) );
        add_action( 'woocommerce_before_order_review', array( $this, 'checkout_before_order_review' ) );
        add_action( 'woocommerce_after_order_review', array( $this, 'checkout_after_order_review' ) );

        // Checkout fields
        add_filter( 'woocommerce_billing_fields', array( $this, 'customize_billing_fields' ), 10, 1 );
        add_filter( 'woocommerce_shipping_fields', array( $this, 'customize_shipping_fields' ), 10, 1 );

        // AJAX add to cart
        add_action( 'wp_ajax_tsn_add_to_cart', array( $this, 'ajax_add_to_cart' ) );
        add_action( 'wp_ajax_nopriv_tsn_add_to_cart', array( $this, 'ajax_add_to_cart' ) );

        // AJAX cart update
        add_action( 'wp_ajax_tsn_update_cart_quantity', array( $this, 'ajax_update_cart_quantity' ) );
        add_action( 'wp_ajax_nopriv_tsn_update_cart_quantity', array( $this, 'ajax_update_cart_quantity' ) );
        add_action( 'wp_ajax_tsn_remove_from_cart', array( $this, 'ajax_remove_from_cart' ) );
        add_action( 'wp_ajax_nopriv_tsn_remove_from_cart', array( $this, 'ajax_remove_from_cart' ) );

        // Cart fragment
        add_filter( 'woocommerce_add_to_cart_fragments', array( $this, 'cart_fragments' ), 10, 1 );
    }

    /**
     * Display notice before cart.
     */
    public function cart_before_notice() {
        wc_print_notices();
        ?>
        <div class="tsn-cart-notice tsn-cart-notice--info">
            <?php esc_html_e( 'Review your items below. You can update quantities or remove items before checkout.', 'the-super-ninety-four-web-app-platform' ); ?>
        </div>
        <?php
    }

    /**
     * Content after cart table.
     */
    public function cart_after_table() {
        ?>
        <div class="tsn-cart-summary">
            <div class="tsn-cart-summary__item">
                <span class="tsn-cart-summary__label"><?php esc_html_e( 'Subtotal', 'the-super-ninety-four-web-app-platform' ); ?></span>
                <span class="tsn-cart-summary__value"><?php echo WC()->cart->get_cart_subtotal(); ?></span>
            </div>
        </div>
        <?php
    }

    /**
     * Custom proceed to checkout button.
     */
    public function cart_proceed_button() {
        ?>
        <a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="button wc-forward tsn-btn-proceed-checkout">
            <?php esc_html_e( 'Proceed to Checkout', 'the-super-ninety-four-web-app-platform' ); ?>
        </a>
        <?php
    }

    /**
     * Content before checkout form.
     */
    public function checkout_before_form() {
        if ( ! is_user_logged_in() ) {
            ?>
            <div class="tsn-checkout-login">
                <p><?php esc_html_e( 'Returning customer?', 'the-super-ninety-four-web-app-platform' ); ?></p>
                <a href="<?php echo esc_url( wp_login_url( get_permalink( wc_get_page_id( 'checkout' ) ) ) ); ?>" class="button"><?php esc_html_e( 'Click here to login', 'the-super-ninety-four-web-app-platform' ); ?></a>
            </div>
            <?php
        }
    }

    /**
     * Content after checkout form.
     */
    public function checkout_after_form() {
        ?>
        <div class="tsn-checkout-security">
            <p><?php esc_html_e( 'Your payment information is processed securely. We never store your credit card details.', 'the-super-ninety-four-web-app-platform' ); ?></p>
        </div>
        <?php
    }

    /**
     * Content before order review.
     */
    public function checkout_before_order_review() {
        ?>
        <div class="tsn-order-review-notice">
            <?php esc_html_e( 'Please review your order before submitting.', 'the-super-ninety-four-web-app-platform' ); ?>
        </div>
        <?php
    }

    /**
     * Content after order review.
     */
    public function checkout_after_order_review() {
        // Hook for additional content after order review
    }

    /**
     * Customize billing fields.
     */
    public function customize_billing_fields( $fields ) {
        $fields['billing_phone']['required'] = true;
        $fields['billing_email']['required'] = true;
        unset( $fields['billing_company'] );
        unset( $fields['billing_address_2'] );
        return $fields;
    }

    /**
     * Customize shipping fields.
     */
    public function customize_shipping_fields( $fields ) {
        unset( $fields['shipping_company'] );
        unset( $fields['shipping_address_2'] );
        return $fields;
    }

    /**
     * AJAX add to cart handler.
     */
    public function ajax_add_to_cart() {
        check_ajax_referer( 'tsn_nonce', 'security' );

        $product_id = absint( $_POST['product_id'] ?? 0 );
        $quantity   = absint( $_POST['quantity'] ?? 1 );

        if ( ! $product_id ) {
            wp_send_json_error( array( 'message' => 'Invalid product ID.' ) );
        }

        $product = wc_get_product( $product_id );
        if ( ! $product || ! $product->is_purchasable() ) {
            wp_send_json_error( array( 'message' => 'Product is not available.' ) );
        }

        $added = WC()->cart->add_to_cart( $product_id, $quantity );

        if ( $added ) {
            wp_send_json_success( array(
                'message'   => __( 'Added to cart.', 'the-super-ninety-four-web-app-platform' ),
                'cart_count' => WC()->cart->get_cart_contents_count(),
                'cart_total' => WC()->cart->get_cart_total(),
            ) );
        }

        wp_send_json_error( array( 'message' => __( 'Could not add item to cart.', 'the-super-ninety-four-web-app-platform' ) ) );
    }

    /**
     * Cart fragments for AJAX updates.
     */
    public function cart_fragments( $fragments ) {
        ob_start();
        ?>
        <span class="tsn-cart-count" data-cart-count><?php echo esc_html( WC()->cart->get_cart_contents_count() ); ?></span>
        <?php
        $fragments['.tsn-cart-count'] = ob_get_clean();

        return $fragments;
    }

    /**
     * AJAX update cart quantity.
     */
    public function ajax_update_cart_quantity() {
        check_ajax_referer( 'tsn_update_cart', 'security' );

        $cart_item_key = sanitize_text_field( $_POST['cart_item_key'] ?? '' );
        $quantity      = absint( $_POST['quantity'] ?? 1 );

        if ( ! $cart_item_key ) {
            wp_send_json_error( array( 'message' => 'Invalid cart item key.' ) );
        }

        $cart = WC()->cart;
        if ( ! $cart ) {
            wp_send_json_error( array( 'message' => 'Cart not available.' ) );
        }

        $cart->set_quantity( $cart_item_key, $quantity );
        $cart->calculate_totals();

        wp_send_json_success( array(
            'message'   => __( 'Cart updated.', 'the-super-ninety-four-web-app-platform' ),
            'cart_count' => $cart->get_cart_contents_count(),
            'cart_total' => $cart->get_cart_total(),
        ) );
    }

    /**
     * AJAX remove from cart.
     */
    public function ajax_remove_from_cart() {
        check_ajax_referer( 'tsn_update_cart', 'security' );

        $cart_item_key = sanitize_text_field( $_POST['cart_item_key'] ?? '' );

        if ( ! $cart_item_key ) {
            wp_send_json_error( array( 'message' => 'Invalid cart item key.' ) );
        }

        $cart = WC()->cart;
        if ( ! $cart ) {
            wp_send_json_error( array( 'message' => 'Cart not available.' ) );
        }

        $cart->remove_cart_item( $cart_item_key );
        $cart->calculate_totals();

        wp_send_json_success( array(
            'message'   => __( 'Item removed from cart.', 'the-super-ninety-four-web-app-platform' ),
            'cart_count' => $cart->get_cart_contents_count(),
            'cart_total' => $cart->get_cart_total(),
        ) );
    }
}

new TSN_WooCommerce_Hooks();
