<?php
/**
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

class Ultra_Service_Widget_Testimonials extends Ultra_Service_Widget_Base {

	public function get_name() {
		return 'ultra_service_testimonials';
	}

	public function get_title() {
		return __( 'نظرات مشتریان', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-testimonial';
	}

	public function get_keywords() {
		return array( 'testimonials', 'نظرات', 'مشتریان' );
	}

	protected function register_content_controls() {
		$this->add_title_control();
		$this->add_count_control( 6 );
	}

	protected function render() {
		$s = $this->get_settings_with_defaults();

		$this->render_part(
			'testimonials',
			array(
				'title' => $s['title'],
				'count' => $s['count'],
			)
		);
	}
}
