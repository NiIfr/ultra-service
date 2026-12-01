<?php
/**
 * Elementor widget: تعرفه و پلن‌ها (وب‌لبز).
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Home_Pricing extends Ultra_Service_Widget_Home_Base {

	public function get_name() {
		return 'ultra_service_home_pricing';
	}

	public function get_title() {
		return __( 'تعرفه و پلن‌ها (وب‌لبز)', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-price-table';
	}

	protected function section_key() {
		return 'pricing';
	}
}
