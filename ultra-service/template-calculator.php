<?php
/**
 * Template Name: محاسبه قیمت
 * Template Post Type: page
 *
 * Full-width page that renders the WebLabs calculator hero, the untouched
 * UltraFact price calculator integration, payment gateways and FAQ.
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
						<?php elseif ( current_user_can( 'manage_options' ) ) : ?>
							<p class="notice-inline">
								<?php esc_html_e( 'ماشین‌حساب فعال نیست. افزونه «اولترا فکت» را فعال کنید و گزینه ماشین‌حساب را در بخش سفارشی‌سازی روشن بگذارید.', 'ultra-service' ); ?>
							</p>
						<?php else : ?>
							<p class="notice-inline">
								<?php esc_html_e( 'سیستم فاکتورساز آنلاین در حال به‌روزرسانی است. برای استعلام فوری قیمت از فرم مشاوره یا سفارش آنلاین استفاده کنید.', 'ultra-service' ); ?>
							</p>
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
