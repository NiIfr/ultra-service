<?php
/**
 * Elementor integration: widget category, widgets and editor assets.
 *
 * Loaded only when Elementor is active.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Ultra_Service_Elementor {

	const CATEGORY = 'ultra-service';

	/**
	 * Widget file => class name, relative to inc/elementor/widgets/.
	 */
	const WIDGETS = array(
		'hero'         => 'Ultra_Service_Widget_Hero',
		'services'     => 'Ultra_Service_Widget_Services',
		'projects'     => 'Ultra_Service_Widget_Projects',
		'testimonials' => 'Ultra_Service_Widget_Testimonials',
		'clients'      => 'Ultra_Service_Widget_Clients',
		'cta'          => 'Ultra_Service_Widget_Cta',
		'calculator'   => 'Ultra_Service_Widget_Calculator',
		'docs-search'  => 'Ultra_Service_Widget_Docs_Search',
	);

	public static function init() {
		add_action( 'elementor/elements/categories_registered', array( __CLASS__, 'register_category' ) );
		add_action( 'elementor/widgets/register', array( __CLASS__, 'register_widgets' ) );
	}

	/**
	 * @param \Elementor\Elements_Manager $manager Elements manager.
	 */
	public static function register_category( $manager ) {
		$manager->add_category(
			self::CATEGORY,
			array(
				'title' => __( 'اولترا سرویس', 'ultra-service' ),
				'icon'  => 'eicon-apps',
			),
			1
		);
	}

	/**
	 * @param \Elementor\Widgets_Manager $manager Widgets manager.
	 */
	public static function register_widgets( $manager ) {
		$dir = get_template_directory() . '/inc/elementor/';

		require_once $dir . 'class-widget-base.php';

		foreach ( self::WIDGETS as $file => $class ) {
			require_once $dir . 'widgets/class-widget-' . $file . '.php';

			if ( class_exists( $class ) ) {
				$manager->register( new $class() );
			}
		}
	}
}

Ultra_Service_Elementor::init();
