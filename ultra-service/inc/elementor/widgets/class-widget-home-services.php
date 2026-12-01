<?php
/**
 * Elementor widget: ارکان خدمات (وب‌لبز).
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Home_Services extends Ultra_Service_Widget_Home_Base {

	public function get_name() {
		return 'ultra_service_home_services';
	}

	public function get_title() {
		return __( 'ارکان خدمات (وب‌لبز)', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-posts-grid';
	}

	protected function section_key() {
		return 'services';
	}
}
