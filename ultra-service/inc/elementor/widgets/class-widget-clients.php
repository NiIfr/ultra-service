<?php
/**
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

class Ultra_Service_Widget_Clients extends Ultra_Service_Widget_Base {

	public function get_name() {
		return 'ultra_service_clients';
	}

	public function get_title() {
		return __( 'لوگوی مشتریان', 'ultra-service' );
	}

	public function get_icon() {
		return 'eicon-logo';
	}

	public function get_keywords() {
		return array( 'clients', 'logos', 'مشتریان', 'لوگو' );
	}

	protected function register_content_controls() {
		$this->add_title_control();
		$this->add_count_control( 12 );
	}

	protected function render() {
		$s = $this->get_settings_with_defaults();

		$this->render_part(
			'client-logos',
			array(
				'title' => $s['title'],
				'count' => $s['count'],
			)
		);
	}
}
