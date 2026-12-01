<?php
/**
 * Pricing plans. Features are one per line in the textarea.
 *
 * @package Ultra_Service
 */

$c     = ultra_service_home_section( 'pricing', $args ?? array() );
$plans = is_array( $c['plans'] ) ? $c['plans'] : array();
?>
<section class="section home-pricing" id="pricing">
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

		<?php if ( $plans ) : ?>
			<div class="home-plan-grid">
				<?php
				foreach ( $plans as $plan ) :
					$features    = ultra_service_home_lines( $plan['features'] );
					$recommended = ultra_service_home_flag( $plan['recommended'] );
					?>
					<article class="home-plan<?php echo $recommended ? ' is-recommended' : ''; ?>">
						<?php if ( $recommended ) : ?>
							<span class="home-plan-ribbon">پیشنهاد محبوب وب‌لبز</span>
						<?php endif; ?>
						<header class="home-plan-head">
							<?php if ( $plan['badge'] ) : ?>
								<span class="home-plan-badge"><?php echo esc_html( $plan['badge'] ); ?></span>
							<?php endif; ?>
							<h3><?php echo esc_html( $plan['name'] ); ?></h3>
							<p class="home-plan-price">
								<strong><?php echo esc_html( $plan['price_from'] ); ?> تا <?php echo esc_html( $plan['price_to'] ); ?></strong>
								<span><?php echo esc_html( $plan['unit'] ); ?></span>
							</p>
							<?php if ( $plan['text'] ) : ?>
								<p class="home-plan-text"><?php echo esc_html( $plan['text'] ); ?></p>
							<?php endif; ?>
						</header>

						<?php if ( $features ) : ?>
							<ul class="home-plan-features">
								<?php foreach ( $features as $feature ) : ?>
									<li><?php echo ultra_service_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><?php echo esc_html( $feature ); ?></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>

						<?php if ( $plan['cta_text'] ) : ?>
							<a class="btn home-plan-cta" href="#consult"><?php echo esc_html( $plan['cta_text'] ); ?></a>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
