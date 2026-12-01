<?php
/**
 * Optional bridge from Elementor global colors and fonts to the theme variables.
 *
 * Off by default: Elementor's stock kit ships its own palette, and applying
 * it silently would override the theme's brand colors.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ultra_service_elementor_globals_enabled() {
	return did_action( 'elementor/loaded' ) && (bool) get_theme_mod( 'ultra_service_elementor_globals', false );
}

function ultra_service_elementor_globals_css() {
	if ( ! ultra_service_elementor_globals_enabled() ) {
		return;
	}

	$css = ':root{'
		. '--color-primary:var(--e-global-color-primary,#6f6aa3);'
		. '--color-primary-dark:var(--e-global-color-secondary,#3e3c57);'
		. '--color-text:var(--e-global-color-text,#1d1d1f);'
		. '--color-accent:var(--e-global-color-accent,#ff8f70);'
		. '}';

	wp_add_inline_style( 'ultra-service-main', $css );
}
add_action( 'wp_enqueue_scripts', 'ultra_service_elementor_globals_css', 30 );

function ultra_service_elementor_customize_register( $wp_customize ) {
	if ( ! did_action( 'elementor/loaded' ) ) {
		return;
	}

	$wp_customize->add_section(
		'ultra_service_elementor',
		array(
			'title' => __( 'المنتور', 'ultra-service' ),
			'panel' => 'ultra_service_home',
		)
	);

	$wp_customize->add_setting(
		'ultra_service_elementor_globals',
		array(
			'default'           => false,
			'sanitize_callback' => 'rest_sanitize_boolean',
		)
	);
	$wp_customize->add_control(
		'ultra_service_elementor_globals',
		array(
			'label'       => __( 'استفاده از رنگ‌های سراسری المنتور', 'ultra-service' ),
			'description' => __( 'رنگ‌های اصلی، ثانویه، متن و تاکید المنتور جایگزین رنگ‌های قالب می‌شوند.', 'ultra-service' ),
			'section'     => 'ultra_service_elementor',
			'type'        => 'checkbox',
		)
	);
}
add_action( 'customize_register', 'ultra_service_elementor_customize_register' );
