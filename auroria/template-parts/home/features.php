<?php
/**
 * Homepage features grid. Edit the $features array below, or override it
 * from a child theme/functions.php with the `auroria_home_features` filter.
 *
 * @package Auroria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$features = apply_filters( 'auroria_home_features', array(
	array(
		'icon'  => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2 3 14h7l-1 8 10-12h-7l1-8Z"/></svg>',
		'title' => __( 'Fast by default', 'auroria' ),
		'text'  => __( 'No page-builder bloat — just clean markup and CSS that loads quickly.', 'auroria' ),
	),
	array(
		'icon'  => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M8 4v5"/></svg>',
		'title' => __( 'Fully editable', 'auroria' ),
		'text'  => __( 'Every section here is optional and works alongside the block editor — build the rest of your homepage with any block.', 'auroria' ),
	),
	array(
		'icon'  => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2 2 7l10 5 10-5-10-5Z"/><path d="M2 17l10 5 10-5M2 12l10 5 10-5"/></svg>',
		'title' => __( 'WooCommerce ready', 'auroria' ),
		'text'  => __( 'Product grids, cart drawer, checkout and account pages are styled out of the box.', 'auroria' ),
	),
	array(
		'icon'  => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 7H5a2 2 0 0 1 0-4h13v4"/><path d="M3 7v11a2 2 0 0 0 2 2h16v-6"/><circle cx="17" cy="13" r="1.5"/></svg>',
		'title' => __( 'Wallet compatible', 'auroria' ),
		'text'  => __( 'Detects popular WooCommerce wallet plugins and shows the balance in the header and account page.', 'auroria' ),
	),
) );

if ( empty( $features ) ) {
	return;
}
?>
<section id="auroria-features" class="auroria-section auroria-container">
	<div class="auroria-section__head auroria-reveal">
		<span class="auroria-eyebrow"><?php esc_html_e( 'Why this theme', 'auroria' ); ?></span>
		<h2><?php esc_html_e( 'Everything you need, nothing you don\'t', 'auroria' ); ?></h2>
	</div>

	<div class="auroria-grid">
		<?php foreach ( $features as $i => $feature ) : ?>
			<div class="auroria-card auroria-tilt auroria-reveal delay-<?php echo esc_attr( ( $i % 4 ) + 1 ); ?>">
				<div class="auroria-card__icon"><?php echo $feature['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<h3><?php echo esc_html( $feature['title'] ); ?></h3>
				<p><?php echo esc_html( $feature['text'] ); ?></p>
			</div>
		<?php endforeach; ?>
	</div>
</section>
