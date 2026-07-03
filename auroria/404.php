<?php
/**
 * The template for displaying 404 pages (not found).
 *
 * @package Auroria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main auroria-main auroria-container">
	<section class="auroria-card auroria-reveal" style="max-width:640px;margin-inline:auto;text-align:center;">
		<span class="auroria-eyebrow">404</span>
		<h1><?php esc_html_e( 'This page took a wrong turn', 'auroria' ); ?></h1>
		<p><?php esc_html_e( 'The page you were looking for doesn\'t exist. Try searching for what you need, or head back home.', 'auroria' ); ?></p>
		<?php get_search_form(); ?>
		<p style="margin-top:1.5rem;">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="auroria-btn auroria-btn--primary"><?php esc_html_e( 'Back to Home', 'auroria' ); ?></a>
		</p>
	</section>
</main>

<?php
get_footer();
