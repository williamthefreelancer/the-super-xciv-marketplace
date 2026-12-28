<?php
/**
 * Template for displaying 404 (Not Found) pages.
 *
 * @package the-super-ninety-four-web-app-platform
 */

get_header(); ?>

<main id="primary" class="site-main">
	<section class="error-404">
		<h1><?php esc_html_e( 'Page Not Found', 'the-super-ninety-four-web-app-platform' ); ?></h1>
		<p><?php esc_html_e( 'The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.', 'the-super-ninety-four-web-app-platform' ); ?></p>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-primary"><?php esc_html_e( 'Return Home', 'the-super-ninety-four-web-app-platform' ); ?></a>
	</section>
</main>

<?php get_footer();
