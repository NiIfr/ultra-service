<?php
/**
 * Elementor widget: تکنولوژی‌های وب‌لبز.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Services_Stack extends Ultra_Service_Widget_Page_Base {

	public function get_name() {
		return 'ultra_service_services_stack';
	}

	public function get_title() {
		return __( 'تکنولوژی‌های وب‌لبز', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-tags';
	}

	protected function page_slug() {
		return 'services';
	}

	protected function section_key() {
		return 'stack';
	}
}
