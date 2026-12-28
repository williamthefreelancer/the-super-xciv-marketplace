<?php
/**
 * Sidebar template containing the primary widget area.
 *
 * @package the-super-ninety-four-web-app-platform
 */

if ( ! is_active_sidebar( 'sidebar-primary' ) ) {
	return;
}

?>

<aside class="widget-area" id="secondary" role="complementary">
	<?php dynamic_sidebar( 'sidebar-primary' ); ?>
</aside>
