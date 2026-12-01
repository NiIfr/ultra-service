<?php
/**
 * Elementor widget: سوالات متداول تماس.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Contact_Faq extends Ultra_Service_Widget_Page_Base {

	public function get_name() {
		return 'ultra_service_contact_faq';
	}

	public function get_title() {
		return __( 'سوالات متداول تماس', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-accordion';
	}

	protected function page_slug() {
		return 'contact';
	}

	protected function section_key() {
		return 'faq';
	}
}
