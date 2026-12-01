<?php
/**
 * Template Name: المنتور · تمام‌عرض (با هدر و فوتر)
 * Template Post Type: page
 *
 * Header and footer around unconstrained content, for landing pages built
 * with Elementor.
 *
 * @package Ultra_Service
 */

get_header();
?>

<main id="primary" class="site-main site-main-full">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>
</main>

<?php
get_footer();
