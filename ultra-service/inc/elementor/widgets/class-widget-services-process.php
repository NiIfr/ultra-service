<?php
/**
 * Elementor widget: فرآیند اجرای پروژه (وب‌لبز).
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Services_Process extends Ultra_Service_Widget_Page_Base {

	public function get_name() {
		return 'ultra_service_services_process';
	}

	public function get_title() {
		return __( 'فرآیند اجرای پروژه (وب‌لبز)', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-time-line';
	}

	protected function page_slug() {
		return 'services';
	}

	protected function section_key() {
		return 'process';
	}
}
