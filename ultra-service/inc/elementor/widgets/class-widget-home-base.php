<?php
/**
 * Schema-driven Elementor widget base for section templates.
 *
 * Generates Elementor controls automatically from a section's default data
 * array (strings, textareas, URLs, icon selects, switchers, and repeaters),
 * then passes the saved settings straight into the matching template part.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

abstract class Ultra_Service_Widget_Home_Base extends Ultra_Service_Widget_Base {

	/**
	 * Section key inside the defaults map (e.g. 'hero', 'services').
	 *
	 * @return string
	 */
	abstract protected function section_key();

	/**
	 * Default schema array for this widget's section.
	 *
	 * Subclasses for inner pages override this to point at their page content helper.
	 *
	 * @return array<string, mixed>
	 */
	protected function section_defaults() {
		return ultra_service_home_section( $this->section_key() );
	}

	/**
	 * Template part slug relative to template-parts/.
	 *
	 * @return string
	 */
	protected function template_slug() {
		return 'home/' . $this->section_key();
	}

	public function get_style_depends() {
		return array( 'ultra-service-main', 'ultra-service-home' );
	}

	/**
	 * Register a single scalar control on either the widget or a Repeater.
	 *
	 * @param object $target  Widget or Repeater instance.
	 * @param string $key     Field key.
	 * @param mixed  $default Default value from schema.
	 */
	protected function add_schema_control( $target, $key, $default ) {
		$label = ultra_service_home_label( $key );

		if ( 'content_source' === $key ) {
			$target->add_control(
				$key,
				array(
					'label'   => $label,
					'type'    => Controls_Manager::SELECT,
					'options' => array(
						'auto'   => __( 'خودکار (پست واقعی، وگرنه آیتم‌های ویجت)', 'ultra-service' ),
						'posts'  => __( 'فقط پست‌های وردپرس', 'ultra-service' ),
						'manual' => __( 'فقط آیتم‌های این ویجت', 'ultra-service' ),
					),
					'default' => is_string( $default ) && $default ? $default : 'auto',
				)
			);
			return;
		}

		if ( is_bool( $default ) ) {
			$target->add_control(
				$key,
				array(
					'label'        => $label,
					'type'         => Controls_Manager::SWITCHER,
					'label_on'     => __( 'بله', 'ultra-service' ),
					'label_off'    => __( 'خیر', 'ultra-service' ),
					'return_value' => 'yes',
					'default'      => $default ? 'yes' : '',
				)
			);
			return;
		}

		if ( 'icon' === $key && function_exists( 'ultra_service_icon_paths' ) ) {
			$keys    = array_keys( ultra_service_icon_paths() );
			$options = array_combine( $keys, $keys );
			$target->add_control(
				$key,
				array(
					'label'   => $label,
					'type'    => Controls_Manager::SELECT,
					'options' => $options,
					'default' => (string) $default,
				)
			);
			return;
		}

		if ( 'url' === $key || '_url' === substr( $key, -4 ) ) {
			$target->add_control(
				$key,
				array(
					'label'   => $label,
					'type'    => Controls_Manager::URL,
					'default' => array( 'url' => (string) $default ),
				)
			);
			return;
		}

		if ( ultra_service_home_is_multiline( $key ) ) {
			$target->add_control(
				$key,
				array(
					'label'   => $label,
					'type'    => Controls_Manager::TEXTAREA,
					'rows'    => 4,
					'default' => (string) $default,
				)
			);
			return;
		}

		$target->add_control(
			$key,
			array(
				'label'       => $label,
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => (string) $default,
			)
		);
	}

	/**
	 * Convert schema repeater items to Elementor default format (URLs as arrays, bools as 'yes'/'').
	 *
	 * @param array<int, array<string, mixed>> $items Raw items.
	 * @return array<int, array<string, mixed>>
	 */
	protected function prepare_repeater_defaults( array $items ) {
		$prepared = array();

		foreach ( $items as $item ) {
			if ( ! is_array( $item ) ) {
				continue;
			}
			$row = array();
			foreach ( $item as $k => $v ) {
				if ( is_bool( $v ) ) {
					$row[ $k ] = $v ? 'yes' : '';
				} elseif ( 'url' === $k || '_url' === substr( $k, -4 ) ) {
					$row[ $k ] = array( 'url' => (string) $v );
				} else {
					$row[ $k ] = $v;
				}
			}
			$prepared[] = $row;
		}

		return $prepared;
	}

	protected function register_content_controls() {
		$schema = $this->section_defaults();

		foreach ( $schema as $key => $default ) {
			if ( is_array( $default ) ) {
				$first = reset( $default );
				if ( ! is_array( $first ) ) {
					continue;
				}

				$repeater = new Repeater();
				foreach ( $first as $sub_key => $sub_default ) {
					$this->add_schema_control( $repeater, $sub_key, $sub_default );
				}

				$title_field = '';
				foreach ( array( 'title', 'name', 'label', 'text', 'value' ) as $candidate ) {
					if ( array_key_exists( $candidate, $first ) ) {
						$title_field = '{{{' . $candidate . '}}}';
						break;
					}
				}

				$this->add_control(
					$key,
					array(
						'label'       => ultra_service_home_label( $key ),
						'type'        => Controls_Manager::REPEATER,
						'fields'      => $repeater->get_controls(),
						'default'     => $this->prepare_repeater_defaults( $default ),
						'title_field' => $title_field,
					)
				);
				continue;
			}

			$this->add_schema_control( $this, $key, $default );
		}
	}

	/**
	 * Normalize Elementor display settings back to the plain shape templates expect.
	 *
	 * @param array<string, mixed> $settings Raw settings from get_settings_for_display().
	 * @return array<string, mixed>
	 */
	protected function extract_section_args( array $settings ) {
		$schema = $this->section_defaults();
		$args   = array();

		foreach ( $schema as $key => $default ) {
			if ( ! array_key_exists( $key, $settings ) ) {
				continue;
			}

			$val = $settings[ $key ];

			if ( is_array( $default ) ) {
				if ( ! is_array( $val ) ) {
					continue;
				}
				$first = reset( $default );
				$rows  = array();
				foreach ( $val as $item ) {
					if ( ! is_array( $item ) ) {
						continue;
					}
					$row = array();
					foreach ( $first as $sub_key => $sub_default ) {
						$sub_val = array_key_exists( $sub_key, $item ) ? $item[ $sub_key ] : $sub_default;
						if ( 'url' === $sub_key || '_url' === substr( $sub_key, -4 ) ) {
							$row[ $sub_key ] = is_array( $sub_val ) ? $this->url_value( $sub_val ) : (string) $sub_val;
						} else {
							$row[ $sub_key ] = $sub_val;
						}
					}
					$rows[] = $row;
				}
				$args[ $key ] = $rows;
				continue;
			}

			if ( 'url' === $key || '_url' === substr( $key, -4 ) ) {
				$args[ $key ] = is_array( $val ) ? $this->url_value( $val ) : (string) $val;
				continue;
			}

			$args[ $key ] = $val;
		}

		return $args;
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$args     = $this->extract_section_args( is_array( $settings ) ? $settings : array() );

		if ( function_exists( 'ultra_service_mark_widget_args' ) ) {
			$args = ultra_service_mark_widget_args( $args );
		}

		$this->render_part( $this->template_slug(), $args );
	}
}
