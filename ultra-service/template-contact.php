<?php
/**
 * Template Name: تماس و مشاوره
 * Template Post Type: page
 *
 * Renders the WebLabs contact & consultation sections (reusing the hardened
 * consult handler in `inc/home/consult.php`), or Elementor content when built
 * with Elementor.
 *
 * @package Ultra_Service
 */

get_header();
?>

<main id="primary" class="site-main page-contact">
	<?php
	if ( ultra_service_is_elementor_page() ) {
		while ( have_posts() ) {
			the_post();
			the_content();
		}
	} else {
		get_template_part( 'template-parts/pages/contact/hero' );
		get_template_part( 'template-parts/pages/contact/main' );
		get_template_part( 'template-parts/pages/contact/faq' );
	}
	?>
</main>

<?php
get_footer();
