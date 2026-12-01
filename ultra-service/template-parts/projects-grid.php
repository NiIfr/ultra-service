<?php
/**
 * Featured projects for the front page.
 *
 * @package Ultra_Service
 */

$projects = ultra_service_get_projects( 6, true );

if ( ! $projects->have_posts() ) {
	return;
}
?>
<section class="section projects" id="projects">
	<div class="container">
		<h2 class="section-title"><?php echo esc_html( ultra_service_mod( 'projects_title' ) ); ?></h2>

		<div class="projects-grid">
			<?php
			while ( $projects->have_posts() ) :
				$projects->the_post();
				get_template_part( 'template-parts/project-card' );
			endwhile;
			?>
		</div>

		<p class="section-more">
			<a class="btn btn-outline" href="<?php echo esc_url( get_post_type_archive_link( 'ultra_project' ) ); ?>"><?php esc_html_e( 'مشاهده همه پروژه‌ها', 'ultra-service' ); ?></a>
		</p>
	</div>
</section>
<?php wp_reset_postdata(); ?>
