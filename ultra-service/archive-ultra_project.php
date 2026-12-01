<?php
/**
 * Project / portfolio archive with category filter links.
 *
 * @package Ultra_Service
 */

get_header();

$categories = get_terms(
	array(
		'taxonomy'   => 'ultra_project_cat',
		'hide_empty' => true,
	)
);
$current    = is_tax( 'ultra_project_cat' ) ? get_queried_object_id() : 0;
?>

<main id="primary" class="site-main">
	<div class="container section">
		<header class="page-header">
			<h1 class="page-title">
				<?php echo esc_html( is_tax() ? single_term_title( '', false ) : __( 'پروژه‌ها و نمونه‌کارها', 'ultra-service' ) ); ?>
			</h1>
			<?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
		</header>

		<?php if ( ! is_wp_error( $categories ) && $categories ) : ?>
			<nav class="project-filter" aria-label="<?php esc_attr_e( 'دسته‌بندی پروژه‌ها', 'ultra-service' ); ?>">
				<a href="<?php echo esc_url( get_post_type_archive_link( 'ultra_project' ) ); ?>"<?php echo $current ? '' : ' aria-current="page"'; ?>><?php esc_html_e( 'همه', 'ultra-service' ); ?></a>
				<?php foreach ( $categories as $category ) : ?>
					<a href="<?php echo esc_url( get_term_link( $category ) ); ?>"<?php echo $current === (int) $category->term_id ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $category->name ); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<div class="projects-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/project-card' );
				endwhile;
				?>
			</div>

			<?php ultra_service_pagination(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
