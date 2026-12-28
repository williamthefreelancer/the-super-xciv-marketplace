<?php
/**
 * Front page template.
 *
 * @package the-super-ninety-four-web-app-platform
 */

get_header(); ?>

<main id="primary" class="site-main front-page">
  <h1><?php esc_html_e( 'The Super Ninety Four', 'the-super-ninety-four-web-app-platform' ); ?></h1>
  <p><?php esc_html_e( 'Invitation-only marketplace for hospitality companies, private membership club operators, and holding companies that own turnkey commercial real estate assets.', 'the-super-ninety-four-web-app-platform' ); ?></p>
</main>

<?php get_footer();
