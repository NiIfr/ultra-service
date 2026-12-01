<?php
/**
 * Featured project case study banner.
 *
 * @package Ultra_Service
 */

$c       = ultra_service_page_section( 'projects', 'case', $args ?? array() );
$metrics = is_array( $c['metrics'] ) ? $c['metrics'] : array();
?>
<section class="section">
	<div class="container">
		<article class="us-case-study">
			<div>
				<?php if ( $c['eyebrow'] ) : ?>
					<span class="home-promo-eyebrow"><?php echo esc_html( $c['eyebrow'] ); ?></span>
				<?php endif; ?>
				<h3><?php echo esc_html( $c['title'] ); ?></h3>
				<?php if ( $c['subtitle'] ) : ?>
					<p><?php echo esc_html( $c['subtitle'] ); ?></p>
				<?php endif; ?>

				<div class="us-case-points">
					<?php if ( $c['challenge'] ) : ?>
						<div class="us-case-point">
							<strong><?php esc_html_e( 'چالش پروژه', 'ultra-service' ); ?></strong>
							<p><?php echo esc_html( $c['challenge'] ); ?></p>
						</div>
					<?php endif; ?>
					<?php if ( $c['solution'] ) : ?>
						<div class="us-case-point">
							<strong><?php esc_html_e( 'راهکار مهندسی وب‌لبز', 'ultra-service' ); ?></strong>
							<p><?php echo esc_html( $c['solution'] ); ?></p>
						</div>
					<?php endif; ?>
				</div>

				<?php if ( $c['cta_text'] ) : ?>
					<a class="btn home-promo-btn" href="<?php echo esc_url( $c['url'] ); ?>"><?php echo esc_html( $c['cta_text'] ); ?></a>
				<?php endif; ?>
			</div>

			<div class="us-case-preview">
				<?php if ( $c['stack'] ) : ?>
					<span class="home-project-stack"><?php echo esc_html( $c['stack'] ); ?></span>
				<?php endif; ?>

				<?php if ( $metrics ) : ?>
					<div class="us-case-metrics">
						<?php foreach ( $metrics as $metric ) : ?>
							<div class="us-case-metric">
								<strong><?php echo esc_html( $metric['value'] ); ?></strong>
								<span><?php echo esc_html( $metric['label'] ); ?></span>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</article>
	</div>
</section>
