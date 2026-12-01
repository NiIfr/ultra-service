<?php
/**
 * Elementor widget: نوار برندها (وب‌لبز).
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Home_Brands extends Ultra_Service_Widget_Home_Base {

	public function get_name() {
		return 'ultra_service_home_brands';
	}

	public function get_title() {
		return __( 'نوار برندها (وب‌لبز)', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-carousel';
	}

	protected function section_key() {
		return 'brands';
	}
}
