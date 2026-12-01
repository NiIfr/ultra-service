<?php
/**
 * Base class for the theme's Elementor widgets.
 *
 * Widgets are thin wrappers: they collect settings and hand them to the same
 * template parts the theme uses, so there is one markup source to maintain.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;

abstract class Ultra_Service_Widget_Base extends Widget_Base {

	public function get_categories() {
		return array( Ultra_Service_Elementor::CATEGORY );
	}

	public function get_style_depends() {
		return array( 'ultra-service-main' );
	}

	/**
	 * Settings that are empty strings fall back to the Customizer defaults
	 * inside the template parts, so they are dropped before rendering.
	 *
	 * @param array $args Template arguments.
	 * @return array
	 */
	protected function clean_args( array $args ) {
		return array_filter(
			$args,
			static function ( $value ) {
				return '' !== $value && null !== $value;
			}
		);
	}

	/**
	 * @param string $slug Template part under template-parts/.
	 * @param array  $args Template arguments.
	 */
	protected function render_part( $slug, array $args = array() ) {
		ob_start();
		get_template_part( 'template-parts/' . $slug, null, $this->clean_args( $args ) );
		$html = ob_get_clean();

		if ( '' === trim( $html ) ) {
			$this->render_empty_notice();
			return;
		}

		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside the template part.
	}

	/**
	 * Visitors see nothing; editors see why the widget is blank.
	 *
	 * @param string $message Optional message.
	 */
	protected function render_empty_notice( $message = '' ) {
		if ( ! \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
			return;
		}

		if ( '' === $message ) {
			$message = __( 'هنوز محتوایی برای نمایش ثبت نشده است.', 'ultra-service' );
		}

		echo '<p class="notice-inline">' . esc_html( $message ) . '</p>';
	}

	/**
	 * Elementor URL control value to a plain URL string.
	 *
	 * @param mixed $value Control value.
	 * @return string
	 */
	protected function url_value( $value ) {
		return is_array( $value ) && ! empty( $value['url'] ) ? esc_url_raw( $value['url'] ) : '';
	}

	/**
	 * @return array Widget settings with every control key present.
	 */
	protected function get_settings_with_defaults() {
		$settings = $this->get_settings_for_display();

		return wp_parse_args(
			is_array( $settings ) ? $settings : array(),
			array(
				'title'        => '',
				'subtitle'     => '',
				'heading'      => '',
				'count'        => 6,
				'button_text'  => '',
				'button_url'   => array(),
				'title_tag'    => 'h1',
				'form_id'      => 0,
				'show_more'    => 'yes',
				'show_calc'    => 'yes',
				'samples_only' => 'yes',
			)
		);
	}

	protected function add_title_control( $default_hint = '' ) {
		$this->add_control(
			'title',
			array(
				'label'       => __( 'عنوان', 'ultra-service' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'description' => $default_hint ? $default_hint : __( 'اگر خالی بماند، عنوان بخش سفارشی‌سازی قالب نمایش داده می‌شود.', 'ultra-service' ),
			)
		);
	}

	protected function add_count_control( $default = 6 ) {
		$this->add_control(
			'count',
			array(
				'label'   => __( 'تعداد', 'ultra-service' ),
				'type'    => Controls_Manager::NUMBER,
				'min'     => 1,
				'max'     => 24,
				'default' => $default,
			)
		);
	}

	protected function register_controls() {
		$this->start_controls_section( 'section_content', array( 'label' => __( 'محتوا', 'ultra-service' ) ) );
		$this->register_content_controls();
		$this->end_controls_section();

		$this->register_style_controls();
	}

	abstract protected function register_content_controls();

	protected function register_style_controls() {
		$this->start_controls_section(
			'section_style_box',
			array(
				'label' => __( 'بخش', 'ultra-service' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'box_bg',
			array(
				'label'     => __( 'پس‌زمینه', 'ultra-service' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .section' => 'background: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'box_padding',
			array(
				'label'      => __( 'فاصله داخلی', 'ultra-service' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', 'rem' ),
				'selectors'  => array(
					'{{WRAPPER}} .section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_text',
			array(
				'label' => __( 'نوشته‌ها', 'ultra-service' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => __( 'رنگ عنوان', 'ultra-service' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .section-title, {{WRAPPER}} .hero-title, {{WRAPPER}} .cta-title, {{WRAPPER}} .home-title, {{WRAPPER}} .home-hero-title, {{WRAPPER}} .page-hero-title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .section-title, {{WRAPPER}} .hero-title, {{WRAPPER}} .cta-title, {{WRAPPER}} .home-title, {{WRAPPER}} .home-hero-title, {{WRAPPER}} .page-hero-title',
			)
		);

		$this->add_control(
			'text_color',
			array(
				'label'     => __( 'رنگ متن', 'ultra-service' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} p, {{WRAPPER}} blockquote' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'text_typography',
				'selector' => '{{WRAPPER}} p, {{WRAPPER}} blockquote',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_cards',
			array(
				'label' => __( 'کارت‌ها', 'ultra-service' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$cards = '{{WRAPPER}} .service-card, {{WRAPPER}} .project-card, {{WRAPPER}} .testimonial-card, {{WRAPPER}} .home-service-card, {{WRAPPER}} .home-project-card, {{WRAPPER}} .home-plan, {{WRAPPER}} .home-testimonial, {{WRAPPER}} .home-blog-card, {{WRAPPER}} .home-form-card, {{WRAPPER}} .us-card';

		$this->add_control(
			'card_bg',
			array(
				'label'     => __( 'پس‌زمینه کارت', 'ultra-service' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					$cards => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'card_radius',
			array(
				'label'      => __( 'گردی گوشه کارت', 'ultra-service' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'selectors'  => array(
					$cards => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'card_shadow',
				'selector' => $cards,
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_buttons',
			array(
				'label' => __( 'دکمه‌ها', 'ultra-service' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'btn_color',
			array(
				'label'     => __( 'رنگ متن دکمه', 'ultra-service' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .btn' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'btn_bg',
			array(
				'label'     => __( 'پس‌زمینه دکمه', 'ultra-service' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .btn' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'btn_radius',
			array(
				'label'      => __( 'گردی دکمه', 'ultra-service' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .btn' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}
}
