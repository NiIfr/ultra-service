<?php
/**
 * Inline stroke icons for homepage cards.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @return array<string, string> Icon key => SVG inner markup (24x24 grid).
 */
function ultra_service_icon_paths() {
	return array(
		'monitor' => '<rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/>',
		'cart'    => '<circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/>',
		'gauge'   => '<path d="M3.3 17a9 9 0 1 1 17.4 0"/><path d="M12 14l4-4"/>',
		'puzzle'  => '<path d="M19 13v4a2 2 0 0 1-2 2h-4v-2a2 2 0 0 0-4 0v2H5a2 2 0 0 1-2-2v-4h2a2 2 0 0 0 0-4H3V5a2 2 0 0 1 2-2h4V1a2 2 0 0 1 4 0v2h4a2 2 0 0 1 2 2v4h-2a2 2 0 0 0 0 4z"/>',
		'palette' => '<circle cx="13.5" cy="6.5" r="1"/><circle cx="17.5" cy="10.5" r="1"/><circle cx="8.5" cy="7.5" r="1"/><circle cx="6.5" cy="12.5" r="1"/><path d="M12 2a10 10 0 0 0 0 20 2 2 0 0 0 2-2c0-.6-.3-1-.5-1.4-.2-.4-.5-.8-.5-1.4a2 2 0 0 1 2-2H18a4 4 0 0 0 4-4c0-5-4.5-9.2-10-9.2z"/>',
		'shield'  => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/>',
		'timer'   => '<circle cx="12" cy="13" r="8"/><path d="M12 9v4l2 2M10 2h4"/>',
		'eye-off' => '<path d="M17.9 17.9A10.8 10.8 0 0 1 12 19c-7 0-11-7-11-7a19.8 19.8 0 0 1 5-5.9M9.9 5.1A10.9 10.9 0 0 1 12 5c7 0 11 7 11 7a19.6 19.6 0 0 1-3.2 4.2M1 1l22 22"/>',
		'book'    => '<path d="M2 4h6a4 4 0 0 1 4 4v12a3 3 0 0 0-3-3H2zM22 4h-6a4 4 0 0 0-4 4v12a3 3 0 0 1 3-3h7z"/>',
		'headset' => '<path d="M3 14v-2a9 9 0 0 1 18 0v2"/><rect x="2" y="14" width="5" height="7" rx="2"/><rect x="17" y="14" width="5" height="7" rx="2"/>',
		'phone'   => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/>',
		'mail'    => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 6-10 7L2 6"/>',
		'clock'   => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
		'check'   => '<path d="M20 6 9 17l-5-5"/>',
		'arrow'   => '<path d="M19 12H5M12 19l-7-7 7-7"/>',
	);
}

/**
 * @param string $name Icon key; unknown keys fall back to the monitor icon.
 * @return string SVG markup, safe to echo.
 */
function ultra_service_icon( $name ) {
	$paths = ultra_service_icon_paths();
	$body  = isset( $paths[ $name ] ) ? $paths[ $name ] : $paths['monitor'];

	return '<svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $body . '</svg>';
}
