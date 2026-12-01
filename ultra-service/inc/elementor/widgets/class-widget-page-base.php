<?php
/**
 * Base Elementor widget for inner pages and shared layout components.
 *
 * Inherits automatic schema-to-control generation from Ultra_Service_Widget_Home_Base
 * and loads the shared inner-pages stylesheet.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

abstract class Ultra_Service_Widget_Page_Base extends Ultra_Service_Widget_Home_Base {

	/**
	 * Page slug registered in ultra_service_pages_registry().
	 *
	 * @return string
	 */
	abstract protected function page_slug();

	protected function section_defaults() {
		return ultra_service_page_section( $this->page_slug(), $this->section_key() );
	}

	protected function template_slug() {
		return 'pages/' . $this->page_slug() . '/' . $this->section_key();
	}

	public function get_style_depends() {
		return array( 'ultra-service-main', 'ultra-service-home', 'ultra-service-pages' );
	}
}
