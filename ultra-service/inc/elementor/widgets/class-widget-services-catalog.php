<?php
/**
 * Elementor widget: کاتالوگ خدمات تخصصی (وب‌لبز).
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Services_Catalog extends Ultra_Service_Widget_Page_Base {

	public function get_name() {
		return 'ultra_service_services_catalog';
	}

	public function get_title() {
		return __( 'کاتالوگ خدمات تخصصی (وب‌لبز)', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-posts-grid';
	}

	protected function page_slug() {
		return 'services';
	}

	protected function section_key() {
		return 'catalog';
	}
}
