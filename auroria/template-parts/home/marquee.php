<?php
/**
 * Scrolling marquee strip. Edit the $items array or override with the
 * `auroria_home_marquee_items` filter (e.g. to pull brand logos instead).
 *
 * @package Auroria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$items = apply_filters( 'auroria_home_marquee_items', array(
	__( 'Free shipping over $50', 'auroria' ),
	__( 'Secure checkout', 'auroria' ),
	__( '24/7 support', 'auroria' ),
	__( 'Easy returns', 'auroria' ),
	__( 'Wallet top-ups anytime', 'auroria' ),
) );

if ( empty( $items ) ) {
	return;
}
?>
<div class="auroria-marquee auroria-container" aria-hidden="true">
	<div class="auroria-marquee__track">
		<?php
		$loop = array_merge( $items, $items );
		foreach ( $loop as $item ) :
			?>
			<span class="auroria-tag"><?php echo esc_html( $item ); ?></span>
		<?php endforeach; ?>
	</div>
</div>
