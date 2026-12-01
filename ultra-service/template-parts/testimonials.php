<?php
/**
 * Customer testimonials for the front page.
 *
 * @package Ultra_Service
 */

$testimonials = ultra_service_get_testimonials( 6 );

if ( ! $testimonials->have_posts() ) {
	return;
}
?>
<section class="section testimonials" id="testimonials">
	<div class="container">
		<h2 class="section-title"><?php echo esc_html( ultra_service_mod( 'testimonials_title' ) ); ?></h2>

		<div class="testimonials-grid">
			<?php
			while ( $testimonials->have_posts() ) :
				$testimonials->the_post();
				get_template_part( 'template-parts/testimonial-card' );
			endwhile;
			?>
		</div>
	</div>
</section>
<?php wp_reset_postdata(); ?>
