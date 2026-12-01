<?php
/**
 * Elementor widget: چرا وب‌لبز؟.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Home_Why extends Ultra_Service_Widget_Home_Base {

	public function get_name() {
		return 'ultra_service_home_why';
	}

	public function get_title() {
		return __( 'چرا وب‌لبز؟', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-star-o';
	}

	protected function section_key() {
		return 'why';
	}
}
