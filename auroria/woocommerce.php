<?php
/**
 * The template for displaying all WooCommerce pages (shop, single product,
 * cart, checkout, account). All wrapper markup (the #primary/auroria-layout
 * grid and the shop sidebar column) is added via the woocommerce_before/
 * after_main_content and woocommerce_sidebar hooks in inc/woocommerce.php,
 * so it stays correctly nested regardless of which WooCommerce screen this
 * renders.
 *
 * @package Auroria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
woocommerce_content();
get_footer();
