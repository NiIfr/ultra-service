<?php
/**
 * Why-us section: four differentiators and a headline statistic.
 *
 * @package Ultra_Service
 */

$c        = ultra_service_home_section( 'why', $args ?? array() );
$features = is_array( $c['features'] ) ? $c['features'] : array();
$minis    = is_array( $c['mini_stats'] ) ? $c['mini_stats'] : array();
?>
<section class="section home-why" id="why">
	<div class="container home-why-grid">
		<div class="home-why-copy">
			<?php if ( $c['eyebrow'] ) : ?>
				<p class="home-eyebrow"><span class="home-dot" aria-hidden="true"></span><?php echo esc_html( $c['eyebrow'] ); ?></p>
			<?php endif; ?>
			<h2 class="home-title"><?php echo esc_html( $c['title'] ); ?></h2>
			<?php if ( $c['description'] ) : ?>
				<p class="home-lead"><?php echo esc_html( $c['description'] ); ?></p>
			<?php endif; ?>

			<?php if ( $features ) : ?>
				<ul class="home-why-features">
					<?php foreach ( $features as $feature ) : ?>
						<li class="home-why-feature">
							<span class="home-why-icon"><?php echo ultra_service_icon( $feature['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
							<div>
								<h3><?php echo esc_html( $feature['title'] ); ?></h3>
								<p><?php echo esc_html( $feature['text'] ); ?></p>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

		<aside class="home-stat-card">
			<span class="home-stat-icon"><?php echo ultra_service_icon( 'headset' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
			<strong class="home-stat-value"><?php echo esc_html( $c['stat_value'] ); ?></strong>
			<p class="home-stat-label"><?php echo esc_html( $c['stat_label'] ); ?></p>
			<p class="home-stat-text"><?php echo esc_html( $c['stat_text'] ); ?></p>

			<?php if ( $minis ) : ?>
				<dl class="home-mini-stats">
					<?php foreach ( $minis as $mini ) : ?>
						<div>
							<dt><?php echo esc_html( $mini['label'] ); ?></dt>
							<dd><?php echo esc_html( $mini['value'] ); ?></dd>
						</div>
					<?php endforeach; ?>
				</dl>
			<?php endif; ?>

			<?php if ( $c['cta_text'] ) : ?>
				<a class="btn home-btn-primary home-stat-cta" href="#consult"><?php echo esc_html( $c['cta_text'] ); ?></a>
			<?php endif; ?>
		</aside>
	</div>
</section>
