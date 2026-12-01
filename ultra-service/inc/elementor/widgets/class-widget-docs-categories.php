<?php
/**
 * Elementor widget: دسته‌بندی مستندات (وب‌لبز).
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Ultra_Service_Widget_Docs_Categories extends Ultra_Service_Widget_Page_Base {

	public function get_name() {
		return 'ultra_service_docs_categories';
	}

	public function get_title() {
		return __( 'دسته‌بندی مستندات (وب‌لبز)', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-document-file';
	}

	public function get_style_depends() {
		return array( 'ultra-service-main', 'ultra-service-home', 'ultra-service-pages', 'ultra-service-docs' );
	}

	protected function page_slug() {
		return 'docs';
	}

	protected function section_key() {
		return 'categories';
	}
}
