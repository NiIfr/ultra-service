<?php
/**
 * Customizer settings for hero, contact details and call-to-action.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @return array<string, string> Default values keyed by theme mod name.
 */
function ultra_service_defaults() {
	return array(
		'hero_title'        => __( 'خدمات حرفه‌ای برای کسب‌وکار شما', 'ultra-service' ),
		'hero_subtitle'     => __( 'راهکارهای کاربردی و قابل اعتماد، با تیمی متعهد در کنار شما.', 'ultra-service' ),
		'hero_button_text'  => __( 'درخواست مشاوره', 'ultra-service' ),
		'hero_button_url'    => '/#consult',
		'services_title'     => __( 'خدمات ما', 'ultra-service' ),
		'projects_title'     => __( 'نمونه‌کارهای ما', 'ultra-service' ),
		'testimonials_title' => __( 'مشتریان درباره ما چه می‌گویند', 'ultra-service' ),
		'clients_title'      => __( 'افتخار همکاری با شما', 'ultra-service' ),
		'cta_title'          => __( 'آماده شروع همکاری هستید؟', 'ultra-service' ),
		'cta_button_text'    => __( 'تماس با ما', 'ultra-service' ),
		'phone'              => '',
		'email'              => '',
		'address'            => '',
		'demo_content'       => '0',
		'calc_enabled'       => '1',
		'calc_page'          => '0',
		'order_page'         => '0',
		'contact_page'       => '0',
		'calc_form_id'       => '0',
		'calc_button_text'   => __( 'سایت خودت رو بساز', 'ultra-service' ),
		'docs_enabled'       => '1',
		'docs_slug'          => 'docs',
		'docs_title'         => __( 'مرکز راهنما و مستندات', 'ultra-service' ),
		'docs_subtitle'      => __( 'پاسخ پرسش‌های رایج، آموزش‌ها و راهنمای استفاده از خدمات.', 'ultra-service' ),
	);
}

/**
 * @param string $key Key from ultra_service_defaults().
 * @return bool
 */
function ultra_service_mod_bool( $key ) {
	return rest_sanitize_boolean( ultra_service_mod( $key ) );
}

/**
 * @param string $key Key from ultra_service_defaults().
 * @return string
 */
function ultra_service_mod( $key ) {
	$defaults = ultra_service_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';

	return (string) get_theme_mod( 'ultra_service_' . $key, $default );
}

function ultra_service_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'ultra_service_home',
		array(
			'title'    => __( 'تنظیمات قالب خدماتی', 'ultra-service' ),
			'priority' => 30,
		)
	);

	$wp_customize->add_section(
		'ultra_service_hero',
		array(
			'title' => __( 'بخش اصلی (Hero)', 'ultra-service' ),
			'panel' => 'ultra_service_home',
		)
	);

	$text_fields = array(
		'hero_title'       => array( __( 'تیتر اصلی', 'ultra-service' ), 'ultra_service_hero', 'text' ),
		'hero_subtitle'    => array( __( 'زیرتیتر', 'ultra-service' ), 'ultra_service_hero', 'textarea' ),
		'hero_button_text' => array( __( 'متن دکمه', 'ultra-service' ), 'ultra_service_hero', 'text' ),
		'hero_button_url'  => array( __( 'لینک دکمه', 'ultra-service' ), 'ultra_service_hero', 'url' ),
	);

	foreach ( $text_fields as $key => $field ) {
		$wp_customize->add_setting(
			'ultra_service_' . $key,
			array(
				'default'           => ultra_service_defaults()[ $key ],
				'sanitize_callback' => 'url' === $field[2] ? 'esc_url_raw' : ( 'textarea' === $field[2] ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
				'transport'         => 'postMessage',
			)
		);

		$wp_customize->add_control(
			'ultra_service_' . $key,
			array(
				'label'   => $field[0],
				'section' => $field[1],
				'type'    => 'textarea' === $field[2] ? 'textarea' : 'text',
			)
		);
	}

	$wp_customize->add_section(
		'ultra_service_sections',
		array(
			'title' => __( 'عناوین بخش‌ها', 'ultra-service' ),
			'panel' => 'ultra_service_home',
		)
	);

	$wp_customize->add_setting(
		'ultra_service_services_title',
		array(
			'default'           => ultra_service_defaults()['services_title'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'ultra_service_services_title',
		array(
			'label'   => __( 'تیتر بخش خدمات', 'ultra-service' ),
			'section' => 'ultra_service_sections',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'ultra_service_cta_title',
		array(
			'default'           => ultra_service_defaults()['cta_title'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'ultra_service_cta_title',
		array(
			'label'   => __( 'تیتر بخش فراخوان (CTA)', 'ultra-service' ),
			'section' => 'ultra_service_sections',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'ultra_service_cta_button_text',
		array(
			'default'           => ultra_service_defaults()['cta_button_text'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'ultra_service_cta_button_text',
		array(
			'label'   => __( 'متن دکمه فراخوان', 'ultra-service' ),
			'section' => 'ultra_service_sections',
			'type'    => 'text',
		)
	);

	$wp_customize->add_section(
		'ultra_service_contact',
		array(
			'title' => __( 'اطلاعات تماس', 'ultra-service' ),
			'panel' => 'ultra_service_home',
		)
	);

	$contact_fields = array(
		'phone'   => array( __( 'شماره تماس', 'ultra-service' ), 'text', 'sanitize_text_field' ),
		'email'   => array( __( 'ایمیل', 'ultra-service' ), 'email', 'sanitize_email' ),
		'address' => array( __( 'آدرس', 'ultra-service' ), 'textarea', 'sanitize_textarea_field' ),
	);

	foreach ( $contact_fields as $key => $field ) {
		$wp_customize->add_setting(
			'ultra_service_' . $key,
			array(
				'default'           => ultra_service_defaults()[ $key ],
				'sanitize_callback' => $field[2],
			)
		);

		$wp_customize->add_control(
			'ultra_service_' . $key,
			array(
				'label'   => $field[0],
				'section' => 'ultra_service_contact',
				'type'    => $field[1],
			)
		);
	}

	$wp_customize->add_section(
		'ultra_service_content_source',
		array(
			'title'       => __( 'منبع محتوا و دمو', 'ultra-service' ),
			'description' => __( 'کارت‌های خدمات، نمونه‌کار، نظرات، مشتریان، بلاگ و مستندات از پست‌های واقعی خوانده می‌شوند. متن‌های ثابت هیرو/FAQ با ویجت‌های المنتور ویرایش می‌شوند. محتوای نمایشی فقط برای پیش‌نمایش طرح است.', 'ultra-service' ),
			'panel'       => 'ultra_service_home',
			'priority'    => 25,
		)
	);

	$wp_customize->add_setting(
		'ultra_service_demo_content',
		array(
			'default'           => ultra_service_defaults()['demo_content'],
			'sanitize_callback' => function ( $value ) {
				return rest_sanitize_boolean( $value ) ? '1' : '0';
			},
		)
	);
	$wp_customize->add_control(
		'ultra_service_demo_content',
		array(
			'label'       => __( 'نمایش محتوای نمایشی وقتی داده واقعی نیست', 'ultra-service' ),
			'description' => __( 'اگر خاموش باشد، آرشیو خالی به‌جای کارت‌های فیک، حالت خالی نشان می‌دهد. ویجت‌های المنتور همچنان متن ذخیره‌شده خودشان را نشان می‌دهند.', 'ultra-service' ),
			'section'     => 'ultra_service_content_source',
			'type'        => 'checkbox',
		)
	);
}
add_action( 'customize_register', 'ultra_service_customize_register' );
