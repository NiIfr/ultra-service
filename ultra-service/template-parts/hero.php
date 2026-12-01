<?php
/**
 * Hero section for the front page.
 *
 * @package Ultra_Service
 */

$title    = ultra_service_mod( 'hero_title' );
$subtitle = ultra_service_mod( 'hero_subtitle' );
$btn_text = ultra_service_mod( 'hero_button_text' );
$btn_url  = ultra_service_mod( 'hero_button_url' );
$calc_url = ultra_service_calculator_url();
?>
<section class="hero section">
	<div class="container hero-inner">
		<div class="hero-content">
			<?php if ( $title ) : ?>
				<h1 class="hero-title"><?php echo esc_html( $title ); ?></h1>
			<?php endif; ?>

			<?php if ( $subtitle ) : ?>
				<p class="hero-subtitle"><?php echo esc_html( $subtitle ); ?></p>
			<?php endif; ?>

			<?php if ( $btn_text || $calc_url ) : ?>
				<div class="hero-actions">
					<?php if ( $btn_text ) : ?>
						<a class="btn" href="<?php echo esc_url( $btn_url ); ?>"><?php echo esc_html( $btn_text ); ?></a>
					<?php endif; ?>
					<?php if ( $calc_url ) : ?>
						<a class="btn btn-ghost" href="<?php echo esc_url( $calc_url ); ?>"><?php echo esc_html( ultra_service_mod( 'calc_button_text' ) ); ?></a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
