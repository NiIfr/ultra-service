<?php
/**
 * Elementor widget: مطالعه موردی پروژه (وب‌لبز).
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Projects_Case extends Ultra_Service_Widget_Page_Base {

	public function get_name() {
		return 'ultra_service_projects_case';
	}

	public function get_title() {
		return __( 'مطالعه موردی پروژه (وب‌لبز)', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-featured-image';
	}

	protected function page_slug() {
		return 'projects';
	}

	protected function section_key() {
		return 'case';
	}
}
