<?php
/**
 * Membership and Subscription product types for WooCommerce.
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
 * TSN Membership Product Type class.
 */
class TSN_Product_Membership extends WC_Product {

    public function __construct( $product = '' ) {
        $this->product_type = 'tsn_membership';
        parent::__construct( $product );
    }

    public function get_type() {
        return 'tsn_membership';
    }

    public function is_purchasable() {
        return true;
    }

    public function get_regular_price( $context = 'view' ) {
        $price = get_post_meta( $this->get_id(), '_tsn_membership_price', true );
        return '' !== $price ? $price : parent::get_regular_price( $context );
    }

    public function get_sale_price( $context = 'view' ) {
        $price = get_post_meta( $this->get_id(), '_tsn_membership_sale_price', true );
        return '' !== $price ? $price : parent::get_sale_price( $context );
    }

    public function get_duration() {
        return get_post_meta( $this->get_id(), '_tsn_membership_duration', true );
    }

    public function get_duration_unit() {
        return get_post_meta( $this->get_id(), '_tsn_membership_duration_unit', true );
    }

    public function get_membership_level() {
        return get_post_meta( $this->get_id(), '_tsn_membership_level', true );
    }

    public function get_benefits() {
        return get_post_meta( $this->get_id(), '_tsn_membership_benefits', true );
    }
}

/**
 * TSN Subscription Product Type class.
 */
class TSN_Product_Subscription extends WC_Product {

    public function __construct( $product = '' ) {
        $this->product_type = 'tsn_subscription';
        parent::__construct( $product );
    }

    public function get_type() {
        return 'tsn_subscription';
    }

    public function is_purchasable() {
        return true;
    }

    public function get_regular_price( $context = 'view' ) {
        $price = get_post_meta( $this->get_id(), '_tsn_subscription_price', true );
        return '' !== $price ? $price : parent::get_regular_price( $context );
    }

    public function get_sale_price( $context = 'view' ) {
        $price = get_post_meta( $this->get_id(), '_tsn_subscription_sale_price', true );
        return '' !== $price ? $price : parent::get_sale_price( $context );
    }

    public function get_billing_interval() {
        return get_post_meta( $this->get_id(), '_tsn_subscription_billing_interval', true );
    }

    public function get_billing_period() {
        return get_post_meta( $this->get_id(), '_tsn_subscription_billing_period', true );
    }

    public function get_trial_period() {
        return get_post_meta( $this->get_id(), '_tsn_subscription_trial_period', true );
    }

    public function get_trial_price() {
        return get_post_meta( $this->get_id(), '_tsn_subscription_trial_price', true );
    }

    public function get_signup_fee() {
        return get_post_meta( $this->get_id(), '_tsn_subscription_signup_fee', true );
    }
}

/**
 * Register custom product types with WooCommerce.
 */
function tsn_register_custom_product_types() {
    if ( ! class_exists( 'WC_Product_Factory' ) ) {
        return;
    }

    add_filter( 'woocommerce_product_class', function ( $classname, $product_id ) {
        $product_type = get_post_meta( $product_id, '_tsn_product_type', true );

        switch ( $product_type ) {
            case 'tsn_membership':
                return 'TSN_Product_Membership';
            case 'tsn_subscription':
                return 'TSN_Product_Subscription';
            default:
                return $classname;
        }
    }, 10, 2 );
}
add_action( 'init', 'tsn_register_custom_product_types', 20 );

/**
 * Add custom product type to the product type dropdown.
 */
function tsn_add_product_type_dropdown( $product_types ) {
    $product_types['tsn_membership']     = __( 'TSN Membership', 'the-super-ninety-four-web-app-platform' );
    $product_types['tsn_subscription']   = __( 'TSN Subscription', 'the-super-ninety-four-web-app-platform' );
    return $product_types;
}
add_filter( 'product_type_selector', 'tsn_add_product_type_dropdown' );

/**
 * Add meta fields for membership product type.
 */
