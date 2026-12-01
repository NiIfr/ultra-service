<?php
/**
 * Elementor widget: بنر تخفیف جشنواره (وب‌لبز).
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Home_Promo extends Ultra_Service_Widget_Home_Base {

	public function get_name() {
		return 'ultra_service_home_promo';
	}

	public function get_title() {
		return __( 'بنر تخفیف جشنواره (وب‌لبز)', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-call-to-action';
	}

	protected function section_key() {
		return 'promo';
	}
}
