<?php
/**
 * Knowledge base archive template.
 *
 * Honors Elementor Theme Builder archive location when configured; otherwise
 * renders the WebLabs documentation hero, categories/sidebar layout and CTA.
 *
 * @package Ultra_Service
 */

get_header();
?>

<main id="primary" class="site-main docs-home page-docs">
<?php if ( ! ultra_service_elementor_location( 'archive' ) ) : ?>
	<?php
	$sections = array( 'hero', 'categories', 'cta' );
	foreach ( $sections as $section ) {
		get_template_part( 'template-parts/pages/docs/' . $section );
	}
	?>
<?php endif; ?>
</main>

<?php
get_footer();
