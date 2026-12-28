<?php
/**
 * WooCommerce template.
 *
 * @package the-super-ninety-four-web-app-platform
 */

get_header(); ?>

<main id="primary" class="site-main">
  <?php
  if ( is_shop() ) :
    echo do_shortcode( '[products]' );
  elseif ( is_product() ) :
    wc_get_template_part( 'content', 'single-product' );
  elseif ( is_cart() ) :
    echo do_shortcode( '[woocommerce_cart]' );
  elseif ( is_checkout() ) :
    echo do_shortcode( '[woocommerce_checkout]' );
  elseif ( is_account_page() ) :
    echo do_shortcode( '[woocommerce_my_account]' );
  endif;
  ?>
</main>

<?php
get_footer();
