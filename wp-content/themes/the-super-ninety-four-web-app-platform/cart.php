<?php
get_header();
?>
<main class="snf-cart" style="background:#FFFFFF;color:#0F172A;padding:1.5rem;">
    <?php echo do_shortcode( '[woocommerce_cart]' ); ?>
</main>
<?php
get_footer();