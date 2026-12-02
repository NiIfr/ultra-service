<?php
/**
 * Hero section for the front page.
 *
 * @package Ultra_Service
 */

$args = wp_parse_args(
	isset( $args ) ? $args : array(),
	array(
		'title'       => ultra_service_mod( 'hero_title' ),
		'subtitle'    => ultra_service_mod( 'hero_subtitle' ),
		'button_text' => ultra_service_mod( 'hero_button_text' ),
		'button_url'  => ultra_service_mod( 'hero_button_url' ),
		'show_calc'   => true,
		'title_tag'   => 'h1',
	)
);

$title     = $args['title'];
$subtitle  = $args['subtitle'];
$btn_text  = $args['button_text'];
$btn_url   = $args['button_url'];
$calc_url  = $args['show_calc'] ? ultra_service_build_site_url() : '';
$btn_url   = function_exists( 'ultra_service_resolve_public_url' ) ? ultra_service_resolve_public_url( $btn_url ) : $btn_url;
$title_tag = in_array( $args['title_tag'], array( 'h1', 'h2', 'h3', 'div' ), true ) ? $args['title_tag'] : 'h1';
?>
<section class="hero section">
	<div class="container hero-inner">
		<div class="hero-content">
			<?php if ( $title ) : ?>
				<<?php echo esc_html( $title_tag ); ?> class="hero-title"><?php echo esc_html( $title ); ?></<?php echo esc_html( $title_tag ); ?>>
			<?php endif; ?>

			<?php if ( $subtitle ) : ?>
				<p class="hero-subtitle"><?php echo esc_html( $subtitle ); ?></p>
			<?php endif; ?>

			<?php if ( $btn_text || $calc_url ) : ?>
				<div class="hero-actions">
					<?php if ( $calc_url ) : ?>
						<a class="btn" href="<?php echo esc_url( $calc_url ); ?>"><?php echo esc_html( ultra_service_build_site_label() ); ?></a>
					<?php endif; ?>
					<?php if ( $btn_text ) : ?>
						<a class="btn btn-ghost" href="<?php echo esc_url( $btn_url ); ?>"><?php echo esc_html( $btn_text ); ?></a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
