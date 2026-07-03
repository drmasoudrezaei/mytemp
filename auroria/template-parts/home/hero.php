<?php
/**
 * Homepage hero section — fully editable from Appearance > Customize >
 * Auroria Theme Options > Homepage Hero.
 *
 * @package Auroria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$eyebrow   = get_theme_mod( 'auroria_hero_eyebrow', __( 'Welcome', 'auroria' ) );
$title     = get_theme_mod( 'auroria_hero_title', __( 'Design that moves with you', 'auroria' ) );
$highlight = get_theme_mod( 'auroria_hero_highlight', __( 'moves with you', 'auroria' ) );
$subtitle  = get_theme_mod( 'auroria_hero_subtitle', '' );

$title_html = esc_html( $title );
if ( $highlight && false !== strpos( $title, $highlight ) ) {
	$title_html = str_replace(
		esc_html( $highlight ),
		'<span class="is-gradient auroria-gradient-text-anim">' . esc_html( $highlight ) . '</span>',
		$title_html
	);
}

$btn1_text = get_theme_mod( 'auroria_hero_btn_primary_text', __( 'Shop Now', 'auroria' ) );
$btn1_url  = get_theme_mod( 'auroria_hero_btn_primary_url', '' );
$btn2_text = get_theme_mod( 'auroria_hero_btn_secondary_text', __( 'Learn More', 'auroria' ) );
$btn2_url  = get_theme_mod( 'auroria_hero_btn_secondary_url', '' );

if ( ! $btn1_url && class_exists( 'WooCommerce' ) ) {
	$btn1_url = get_permalink( wc_get_page_id( 'shop' ) );
}
if ( ! $btn2_url ) {
	$btn2_url = '#auroria-features';
}
?>
<section class="auroria-hero auroria-container">
	<?php if ( $eyebrow ) : ?>
		<span class="auroria-hero__eyebrow auroria-reveal">
			<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l2.4 7.4H22l-6 4.4 2.3 7.2L12 16.9l-6.3 4.1L8 13.8l-6-4.4h7.6z"/></svg>
			<?php echo esc_html( $eyebrow ); ?>
		</span>
	<?php endif; ?>

	<h1 class="auroria-reveal"><?php echo wp_kses_post( $title_html ); ?></h1>

	<?php if ( $subtitle ) : ?>
		<p class="auroria-hero__subtitle auroria-reveal"><?php echo esc_html( $subtitle ); ?></p>
	<?php endif; ?>

	<div class="auroria-hero__actions auroria-reveal">
		<?php if ( $btn1_text ) : ?>
			<a href="<?php echo esc_url( $btn1_url ); ?>" class="auroria-btn auroria-btn--primary"><?php echo esc_html( $btn1_text ); ?></a>
		<?php endif; ?>
		<?php if ( $btn2_text ) : ?>
			<a href="<?php echo esc_url( $btn2_url ); ?>" class="auroria-btn auroria-btn--ghost"><?php echo esc_html( $btn2_text ); ?></a>
		<?php endif; ?>
	</div>
</section>
