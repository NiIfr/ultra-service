<?php
/**
 * Shared mobile navigation Aside drawer defaults (from Aside.svg).
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

ultra_service_pages_registry(
	'aside',
	array(
		'drawer' => array(
			'brand_name'     => 'وب‌لبز',
			'brand_tagline'  => 'آژانس مهندسی توسعه وب',
			'links'          => array(
				array(
					'icon'  => 'home',
					'label' => 'صفحه اصلی',
					'url'   => '/',
				),
				array(
					'icon'  => 'monitor',
					'label' => 'خدمات تخصصی',
					'url'   => '/services/',
				),
				array(
					'icon'  => 'sparkles',
					'label' => 'سفارش طراحی سایت',
					'url'   => '/order/',
				),
				array(
					'icon'  => 'briefcase',
					'label' => 'نمونه‌کارها',
					'url'   => '/projects/',
				),
				array(
					'icon'  => 'book',
					'label' => 'مستندات فنی',
					'url'   => '/docs/',
				),
				array(
					'icon'  => 'calculator',
					'label' => 'فاکتورساز آنلاین',
					'url'   => '/calculator/',
				),
				array(
					'icon'  => 'phone',
					'label' => 'تماس و مشاوره',
					'url'   => '/contact/',
				),
			),
			'primary_text'   => 'شروع همکاری و مشاوره',
			'primary_url'    => '/contact/',
			'secondary_text' => 'فاکتورساز آنلاین و برآورد',
			'secondary_url'  => '/calculator/',
			'phone'          => '0930-082-2695',
			'email'          => 'weblabs.ir@gmail.com',
		),
	)
);
