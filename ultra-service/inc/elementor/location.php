<?php
/**
 * Theme Builder locations. Safe to load without Elementor.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render an Elementor Pro Theme Builder location when a template matches.
 *
 * @param string $location Location name: header, footer, single or archive.
 * @return bool True when a Theme Builder template rendered and the theme markup should be skipped.
 */
function ultra_service_elementor_location( $location ) {
	return function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( $location );
}

function ultra_service_elementor_register_locations( $manager ) {
	$manager->register_all_core_location();
}
add_action( 'elementor/theme/register_locations', 'ultra_service_elementor_register_locations' );
