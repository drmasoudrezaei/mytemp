<?php
/**
 * The sidebar containing the main widget area.
 *
 * @package Auroria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>
<aside id="secondary" class="widget-area auroria-sidebar" aria-label="<?php esc_attr_e( 'Blog sidebar', 'auroria' ); ?>">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
