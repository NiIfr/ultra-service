<?php
/**
 * A single project card. Expects the global post to be a project.
 *
 * @package Ultra_Service
 */

$terms = get_the_terms( get_the_ID(), 'ultra_project_cat' );
?>
<article <?php post_class( 'project-card' ); ?>>
	<a class="project-card-thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'ultra-service-card', array( 'loading' => 'lazy' ) ); ?>
		<?php else : ?>
			<span class="project-card-placeholder"></span>
		<?php endif; ?>
	</a>
	<div class="project-card-body">
		<?php if ( is_array( $terms ) && $terms ) : ?>
			<p class="project-card-cat"><?php echo esc_html( $terms[0]->name ); ?></p>
		<?php endif; ?>
		<h3 class="project-card-title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>
	</div>
</article>
