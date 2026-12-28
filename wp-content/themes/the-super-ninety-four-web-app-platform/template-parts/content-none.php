<?php
/**
 * Template part for displaying no results found in archive/search results.
 *
 * @package the-super-ninety-four-web-app-platform
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

?>

<article class="content-none">
	<header class="content-none-header">
		<h1 class="content-none-title"><?php esc_html_e( 'Nothing Found', 'the-super-ninety-four-web-app-platform' ); ?></h1>
	</header>

	<div class="content-none-content">
		<p><?php esc_html_e( 'Sorry, no results were found matching your criteria.', 'the-super-ninety-four-web-app-platform' ); ?></p>
	</div>
</article>
