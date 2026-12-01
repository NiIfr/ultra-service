<?php
/**
 * Elementor widget: ضمانت‌های طراحی سایت.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Order_Guarantees extends Ultra_Service_Widget_Page_Base {

	public function get_name() {
		return 'ultra_service_order_guarantees';
	}

	public function get_title() {
		return __( 'ضمانت‌های طراحی سایت', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-shield';
	}

	protected function page_slug() {
		return 'order';
	}

	protected function section_key() {
		return 'guarantees';
	}
}
