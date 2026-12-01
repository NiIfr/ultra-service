<?php
/**
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

class Ultra_Service_Widget_Projects extends Ultra_Service_Widget_Base {

	public function get_name() {
		return 'ultra_service_projects';
	}

	public function get_title() {
		return __( 'پروژه‌ها و نمونه‌کارها', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	public function get_keywords() {
		return array( 'projects', 'portfolio', 'پروژه', 'نمونه کار' );
	}

	protected function register_content_controls() {
		$this->add_title_control();
		$this->add_count_control( 6 );
		$this->add_control(
			'samples_only',
			array(
				'label'        => __( 'فقط نمونه‌کارهای شاخص', 'ultra-service' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);
		$this->add_control(
			'show_more',
			array(
				'label'        => __( 'نمایش دکمه «مشاهده همه»', 'ultra-service' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);
	}

	protected function render() {
		$s = $this->get_settings_with_defaults();

		$this->render_part(
			'projects-grid',
			array(
				'title'        => $s['title'],
				'count'        => $s['count'],
				'samples_only' => 'yes' === $s['samples_only'],
				'show_more'    => 'yes' === $s['show_more'],
			)
		);
	}
}
