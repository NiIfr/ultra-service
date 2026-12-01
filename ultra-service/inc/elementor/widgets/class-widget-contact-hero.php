<?php
/**
 * Elementor widget: هیرو و راه‌های تماس (وب‌لبز).
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Contact_Hero extends Ultra_Service_Widget_Page_Base {

	public function get_name() {
		return 'ultra_service_contact_hero';
	}

	public function get_title() {
		return __( 'هیرو و راه‌های تماس (وب‌لبز)', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-banner';
	}

	protected function page_slug() {
		return 'contact';
	}

	protected function section_key() {
		return 'hero';
	}
}
