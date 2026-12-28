<?php
/**
 * The main template file.
 *
 * @package Supr_XCiv
 */

get_header(); ?>

<main id="primary" class="site-main">
  <h1><?php esc_html_e( 'Supr XCiv', 'supr-xciv' ); ?></h1>
  <p><?php esc_html_e( 'This WordPress instance is consumed headlessly by the Nuxt frontend via WPGraphQL.', 'supr-xciv' ); ?></p>
</main>

<?php get_footer(); ?>
