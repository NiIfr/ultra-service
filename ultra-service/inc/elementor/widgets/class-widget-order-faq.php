<?php
/**
 * Elementor widget: سوالات متداول سفارش سایت.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Order_Faq extends Ultra_Service_Widget_Page_Base {

	public function get_name() {
		return 'ultra_service_order_faq';
	}

	public function get_title() {
		return __( 'سوالات متداول سفارش سایت', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-accordion';
	}

	protected function page_slug() {
		return 'order';
	}

	protected function section_key() {
		return 'faq';
	}
}
