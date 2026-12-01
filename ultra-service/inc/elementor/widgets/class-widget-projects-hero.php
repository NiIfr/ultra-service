<?php
/**
 * Elementor widget: هیرو نمونه‌کارها (وب‌لبز).
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Projects_Hero extends Ultra_Service_Widget_Page_Base {

	public function get_name() {
		return 'ultra_service_projects_hero';
	}

	public function get_title() {
		return __( 'هیرو نمونه‌کارها (وب‌لبز)', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-banner';
	}

	protected function page_slug() {
		return 'projects';
	}

	protected function section_key() {
		return 'hero';
	}
}
