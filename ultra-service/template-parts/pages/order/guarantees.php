<?php
/**
 * Order guarantees / 4-step promise cards.
 *
 * @package Ultra_Service
 */

$c     = ultra_service_page_section( 'order', 'guarantees', $args ?? array() );
$steps = is_array( $c['steps'] ) ? $c['steps'] : array();
?>
<section class="section us-process" id="guarantees">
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

		<?php if ( $steps ) : ?>
			<div class="us-process-grid">
				<?php foreach ( $steps as $step ) : ?>
					<article class="us-card us-step-card">
						<div class="us-step-head">
							<span class="home-why-icon"><?php echo ultra_service_icon( $step['icon'] ?? 'shield' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
							<span class="us-step-num"><?php echo esc_html( $step['step'] ); ?></span>
						</div>
						<h3><?php echo esc_html( $step['title'] ); ?></h3>
						<p><?php echo esc_html( $step['text'] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
