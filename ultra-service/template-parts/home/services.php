<?php
/**
 * Service cards. Prefers live `service` posts; otherwise Elementor items or demo.
 *
 * @package Ultra_Service
 */

$args = isset( $args ) && is_array( $args ) ? $args : array();
$c    = ultra_service_home_section( 'services', $args );
$live = array();

if ( function_exists( 'ultra_service_get_services' ) ) {
	$query = ultra_service_get_services( 6 );
	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$live[] = array(
				'icon'        => 'monitor',
				'title'       => get_the_title(),
				'text'        => get_the_excerpt(),
				'action_text' => __( 'مشاهده جزئیات', 'ultra-service' ),
				'action_url'  => get_permalink(),
				'tag'         => '',
			);
		}
		wp_reset_postdata();
	}
}

$resolved = ultra_service_resolve_cards( $live, is_array( $c['items'] ) ? $c['items'] : array(), $c );
$items    = $resolved['cards'];
?>
<section class="section home-services" id="services">
	<div class="container">
		<header class="home-heading">
			<?php if ( $c['eyebrow'] ) : ?>
				<p class="home-eyebrow"><span class="home-dot" aria-hidden="true"></span><?php echo esc_html( $c['eyebrow'] ); ?></p>
			<?php endif; ?>
			<h2 class="home-title"><?php echo esc_html( $c['title'] ); ?></h2>
			<?php if ( $c['description'] ) : ?>
				<p class="home-lead"><?php echo esc_html( $c['description'] ); ?></p>
			<?php endif; ?>
		</header>

		<?php ultra_service_demo_badge( $resolved['is_demo'] ); ?>

		<?php if ( $items ) : ?>
			<div class="home-service-grid">
				<?php foreach ( $items as $item ) : ?>
					<article class="home-service-card">
						<span class="home-service-icon"><?php echo ultra_service_icon( $item['icon'] ?? 'monitor' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
						<h3><?php echo esc_html( $item['title'] ); ?></h3>
						<p><?php echo esc_html( wp_strip_all_tags( $item['text'] ?? '' ) ); ?></p>
						<footer class="home-service-foot">
							<?php if ( ! empty( $item['action_text'] ) ) : ?>
								<a href="<?php echo esc_url( $item['action_url'] ?? '#' ); ?>"><?php echo esc_html( $item['action_text'] ); ?> <span aria-hidden="true">←</span></a>
							<?php endif; ?>
							<?php if ( ! empty( $item['tag'] ) ) : ?>
								<span><?php echo esc_html( $item['tag'] ); ?></span>
							<?php endif; ?>
						</footer>
					</article>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<?php
			ultra_service_empty_state(
				__( 'هنوز سرویسی برای نمایش نیست', 'ultra-service' ),
				__( 'خدمات را در پیشخوان اضافه کنید یا این بخش را با ویجت المنتور ویرایش کنید.', 'ultra-service' ),
				__( 'افزودن خدمت', 'ultra-service' ),
				admin_url( 'post-new.php?post_type=service' )
			);
			?>
		<?php endif; ?>
	</div>
</section>
