<?php
/**
 * Super Ninety Four Admin Dashboard view.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$screen = get_current_screen();
$post_types = array( 'events', 'bookings', 'ticket-addons', 'upsells', 'vendors', 'directories', 'memberships' );
$counts = array();

foreach ( $post_types as $pt ) {
    $counts[ $pt ] = wp_count_posts( $pt )->publish;
}
?>

<div class="wrap super-ninety-four-admin-dashboard">
    <h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

    <div class="super-ninety-four-dashboard-grid">
        <?php foreach ( $post_types as $pt ): 
            $pt_obj = get_post_type_object( $pt );
            if ( ! $pt_obj ) continue;
            $count = isset( $counts[ $pt ] ) ? $counts[ $pt ] : 0;
        ?>
        <div class="super-ninety-four-dashboard-card">
            <h2><?php echo esc_html( $pt_obj->labels->name ); ?></h2>
            <p class="super-ninety-four-dashboard-count"><?php echo esc_html( $count ); ?></p>
            <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=' . $pt ) ); ?>" class="button button-primary">
                <?php esc_html_e( 'Manage', 'super-ninety-four' ); ?>
            </a>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="super-ninety-four-dashboard-woocommerce">
        <h2><?php esc_html_e( 'WooCommerce Integration', 'super-ninety-four' ); ?></h2>
        <?php if ( class_exists( 'WooCommerce' ) ): ?>
            <p><?php esc_html_e( 'WooCommerce is active and integrated with Super Ninety Four.', 'super-ninety-four' ); ?></p>
            <a href="<?php echo esc_url( admin_url( 'woocommerce' ) ); ?>" class="button">
                <?php esc_html_e( 'Go to WooCommerce', 'super-ninety-four' ); ?>
            </a>
        <?php else: ?>
            <p><?php esc_html_e( 'WooCommerce is not active. Install and activate WooCommerce to enable product sync.', 'super-ninety-four' ); ?></p>
        <?php endif; ?>
    </div>
</div>

<style>
.super-ninety-four-admin-dashboard {
    background: #FFFFFF;
    color: #0F172A;
    padding: 1.5rem;
    border-radius: 0.5rem;
}
.super-ninety-four-dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}
.super-ninety-four-dashboard-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 0.75rem;
    padding: 1.5rem;
    box-shadow: 0 1px 3px rgba(15,23,42,0.05);
}
.super-ninety-four-dashboard-card h2 {
    margin: 0 0 0.5rem;
    font-size: 1rem;
    color: #0F172A;
}
.super-ninety-four-dashboard-count {
    font-size: 2rem;
    font-weight: 700;
    color: #10B981;
    margin: 0 0 1rem;
    display: block;
}
.super-ninety-four-dashboard-woocommerce {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 0.75rem;
    padding: 1.5rem;
}
.super-ninety-four-dashboard-woocommerce h2 {
    margin-top: 0;
    font-size: 1.25rem;
    color: #0F172A;
}
.super-ninety-four-dashboard-woocommerce p {
    color: #0F172A;
}
.button-primary {
    background: #0F172A !important;
    border-color: #0F172A !important;
}
</style>
