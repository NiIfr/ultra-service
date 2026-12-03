<?php
/**
 * Theme setup, assets, menus and widget areas.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ultra_service_setup() {
	load_theme_textdomain( 'ultra-service', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support(
		'html5',
		array( 'search-form', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'منوی اصلی', 'ultra-service' ),
			'footer'  => __( 'منوی فوتر', 'ultra-service' ),
		)
	);

	add_image_size( 'ultra-service-card', 600, 400, true );
}
add_action( 'after_setup_theme', 'ultra_service_setup' );

function ultra_service_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'ستون فوتر', 'ultra-service' ),
			'id'            => 'footer-1',
			'description'   => __( 'ویجت‌های نمایش داده‌شده در فوتر سایت.', 'ultra-service' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'ultra_service_widgets_init' );

function ultra_service_scripts() {
	wp_enqueue_style(
		'ultra-service-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array(),
		ULTRA_SERVICE_VERSION
	);

	wp_enqueue_style(
		'ultra-service-home',
		get_template_directory_uri() . '/assets/css/home.css',
		array( 'ultra-service-main' ),
		ULTRA_SERVICE_VERSION
	);

	wp_enqueue_style(
		'ultra-service-pages',
		get_template_directory_uri() . '/assets/css/pages.css',
		array( 'ultra-service-home' ),
		ULTRA_SERVICE_VERSION
	);

	wp_enqueue_script(
		'ultra-service-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		ULTRA_SERVICE_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'ultra_service_scripts' );

function ultra_service_preload_font() {
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( get_template_directory_uri() . '/assets/fonts/YekanBakhFaNum-VF.woff2' )
	);
}
add_action( 'wp_head', 'ultra_service_preload_font', 1 );

function ultra_service_fallback_menu() {
	echo '<ul id="primary-menu" class="menu">';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'خانه', 'ultra-service' ) . '</a></li>';
	if ( post_type_exists( 'service' ) ) {
		echo '<li><a href="' . esc_url( get_post_type_archive_link( 'service' ) ) . '">' . esc_html__( 'خدمات', 'ultra-service' ) . '</a></li>';
	}
	if ( post_type_exists( 'ultra_project' ) ) {
		echo '<li><a href="' . esc_url( get_post_type_archive_link( 'ultra_project' ) ) . '">' . esc_html__( 'نمونه‌کارها', 'ultra-service' ) . '</a></li>';
	}
	if ( post_type_exists( 'ultra_doc' ) && ultra_service_mod_bool( 'docs_enabled' ) ) {
		echo '<li><a href="' . esc_url( get_post_type_archive_link( 'ultra_doc' ) ) . '">' . esc_html__( 'مستندات', 'ultra-service' ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Flush rewrite rules once after theme updates so CPT archives resolve.
 */
function ultra_service_maybe_flush_rewrites() {
	$stored = get_option( 'ultra_service_rewrite_version' );
	if ( ULTRA_SERVICE_VERSION === $stored ) {
		return;
	}
	flush_rewrite_rules( false );
	update_option( 'ultra_service_rewrite_version', ULTRA_SERVICE_VERSION );
}
add_action( 'init', 'ultra_service_maybe_flush_rewrites', 99 );

function ultra_service_flush_rewrites_on_switch() {
	flush_rewrite_rules( false );
	update_option( 'ultra_service_rewrite_version', ULTRA_SERVICE_VERSION );
}
add_action( 'after_switch_theme', 'ultra_service_flush_rewrites_on_switch' );
