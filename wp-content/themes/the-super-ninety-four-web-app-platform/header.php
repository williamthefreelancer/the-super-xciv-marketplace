<?php
/**
 * Header template.
 *
 * @package the-super-ninety-four-web-app-platform
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>

	<header class="site-header" id="masthead">
		<div class="site-header-inner">
			<a class="site-branding" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php bloginfo( 'name' ); ?>
			</a>

			<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'the-super-ninety-four-web-app-platform' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'primary-nav-list',
						'fallback_cb'    => 'the_super_ninety_four_primary_menu_fallback',
					)
				);
				?>
			</nav>

			<div class="site-header-actions">
				<?php the_super_ninety_four_user_profile(); ?>
			</div>
		</div>
	</header>

<?php
/**
 * Fallback primary menu when no menu is assigned to the primary location.
 */
function the_super_ninety_four_primary_menu_fallback() {
	?>
	<ul class="primary-nav-list">
		<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'the-super-ninety-four-web-app-platform' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/for-buyers' ) ); ?>"><?php esc_html_e( 'For Buyers', 'the-super-ninety-four-web-app-platform' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/for-sellers' ) ); ?>"><?php esc_html_e( 'For Sellers', 'the-super-ninety-four-web-app-platform' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/services' ) ); ?>"><?php esc_html_e( 'Services', 'the-super-ninety-four-web-app-platform' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/commission' ) ); ?>"><?php esc_html_e( '20% Commission', 'the-super-ninety-four-web-app-platform' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/request-invite' ) ); ?>" class="btn-invite"><?php esc_html_e( 'Request Invite', 'the-super-ninety-four-web-app-platform' ); ?></a></li>
	</ul>
	<?php
}

/**
 * Render the user profile icon with a dropdown menu of account actions.
 */
function the_super_ninety_four_user_profile() {
	$is_logged_in = is_user_logged_in();

	if ( $is_logged_in ) {
		$current_user = wp_get_current_user();
		$avatar_url   = get_avatar_url( $current_user->ID, array( 'size' => 32 ) );
		$name         = esc_html( $current_user->display_name );
		$logout_url   = wp_logout_url( home_url( '/' ) );
		?>
		<div class="user-profile is-logged-in">
			<button class="user-profile-trigger" aria-expanded="false" aria-haspopup="true" aria-label="<?php esc_attr_e( 'Account menu', 'the-super-ninety-four-web-app-platform' ); ?>">
				<img class="user-profile-avatar" src="<?php echo esc_url( $avatar_url ); ?>" alt="<?php echo esc_attr( $name ); ?>" width="32" height="32">
				<span class="user-profile-name"><?php echo esc_html( $name ); ?></span>
				<svg class="user-profile-arrow" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
			</button>
			<ul class="user-profile-dropdown" role="menu">
				<li role="menuitem"><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ?: home_url( '/my-account' ) ); ?>"><svg class="menu-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg><?php esc_html_e( 'My Account', 'the-super-ninety-four-web-app-platform' ); ?></a></li>
				<li role="menuitem"><a href="<?php echo esc_url( home_url( '/marketplace-listings' ) ); ?>"><svg class="menu-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg><?php esc_html_e( 'My Listings', 'the-super-ninety-four-web-app-platform' ); ?></a></li>
				<li role="menuitem"><a href="<?php echo esc_url( wc_get_page_permalink( 'orders' ) ?: home_url( '/orders' ) ); ?>"><svg class="menu-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 8 12 12 21 8"></polyline><line x1="12" y1="12" x2="12" y2="21"></line></svg><?php esc_html_e( 'Orders', 'the-super-ninety-four-web-app-platform' ); ?></a></li>
				<li role="menuitem" class="divider"><hr></li>
				<li role="menuitem"><a href="<?php echo esc_url( $logout_url ); ?>"><svg class="menu-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg><?php esc_html_e( 'Log Out', 'the-super-ninety-four-web-app-platform' ); ?></a></li>
			</ul>
		</div>
		<?php
	} else {
		$login_url = wp_login_url( home_url( '/' ) );
		?>
		<div class="user-profile is-logged-out">
			<a class="user-profile-trigger" href="<?php echo esc_url( $login_url ); ?>" aria-label="<?php esc_attr_e( 'Log in', 'the-super-ninety-four-web-app-platform' ); ?>">
				<svg class="user-profile-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
				<span class="user-profile-label"><?php esc_html_e( 'Log in', 'the-super-ninety-four-web-app-platform' ); ?></span>
			</a>
		</div>
		<?php
	}
}
?>
