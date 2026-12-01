<?php
/**
 * Elementor widget: نظرات مشتریان صفحه اصلی.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Home_Testimonials extends Ultra_Service_Widget_Home_Base {

	public function get_name() {
		return 'ultra_service_home_testimonials';
	}

	public function get_title() {
		return __( 'نظرات مشتریان صفحه اصلی', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-testimonial';
	}

	protected function section_key() {
		return 'testimonials';
	}
}
