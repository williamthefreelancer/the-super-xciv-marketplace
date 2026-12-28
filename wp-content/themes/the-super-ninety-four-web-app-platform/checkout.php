<?php
get_header();
?>
<main class="snf-checkout" style="background:#FFFFFF;color:#0F172A;padding:1.5rem;">
    <?php echo do_shortcode( '[woocommerce_checkout]' ); ?>
</main>
<?php
get_footer();