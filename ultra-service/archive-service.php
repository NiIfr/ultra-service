<?php
/**
 * Archive template for the services custom post type.
 *
 * Honors Elementor Theme Builder archive location when configured; otherwise
 * renders the six WebLabs services sections (with live service posts when any exist).
 *
 * @package Ultra_Service
 */

get_header();
?>

<main id="primary" class="site-main page-services">
<?php if ( ! ultra_service_elementor_location( 'archive' ) ) : ?>
	<?php
	$sections = array( 'hero', 'catalog', 'process', 'stack', 'faq', 'cta' );
	foreach ( $sections as $section ) {
		get_template_part( 'template-parts/pages/services/' . $section );
	}
	?>
<?php endif; ?>
</main>

<?php
get_footer();
