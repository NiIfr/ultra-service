<?php
/**
 * Elementor widget: هیرو صفحه خدمات (وب‌لبز).
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Services_Hero extends Ultra_Service_Widget_Page_Base {

	public function get_name() {
		return 'ultra_service_services_hero';
	}

	public function get_title() {
		return __( 'هیرو صفحه خدمات (وب‌لبز)', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-banner';
	}

	protected function page_slug() {
		return 'services';
	}

	protected function section_key() {
		return 'hero';
	}
}
