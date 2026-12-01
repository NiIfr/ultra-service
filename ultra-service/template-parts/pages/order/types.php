<?php
/**
 * Website types grid for order page.
 *
 * @package Ultra_Service
 */

$c     = ultra_service_page_section( 'order', 'types', $args ?? array() );
$items = is_array( $c['items'] ) ? $c['items'] : array();
?>
<section class="section" id="site-types">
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

		<?php if ( $items ) : ?>
			<div class="us-type-grid">
				<?php foreach ( $items as $item ) : ?>
					<article class="us-card us-type-card">
						<span class="home-service-icon"><?php echo ultra_service_icon( $item['icon'] ?? 'monitor' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
						<h3><?php echo esc_html( $item['title'] ); ?></h3>
						<p><?php echo esc_html( $item['text'] ); ?></p>
						<?php if ( ! empty( $item['price'] ) ) : ?>
							<div class="us-service-meta">
								<strong><?php echo esc_html( $item['price'] ); ?></strong>
							</div>
						<?php endif; ?>
						<?php if ( ! empty( $item['action_text'] ) ) : ?>
							<a class="btn home-btn-outline" href="<?php echo esc_url( $item['action_url'] ); ?>"><?php echo esc_html( $item['action_text'] ); ?> <span aria-hidden="true">←</span></a>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
