<?php
/**
 * Elementor widget: Shared Mobile Aside Drawer (from Aside.svg).
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Aside_Drawer extends Ultra_Service_Widget_Page_Base {

	public function get_name() {
		return 'ultra_service_aside_drawer';
	}

	public function get_title() {
		return __( 'منوی کشویی موبایل / Aside (وب‌لبز)', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-nav-menu';
	}

	protected function page_slug() {
		return 'aside';
	}

	protected function section_key() {
		return 'drawer';
	}

	protected function render() {
		$settings       = $this->get_settings_for_display();
		$args           = $this->extract_section_args( is_array( $settings ) ? $settings : array() );
		$args['inline'] = true;

		$this->render_part( $this->template_slug(), $args );
	}
}
