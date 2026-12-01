<?php
/**
 * Call-to-action band with contact details.
 *
 * @package Ultra_Service
 */

$title    = ultra_service_mod( 'cta_title' );
$btn_text = ultra_service_mod( 'cta_button_text' );
$phone    = ultra_service_mod( 'phone' );
$href     = $phone ? ultra_service_phone_href() : ultra_service_mod( 'hero_button_url' );
?>
<section class="section cta" id="contact">
	<div class="container cta-inner">
		<?php if ( $title ) : ?>
			<h2 class="cta-title"><?php echo esc_html( $title ); ?></h2>
		<?php endif; ?>

		<?php if ( $btn_text && $href ) : ?>
			<a class="btn btn-light" href="<?php echo esc_url( $href ); ?>"><?php echo esc_html( $btn_text ); ?></a>
		<?php endif; ?>
	</div>
</section>
