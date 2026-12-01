<?php
/**
 * Elementor widget: هیرو صفحه اصلی (وب‌لبز).
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Home_Hero extends Ultra_Service_Widget_Home_Base {

	public function get_name() {
		return 'ultra_service_home_hero';
	}

	public function get_title() {
		return __( 'هیرو صفحه اصلی (وب‌لبز)', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-banner';
	}

	protected function section_key() {
		return 'hero';
	}
}
