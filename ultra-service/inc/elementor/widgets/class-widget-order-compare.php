<?php
/**
 * Elementor widget: جدول مقایسه پلن‌ها (وب‌لبز).
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Order_Compare extends Ultra_Service_Widget_Page_Base {

	public function get_name() {
		return 'ultra_service_order_compare';
	}

	public function get_title() {
		return __( 'جدول مقایسه پلن‌ها (وب‌لبز)', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-table';
	}

	protected function page_slug() {
		return 'order';
	}

	protected function section_key() {
		return 'compare';
	}
}
