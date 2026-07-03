<?php
/**
 * The template for displaying search results.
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
			<?php if ( have_posts() ) : ?>

				<header class="page-header auroria-reveal">
					<h1 class="page-title">
						<?php
						/* translators: %s: search query. */
						printf( esc_html__( 'Search Results for: %s', 'auroria' ), '<span>' . get_search_query() . '</span>' );
						?>
					</h1>
				</header>

				<div class="auroria-grid">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content/content', get_post_type() );
					endwhile;
					?>
				</div>

				<?php auroria_pagination(); ?>

			<?php else : ?>
				<?php get_template_part( 'template-parts/content/content', 'none' ); ?>
			<?php endif; ?>
		</div>

		<?php get_sidebar(); ?>

	</div>
</main>

<?php
get_footer();
