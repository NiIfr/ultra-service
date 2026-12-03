<?php
/**
 * Documentation / Knowledge Base page defaults.
 *
 * Live hierarchical `doc_category` terms (product → section → articles)
 * override the sample cards once documents are published.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

ultra_service_pages_registry(
	'docs',
	array(
		'hero'       => array(
			'eyebrow'     => 'مرکز مستندات و پایگاه دانش فنی وب‌لبز',
			'title'       => 'راهنمای جامع قالب‌ها، افزونه‌ها و معماری فنی',
			'description' => 'تب محصول را انتخاب کنید، کارت دسته را ببینید و روی عنوان توضیح‌دار کلیک کنید.',
			'tags'        => "قالب اولترا مارکت\nقالب اولترا سرویس\nهمگانی و ووکامرس\nفاکتورساز اولترا فکت\nنصب و بهینه‌سازی",
		),
		'categories' => array(
			'eyebrow'        => 'سلسله‌مراتب سه‌مرحله‌ای',
			'title'          => 'تب محصول را بزنید، کارت دسته را ببینید، روی عنوان کلیک کنید',
			'description'    => 'سطح ۱ تب‌های محصول/قالب، سطح ۲ کارت‌هایی مثل همگانی و ووکامرس، سطح ۳ عنوان‌های توضیح‌دار مقالات است.',
			'content_source' => 'auto',
			'items'          => array(
				array(
					'icon'       => 'layers',
					'title'      => 'قالب اولترا مارکت',
					'text'       => 'مستندات فروشگاهی اولترا مارکت؛ از نصب تا ووکامرس و پرداخت.',
					'url'        => '#docs-categories',
					'categories' => array(
						array(
							'title'  => 'همگانی',
							'titles' => "نصب و پیش‌نیازها\nفعال‌سازی لایسنس\nتنظیمات عمومی قالب",
						),
						array(
							'title'  => 'ووکامرس',
							'titles' => "پیکربندی فروشگاه\nصفحه محصول و سبد\nاتصال درگاه پرداخت",
						),
						array(
							'title'  => 'المنتور',
							'titles' => "ویجت‌های اختصاصی\nهدر و فوتر Theme Builder",
						),
					),
				),
				array(
					'icon'       => 'sparkles',
					'title'      => 'قالب اولترا سرویس',
					'text'       => 'مستندات قالب خدماتی وب‌لبز؛ صفحه اصلی، سفارش و پایگاه دانش.',
					'url'        => '#docs-categories',
					'categories' => array(
						array(
							'title'  => 'همگانی',
							'titles' => "نصب قالب و CPTها\nسفارشی‌سازی رنگ و فونت\nمنو و Aside موبایل",
						),
						array(
							'title'  => 'سفارش و فاکتورساز',
							'titles' => "مسیر سایت خودت رو بساز\nاتصال UltraFact\nپیگیری لینک سفارش",
						),
						array(
							'title'  => 'مستندات',
							'titles' => "ساختار سه‌سطحی دسته‌ها\nجستجوی پایگاه دانش",
						),
					),
				),
				array(
					'icon'       => 'calculator',
					'title'      => 'افزونه اولترا فکت',
					'text'       => 'راهنمای ماشین‌حساب قیمت، پیش‌فاکتور و درگاه‌ها.',
					'url'        => '#docs-categories',
					'categories' => array(
						array(
							'title'  => 'شروع کار',
							'titles' => "نصب افزونه\nشورت‌کد ماشین‌حساب\nشورت‌کد لینک سفارش",
						),
						array(
							'title'  => 'پرداخت',
							'titles' => "زرین‌پال\nاسنپ‌پی و دیجی‌پی\nبیعانه و مانده",
						),
					),
				),
			),
		),
		'cta'        => array(
			'eyebrow'            => 'پشتیبانی تخصصی وب‌لبز',
			'title'              => 'پاسخ سوال فنی خود را در مستندات پیدا نکردید؟',
			'text'               => 'تیم مهندسی وب‌لبز آماده راهنمایی شما برای نصب، شخصی‌سازی یا توسعه امکانات اختصاصی است.',
			'button_text'        => 'ارسال درخواست پشتیبانی',
			'button_url'         => '/contact/',
			'secondary_cta_text' => 'سفارش سفارشی‌سازی',
			'secondary_cta_url'  => '/order/',
		),
	)
);
