<?php
/**
 * Elementor widget: فرم تماس و ضمانت پاسخگویی.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Contact_Main extends Ultra_Service_Widget_Page_Base {

	public function get_name() {
		return 'ultra_service_contact_main';
	}

	public function get_title() {
		return __( 'فرم تماس و ضمانت پاسخگویی', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-form-horizontal';
	}

	protected function page_slug() {
		return 'contact';
	}

	protected function section_key() {
		return 'main';
	}
}
