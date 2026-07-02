<?php
/**
 * Homepage call-to-action band.
 *
 * @package Auroria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="auroria-section auroria-container">
	<div class="auroria-card auroria-glow-surface auroria-reveal" style="text-align:center;padding:clamp(2.5rem,6vw,4.5rem);">
		<span class="auroria-eyebrow"><?php esc_html_e( 'Get started', 'auroria' ); ?></span>
		<h2><?php esc_html_e( 'Ready to make it yours?', 'auroria' ); ?></h2>
		<p style="max-width:52ch;margin-inline:auto;">
			<?php esc_html_e( 'Everything on this page is a normal WordPress section — edit it from the Customizer, or replace this whole homepage with your own blocks.', 'auroria' ); ?>
		</p>
		<div class="auroria-hero__actions">
			<a href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>" class="auroria-btn auroria-btn--primary"><?php esc_html_e( 'Open Customizer', 'auroria' ); ?></a>
			<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=page' ) ); ?>" class="auroria-btn auroria-btn--ghost"><?php esc_html_e( 'Edit Pages', 'auroria' ); ?></a>
		</div>
	</div>
</section>
