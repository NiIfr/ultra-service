<?php
/**
 * Template Name: سفارش طراحی سایت
 * Template Post Type: page
 *
 * Renders the WebLabs order landing page sections (or Elementor content when
 * the page is built with Elementor).
 *
 * @package Ultra_Service
 */

get_header();
?>

<main id="primary" class="site-main page-order">
	<?php
	if ( ultra_service_is_elementor_page() ) {
		while ( have_posts() ) {
			the_post();
			the_content();
		}
	} else {
		get_template_part( 'template-parts/pages/order/hero' );
		get_template_part( 'template-parts/pages/order/types' );
		get_template_part( 'template-parts/home/pricing' );
		get_template_part( 'template-parts/pages/order/compare' );
		get_template_part( 'template-parts/pages/order/guarantees' );
		get_template_part( 'template-parts/pages/order/form' );
		get_template_part( 'template-parts/pages/order/faq' );
	}
	?>
</main>

<?php
get_footer();
