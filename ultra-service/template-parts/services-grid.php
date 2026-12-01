<?php
/**
 * Grid of service cards for the front page.
 *
 * @package Ultra_Service
 */

$args = wp_parse_args(
	isset( $args ) ? $args : array(),
	array(
		'title'     => ultra_service_mod( 'services_title' ),
		'count'     => 6,
		'show_more' => true,
	)
);

$services = ultra_service_get_services( absint( $args['count'] ) );

if ( ! $services->have_posts() ) {
	return;
}
?>
<section class="section services" id="services">
	<div class="container">
		<h2 class="section-title"><?php echo esc_html( $args['title'] ); ?></h2>

		<div class="services-grid">
			<?php
			while ( $services->have_posts() ) :
				$services->the_post();
				get_template_part( 'template-parts/service-card' );
			endwhile;
			?>
		</div>

		<?php if ( $args['show_more'] ) : ?>
		<p class="section-more">
			<a class="btn btn-outline" href="<?php echo esc_url( get_post_type_archive_link( 'service' ) ); ?>"><?php esc_html_e( 'مشاهده همه خدمات', 'ultra-service' ); ?></a>
		</p>
		<?php endif; ?>
	</div>
</section>
<?php wp_reset_postdata(); ?>
