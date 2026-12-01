<?php
/**
 * Elementor widget: سوالات متداول خدمات (وب‌لبز).
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Services_Faq extends Ultra_Service_Widget_Page_Base {

	public function get_name() {
		return 'ultra_service_services_faq';
	}

	public function get_title() {
		return __( 'سوالات متداول خدمات (وب‌لبز)', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-accordion';
	}

	protected function page_slug() {
		return 'services';
	}

	protected function section_key() {
		return 'faq';
	}
}
