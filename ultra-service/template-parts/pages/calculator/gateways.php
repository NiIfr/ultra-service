<?php
/**
 * Payment gateways & installment options strip.
 *
 * @package Ultra_Service
 */

$c        = ultra_service_page_section( 'calculator', 'gateways', $args ?? array() );
$gateways = is_array( $c['gateways'] ) ? $c['gateways'] : array();
?>
<section class="section us-process" id="gateways">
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

		<?php if ( $gateways ) : ?>
			<div class="us-gateway-grid">
				<?php foreach ( $gateways as $gw ) : ?>
					<article class="us-card us-gateway-card">
						<span class="home-service-icon"><?php echo ultra_service_icon( $gw['icon'] ?? 'credit-card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
						<h3><?php echo esc_html( $gw['title'] ); ?></h3>
						<p><?php echo esc_html( $gw['text'] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
