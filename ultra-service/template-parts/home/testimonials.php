<?php
/**
 * Client testimonials. Uses testimonial posts when any exist, otherwise the defaults.
 *
 * @package Ultra_Service
 */

$c     = ultra_service_home_section( 'testimonials', $args ?? array() );
$cards = array();

$query = ultra_service_get_testimonials( 4 );
if ( $query->have_posts() ) {
	while ( $query->have_posts() ) {
		$query->the_post();
		$title   = get_the_title();
		$cards[] = array(
			'name'     => $title,
			'role'     => (string) get_post_meta( get_the_ID(), '_ultra_testimonial_role', true ),
			'quote'    => wp_strip_all_tags( get_the_content() ),
			'initials' => mb_substr( $title, 0, 1 ),
		);
	}
	wp_reset_postdata();
} elseif ( is_array( $c['items'] ) ) {
	$cards = $c['items'];
}
?>
<section class="section home-testimonials" id="testimonials">
	<div class="container">
		<header class="home-heading">
			<?php if ( $c['eyebrow'] ) : ?>
				<p class="home-eyebrow"><span class="home-dot" aria-hidden="true"></span><?php echo esc_html( $c['eyebrow'] ); ?></p>
			<?php endif; ?>
			<h2 class="home-title"><?php echo esc_html( $c['title'] ); ?></h2>
		</header>

		<?php if ( $cards ) : ?>
			<div class="home-testimonial-grid">
				<?php foreach ( $cards as $card ) : ?>
					<figure class="home-testimonial">
						<span class="home-stars" role="img" aria-label="<?php esc_attr_e( 'امتیاز ۵ از ۵', 'ultra-service' ); ?>">★★★★★</span>
						<blockquote><?php echo esc_html( $card['quote'] ); ?></blockquote>
						<figcaption>
							<span class="home-avatar" aria-hidden="true"><?php echo esc_html( $card['initials'] ); ?></span>
							<span>
								<strong><?php echo esc_html( $card['name'] ); ?></strong>
								<small><?php echo esc_html( $card['role'] ); ?></small>
							</span>
						</figcaption>
					</figure>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
