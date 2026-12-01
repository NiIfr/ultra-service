<?php
/**
 * Template Name: المنتور · بوم خالی (بدون هدر و فوتر)
 * Template Post Type: page
 *
 * A blank canvas for landing pages that bring their own header and footer.
 *
 * @package Ultra_Service
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class( 'template-canvas' ); ?>>
<?php wp_body_open(); ?>
<main id="primary" class="site-main site-main-full">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>
</main>
<?php wp_footer(); ?>
</body>
</html>
