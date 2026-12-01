<?php
/**
 * Elementor widget: بنر دعوت به اقدام خدمات.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Services_Cta extends Ultra_Service_Widget_Page_Base {

	public function get_name() {
		return 'ultra_service_services_cta';
	}

	public function get_title() {
		return __( 'بنر دعوت به اقدام خدمات', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-call-to-action';
	}

	protected function page_slug() {
		return 'services';
	}

	protected function section_key() {
		return 'cta';
	}
}
