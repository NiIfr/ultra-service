<?php
/**
 * Promotional banner.
 *
 * @package Ultra_Service
 */

$c = ultra_service_home_section( 'promo', $args ?? array() );
?>
<section class="home-promo-wrap">
	<div class="container">
		<div class="home-promo">
			<div class="home-promo-copy">
				<?php if ( $c['eyebrow'] ) : ?>
					<span class="home-promo-eyebrow"><?php echo esc_html( $c['eyebrow'] ); ?></span>
				<?php endif; ?>
				<h2><?php echo esc_html( $c['title'] ); ?></h2>
				<p><?php echo esc_html( $c['text'] ); ?></p>
			</div>
			<?php if ( $c['button_text'] ) : ?>
				<a class="btn home-promo-btn" href="<?php echo esc_url( $c['button_url'] ); ?>"><?php echo esc_html( $c['button_text'] ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>
