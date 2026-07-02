<?php
/**
 * The template for displaying all pages.
 *
 * @package Auroria
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main auroria-main auroria-container">
	<div class="auroria-layout <?php echo is_active_sidebar( 'sidebar-1' ) ? 'has-sidebar' : ''; ?>">

		<div class="auroria-content">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content/content-page' );

				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
			endwhile;
			?>
		</div>

		<?php get_sidebar(); ?>

	</div>
</main>

<?php
get_footer();
