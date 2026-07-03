<?php
/**
 * Homepage featured products (WooCommerce). No-ops safely if WooCommerce
 * is not active or there are no products yet.
 *
 * @package Auroria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

$products = wc_get_products( array(
	'status'  => 'publish',
	'limit'   => 8,
	'orderby' => 'date',
	'order'   => 'DESC',
) );

if ( empty( $products ) ) {
	return;
}
?>
<section class="auroria-section auroria-container">
	<div class="auroria-section__head auroria-reveal">
		<span class="auroria-eyebrow"><?php esc_html_e( 'Shop', 'auroria' ); ?></span>
		<h2><?php esc_html_e( 'Featured products', 'auroria' ); ?></h2>
	</div>

	<ul class="products columns-4 auroria-reveal">
		<?php
		foreach ( $products as $product ) {
			$post_object = get_post( $product->get_id() );
			setup_postdata( $GLOBALS['post'] =& $post_object ); // phpcs:ignore WordPress.Variables.GlobalVariables.OverrideProhibited, Squiz.PHP.DisallowMultipleAssignments.Found
			wc_get_template_part( 'content', 'product' );
		}
		wp_reset_postdata();
		?>
	</ul>

	<p style="text-align:center;margin-top:2.5rem;">
		<a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>" class="auroria-btn auroria-btn--ghost">
			<?php esc_html_e( 'View all products', 'auroria' ); ?>
		</a>
	</p>
</section>
