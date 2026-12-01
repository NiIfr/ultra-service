<?php
/**
 * Elementor widget: درگاه‌ها و پرداخت اقساطی.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Calculator_Gateways extends Ultra_Service_Widget_Page_Base {

	public function get_name() {
		return 'ultra_service_calculator_gateways';
	}

	public function get_title() {
		return __( 'درگاه‌ها و پرداخت اقساطی', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-credit-card';
	}

	protected function page_slug() {
		return 'calculator';
	}

	protected function section_key() {
		return 'gateways';
	}
}
