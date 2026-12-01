<?php
/**
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

class Ultra_Service_Widget_Hero extends Ultra_Service_Widget_Base {

	public function get_name() {
		return 'ultra_service_hero';
	}

	public function get_title() {
		return __( 'هیرو', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-banner';
	}

	public function get_keywords() {
		return array( 'hero', 'هیرو', 'banner' );
	}

	protected function register_content_controls() {
		$this->add_control( 'title', array( 'label' => __( 'عنوان', 'ultra-service' ), 'type' => Controls_Manager::TEXT, 'label_block' => true ) );
		$this->add_control( 'subtitle', array( 'label' => __( 'زیرعنوان', 'ultra-service' ), 'type' => Controls_Manager::TEXTAREA ) );
		$this->add_control( 'button_text', array( 'label' => __( 'متن دکمه', 'ultra-service' ), 'type' => Controls_Manager::TEXT ) );
		$this->add_control( 'button_url', array( 'label' => __( 'لینک دکمه', 'ultra-service' ), 'type' => Controls_Manager::URL, 'default' => array( 'url' => '' ) ) );
		$this->add_control(
			'title_tag',
			array(
				'label'   => __( 'تگ عنوان', 'ultra-service' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h1',
				'options' => array( 'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'div' => 'div' ),
			)
		);
		$this->add_control(
			'show_calc',
			array(
				'label'        => __( 'نمایش دکمه ماشین‌حساب', 'ultra-service' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);
	}

	protected function render() {
		$s = $this->get_settings_with_defaults();

		$this->render_part(
			'hero',
			array(
				'title'       => $s['title'],
				'subtitle'    => $s['subtitle'],
				'button_text' => $s['button_text'],
				'button_url'  => $this->url_value( $s['button_url'] ),
				'title_tag'   => $s['title_tag'],
				'show_calc'   => 'yes' === $s['show_calc'],
			)
		);
	}
}
