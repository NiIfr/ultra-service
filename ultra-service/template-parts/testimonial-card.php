<?php
/**
 * A single testimonial. Expects the global post to be a testimonial.
 *
 * @package Ultra_Service
 */

$role   = get_post_meta( get_the_ID(), '_ultra_testimonial_role', true );
$rating = (int) get_post_meta( get_the_ID(), '_ultra_testimonial_rating', true );
?>
<figure class="testimonial-card">
	<?php ultra_service_rating_stars( $rating ); ?>
	<blockquote class="testimonial-quote">
		<?php echo wp_kses_post( wpautop( get_the_content() ) ); ?>
	</blockquote>
	<figcaption class="testimonial-author">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'thumbnail', array( 'class' => 'testimonial-avatar', 'loading' => 'lazy' ) ); ?>
		<?php endif; ?>
		<span>
			<strong><?php the_title(); ?></strong>
			<?php if ( $role ) : ?>
				<span class="testimonial-role"><?php echo esc_html( $role ); ?></span>
			<?php endif; ?>
		</span>
	</figcaption>
</figure>
