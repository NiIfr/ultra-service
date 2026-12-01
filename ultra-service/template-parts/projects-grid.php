<?php
/**
 * Featured projects for the front page.
 *
 * @package Ultra_Service
 */

$args = wp_parse_args(
	isset( $args ) ? $args : array(),
	array(
		'title'        => ultra_service_mod( 'projects_title' ),
		'count'        => 6,
		'samples_only' => true,
		'show_more'    => true,
	)
);

$projects = ultra_service_get_projects( absint( $args['count'] ), (bool) $args['samples_only'] );

if ( ! $projects->have_posts() ) {
	return;
}
?>
<section class="section projects" id="projects">
	<div class="container">
		<h2 class="section-title"><?php echo esc_html( $args['title'] ); ?></h2>

		<div class="projects-grid">
			<?php
			while ( $projects->have_posts() ) :
				$projects->the_post();
				get_template_part( 'template-parts/project-card' );
			endwhile;
			?>
		</div>

		<?php if ( $args['show_more'] ) : ?>
		<p class="section-more">
			<a class="btn btn-outline" href="<?php echo esc_url( get_post_type_archive_link( 'ultra_project' ) ); ?>"><?php esc_html_e( 'مشاهده همه پروژه‌ها', 'ultra-service' ); ?></a>
		</p>
		<?php endif; ?>
	</div>
</section>
<?php wp_reset_postdata(); ?>
