<?php
/**
 * Custom post type for services.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ultra_service_register_post_types() {
	register_post_type(
		'service',
		array(
			'labels'        => array(
				'name'          => __( 'خدمات', 'ultra-service' ),
				'singular_name' => __( 'خدمت', 'ultra-service' ),
				'add_new'       => __( 'افزودن خدمت', 'ultra-service' ),
				'add_new_item'  => __( 'افزودن خدمت جدید', 'ultra-service' ),
				'edit_item'     => __( 'ویرایش خدمت', 'ultra-service' ),
				'new_item'      => __( 'خدمت جدید', 'ultra-service' ),
				'view_item'     => __( 'مشاهده خدمت', 'ultra-service' ),
				'all_items'     => __( 'همه خدمات', 'ultra-service' ),
				'search_items'  => __( 'جستجوی خدمات', 'ultra-service' ),
				'not_found'     => __( 'خدمتی یافت نشد.', 'ultra-service' ),
			),
			'public'        => true,
			'has_archive'   => true,
			'rewrite'       => array( 'slug' => 'services' ),
			'menu_icon'     => 'dashicons-hammer',
			'menu_position' => 20,
			'show_in_rest'  => true,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'ultra_service_register_post_types' );

function ultra_service_flush_rewrite_rules() {
	ultra_service_register_post_types();
	ultra_service_register_docs();
	ultra_service_register_content_types();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'ultra_service_flush_rewrite_rules' );

/**
 * @param int $count Number of services to return.
 * @return WP_Query
 */
function ultra_service_get_services( $count = 6 ) {
	return new WP_Query(
		array(
			'post_type'      => 'service',
			'posts_per_page' => absint( $count ),
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'no_found_rows'  => true,
		)
	);
}
