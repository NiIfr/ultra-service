<?php
/**
 * Elementor widget: نمونه‌کارها صفحه اصلی (وب‌لبز).
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Home_Projects extends Ultra_Service_Widget_Home_Base {

	public function get_name() {
		return 'ultra_service_home_projects';
	}

	public function get_title() {
		return __( 'نمونه‌کارها صفحه اصلی (وب‌لبز)', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	protected function section_key() {
		return 'projects';
	}
}
