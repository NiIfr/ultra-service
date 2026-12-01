<?php
/**
 * Client testimonials. Prefers testimonial posts; otherwise Elementor or demo.
 *
 * @package Ultra_Service
 */

$args = isset( $args ) && is_array( $args ) ? $args : array();
$c    = ultra_service_home_section( 'testimonials', $args );
$live = array();

$query = ultra_service_get_testimonials( 4 );
if ( $query->have_posts() ) {
	while ( $query->have_posts() ) {
		$query->the_post();
		$title  = get_the_title();
		$live[] = array(
			'name'     => $title,
			'role'     => (string) get_post_meta( get_the_ID(), '_ultra_testimonial_role', true ),
			'quote'    => wp_strip_all_tags( get_the_content() ),
			'initials' => function_exists( 'mb_substr' ) ? mb_substr( $title, 0, 1 ) : substr( $title, 0, 1 ),
		);
	}
	wp_reset_postdata();
}

$resolved = ultra_service_resolve_cards( $live, is_array( $c['items'] ) ? $c['items'] : array(), $c );
$cards    = $resolved['cards'];
?>
<section class="section home-testimonials" id="testimonials">
	<div class="container">
		<header class="home-heading">
			<?php if ( $c['eyebrow'] ) : ?>
				<p class="home-eyebrow"><span class="home-dot" aria-hidden="true"></span><?php echo esc_html( $c['eyebrow'] ); ?></p>
			<?php endif; ?>
			<h2 class="home-title"><?php echo esc_html( $c['title'] ); ?></h2>
		</header>

		<?php ultra_service_demo_badge( $resolved['is_demo'] ); ?>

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
								<?php if ( ! empty( $card['role'] ) ) : ?>
									<em><?php echo esc_html( $card['role'] ); ?></em>
								<?php endif; ?>
							</span>
						</figcaption>
					</figure>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<?php
			ultra_service_empty_state(
				__( 'هنوز نظری ثبت نشده است', 'ultra-service' ),
				__( 'نظرات مشتریان را در پیشخوان اضافه کنید یا این بخش را با ویجت المنتور ویرایش کنید.', 'ultra-service' ),
				__( 'افزودن نظر', 'ultra-service' ),
				admin_url( 'post-new.php?post_type=ultra_testimonial' )
			);
			?>
		<?php endif; ?>
	</div>
</section>
