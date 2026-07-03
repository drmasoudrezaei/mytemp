<?php
/**
 * Template part for displaying posts.
 *
 * @package Auroria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'auroria-reveal' ); ?>>

	<?php if ( has_post_thumbnail() && ! is_singular() ) : ?>
		<a href="<?php the_permalink(); ?>" class="auroria-post-thumb">
			<?php the_post_thumbnail( 'auroria-card' ); ?>
		</a>
	<?php endif; ?>

	<header class="entry-header">
		<?php
		if ( is_singular() ) {
			the_title( '<h1 class="entry-title">', '</h1>' );
		} else {
			the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
		}
		?>
		<div class="auroria-entry-meta">
			<?php auroria_posted_on(); ?>
			<?php auroria_posted_by(); ?>
		</div>
	</header>

	<?php if ( has_post_thumbnail() && is_singular() ) : ?>
		<div class="auroria-post-thumb">
			<?php the_post_thumbnail( 'auroria-wide' ); ?>
		</div>
	<?php endif; ?>

	<div class="entry-content">
		<?php
		if ( is_singular() ) {
			the_content();
			wp_link_pages( array(
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'auroria' ),
				'after'  => '</div>',
			) );
		} else {
			the_excerpt();
		}
		?>
	</div>

	<footer class="entry-footer">
		<?php auroria_entry_footer(); ?>
	</footer>

</article>
