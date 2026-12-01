<?php
/**
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

class Ultra_Service_Widget_Cta extends Ultra_Service_Widget_Base {

	public function get_name() {
		return 'ultra_service_cta';
	}

	public function get_title() {
		return __( 'فراخوان تماس', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-call-to-action';
	}

	public function get_keywords() {
		return array( 'cta', 'contact', 'تماس' );
	}

	protected function register_content_controls() {
		$this->add_title_control();
		$this->add_control( 'button_text', array( 'label' => __( 'متن دکمه', 'ultra-service' ), 'type' => Controls_Manager::TEXT ) );
		$this->add_control( 'button_url', array( 'label' => __( 'لینک دکمه', 'ultra-service' ), 'type' => Controls_Manager::URL, 'default' => array( 'url' => '' ) ) );
	}

	protected function render() {
		$s = $this->get_settings_with_defaults();

		$this->render_part(
			'cta',
			array(
				'title'       => $s['title'],
				'button_text' => $s['button_text'],
				'button_url'  => $this->url_value( $s['button_url'] ),
			)
		);
	}
}
