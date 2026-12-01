<?php
/**
 * Docs bottom support CTA banner.
 *
 * @package Ultra_Service
 */

$c = ultra_service_page_section( 'docs', 'cta', $args ?? array() );
?>
<section class="home-promo-wrap" id="docs-support">
	<div class="container">
		<div class="home-promo">
			<div class="home-promo-copy">
				<?php if ( $c['eyebrow'] ) : ?>
					<span class="home-promo-eyebrow"><?php echo esc_html( $c['eyebrow'] ); ?></span>
				<?php endif; ?>
				<h2><?php echo esc_html( $c['title'] ); ?></h2>
				<?php if ( $c['text'] ) : ?>
					<p><?php echo esc_html( $c['text'] ); ?></p>
				<?php endif; ?>
			</div>
			<div class="us-cta-actions">
				<?php if ( $c['button_text'] ) : ?>
					<a class="btn home-promo-btn" href="<?php echo esc_url( $c['button_url'] ); ?>"><?php echo esc_html( $c['button_text'] ); ?></a>
				<?php endif; ?>
				<?php if ( $c['secondary_cta_text'] ) : ?>
					<a class="btn us-cta-secondary" href="<?php echo esc_url( $c['secondary_cta_url'] ); ?>"><?php echo esc_html( $c['secondary_cta_text'] ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
