<?php
/**
 * Services detailed catalog. Prefers live `service` posts; otherwise Elementor
 * items or optional demo defaults.
 *
 * @package Ultra_Service
 */

$args  = isset( $args ) && is_array( $args ) ? $args : array();
$c     = ultra_service_page_section( 'services', 'catalog', $args );
$live  = array();

if ( function_exists( 'post_type_exists' ) && post_type_exists( 'service' ) ) {
	$query = new WP_Query(
		array(
			'post_type'      => 'service',
			'posts_per_page' => 12,
			'orderby'        => 'menu_order date',
			'order'          => 'ASC',
			'no_found_rows'  => true,
		)
	);
	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$live[] = array(
				'icon'        => 'monitor',
				'badge'       => __( 'سرویس تخصصی', 'ultra-service' ),
				'title'       => get_the_title(),
				'text'        => get_the_excerpt(),
				'checklist'   => '',
				'delivery'    => '',
				'price'       => '',
				'action_text' => __( 'مشاهده جزئیات', 'ultra-service' ),
				'action_url'  => get_permalink(),
			);
		}
		wp_reset_postdata();
	}
}

$resolved = ultra_service_resolve_cards( $live, is_array( $c['items'] ) ? $c['items'] : array(), $c );
$cards    = $resolved['cards'];
?>
<section class="section" id="catalog">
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

		<?php if ( $cards ) : ?>
			<div class="us-services-grid">
				<?php foreach ( $cards as $card ) : ?>
					<?php $checks = ultra_service_home_lines( $card['checklist'] ?? '' ); ?>
					<article class="us-card us-service-card">
						<div class="us-service-head">
							<span class="home-service-icon"><?php echo ultra_service_icon( $card['icon'] ?? 'monitor' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
							<?php if ( ! empty( $card['badge'] ) ) : ?>
								<span class="home-plan-badge"><?php echo esc_html( $card['badge'] ); ?></span>
							<?php endif; ?>
						</div>
						<h3><?php echo esc_html( $card['title'] ); ?></h3>
						<p><?php echo esc_html( wp_strip_all_tags( $card['text'] ) ); ?></p>

						<?php if ( $checks ) : ?>
							<ul class="us-checklist">
								<?php foreach ( $checks as $line ) : ?>
									<li><?php echo ultra_service_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><?php echo esc_html( $line ); ?></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>

						<?php if ( ! empty( $card['price'] ) || ! empty( $card['delivery'] ) ) : ?>
							<div class="us-service-meta">
								<?php if ( ! empty( $card['price'] ) ) : ?>
									<strong><?php echo esc_html( $card['price'] ); ?></strong>
								<?php endif; ?>
								<?php if ( ! empty( $card['delivery'] ) ) : ?>
									<span><?php echo esc_html( $card['delivery'] ); ?></span>
								<?php endif; ?>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $card['action_text'] ) ) : ?>
							<a class="btn home-btn-outline" href="<?php echo esc_url( $card['action_url'] ); ?>"><?php echo esc_html( $card['action_text'] ); ?> <span aria-hidden="true">←</span></a>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<?php
			ultra_service_empty_state(
				__( 'هنوز سرویسی ثبت نشده است', 'ultra-service' ),
				__( 'از پیشخوان وردپرس یک آیتم در «خدمات» منتشر کنید، یا این بخش را با ویجت المنتور و آیتم‌های دستی بسازید.', 'ultra-service' ),
				__( 'افزودن خدمت', 'ultra-service' ),
				admin_url( 'post-new.php?post_type=service' )
			);
			?>
		<?php endif; ?>
	</div>
</section>
