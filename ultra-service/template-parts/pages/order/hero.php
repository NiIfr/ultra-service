<?php
/**
 * Order page hero + guarantees KPI strip.
 *
 * @package Ultra_Service
 */

$c       = ultra_service_page_section( 'order', 'hero', $args ?? array() );
$metrics = is_array( $c['metrics'] ) ? $c['metrics'] : array();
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

			<div class="page-hero-actions">
				<?php if ( $c['primary_text'] ) : ?>
					<a class="btn home-btn-primary" href="<?php echo esc_url( $c['primary_url'] ); ?>"><?php echo esc_html( $c['primary_text'] ); ?></a>
				<?php endif; ?>
				<?php if ( $c['secondary_text'] ) : ?>
					<a class="btn home-btn-soft" href="<?php echo esc_url( $c['secondary_url'] ); ?>"><?php echo esc_html( $c['secondary_text'] ); ?></a>
				<?php endif; ?>
			</div>
		</div>

		<?php if ( $metrics ) : ?>
			<div class="page-kpi-bar">
				<?php foreach ( $metrics as $metric ) : ?>
					<div class="page-kpi-item">
						<span class="page-kpi-icon"><?php echo ultra_service_icon( $metric['icon'] ?? 'shield' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
						<div>
							<strong><?php echo esc_html( $metric['value'] ); ?></strong>
							<span><?php echo esc_html( $metric['label'] ); ?></span>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
