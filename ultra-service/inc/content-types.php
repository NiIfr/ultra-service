<?php
/**
 * Clients, testimonials and projects (portfolio).
 *
 * Clients and testimonials have no public URLs and are not exposed through the
 * REST API: customer details stay in the admin and only what a template
 * explicitly prints (name, logo, quote) is shown.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ultra_service_register_content_types() {
	register_post_type(
		'ultra_client',
		array(
			'labels'              => array(
				'name'          => __( 'مشتریان', 'ultra-service' ),
				'singular_name' => __( 'مشتری', 'ultra-service' ),
				'add_new'       => __( 'افزودن مشتری', 'ultra-service' ),
				'add_new_item'  => __( 'افزودن مشتری جدید', 'ultra-service' ),
				'edit_item'     => __( 'ویرایش مشتری', 'ultra-service' ),
				'all_items'     => __( 'همه مشتریان', 'ultra-service' ),
				'search_items'  => __( 'جستجوی مشتریان', 'ultra-service' ),
				'not_found'     => __( 'مشتری یافت نشد.', 'ultra-service' ),
				'featured_image' => __( 'لوگوی مشتری', 'ultra-service' ),
				'set_featured_image' => __( 'انتخاب لوگو', 'ultra-service' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_rest'        => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'has_archive'         => false,
			'rewrite'             => false,
			'query_var'           => false,
			'menu_icon'           => 'dashicons-groups',
			'menu_position'       => 22,
			'supports'            => array( 'title', 'thumbnail', 'page-attributes' ),
		)
	);

	register_post_type(
		'ultra_testimonial',
		array(
			'labels'              => array(
				'name'          => __( 'نظرات مشتریان', 'ultra-service' ),
				'singular_name' => __( 'نظر مشتری', 'ultra-service' ),
				'add_new'       => __( 'افزودن نظر', 'ultra-service' ),
				'add_new_item'  => __( 'افزودن نظر جدید', 'ultra-service' ),
				'edit_item'     => __( 'ویرایش نظر', 'ultra-service' ),
				'all_items'     => __( 'همه نظرات', 'ultra-service' ),
				'search_items'  => __( 'جستجوی نظرات', 'ultra-service' ),
				'not_found'     => __( 'نظری یافت نشد.', 'ultra-service' ),
				'featured_image' => __( 'تصویر نویسنده', 'ultra-service' ),
				'set_featured_image' => __( 'انتخاب تصویر', 'ultra-service' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_rest'        => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'has_archive'         => false,
			'rewrite'             => false,
			'query_var'           => false,
			'menu_icon'           => 'dashicons-format-quote',
			'menu_position'       => 23,
			'supports'            => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
		)
	);

	register_taxonomy(
		'ultra_project_cat',
		'ultra_project',
		array(
			'labels'            => array(
				'name'          => __( 'دسته‌بندی پروژه‌ها', 'ultra-service' ),
				'singular_name' => __( 'دسته‌بندی', 'ultra-service' ),
				'add_new_item'  => __( 'افزودن دسته‌بندی', 'ultra-service' ),
				'edit_item'     => __( 'ویرایش دسته‌بندی', 'ultra-service' ),
				'all_items'     => __( 'همه دسته‌بندی‌ها', 'ultra-service' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => 'project-category',
				'with_front' => false,
			),
		)
	);

	register_post_type(
		'ultra_project',
		array(
			'labels'        => array(
				'name'          => __( 'پروژه‌ها و نمونه‌کارها', 'ultra-service' ),
				'singular_name' => __( 'پروژه', 'ultra-service' ),
				'add_new'       => __( 'افزودن پروژه', 'ultra-service' ),
				'add_new_item'  => __( 'افزودن پروژه جدید', 'ultra-service' ),
				'edit_item'     => __( 'ویرایش پروژه', 'ultra-service' ),
				'view_item'     => __( 'مشاهده پروژه', 'ultra-service' ),
				'all_items'     => __( 'همه پروژه‌ها', 'ultra-service' ),
				'search_items'  => __( 'جستجوی پروژه‌ها', 'ultra-service' ),
				'not_found'     => __( 'پروژه‌ای یافت نشد.', 'ultra-service' ),
			),
			'public'        => true,
			'has_archive'   => true,
			'rewrite'       => array(
				'slug'       => 'projects',
				'with_front' => false,
			),
			'menu_icon'     => 'dashicons-portfolio',
			'menu_position' => 24,
			'show_in_rest'  => true,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'ultra_service_register_content_types' );

/**
 * Expose project meta to REST so portfolio items can be created/edited via the API.
 */
