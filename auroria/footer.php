<?php
/**
 * The footer for the theme.
 *
 * @package Auroria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
	</div><!-- #content -->

	<footer id="colophon" class="auroria-footer">
		<div class="auroria-container">

			<?php if ( is_active_sidebar( 'footer-1' ) || is_active_sidebar( 'footer-2' ) || is_active_sidebar( 'footer-3' ) || is_active_sidebar( 'footer-4' ) ) : ?>
				<div class="auroria-footer__grid">
					<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
						<?php if ( is_active_sidebar( 'footer-' . $i ) ) : ?>
							<div class="auroria-footer__col">
								<?php dynamic_sidebar( 'footer-' . $i ); ?>
							</div>
						<?php endif; ?>
					<?php endfor; ?>
				</div>
			<?php endif; ?>

			<?php if ( has_nav_menu( 'footer' ) ) : ?>
				<nav class="auroria-footer__nav" aria-label="<?php esc_attr_e( 'Footer', 'auroria' ); ?>">
					<?php
					wp_nav_menu( array(
						'theme_location' => 'footer',
						'container'      => false,
						'depth'          => 1,
						'items_wrap'     => '<ul class="auroria-footer__menu">%3$s</ul>',
					) );
					?>
				</nav>
			<?php endif; ?>

			<div class="auroria-footer__bottom">
				<p class="auroria-footer__credit">
					<?php
					$footer_text = get_theme_mod( 'auroria_footer_text', __( 'Built with Auroria — add anything you like from here.', 'auroria' ) );
					echo wp_kses_post( $footer_text );
					?>
					&nbsp;&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>
				</p>
				<?php auroria_social_links(); ?>
			</div>

		</div>
	</footer>

</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
