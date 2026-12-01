<?php
/**
 * Integration with the UltraFact (اولترا فکت) price calculator plugin.
 *
 * The plugin keeps its own data, payment gateways, PDF and admin screens.
 * The theme only styles the calculator, wires it into pages and exposes
 * its settings in the Customizer.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ultra_service_ultrafact_active() {
	return defined( 'ULTRAFACT_VERSION' ) && shortcode_exists( 'ultrafact' );
}

function ultra_service_calculator_enabled() {
	return ultra_service_mod_bool( 'calc_enabled' ) && ultra_service_ultrafact_active();
}

/**
 * @return string Permalink of the calculator page, or an empty string.
 */
function ultra_service_calculator_url() {
	if ( ! ultra_service_calculator_enabled() ) {
		return '';
	}

	$page_id = absint( ultra_service_mod( 'calc_page' ) );
	if ( ! $page_id || 'publish' !== get_post_status( $page_id ) ) {
		return '';
	}

	return (string) get_permalink( $page_id );
}

/**
 * @param int $form_id Form id; 0 lets the plugin use the first published form.
 * @return string Calculator HTML.
 */
function ultra_service_render_calculator( $form_id = 0 ) {
	if ( ! ultra_service_ultrafact_active() ) {
		return '';
	}

	$form_id = $form_id ? absint( $form_id ) : absint( ultra_service_mod( 'calc_form_id' ) );

	return do_shortcode( sprintf( '[ultrafact id="%d"]', $form_id ) );
}

/**
 * Load the theme overrides only when the calculator is actually rendered.
 * The plugin enqueues its own stylesheet from inside the shortcode, so the
 * override registers it as a dependency and loads right after it.
 */
function ultra_service_ultrafact_register_assets() {
	wp_register_style(
		'ultra-service-ultrafact',
		get_template_directory_uri() . '/assets/css/ultrafact.css',
		array( 'ultra-service-main', 'ultrafact' ),
		ULTRA_SERVICE_VERSION
	);

	// Load both stylesheets in the head when the page is known to use the
	// calculator, so it does not flash unstyled while the footer styles load.
	$post = is_singular() ? get_post() : null;
	if ( $post && ( is_page_template( 'template-calculator.php' ) || has_shortcode( $post->post_content, 'ultrafact' ) ) ) {
		wp_enqueue_style( 'ultra-service-ultrafact' );
	}
}
add_action( 'wp_enqueue_scripts', 'ultra_service_ultrafact_register_assets', 20 );

function ultra_service_ultrafact_enqueue_on_render( $output, $tag ) {
	if ( 'ultrafact' === $tag ) {
		wp_enqueue_style( 'ultra-service-ultrafact' );
	}

	return $output;
}
add_filter( 'do_shortcode_tag', 'ultra_service_ultrafact_enqueue_on_render', 10, 2 );

function ultra_service_ultrafact_missing_notice() {
	if ( ultra_service_ultrafact_active() || ! ultra_service_mod_bool( 'calc_enabled' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->id, array( 'themes', 'dashboard' ), true ) ) {
		return;
	}

	printf(
		'<div class="notice notice-warning is-dismissible"><p>%s</p></div>',
		esc_html__( 'ماشین‌حساب قیمت قالب «اولترا سرویس» به افزونه «اولترا فکت» نیاز دارد. افزونه را نصب و فعال کنید یا ماشین‌حساب را از بخش سفارشی‌سازی غیرفعال کنید.', 'ultra-service' )
	);
}
add_action( 'admin_notices', 'ultra_service_ultrafact_missing_notice' );

function ultra_service_ultrafact_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'ultra_service_calculator',
		array(
			'title'       => __( 'ماشین‌حساب قیمت', 'ultra-service' ),
			'description' => ultra_service_ultrafact_active()
				? __( 'افزونه اولترا فکت فعال است.', 'ultra-service' )
				: __( 'افزونه اولترا فکت نصب یا فعال نیست.', 'ultra-service' ),
			'panel'       => 'ultra_service_home',
		)
	);

	$wp_customize->add_setting(
		'ultra_service_calc_enabled',
		array(
			'default'           => true,
			'sanitize_callback' => 'rest_sanitize_boolean',
		)
	);
	$wp_customize->add_control(
		'ultra_service_calc_enabled',
		array(
			'label'   => __( 'فعال‌سازی ماشین‌حساب قیمت', 'ultra-service' ),
			'section' => 'ultra_service_calculator',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'ultra_service_calc_page',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'ultra_service_calc_page',
		array(
			'label'       => __( 'برگه ماشین‌حساب', 'ultra-service' ),
			'description' => __( 'برگه‌ای که از قالب «محاسبه قیمت» استفاده می‌کند. دکمه‌های صفحه اصلی به آن لینک می‌شوند.', 'ultra-service' ),
			'section'     => 'ultra_service_calculator',
			'type'        => 'dropdown-pages',
		)
	);

	$wp_customize->add_setting(
		'ultra_service_calc_form_id',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'ultra_service_calc_form_id',
		array(
			'label'       => __( 'شناسه فرم', 'ultra-service' ),
			'description' => __( 'شناسه فرم در اولترا فکت. با صفر، اولین فرم منتشرشده استفاده می‌شود.', 'ultra-service' ),
			'section'     => 'ultra_service_calculator',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 0 ),
		)
	);

	$wp_customize->add_setting(
		'ultra_service_calc_button_text',
		array(
			'default'           => ultra_service_defaults()['calc_button_text'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'ultra_service_calc_button_text',
		array(
			'label'   => __( 'متن دکمه ماشین‌حساب', 'ultra-service' ),
			'section' => 'ultra_service_calculator',
			'type'    => 'text',
		)
	);
}
add_action( 'customize_register', 'ultra_service_ultrafact_customize_register' );
