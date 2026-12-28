<?php
/**
 * Main bootstrap file for the theme.
 * Modularizes theme setup into inc/ includes.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once __DIR__ . '/../inc/theme-setup.php';
require_once __DIR__ . '/../inc/assets.php';
require_once __DIR__ . '/../inc/woocommerce-hooks.php';
require_once __DIR__ . '/../inc/product-types.php';
require_once __DIR__ . '/../inc/rest-api.php';
require_once __DIR__ . '/../inc/cron-jobs.php';
require_once __DIR__ . '/../inc/notification-templates.php';

require_once __DIR__ . '/GraphQL.php';
require_once __DIR__ . '/Marketplace.php';
require_once __DIR__ . '/../blocks/register-blocks.php';
