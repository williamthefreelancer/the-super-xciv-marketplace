<?php
get_header();
?>
<main class="snf-single-product" style="background:#FFFFFF;color:#0F172A;padding:1.5rem;">
    <?php while ( have_posts() ) : the_post(); ?>
        <h1 style="color:#0F172A;"><?php the_title(); ?></h1>
        <?php woocommerce_template_single_price(); ?>
        <?php woocommerce_template_single_add_to_cart(); ?>
        <?php the_content(); ?>
    <?php endwhile; ?>
</main>
<?php
get_footer();