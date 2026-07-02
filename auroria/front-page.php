<?php
/**
 * The homepage template.
 *
 * If the static front page assigned in Settings > Reading already has
 * content (i.e. you built it with the block editor), that content is shown
 * as-is — full freedom to add any block/element you want. Otherwise Auroria
 * renders its ready-made, toggleable sections (see Customize > Auroria
 * Theme Options > Homepage Sections).
 *
 * @package Auroria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$front_page_id   = (int) get_option( 'page_on_front' );
$has_authored_content = false;

if ( $front_page_id ) {
	$front_page = get_post( $front_page_id );
	$has_authored_content = $front_page && trim( wp_strip_all_tags( $front_page->post_content ) ) !== '';
}
?>

<main id="primary" class="site-main">

	<?php if ( $has_authored_content ) : ?>

		<div class="auroria-main auroria-container">
			<?php
			while ( have_posts() ) :
				the_post();
				the_content();
			endwhile;
			?>
		</div>

	<?php else : ?>

		<?php if ( get_theme_mod( 'auroria_show_hero', true ) ) : ?>
			<?php get_template_part( 'template-parts/home/hero' ); ?>
		<?php endif; ?>

		<?php if ( get_theme_mod( 'auroria_show_marquee', true ) ) : ?>
			<?php get_template_part( 'template-parts/home/marquee' ); ?>
		<?php endif; ?>

		<?php if ( get_theme_mod( 'auroria_show_features', true ) ) : ?>
			<?php get_template_part( 'template-parts/home/features' ); ?>
		<?php endif; ?>

		<?php if ( get_theme_mod( 'auroria_show_products', true ) ) : ?>
			<?php get_template_part( 'template-parts/home/products' ); ?>
		<?php endif; ?>

		<?php if ( get_theme_mod( 'auroria_show_cta', true ) ) : ?>
			<?php get_template_part( 'template-parts/home/cta' ); ?>
		<?php endif; ?>

		<?php if ( get_theme_mod( 'auroria_show_widgets', true ) && is_active_sidebar( 'home-extra' ) ) : ?>
			<section class="auroria-section auroria-container">
				<div class="auroria-grid">
					<?php dynamic_sidebar( 'home-extra' ); ?>
				</div>
			</section>
		<?php endif; ?>

	<?php endif; ?>

</main>

<?php
get_footer();
