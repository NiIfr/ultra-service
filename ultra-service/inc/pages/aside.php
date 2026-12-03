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
					'label' => 'سایت خودت رو بساز',
					'url'   => '/calculator/',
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
					'label' => 'سفارش طراحی سایت',
					'url'   => '/order/',
				),
				array(
					'icon'  => 'phone',
					'label' => 'تماس و مشاوره',
					'url'   => '/contact/',
				),
			),
			'primary_text'   => 'سایت خودت رو بساز',
			'primary_url'    => '/calculator/',
			'secondary_text' => 'شروع همکاری و مشاوره',
			'secondary_url'  => '/contact/',
			'phone'          => '0930-082-2695',
			'email'          => 'weblabs.ir@gmail.com',
		),
	)
);
