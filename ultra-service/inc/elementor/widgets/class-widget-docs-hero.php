<?php
/**
 * Elementor widget: هیرو مستندات و جستجو (وب‌لبز).
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Docs_Hero extends Ultra_Service_Widget_Page_Base {

	public function get_name() {
		return 'ultra_service_docs_hero';
	}

	public function get_title() {
		return __( 'هیرو مستندات و جستجو (وب‌لبز)', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-search';
	}

	public function get_style_depends() {
		return array( 'ultra-service-main', 'ultra-service-home', 'ultra-service-pages', 'ultra-service-docs' );
	}

	protected function page_slug() {
		return 'docs';
	}

	protected function section_key() {
		return 'hero';
	}
}