function ultra_service_register_project_meta() {
	$auth = static function () {
		return current_user_can( 'edit_posts' );
	};

	register_post_meta(
		'ultra_project',
		'_ultra_project_url',
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'auth_callback'     => $auth,
			'sanitize_callback' => 'esc_url_raw',
		)
	);

	register_post_meta(
		'ultra_project',
		'_ultra_project_year',
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'auth_callback'     => $auth,
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	register_post_meta(
		'ultra_project',
		'_ultra_project_sample',
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'auth_callback'     => $auth,
			'sanitize_callback' => static function ( $value ) {
				return $value ? '1' : '';
			},
		)
	);
}
add_action( 'init', 'ultra_service_register_project_meta' );

function ultra_service_projects_pre_get_posts( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( $query->is_post_type_archive( 'ultra_project' ) || $query->is_tax( 'ultra_project_cat' ) ) {
		$query->set( 'posts_per_page', -1 );
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
	}
}
add_action( 'pre_get_posts', 'ultra_service_projects_pre_get_posts' );

/* -------------------------------------------------------------------------
 * Queries used by templates and Elementor widgets
 * ---------------------------------------------------------------------- */

/**
 * Clients flagged for display that have a logo.
 *
 * @param int $count Number of clients.
 * @return WP_Query
 */
function ultra_service_get_clients( $count = 12 ) {
	return new WP_Query(
		array(
			'post_type'      => 'ultra_client',
			'posts_per_page' => absint( $count ),
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'meta_query'     => array(
				array(
					'key'   => '_ultra_client_show',
					'value' => '1',
				),
				array(
					'key'     => '_thumbnail_id',
					'compare' => 'EXISTS',
				),
			),
			'no_found_rows'  => true,
		)
	);
}

/**
 * @param int $count Number of testimonials.
 * @return WP_Query
 */
function ultra_service_get_testimonials( $count = 6 ) {
	return new WP_Query(
		array(
			'post_type'      => 'ultra_testimonial',
			'posts_per_page' => absint( $count ),
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'no_found_rows'  => true,
		)
	);
}

/**
 * @param int  $count        Number of projects; use -1 for all published projects.
 * @param bool $samples_only Only projects flagged as featured samples.
 * @return WP_Query
 */
function ultra_service_get_projects( $count = 6, $samples_only = false ) {
	$count = (int) $count;
	$args  = array(
		'post_type'      => 'ultra_project',
		'posts_per_page' => ( $count < 0 ) ? -1 : absint( $count ),
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
		'no_found_rows'  => true,
	);

	if ( $samples_only ) {
		$args['meta_query'] = array(
			array(
				'key'   => '_ultra_project_sample',
				'value' => '1',
			),
		);
	}

	return new WP_Query( $args );
}

/**
 * @param int $rating Rating from 1 to 5.
 */
function ultra_service_rating_stars( $rating ) {
	$rating = max( 0, min( 5, (int) $rating ) );
	if ( ! $rating ) {
		return;
	}

	printf(
		'<span class="rating" role="img" aria-label="%s">',
		/* translators: %d: rating out of five. */
		esc_attr( sprintf( __( 'امتیاز %d از ۵', 'ultra-service' ), $rating ) )
	);
	for ( $i = 1; $i <= 5; $i++ ) {
		echo '<span class="rating-star' . ( $i <= $rating ? ' is-filled' : '' ) . '" aria-hidden="true">★</span>';
	}
	echo '</span>';
}

function ultra_service_content_customize_register( $wp_customize ) {
	$fields = array(
		'projects_title'     => __( 'تیتر بخش نمونه‌کارها', 'ultra-service' ),
		'testimonials_title' => __( 'تیتر بخش نظرات مشتریان', 'ultra-service' ),
		'clients_title'      => __( 'تیتر بخش مشتریان', 'ultra-service' ),
	);

	foreach ( $fields as $key => $label ) {
		$wp_customize->add_setting(
			'ultra_service_' . $key,
			array(
				'default'           => ultra_service_defaults()[ $key ],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'ultra_service_' . $key,
			array(
				'label'   => $label,
				'section' => 'ultra_service_sections',
				'type'    => 'text',
			)
		);
	}
}
add_action( 'customize_register', 'ultra_service_content_customize_register' );
