<?php
/**
 * Default page template.
 *
 * @package Ultra_Service
 */

get_header();
?>

<main id="primary" class="site-main">
<?php if ( ! ultra_service_elementor_location( 'single' ) ) : ?>
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'section' ); ?>>
			<div class="container narrow">
				<header class="entry-header">
					<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
				</header>

				<div class="entry-content">
					<?php the_content(); ?>
				</div>
			</div>
		</article>
		<?php
	endwhile;
	?>
<?php endif; ?>
</main>

<?php
get_footer();
