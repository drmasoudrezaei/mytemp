<?php
/**
 * The header for the theme.
 *
 * @package Auroria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html lang="<?php echo esc_attr( str_replace( '_', '-', get_bloginfo( 'language' ) ) ); ?>" dir="<?php echo auroria_is_rtl() ? 'rtl' : 'ltr'; ?>">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'auroria' ); ?></a>

<div class="auroria-bg" aria-hidden="true">
	<span class="auroria-blob auroria-blob--1"></span>
	<span class="auroria-blob auroria-blob--2"></span>
	<span class="auroria-blob auroria-blob--3"></span>
	<span class="auroria-grain"></span>
</div>

<div id="page" class="auroria-site">

	<header id="masthead" class="auroria-header">
		<div class="auroria-container auroria-header__inner">

			<div class="auroria-branding">
				<?php
				if ( has_custom_logo() ) {
					the_custom_logo();
				} else {
					?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
						<span class="auroria-branding__name"><?php bloginfo( 'name' ); ?></span>
						<?php $tagline = get_bloginfo( 'description', 'display' ); ?>
						<?php if ( $tagline ) : ?>
							<span class="auroria-branding__tagline"><?php echo esc_html( $tagline ); ?></span>
						<?php endif; ?>
					</a>
					<?php
				}
				?>
			</div>

			<nav id="site-navigation" class="auroria-nav" aria-label="<?php esc_attr_e( 'Primary', 'auroria' ); ?>">
				<?php
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'fallback_cb'    => false,
					'items_wrap'     => '<ul id="primary-menu">%3$s</ul>',
				) );
				?>
			</nav>

			<div class="auroria-header__actions">
				<?php auroria_language_switcher(); ?>

				<button type="button" class="auroria-icon-btn" data-auroria-theme-toggle aria-label="<?php esc_attr_e( 'Toggle dark mode', 'auroria' ); ?>">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3 7 7 0 0 0 21 12.8Z"/></svg>
				</button>

				<?php if ( class_exists( 'WooCommerce' ) ) : ?>
					<?php auroria_render_header_wallet_pill(); ?>
					<?php auroria_wc_header_cart_icon(); ?>
				<?php endif; ?>

				<button type="button" class="auroria-mobile-toggle" aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'auroria' ); ?>" aria-expanded="false">
					<span></span><span></span><span></span>
				</button>
			</div>

		</div>
	</header>

	<div id="content" class="site-content">
