<?php
/**
 * Docs search box. Results are filled in by assets/js/docs.js.
 *
 * @package Ultra_Service
 */

$box_id = isset( $args['id'] ) ? sanitize_html_class( $args['id'] ) : 'docs-search';
?>
<div class="docs-search" data-docs-search role="search">
	<label class="screen-reader-text" for="<?php echo esc_attr( $box_id ); ?>-input"><?php esc_html_e( 'جستجو در مستندات', 'ultra-service' ); ?></label>
	<input
		id="<?php echo esc_attr( $box_id ); ?>-input"
		class="docs-search-input"
		type="search"
		placeholder="<?php esc_attr_e( 'جستجو در مستندات...', 'ultra-service' ); ?>"
		autocomplete="off"
		aria-controls="<?php echo esc_attr( $box_id ); ?>-results"
	>
	<ul id="<?php echo esc_attr( $box_id ); ?>-results" class="docs-search-results" hidden></ul>
	<p class="screen-reader-text" role="status" aria-live="polite" data-docs-status></p>
</div>
