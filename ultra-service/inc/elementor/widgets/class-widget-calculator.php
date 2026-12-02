<?php
/**
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

class Ultra_Service_Widget_Calculator extends Ultra_Service_Widget_Base {

	public function get_name() {
		return 'ultra_service_calculator';
	}

	public function get_title() {
		return __( 'ماشین‌حساب قیمت', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-number-field';
	}

	public function get_keywords() {
		return array( 'calculator', 'price', 'ultrafact', 'ماشین حساب', 'قیمت' );
	}

	public function get_style_depends() {
		return array( 'ultra-service-main', 'ultra-service-ultrafact' );
	}

	protected function register_content_controls() {
		$this->add_control(
			'form_id',
			array(
				'label'       => __( 'شناسه فرم', 'ultra-service' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0,
				'description' => __( 'صفر یعنی فرم پیش‌فرض بخش سفارشی‌سازی قالب.', 'ultra-service' ),
				'default'     => 0,
			)
		);
	}

	protected function render() {
		$s = $this->get_settings_with_defaults();

		wp_enqueue_style( 'ultra-service-ultrafact' );

		echo '<div class="container calculator-widget">';
		if ( ultra_service_calculator_enabled() ) {
			echo ultra_service_render_calculator( absint( $s['form_id'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- plugin shortcode output.
		} else {
			echo ultra_service_calculator_unavailable_notice(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper.
		}
		echo '</div>';
	}
}
