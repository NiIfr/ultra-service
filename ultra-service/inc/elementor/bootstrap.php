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
		'hero'              => 'Ultra_Service_Widget_Hero',
		'services'          => 'Ultra_Service_Widget_Services',
		'projects'          => 'Ultra_Service_Widget_Projects',
		'testimonials'      => 'Ultra_Service_Widget_Testimonials',
		'clients'           => 'Ultra_Service_Widget_Clients',
		'cta'               => 'Ultra_Service_Widget_Cta',
		'calculator'        => 'Ultra_Service_Widget_Calculator',
		'order-status'      => 'Ultra_Service_Widget_Order_Status',
		'docs-search'       => 'Ultra_Service_Widget_Docs_Search',
		'home-hero'         => 'Ultra_Service_Widget_Home_Hero',
		'home-brands'       => 'Ultra_Service_Widget_Home_Brands',
		'home-services'     => 'Ultra_Service_Widget_Home_Services',
		'home-projects'     => 'Ultra_Service_Widget_Home_Projects',
		'home-why'          => 'Ultra_Service_Widget_Home_Why',
		'home-pricing'      => 'Ultra_Service_Widget_Home_Pricing',
		'home-promo'        => 'Ultra_Service_Widget_Home_Promo',
		'home-testimonials' => 'Ultra_Service_Widget_Home_Testimonials',
		'home-blog'         => 'Ultra_Service_Widget_Home_Blog',
		'home-consult'      => 'Ultra_Service_Widget_Home_Consult',
		'services-hero'     => 'Ultra_Service_Widget_Services_Hero',
		'services-catalog'  => 'Ultra_Service_Widget_Services_Catalog',
		'services-process'  => 'Ultra_Service_Widget_Services_Process',
		'services-stack'    => 'Ultra_Service_Widget_Services_Stack',
		'services-faq'      => 'Ultra_Service_Widget_Services_Faq',
		'services-cta'      => 'Ultra_Service_Widget_Services_Cta',
		'projects-hero'     => 'Ultra_Service_Widget_Projects_Hero',
		'projects-case'     => 'Ultra_Service_Widget_Projects_Case',
		'projects-showcase' => 'Ultra_Service_Widget_Projects_Showcase',
		'projects-cta'      => 'Ultra_Service_Widget_Projects_Cta',
		'order-hero'        => 'Ultra_Service_Widget_Order_Hero',
		'order-types'       => 'Ultra_Service_Widget_Order_Types',
		'order-compare'     => 'Ultra_Service_Widget_Order_Compare',
		'order-guarantees'  => 'Ultra_Service_Widget_Order_Guarantees',
		'order-form'        => 'Ultra_Service_Widget_Order_Form',
		'order-faq'         => 'Ultra_Service_Widget_Order_Faq',
		'calculator-hero'     => 'Ultra_Service_Widget_Calculator_Hero',
		'calculator-gateways' => 'Ultra_Service_Widget_Calculator_Gateways',
		'calculator-faq'      => 'Ultra_Service_Widget_Calculator_Faq',
		'calculator-cta'      => 'Ultra_Service_Widget_Calculator_Cta',
		'docs-hero'           => 'Ultra_Service_Widget_Docs_Hero',
		'docs-categories'     => 'Ultra_Service_Widget_Docs_Categories',
		'docs-cta'            => 'Ultra_Service_Widget_Docs_Cta',
		'contact-hero'        => 'Ultra_Service_Widget_Contact_Hero',
		'contact-main'        => 'Ultra_Service_Widget_Contact_Main',
		'contact-faq'         => 'Ultra_Service_Widget_Contact_Faq',
		'aside-drawer'        => 'Ultra_Service_Widget_Aside_Drawer',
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
		require_once $dir . 'widgets/class-widget-home-base.php';
		require_once $dir . 'widgets/class-widget-page-base.php';

		foreach ( self::WIDGETS as $file => $class ) {
			require_once $dir . 'widgets/class-widget-' . $file . '.php';

			if ( class_exists( $class ) ) {
				$manager->register( new $class() );
			}
		}
	}
}

Ultra_Service_Elementor::init();
