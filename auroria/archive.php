<?php
/**
 * The template for displaying archive pages.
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
					<span class="auroria-eyebrow"><?php esc_html_e( 'Archive', 'auroria' ); ?></span>
					<h1 class="page-title"><?php the_archive_title(); ?></h1>
					<?php auroria_the_archive_description(); ?>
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
