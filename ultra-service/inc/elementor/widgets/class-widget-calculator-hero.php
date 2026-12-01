<?php
/**
 * Elementor widget: هیرو فاکتورساز آنلاین.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Calculator_Hero extends Ultra_Service_Widget_Page_Base {

	public function get_name() {
		return 'ultra_service_calculator_hero';
	}

	public function get_title() {
		return __( 'هیرو فاکتورساز آنلاین', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-banner';
	}

	protected function page_slug() {
		return 'calculator';
	}

	protected function section_key() {
		return 'hero';
	}
}
