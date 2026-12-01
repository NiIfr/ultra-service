<?php
/**
 * Front page template.
 *
 * @package Ultra_Service
 */

get_header();
?>

<main id="primary" class="site-main front-page">
	<?php get_template_part( 'template-parts/hero' ); ?>

	<?php
	if ( have_posts() ) {
		while ( have_posts() ) {
			the_post();
			if ( get_the_content() ) {
				?>
				<section class="section front-content">
					<div class="container entry-content">
						<?php the_content(); ?>
					</div>
				</section>
				<?php
			}
		}
	}
	?>

	<?php get_template_part( 'template-parts/services-grid' ); ?>
	<?php get_template_part( 'template-parts/projects-grid' ); ?>
	<?php get_template_part( 'template-parts/testimonials' ); ?>
	<?php get_template_part( 'template-parts/client-logos' ); ?>
	<?php get_template_part( 'template-parts/cta' ); ?>
</main>

<?php
get_footer();
