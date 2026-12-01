<?php
/**
 * Elementor widget: فرم مشاوره رایگان (وب‌لبز).
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Home_Consult extends Ultra_Service_Widget_Home_Base {

	public function get_name() {
		return 'ultra_service_home_consult';
	}

	public function get_title() {
		return __( 'فرم مشاوره رایگان (وب‌لبز)', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-form-horizontal';
	}

	protected function section_key() {
		return 'consult';
	}
}