function tsn_add_membership_meta_fields() {
    global $pagenow, $post_type;

    if ( 'post.php' !== $pagenow || 'product' !== $post_type ) {
        return;
    }

    $product_type = isset( $_POST['product_type'] ) ? sanitize_text_field( $_POST['product_type'] ) : ( isset( $_GET['product_type'] ) ? sanitize_text_field( $_GET['product_type'] ) : '' );

    if ( 'tsn_membership' !== $product_type ) {
        return;
    }

    $product_id = absint( $_GET['post'] ?? 0 );
    $price      = get_post_meta( $product_id, '_tsn_membership_price', true );
    $duration   = get_post_meta( $product_id, '_tsn_membership_duration', true );
    $duration_unit = get_post_meta( $product_id, '_tsn_membership_duration_unit', true );
    $level      = get_post_meta( $product_id, '_tsn_membership_level', true );
    $benefits   = get_post_meta( $product_id, '_tsn_membership_benefits', true );
    ?>
    <div class="tsn-product-data-panel tsn-product-data-membership" style="display:none;">
        <div class="woocommerce_options_panel">
            <div class="form-field">
                <label><?php esc_html_e( 'Membership Price', 'the-super-ninety-four-web-app-platform' ); ?></label>
                <input type="number" step="0.01" name="_tsn_membership_price" value="<?php echo esc_attr( $price ); ?>" />
                <p class="description"><?php esc_html_e( 'One-time membership fee.', 'the-super-ninety-four-web-app-platform' ); ?></p>
            </div>
            <div class="form-field">
                <label><?php esc_html_e( 'Duration', 'the-super-ninety-four-web-app-platform' ); ?></label>
                <input type="number" step="1" name="_tsn_membership_duration" value="<?php echo esc_attr( $duration ); ?>" />
                <p class="description"><?php esc_html_e( 'Membership duration in number of units.', 'the-super-ninety-four-web-app-platform' ); ?></p>
            </div>
            <div class="form-field">
                <label><?php esc_html_e( 'Duration Unit', 'the-super-ninety-four-web-app-platform' ); ?></label>
                <select name="_tsn_membership_duration_unit">
                    <option value="day"   <?php selected( $duration_unit, 'day' );   ?>><?php esc_html_e( 'Days', 'the-super-ninety-four-web-app-platform' ); ?></option>
                    <option value="week"  <?php selected( $duration_unit, 'week' );  ?>><?php esc_html_e( 'Weeks', 'the-super-ninety-four-web-app-platform' ); ?></option>
                    <option value="month" <?php selected( $duration_unit, 'month' ); ?>><?php esc_html_e( 'Months', 'the-super-ninety-four-web-app-platform' ); ?></option>
                    <option value="year"  <?php selected( $duration_unit, 'year' );  ?>><?php esc_html_e( 'Years', 'the-super-ninety-four-web-app-platform' ); ?></option>
                </select>
            </div>
            <div class="form-field">
                <label><?php esc_html_e( 'Membership Level', 'the-super-ninety-four-web-app-platform' ); ?></label>
                <input type="text" name="_tsn_membership_level" value="<?php echo esc_attr( $level ); ?>" />
                <p class="description"><?php esc_html_e( 'Membership level or tier name.', 'the-super-ninety-four-web-app-platform' ); ?></p>
            </div>
            <div class="form-field">
                <label><?php esc_html_e( 'Benefits', 'the-super-ninety-four-web-app-platform' ); ?></label>
                <textarea name="_tsn_membership_benefits"><?php echo esc_textarea( $benefits ); ?></textarea>
                <p class="description"><?php esc_html_e( 'List of membership benefits.', 'the-super-ninety-four-web-app-platform' ); ?></p>
            </div>
        </div>
    </div>
    <?php
}
add_action( 'woocommerce_product_options_related', 'tsn_add_membership_meta_fields' );

/**
 * Add meta fields for subscription product type.
 */
