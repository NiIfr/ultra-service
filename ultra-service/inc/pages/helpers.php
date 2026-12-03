<?php
/**
 * Shared registry for inner-page section defaults.
 *
 * Each page module (services, projects, order, calculator, docs, contact, aside)
 * registers its section map here so both PHP templates and Elementor widgets
 * read from one source of truth.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Retrieve or register page content maps.
 *
 * @param string|null               $page     Page slug when registering.
 * @param array<string, mixed>|null $sections Section map when registering.
 * @return array<string, array<string, mixed>>
 */
function ultra_service_pages_registry( $page = null, $sections = null ) {
	static $registry = array();

	if ( null !== $page && is_array( $sections ) ) {
		$registry[ $page ] = $sections;
	}

	return $registry;
}

/**
 * Merge template/widget arguments over a page section's defaults.
 *
 * @param string               $page    Page slug (e.g. 'services').
 * @param string               $section Section key (e.g. 'hero').
 * @param array<string, mixed> $args    Overrides.
 * @return array<string, mixed>
 */
function ultra_service_page_section( $page, $section, $args = array() ) {
	$all      = ultra_service_pages_registry();
	$defaults = isset( $all[ $page ][ $section ] ) ? $all[ $page ][ $section ] : array();
	$args     = is_array( $args ) ? $args : array();

	return ultra_service_resolve_section_urls( array_merge( $defaults, $args ) );
}

/**
 * Rewrite known public URL fields onto configured calculator/contact/order pages.
 *
 * @param array<string, mixed> $section Section data.
 * @return array<string, mixed>
 */
function ultra_service_resolve_section_urls( array $section ) {
	if ( ! function_exists( 'ultra_service_resolve_public_url' ) ) {
		return $section;
	}

	$url_keys = array(
		'primary_url',
		'secondary_url',
		'button_url',
		'secondary_cta_url',
		'more_url',
		'action_url',
		'build_url',
	);

	foreach ( $url_keys as $key ) {
		if ( isset( $section[ $key ] ) && is_string( $section[ $key ] ) ) {
			$section[ $key ] = ultra_service_resolve_public_url( $section[ $key ] );
		}
	}

	foreach ( array( 'items', 'links', 'contacts', 'plans' ) as $list_key ) {
		if ( empty( $section[ $list_key ] ) || ! is_array( $section[ $list_key ] ) ) {
			continue;
		}
		foreach ( $section[ $list_key ] as $i => $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			foreach ( array( 'url', 'action_url', 'button_url', 'primary_url', 'secondary_url' ) as $key ) {
				if ( isset( $row[ $key ] ) && is_string( $row[ $key ] ) ) {
					$section[ $list_key ][ $i ][ $key ] = ultra_service_resolve_public_url( $row[ $key ] );
				}
			}
		}
	}

	return $section;
}

/**
 * Check whether the current singular page was built with Elementor.
 *
 * @return bool
 */
function ultra_service_is_elementor_page() {
	if ( ! is_singular() || ! class_exists( '\Elementor\Plugin' ) ) {
		return false;
	}

	$doc = \Elementor\Plugin::$instance->documents->get( get_the_ID() );

	return (bool) ( $doc && $doc->is_built_with_elementor() );
}
