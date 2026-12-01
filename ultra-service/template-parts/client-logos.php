<?php
/**
 * Client logos for the front page.
 *
 * @package Ultra_Service
 */

$args = wp_parse_args(
	isset( $args ) ? $args : array(),
	array(
		'title' => ultra_service_mod( 'clients_title' ),
		'count' => 12,
	)
);

$clients = ultra_service_get_clients( absint( $args['count'] ) );

if ( ! $clients->have_posts() ) {
	return;
}
?>
<section class="section clients" id="clients">
	<div class="container">
		<h2 class="section-title"><?php echo esc_html( $args['title'] ); ?></h2>

		<ul class="clients-grid">
			<?php
			while ( $clients->have_posts() ) :
				$clients->the_post();
				$url  = get_post_meta( get_the_ID(), '_ultra_client_url', true );
				$logo = get_the_post_thumbnail( get_the_ID(), 'medium', array( 'alt' => get_the_title(), 'loading' => 'lazy' ) );
				?>
				<li class="clients-item">
					<?php if ( $url ) : ?>
						<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer nofollow"><?php echo $logo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core image markup. ?></a>
					<?php else : ?>
						<?php echo $logo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core image markup. ?>
					<?php endif; ?>
				</li>
			<?php endwhile; ?>
		</ul>
	</div>
</section>
<?php wp_reset_postdata(); ?>