function tsn_add_subscription_meta_fields() {
    global $pagenow, $post_type;

    if ( 'post.php' !== $pagenow || 'product' !== $post_type ) {
        return;
    }

    $product_type = isset( $_POST['product_type'] ) ? sanitize_text_field( $_POST['product_type'] ) : ( isset( $_GET['product_type'] ) ? sanitize_text_field( $_GET['product_type'] ) : '' );

    if ( 'tsn_subscription' !== $product_type ) {
        return;
    }

    $product_id     = absint( $_GET['post'] ?? 0 );
    $price          = get_post_meta( $product_id, '_tsn_subscription_price', true );
    $billing_interval = get_post_meta( $product_id, '_tsn_subscription_billing_interval', true );
    $billing_period   = get_post_meta( $product_id, '_tsn_subscription_billing_period', true );
    $trial_period     = get_post_meta( $product_id, '_tsn_subscription_trial_period', true );
    $trial_price      = get_post_meta( $product_id, '_tsn_subscription_trial_price', true );
    $signup_fee       = get_post_meta( $product_id, '_tsn_subscription_signup_fee', true );
    ?>
    <div class="tsn-product-data-panel tsn-product-data-subscription" style="display:none;">
        <div class="woocommerce_options_panel">
            <div class="form-field">
                <label><?php esc_html_e( 'Subscription Price', 'the-super-ninety-four-web-app-platform' ); ?></label>
                <input type="number" step="0.01" name="_tsn_subscription_price" value="<?php echo esc_attr( $price ); ?>" />
                <p class="description"><?php esc_html_e( 'Recurring subscription price.', 'the-super-ninety-four-web-app-platform' ); ?></p>
            </div>
            <div class="form-field">
                <label><?php esc_html_e( 'Billing Interval', 'the-super-ninety-four-web-app-platform' ); ?></label>
                <input type="number" step="1" name="_tsn_subscription_billing_interval" value="<?php echo esc_attr( $billing_interval ); ?>" />
                <p class="description"><?php esc_html_e( 'Number of periods between billings.', 'the-super-ninety-four-web-app-platform' ); ?></p>
            </div>
            <div class="form-field">
                <label><?php esc_html_e( 'Billing Period', 'the-super-ninety-four-web-app-platform' ); ?></label>
                <select name="_tsn_subscription_billing_period">
                    <option value="day"   <?php selected( $billing_period, 'day' );   ?>><?php esc_html_e( 'Day(s)', 'the-super-ninety-four-web-app-platform' ); ?></option>
                    <option value="week"  <?php selected( $billing_period, 'week' );  ?>><?php esc_html_e( 'Week(s)', 'the-super-ninety-four-web-app-platform' ); ?></option>
                    <option value="month" <?php selected( $billing_period, 'month' ); ?>><?php esc_html_e( 'Month(s)', 'the-super-ninety-four-web-app-platform' ); ?></option>
                    <option value="year"  <?php selected( $billing_period, 'year' );  ?>><?php esc_html_e( 'Year(s)', 'the-super-ninety-four-web-app-platform' ); ?></option>
                </select>
            </div>
            <div class="form-field">
                <label><?php esc_html_e( 'Trial Period (days)', 'the-super-ninety-four-web-app-platform' ); ?></label>
                <input type="number" step="1" name="_tsn_subscription_trial_period" value="<?php echo esc_attr( $trial_period ); ?>" />
                <p class="description"><?php esc_html_e( 'Number of days for free trial.', 'the-super-ninety-four-web-app-platform' ); ?></p>
            </div>
            <div class="form-field">
                <label><?php esc_html_e( 'Trial Price', 'the-super-ninety-four-web-app-platform' ); ?></label>
                <input type="number" step="0.01" name="_tsn_subscription_trial_price" value="<?php echo esc_attr( $trial_price ); ?>" />
                <p class="description"><?php esc_html_e( 'Price during trial period.', 'the-super-ninety-four-web-app-platform' ); ?></p>
            </div>
            <div class="form-field">
                <label><?php esc_html_e( 'Signup Fee', 'the-super-ninety-four-web-app-platform' ); ?></label>
                <input type="number" step="0.01" name="_tsn_subscription_signup_fee" value="<?php echo esc_attr( $signup_fee ); ?>" />
                <p class="description"><?php esc_html_e( 'One-time signup fee.', 'the-super-ninety-four-web-app-platform' ); ?></p>
            </div>
        </div>
    </div>
    <?php
}
add_action( 'woocommerce_product_options_related', 'tsn_add_subscription_meta_fields' );

/**
 * Save custom product type meta fields.
 */
function tsn_save_custom_product_type_meta( $post_id, $post, $update ) {
    if ( 'product' !== $post->post_type ) {
        return;
    }

    $product_type = isset( $_POST['_tsn_product_type'] ) ? sanitize_text_field( $_POST['_tsn_product_type'] ) : '';

    update_post_meta( $post_id, '_tsn_product_type', $product_type );

    if ( 'tsn_membership' === $product_type ) {
        update_post_meta( $post_id, '_tsn_membership_price',           sanitize_text_field( $_POST['_tsn_membership_price'] ?? '' ) );
        update_post_meta( $post_id, '_tsn_membership_duration',        absint( $_POST['_tsn_membership_duration'] ?? 0 ) );
        update_post_meta( $post_id, '_tsn_membership_duration_unit',   sanitize_text_field( $_POST['_tsn_membership_duration_unit'] ?? 'month' ) );
        update_post_meta( $post_id, '_tsn_membership_level',           sanitize_text_field( $_POST['_tsn_membership_level'] ?? '' ) );
        update_post_meta( $post_id, '_tsn_membership_benefits',        sanitize_textarea_field( $_POST['_tsn_membership_benefits'] ?? '' ) );
    } elseif ( 'tsn_subscription' === $product_type ) {
        update_post_meta( $post_id, '_tsn_subscription_price',           sanitize_text_field( $_POST['_tsn_subscription_price'] ?? '' ) );
        update_post_meta( $post_id, '_tsn_subscription_billing_interval', absint( $_POST['_tsn_subscription_billing_interval'] ?? 1 ) );
        update_post_meta( $post_id, '_tsn_subscription_billing_period',   sanitize_text_field( $_POST['_tsn_subscription_billing_period'] ?? 'month' ) );
        update_post_meta( $post_id, '_tsn_subscription_trial_period',     absint( $_POST['_tsn_subscription_trial_period'] ?? 0 ) );
        update_post_meta( $post_id, '_tsn_subscription_trial_price',      sanitize_text_field( $_POST['_tsn_subscription_trial_price'] ?? '' ) );
        update_post_meta( $post_id, '_tsn_subscription_signup_fee',       sanitize_text_field( $_POST['_tsn_subscription_signup_fee'] ?? '' ) );
    }
}
add_action( 'save_post_product', 'tsn_save_custom_product_type_meta', 10, 3 );
