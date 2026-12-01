<?php
/**
 * Generic archive template (categories, tags, dates, authors).
 *
 * @package Ultra_Service
 */

get_header();
?>

<main id="primary" class="site-main">
<?php if ( ! ultra_service_elementor_location( 'archive' ) ) : ?>
	<div class="container section">
		<header class="page-header">
			<?php the_archive_title( '<h1 class="page-title">', '</h1>' ); ?>
			<?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="posts-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content' );
				endwhile;
				?>
			</div>

			<?php ultra_service_pagination(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</div>
<?php endif; ?>
</main>

<?php
get_footer();
