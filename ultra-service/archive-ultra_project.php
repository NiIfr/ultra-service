<?php
/**
 * Project / portfolio archive template.
 *
 * Honors Elementor Theme Builder archive location when configured; otherwise
 * renders the four WebLabs projects sections with live `ultra_project` posts
 * and `ultra_project_cat` filters when available.
 *
 * @package Ultra_Service
 */

get_header();
?>

<main id="primary" class="site-main page-projects">
<?php if ( ! ultra_service_elementor_location( 'archive' ) ) : ?>
	<?php
	$sections = array( 'hero', 'case', 'showcase', 'cta' );
	foreach ( $sections as $section ) {
		get_template_part( 'template-parts/pages/projects/' . $section );
	}
	?>
<?php endif; ?>
</main>

<?php
get_footer();
