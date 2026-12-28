<?php
/**
 * Template for displaying archive pages.
 *
 * @package the-super-ninety-four-web-app-platform
 */

get_header(); ?>

<main id="primary" class="site-main">
	<header class="page-header">
		<h1 class="page-title"><?php the_archive_title(); ?></h1>
	</header>

	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<?php get_template_part( 'template-parts/content', get_post_type() ); ?>
		<?php endwhile; ?>
		<?php the_posts_navigation(); ?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/content', 'none' ); ?>
	<?php endif; ?>
</main>

<?php get_footer();
