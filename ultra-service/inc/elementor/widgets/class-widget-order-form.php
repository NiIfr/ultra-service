<?php
/**
 * Elementor widget: فرم ثبت سفارش آنلاین.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Order_Form extends Ultra_Service_Widget_Page_Base {

	public function get_name() {
		return 'ultra_service_order_form';
	}

	public function get_title() {
		return __( 'فرم ثبت سفارش آنلاین', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-form-horizontal';
	}

	protected function page_slug() {
		return 'order';
	}

	protected function section_key() {
		return 'form';
	}
}
