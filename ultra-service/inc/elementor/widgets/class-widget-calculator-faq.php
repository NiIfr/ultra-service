<?php
/**
 * Elementor widget: سوالات متداول فاکتورساز.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Calculator_Faq extends Ultra_Service_Widget_Page_Base {

	public function get_name() {
		return 'ultra_service_calculator_faq';
	}

	public function get_title() {
		return __( 'سوالات متداول فاکتورساز', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-accordion';
	}

	protected function page_slug() {
		return 'calculator';
	}

	protected function section_key() {
		return 'faq';
	}
}
