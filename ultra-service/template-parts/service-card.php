<?php
/**
 * A single service card. Expects the global post to be a service.
 *
 * @package Ultra_Service
 */
?>
<article <?php post_class( 'service-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="service-card-thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'ultra-service-card' ); ?>
		</a>
	<?php endif; ?>
	<div class="service-card-body">
		<h3 class="service-card-title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>
		<?php if ( has_excerpt() ) : ?>
			<p class="service-card-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php endif; ?>
		<a class="service-card-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'ادامه مطلب', 'ultra-service' ); ?></a>
	</div>
</article>
