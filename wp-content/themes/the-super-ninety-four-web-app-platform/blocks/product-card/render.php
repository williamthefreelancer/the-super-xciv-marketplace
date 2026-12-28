<?php
/**
 * Product Card block render callback.
 *
 * @package the-super-ninety-four-web-app-platform
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$product_id = intval( $attributes['productId'] ?? 0 );
$show_image  = isset( $attributes['showImage'] ) ? (bool) $attributes['showImage'] : true;
$show_title  = isset( $attributes['showTitle'] ) ? (bool) $attributes['showTitle'] : true;
$show_price  = isset( $attributes['showPrice'] ) ? (bool) $attributes['showPrice'] : true;

$product = null;
if ( $product_id > 0 && function_exists( 'wc_get_product' ) ) {
    $product = wc_get_product( $product_id );
}

$permalink = $product ? $product->get_permalink() : '#';
$title     = $product ? $product->get_name() : esc_html__( 'Product', 'the-super-ninety-four-web-app-platform' );
$price     = $product ? $product->get_price_html() : '';
$image     = $product ? $product->get_image( array( 300, 300 ) ) : '';

?>
<div class="wp-block-the-super-ninety-four-product-card">
  <?php if ( $show_image && $image ) : ?>
    <a href="<?php echo esc_url( $permalink ); ?>" class="product-image">
      <?php echo wp_kses_post( $image ); ?>
    </a>
  <?php endif; ?>

  <?php if ( $show_title ) : ?>
    <h3 class="product-title"><a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $title ); ?></a></h3>
  <?php endif; ?>

  <?php if ( $show_price && $price ) : ?>
    <span class="product-price"><?php echo wp_kses_post( $price ); ?></span>
  <?php endif; ?>

  <?php if ( $product ) : ?>
    <a href="<?php echo esc_url( $permalink ); ?>" class="product-link button"><?php esc_html_e( 'View Product', 'the-super-ninety-four-web-app-platform' ); ?></a>
  <?php endif; ?>
</div>
