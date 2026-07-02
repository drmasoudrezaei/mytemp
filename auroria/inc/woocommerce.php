<?php
/**
 * WooCommerce integration: theme wrappers, product grid tuning, mini-cart
 * fragment, and header cart icon.
 *
 * @package Auroria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Swap WooCommerce's default wrappers for Auroria's own so shop pages sit
 * inside the same container/grid system as the rest of the theme.
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

function auroria_wc_wrapper_start() {
	$has_sidebar = is_active_sidebar( 'sidebar-shop' ) ? 'has-sidebar' : '';
	echo '<main id="primary" class="site-main auroria-main auroria-container">';
	echo '<div class="auroria-layout ' . esc_attr( $has_sidebar ) . '">';
	echo '<div class="auroria-content">';
}
add_action( 'woocommerce_before_main_content', 'auroria_wc_wrapper_start', 10 );

function auroria_wc_wrapper_end() {
	echo '</div>'; // .auroria-content
}
add_action( 'woocommerce_after_main_content', 'auroria_wc_wrapper_end', 10 );

/**
 * The `woocommerce_sidebar` hook fires after `woocommerce_after_main_content`,
 * so the layout/main wrapper is only closed once the sidebar itself (if any)
 * has been printed, keeping both columns as siblings in the grid.
 */
function auroria_wc_close_layout() {
	echo '</div></main>'; // .auroria-layout, #primary
}
add_action( 'woocommerce_sidebar', 'auroria_wc_close_layout', 20 );

/**
 * 3 products per row in the loop, matching the auto-fit grid in CSS is
 * purely visual, but we still tell WooCommerce a sane default for markup
 * that depends on it (e.g. classes on the last item in a row).
 */
add_filter( 'loop_shop_columns', function () {
	return 3;
} );

add_filter( 'woocommerce_shop_sidebar_id', function () {
	return 'sidebar-shop';
} );

/**
 * Register the shop-only sidebar as the widget area used by the
 * `woocommerce_sidebar` hook.
 */
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
function auroria_wc_sidebar() {
	if ( is_active_sidebar( 'sidebar-shop' ) ) {
		echo '<aside class="widget-area">';
		dynamic_sidebar( 'sidebar-shop' );
		echo '</aside>';
	}
}
add_action( 'woocommerce_sidebar', 'auroria_wc_sidebar', 10 );

/**
 * Cart icon + count in the header, and the mini-cart drawer markup.
 */
function auroria_wc_cart_count_fragment( $fragments ) {
	ob_start();
	?>
	<span class="auroria-badge auroria-cart-count"><?php echo absint( WC()->cart->get_cart_contents_count() ); ?></span>
	<?php
	$fragments['.auroria-cart-count'] = ob_get_clean();
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'auroria_wc_cart_count_fragment' );

function auroria_wc_header_cart_icon() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}
	$count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
	?>
	<button type="button" class="auroria-icon-btn auroria-cart-toggle" aria-label="<?php esc_attr_e( 'Open cart', 'auroria' ); ?>">
		<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>
		<span class="auroria-badge auroria-cart-count"><?php echo absint( $count ); ?></span>
	</button>
	<?php
}

/**
 * Mini-cart drawer markup + overlay, injected once in the footer.
 */
function auroria_wc_mini_cart_drawer() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}
	?>
	<div class="auroria-mini-cart__overlay"></div>
	<div class="auroria-mini-cart" aria-label="<?php esc_attr_e( 'Shopping cart', 'auroria' ); ?>">
		<div class="auroria-mini-cart__head">
			<h3><?php esc_html_e( 'Your Cart', 'auroria' ); ?></h3>
			<button type="button" class="auroria-mini-cart-close" aria-label="<?php esc_attr_e( 'Close cart', 'auroria' ); ?>">&times;</button>
		</div>
		<?php the_widget( 'WC_Widget_Cart', array( 'title' => '' ) ); ?>
	</div>
	<?php
}
add_action( 'wp_footer', 'auroria_wc_mini_cart_drawer' );

/**
 * Trim WooCommerce's default result/order-by row markup class so it picks
 * up the theme's tag styling instead of default WP list styles.
 */
add_filter( 'woocommerce_show_page_title', '__return_true' );

/**
 * Product gallery: keep it tidy inside our rounded-card container.
 */
add_filter( 'woocommerce_gallery_image_size', function () {
	return 'auroria-card';
} );
