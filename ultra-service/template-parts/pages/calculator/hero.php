<?php
/**
 * Calculator page hero + 3-step guide.
 *
 * @package Ultra_Service
 */

$c     = ultra_service_page_section( 'calculator', 'hero', $args ?? array() );
$steps = is_array( $c['steps'] ) ? $c['steps'] : array();
?>
<section class="page-hero">
	<div class="container">
		<div class="page-hero-center">
			<?php if ( $c['eyebrow'] ) : ?>
				<p class="home-eyebrow"><span class="home-dot" aria-hidden="true"></span><?php echo esc_html( $c['eyebrow'] ); ?></p>
			<?php endif; ?>

			<h1 class="page-hero-title">
				<?php echo esc_html( $c['title_start'] ); ?>
				<?php if ( $c['title_highlight'] ) : ?>
					<mark><?php echo esc_html( $c['title_highlight'] ); ?></mark>
				<?php endif; ?>
				<?php echo esc_html( $c['title_end'] ); ?>
			</h1>

			<?php if ( $c['description'] ) : ?>
				<p class="page-hero-desc"><?php echo esc_html( $c['description'] ); ?></p>
			<?php endif; ?>
		</div>

		<?php if ( $steps ) : ?>
			<div class="us-calc-steps">
				<?php foreach ( $steps as $step ) : ?>
					<article class="us-card us-step-card">
						<div class="us-step-head">
							<span class="home-why-icon"><?php echo ultra_service_icon( $step['icon'] ?? 'calculator' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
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
