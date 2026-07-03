<?php
/**
 * Functions which enhance the theme by hooking into WordPress.
 *
 * @package Auroria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add a class of no-sidebar when there is no sidebar present, and
 * hero/motion helper classes used by the CSS.
 */
function auroria_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">' . "\n", esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'auroria_pingback_header' );

/**
 * Excerpt length & "read more" marker.
 */
function auroria_excerpt_length( $length ) {
	return is_admin() ? $length : 30;
}
add_filter( 'excerpt_length', 'auroria_excerpt_length' );

function auroria_excerpt_more( $more ) {
	return is_admin() ? $more : '&hellip;';
}
add_filter( 'excerpt_more', 'auroria_excerpt_more' );

/**
 * Styled numeric pagination wrapper used by index/archive/search templates.
 */
function auroria_pagination() {
	the_posts_pagination( array(
		'mid_size'  => 2,
		'prev_text' => is_rtl() ? '&rarr;' : '&larr;',
		'next_text' => is_rtl() ? '&larr;' : '&rarr;',
		'class'     => 'auroria-pagination',
	) );
}

/**
 * Comment callback used by comments.php / wp_list_comments().
 */
function auroria_comment_callback( $comment, $args, $depth ) {
	$tag = ( 'div' === $args['style'] ) ? 'div' : 'li';
	?>
	<<?php echo esc_html( $tag ); ?> id="comment-<?php comment_ID(); ?>" <?php comment_class( empty( $args['has_children'] ) ? '' : 'parent' ); ?>>
	<article id="div-comment-<?php comment_ID(); ?>" class="comment-body">
		<footer class="comment-meta">
			<div class="comment-author vcard">
				<?php if ( 0 !== $args['avatar_size'] ) { echo get_avatar( $comment, $args['avatar_size'] ); } ?>
				<b class="fn"><?php echo get_comment_author_link(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></b>
			</div>
			<div class="comment-metadata">
				<a href="<?php echo esc_url( get_comment_link( $comment, $args ) ); ?>">
					<?php printf( '%1$s at %2$s', get_comment_date( '', $comment ), get_comment_time() ); ?>
				</a>
				<?php edit_comment_link( __( 'Edit', 'auroria' ), ' <span class="edit-link">', '</span>' ); ?>
			</div>
			<?php if ( '0' === $comment->comment_approved ) : ?>
				<p class="comment-awaiting-moderation"><?php esc_html_e( 'Your comment is awaiting moderation.', 'auroria' ); ?></p>
			<?php endif; ?>
		</footer>
		<div class="comment-content">
			<?php comment_text(); ?>
		</div>
		<?php
		comment_reply_link(
			array_merge(
				$args,
				array(
					'add_below' => 'div-comment',
					'depth'     => $depth,
					'max_depth' => $args['max_depth'],
					'before'    => '<div class="reply">',
					'after'     => '</div>',
				)
			)
		);
		?>
	</article>
	<?php
}

/**
 * theme.json is not used (classic theme) but we mirror its widths so
 * wide/full aligned Gutenberg blocks look correct with our container.
 */
function auroria_block_alignment_css() {
	?>
	<style id="auroria-block-alignment">
		.alignwide{ max-width:calc(var(--auroria-container) + 4rem); margin-inline:auto; }
		.alignfull{ width:100vw; margin-inline-start:50%; transform:translateX(-50%); max-width:none; }
	</style>
	<?php
}
add_action( 'wp_head', 'auroria_block_alignment_css' );

/**
 * Register block patterns so users have ready-made sections to drop onto
 * any page from the block inserter (Patterns tab).
 */
function auroria_register_block_patterns() {
	if ( ! function_exists( 'register_block_pattern_category' ) ) {
		return;
	}

	register_block_pattern_category( 'auroria', array( 'label' => __( 'Auroria', 'auroria' ) ) );

	register_block_pattern(
		'auroria/cta-banner',
		array(
			'title'       => __( 'Auroria: Call to action banner', 'auroria' ),
			'description' => __( 'A gradient call-to-action band with a heading, text and button.', 'auroria' ),
			'categories'  => array( 'auroria' ),
			'content'     => '<!-- wp:group {"className":"auroria-card auroria-glow-surface","style":{"spacing":{"padding":{"top":"3rem","bottom":"3rem","left":"3rem","right":"3rem"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group auroria-card auroria-glow-surface" style="padding-top:3rem;padding-right:3rem;padding-bottom:3rem;padding-left:3rem">
<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">' . esc_html__( 'Ready to get started?', 'auroria' ) . '</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">' . esc_html__( 'Add your own pitch here — this block is a normal Group block, style it however you like.', 'auroria' ) . '</p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"auroria-btn auroria-btn--primary"} -->
<div class="wp-block-button auroria-btn auroria-btn--primary"><a class="wp-block-button__link wp-element-button">' . esc_html__( 'Get Started', 'auroria' ) . '</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->',
		)
	);
}
add_action( 'init', 'auroria_register_block_patterns' );
