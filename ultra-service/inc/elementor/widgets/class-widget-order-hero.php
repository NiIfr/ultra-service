<?php
/**
 * Elementor widget: هیرو سفارش طراحی سایت.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Order_Hero extends Ultra_Service_Widget_Page_Base {

	public function get_name() {
		return 'ultra_service_order_hero';
	}

	public function get_title() {
		return __( 'هیرو سفارش طراحی سایت', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-banner';
	}

	protected function page_slug() {
		return 'order';
	}

	protected function section_key() {
		return 'hero';
	}
}
