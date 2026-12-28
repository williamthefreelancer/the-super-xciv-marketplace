<?php
/**
 * Footer template.
 *
 * @package the-super-ninety-four-web-app-platform
 */
?>

	<footer class="site-footer" id="colophon">
		<div class="site-footer-inner">
			<div class="site-info">
				<?php
				/* translators: %s: site name. */
				printf( esc_html__( '© %s The Super Ninety Four Marketplace. Invitation only.', 'the-super-ninety-four-web-app-platform' ), esc_html( get_bloginfo( 'name' ) ) );
				?>
			</div>
			<nav class="footer-nav" aria-label="<?php esc_attr_e( 'Footer', 'the-super-ninety-four-web-app-platform' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'footer-nav-list',
						'fallback_cb'    => false,
					)
				);
				?>
			</nav>
		</div>
	</footer>

	<?php wp_footer(); ?>

</body>
</html>
