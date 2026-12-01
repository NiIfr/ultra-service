<?php
/**
 * Search results template.
 *
 * @package Ultra_Service
 */

get_header();
?>

<main id="primary" class="site-main">
<?php if ( ! ultra_service_elementor_location( 'archive' ) ) : ?>
	<div class="container section">
		<header class="page-header">
			<h1 class="page-title">
				<?php
				/* translators: %s: search query. */
				printf( esc_html__( 'نتایج جستجو برای: %s', 'ultra-service' ), '<span>' . esc_html( get_search_query() ) . '</span>' );
				?>
			</h1>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="posts-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content', get_post_type() );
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
