<?php
/**
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

class Ultra_Service_Widget_Docs_Search extends Ultra_Service_Widget_Base {

	public function get_name() {
		return 'ultra_service_docs_search';
	}

	public function get_title() {
		return __( 'جستجوی مستندات', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-search';
	}

	public function get_keywords() {
		return array( 'docs', 'search', 'مستندات', 'جستجو' );
	}

	public function get_style_depends() {
		return array( 'ultra-service-main', 'ultra-service-docs' );
	}

	public function get_script_depends() {
		return array( 'ultra-service-docs' );
	}

	protected function register_content_controls() {
		$this->add_control(
			'heading',
			array(
				'label'       => __( 'عنوان', 'ultra-service' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
			)
		);
	}

	protected function render() {
		$s = $this->get_settings_with_defaults();

		if ( ! function_exists( 'ultra_service_docs_enabled' ) || ! ultra_service_docs_enabled() ) {
			$this->render_empty_notice( __( 'پایگاه دانش در تنظیمات قالب غیرفعال است.', 'ultra-service' ) );
			return;
		}

		ultra_service_docs_enqueue_assets();

		echo '<div class="docs-search-widget">';
		if ( '' !== $s['heading'] ) {
			echo '<h2 class="section-title">' . esc_html( $s['heading'] ) . '</h2>';
		}
		get_template_part( 'template-parts/docs-search', null, array( 'id' => 'docs-search-' . $this->get_id() ) );
		echo '</div>';
	}
}
