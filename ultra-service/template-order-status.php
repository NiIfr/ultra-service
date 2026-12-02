<?php
/**
 * Template Name: پیگیری سفارش
 * Template Post Type: page
 *
 * Public order-link page. Renders CalcWeb's [ultrafact_order] output (or a
 * safe consult fallback when the plugin/shortcode is unavailable). Preserves
 * editable page content and Elementor builds.
 *
 * @package Ultra_Service
 */

get_header();
?>

<main id="primary" class="site-main page-order-status">
	<?php
	if ( ultra_service_is_elementor_page() ) {
		while ( have_posts() ) {
			the_post();
			the_content();
		}
	} else {
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class( 'section order-status-page' ); ?> id="order-status">
				<div class="container">
					<?php if ( get_the_content() ) : ?>
						<div class="entry-content order-status-intro">
							<?php the_content(); ?>
						</div>
					<?php else : ?>
						<header class="home-heading">
							<p class="home-eyebrow"><span class="home-dot" aria-hidden="true"></span><?php esc_html_e( 'لینک اختصاصی سفارش وب‌لبز', 'ultra-service' ); ?></p>
							<h1 class="home-title"><?php the_title(); ?></h1>
							<p class="home-lead"><?php esc_html_e( 'وضعیت پیش‌فاکتور، پرداخت، بیعانه، مانده و دانلود مدارک از همین صفحه در دسترس است.', 'ultra-service' ); ?></p>
						</header>
					<?php endif; ?>

					<div class="us-order-shell">
						<?php echo ultra_service_render_order_link(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- plugin/theme safe HTML. ?>
					</div>
				</div>
			</article>
			<?php
		endwhile;
	}
	?>
</main>

<?php
get_footer();
