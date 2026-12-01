<?php
/**
 * Template Name: محاسبه قیمت
 * Template Post Type: page
 *
 * Full-width page that renders the UltraFact price calculator.
 *
 * @package Ultra_Service
 */

get_header();
?>

<main id="primary" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'section calculator-page' ); ?>>
			<div class="container">
				<header class="entry-header calculator-header">
					<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
				</header>

				<?php if ( get_the_content() ) : ?>
					<div class="entry-content calculator-intro">
						<?php the_content(); ?>
					</div>
				<?php endif; ?>

				<?php if ( ultra_service_calculator_enabled() ) : ?>
					<?php echo ultra_service_render_calculator(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- plugin shortcode output. ?>
				<?php elseif ( current_user_can( 'manage_options' ) ) : ?>
					<p class="notice-inline">
						<?php esc_html_e( 'ماشین‌حساب فعال نیست. افزونه «اولترا فکت» را فعال کنید و گزینه ماشین‌حساب را در بخش سفارشی‌سازی روشن بگذارید.', 'ultra-service' ); ?>
					</p>
				<?php endif; ?>
			</div>
		</article>
		<?php
	endwhile;
	?>
</main>

<?php
get_footer();
