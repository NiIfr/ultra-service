<?php
/**
 * Elementor widget: انواع وب‌سایت (سفارش).
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Order_Types extends Ultra_Service_Widget_Page_Base {

	public function get_name() {
		return 'ultra_service_order_types';
	}

	public function get_title() {
		return __( 'انواع وب‌سایت (سفارش)', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-posts-grid';
	}

	protected function page_slug() {
		return 'order';
	}

	protected function section_key() {
		return 'types';
	}
}
