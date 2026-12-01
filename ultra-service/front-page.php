<?php
/**
 * Front page template.
 *
 * When the static front page is built in Elementor, its Elementor widgets
 * render directly. Otherwise the default ten homepage sections render using
 * the shared template parts.
 *
 * @package Ultra_Service
 */

get_header();

$elementor_built = false;
if ( is_singular() && class_exists( '\Elementor\Plugin' ) ) {
	$doc = \Elementor\Plugin::$instance->documents->get( get_the_ID() );
	if ( $doc && $doc->is_built_with_elementor() ) {
		$elementor_built = true;
	}
}
?>

<main id="primary" class="site-main front-page">
	<?php
	if ( $elementor_built ) {
		while ( have_posts() ) {
			the_post();
			the_content();
		}
	} else {
		$sections = array(
			'hero',
			'brands',
			'services',
			'projects',
			'why',
			'pricing',
			'promo',
			'testimonials',
			'blog',
			'consult',
		);

		foreach ( $sections as $section ) {
			get_template_part( 'template-parts/home/' . $section );
		}
	}
	?>
</main>

<?php
get_footer();
