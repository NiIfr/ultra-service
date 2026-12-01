<?php
/**
 * Six service cards with action links.
 *
 * @package Ultra_Service
 */

$c     = ultra_service_home_section( 'services', $args ?? array() );
$items = is_array( $c['items'] ) ? $c['items'] : array();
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

		<?php if ( $items ) : ?>
			<div class="home-service-grid">
				<?php foreach ( $items as $item ) : ?>
					<article class="home-service-card">
						<span class="home-service-icon"><?php echo ultra_service_icon( $item['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
						<h3><?php echo esc_html( $item['title'] ); ?></h3>
						<p><?php echo esc_html( $item['text'] ); ?></p>
						<footer class="home-service-foot">
							<?php if ( $item['action_text'] ) : ?>
								<a href="<?php echo esc_url( $item['action_url'] ); ?>"><?php echo esc_html( $item['action_text'] ); ?> <span aria-hidden="true">←</span></a>
							<?php endif; ?>
							<?php if ( $item['tag'] ) : ?>
								<span><?php echo esc_html( $item['tag'] ); ?></span>
							<?php endif; ?>
						</footer>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
