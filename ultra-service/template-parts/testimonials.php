<?php
/**
 * Customer testimonials for the front page.
 *
 * @package Ultra_Service
 */

$args = wp_parse_args(
	isset( $args ) ? $args : array(),
	array(
		'title' => ultra_service_mod( 'testimonials_title' ),
		'count' => 6,
	)
);

$testimonials = ultra_service_get_testimonials( absint( $args['count'] ) );

if ( ! $testimonials->have_posts() ) {
	return;
}
?>
<section class="section testimonials" id="testimonials">
	<div class="container">
		<h2 class="section-title"><?php echo esc_html( $args['title'] ); ?></h2>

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
