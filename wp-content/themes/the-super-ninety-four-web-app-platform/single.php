<?php
/**
 * Template for displaying all single posts.
 *
 * @package the-super-ninety-four-web-app-platform
 */

get_header(); ?>

<main id="primary" class="site-main">
	<article class="post-<?php the_ID(); ?>" <?php post_class(); ?>>
		<header class="entry-header">
			<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
		</header>

		<div class="entry-content">
			<?php the_content(); ?>
		</div>
	</article>
</main>

<?php get_footer();
