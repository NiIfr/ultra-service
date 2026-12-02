<?php
/**
 * Template Name: محاسبه قیمت
 * Template Post Type: page
 *
 * Primary «سایت خودت رو بساز» destination. Renders the calculator hero, the
 * public UltraFact shortcode via ultra_service_render_calculator(), then
 * gateways/FAQ. Editable page content and Elementor builds are preserved.
 *
 * @package Ultra_Service
 */

get_header();
?>

<main id="primary" class="site-main page-calculator">
	<?php
	if ( ultra_service_is_elementor_page() ) {
		while ( have_posts() ) {
			the_post();
			the_content();
		}
	} else {
		get_template_part( 'template-parts/pages/calculator/hero' );

		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class( 'section calculator-page' ); ?> id="calculator-app">
				<div class="container">
					<?php if ( get_the_content() ) : ?>
						<div class="entry-content calculator-intro">
							<?php the_content(); ?>
						</div>
					<?php endif; ?>

					<div class="us-calc-shell">
						<?php if ( ultra_service_calculator_enabled() ) : ?>
							<?php echo ultra_service_render_calculator(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- plugin shortcode output. ?>
						<?php else : ?>
							<?php echo ultra_service_calculator_unavailable_notice(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
						<?php endif; ?>
					</div>
				</div>
			</article>
			<?php
		endwhile;

		get_template_part( 'template-parts/pages/calculator/gateways' );
		get_template_part( 'template-parts/pages/calculator/faq' );
		get_template_part( 'template-parts/pages/calculator/cta' );
	}
	?>
</main>

<?php
get_footer();
