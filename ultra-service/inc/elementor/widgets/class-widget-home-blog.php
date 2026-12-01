<?php
/**
 * Elementor widget: مقالات صفحه اصلی (وب‌لبز).
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Home_Blog extends Ultra_Service_Widget_Home_Base {

	public function get_name() {
		return 'ultra_service_home_blog';
	}

	public function get_title() {
		return __( 'مقالات صفحه اصلی (وب‌لبز)', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-post-list';
	}

	protected function section_key() {
		return 'blog';
	}
}
