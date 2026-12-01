<?php
/**
 * Call-to-action band with contact details.
 *
 * @package Ultra_Service
 */

$phone = ultra_service_mod( 'phone' );
$args  = wp_parse_args(
	isset( $args ) ? $args : array(),
	array(
		'title'       => ultra_service_mod( 'cta_title' ),
		'button_text' => ultra_service_mod( 'cta_button_text' ),
		'button_url'  => $phone ? ultra_service_phone_href() : ultra_service_mod( 'hero_button_url' ),
	)
);

$title    = $args['title'];
$btn_text = $args['button_text'];
$href     = $args['button_url'];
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
