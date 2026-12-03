<?php
/**
 * Elementor widget: پیگیری سفارش (UltraFact order link).
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

class Ultra_Service_Widget_Order_Status extends Ultra_Service_Widget_Base {

	public function get_name() {
		return 'ultra_service_order_status';
	}

	public function get_title() {
		return __( 'پیگیری سفارش (لینک اختصاصی)', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-check-circle';
	}

	public function get_keywords() {
		return array( 'order', 'ultrafact', 'invoice', 'سفارش', 'پیش فاکتور', 'پیگیری' );
	}

	public function get_style_depends() {
		return array( 'ultra-service-main', 'ultra-service-home', 'ultra-service-pages', 'ultra-service-ultrafact' );
	}

	protected function register_content_controls() {
		$this->add_control(
			'token',
			array(
				'label'       => __( 'توکن سفارش (اختیاری)', 'ultra-service' ),
				'type'        => Controls_Manager::TEXT,
				'description' => __( 'خالی بگذارید تا از ?token= در آدرس صفحه خوانده شود.', 'ultra-service' ),
				'default'     => '',
			)
		);
	}

	protected function render() {
		$s = $this->get_settings_with_defaults();
		wp_enqueue_style( 'ultra-service-ultrafact' );

		echo '<div class="container us-order-shell">';
		echo ultra_service_render_order_link( (string) ( $s['token'] ?? '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- plugin/theme safe HTML.
		echo '</div>';
	}
}
