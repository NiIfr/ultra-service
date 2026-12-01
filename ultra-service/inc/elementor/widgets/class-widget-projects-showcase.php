<?php
/**
 * Elementor widget: گالری فیلتردار پروژه‌ها.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Projects_Showcase extends Ultra_Service_Widget_Page_Base {

	public function get_name() {
		return 'ultra_service_projects_showcase';
	}

	public function get_title() {
		return __( 'گالری فیلتردار پروژه‌ها', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	protected function page_slug() {
		return 'projects';
	}

	protected function section_key() {
		return 'showcase';
	}
}
