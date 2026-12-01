<?php
/**
 * Lightweight documentation / knowledge base.
 *
 * Can be switched off from Customizer > تنظیمات قالب خدماتی > پایگاه دانش.
 * When disabled, the post type, taxonomy, REST route and assets are not
 * registered at all.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ultra_service_docs_enabled() {
	return ultra_service_mod_bool( 'docs_enabled' );
}

function ultra_service_docs_slug() {
	$slug = sanitize_title( ultra_service_mod( 'docs_slug' ) );

	return $slug ? $slug : 'docs';
}

function ultra_service_is_docs() {
	return ultra_service_docs_enabled() && ( is_post_type_archive( 'ultra_doc' ) || is_singular( 'ultra_doc' ) || is_tax( 'doc_category' ) );
}

function ultra_service_register_docs() {
	if ( ! ultra_service_docs_enabled() ) {
		return;
	}

	$slug = ultra_service_docs_slug();

	register_taxonomy(
		'doc_category',
		'ultra_doc',
		array(
			'labels'            => array(
				'name'          => __( 'دسته‌بندی مستندات', 'ultra-service' ),
				'singular_name' => __( 'دسته‌بندی', 'ultra-service' ),
				'add_new_item'  => __( 'افزودن دسته‌بندی', 'ultra-service' ),
				'edit_item'     => __( 'ویرایش دسته‌بندی', 'ultra-service' ),
				'all_items'     => __( 'همه دسته‌بندی‌ها', 'ultra-service' ),
				'search_items'  => __( 'جستجوی دسته‌بندی', 'ultra-service' ),
			),
			'hierarchical'      => false,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => $slug . '-category',
				'with_front' => false,
			),
		)
	);

	register_post_type(
		'ultra_doc',
		array(
			'labels'        => array(
				'name'          => __( 'مستندات', 'ultra-service' ),
				'singular_name' => __( 'مستند', 'ultra-service' ),
				'add_new'       => __( 'افزودن مستند', 'ultra-service' ),
				'add_new_item'  => __( 'افزودن مستند جدید', 'ultra-service' ),
				'edit_item'     => __( 'ویرایش مستند', 'ultra-service' ),
				'new_item'      => __( 'مستند جدید', 'ultra-service' ),
				'view_item'     => __( 'مشاهده مستند', 'ultra-service' ),
				'all_items'     => __( 'همه مستندات', 'ultra-service' ),
				'search_items'  => __( 'جستجوی مستندات', 'ultra-service' ),
				'not_found'     => __( 'مستندی یافت نشد.', 'ultra-service' ),
			),
			'public'        => true,
			'hierarchical'  => true,
			'has_archive'   => true,
			'rewrite'       => array(
				'slug'       => $slug,
				'with_front' => false,
			),
			'menu_icon'     => 'dashicons-book-alt',
			'menu_position' => 21,
			'show_in_rest'  => true,
			'taxonomies'    => array( 'doc_category' ),
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
		)
	);
}
add_action( 'init', 'ultra_service_register_docs' );

/**
 * Rewrite rules must be rebuilt after the slug or the toggle changes.
 * The flush happens on the next request, once the new rules are registered.
 */
function ultra_service_docs_on_customize_save() {
	update_option( 'ultra_service_flush_rewrite', 1 );
	ultra_service_docs_flush_cache();
}
add_action( 'customize_save_after', 'ultra_service_docs_on_customize_save' );

function ultra_service_docs_maybe_flush_rewrite() {
	if ( get_option( 'ultra_service_flush_rewrite' ) ) {
		flush_rewrite_rules( false );
		delete_option( 'ultra_service_flush_rewrite' );
	}
}
add_action( 'init', 'ultra_service_docs_maybe_flush_rewrite', 99 );

function ultra_service_docs_pre_get_posts( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	// Archive and category pages render from the cached dataset, so the main
	// query only needs to prove the page exists.
	if ( $query->is_post_type_archive( 'ultra_doc' ) || $query->is_tax( 'doc_category' ) ) {
		$query->set( 'posts_per_page', 1 );
		$query->set( 'no_found_rows', true );
	}
}
add_action( 'pre_get_posts', 'ultra_service_docs_pre_get_posts' );

/* -------------------------------------------------------------------------
 * Cached dataset: one query feeds the navigation tree, the cards and the
 * search index.
 * ---------------------------------------------------------------------- */

function ultra_service_docs_flush_cache() {
	delete_transient( 'ultra_service_docs_dataset' );
	update_option( 'ultra_service_docs_index_ver', (string) time(), false );
}

function ultra_service_docs_flush_cache_for_post( $post_id ) {
	if ( 'ultra_doc' === get_post_type( $post_id ) ) {
		ultra_service_docs_flush_cache();
	}
}
add_action( 'save_post_ultra_doc', 'ultra_service_docs_flush_cache' );
add_action( 'trashed_post', 'ultra_service_docs_flush_cache_for_post' );
add_action( 'untrashed_post', 'ultra_service_docs_flush_cache_for_post' );
add_action( 'deleted_post', 'ultra_service_docs_flush_cache_for_post' );
add_action( 'edited_doc_category', 'ultra_service_docs_flush_cache' );
add_action( 'delete_doc_category', 'ultra_service_docs_flush_cache' );

function ultra_service_docs_flush_cache_on_terms( $object_id, $terms, $tt_ids, $taxonomy ) {
	if ( 'doc_category' === $taxonomy ) {
		ultra_service_docs_flush_cache();
	}
}
add_action( 'set_object_terms', 'ultra_service_docs_flush_cache_on_terms', 10, 4 );

/**
 * @return array{docs: array<int, array>, terms: array<int, array>}
 */
function ultra_service_docs_dataset() {
	static $dataset = null;

	if ( null !== $dataset ) {
		return $dataset;
	}

	$dataset = array(
		'docs'  => array(),
		'terms' => array(),
	);

	if ( ! ultra_service_docs_enabled() || ! post_type_exists( 'ultra_doc' ) ) {
		return $dataset;
	}

	$cached = get_transient( 'ultra_service_docs_dataset' );
	if ( is_array( $cached ) ) {
		$dataset = $cached;
		return $dataset;
	}

	$terms = get_terms(
		array(
			'taxonomy'   => 'doc_category',
			'hide_empty' => true,
		)
	);

	if ( ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			$link = get_term_link( $term );
			if ( is_wp_error( $link ) ) {
				continue;
			}

			$dataset['terms'][ $term->term_id ] = array(
				'id'          => (int) $term->term_id,
				'name'        => $term->name,
				'description' => $term->description,
				'url'         => $link,
			);
		}
	}

	$query = new WP_Query(
		array(
			'post_type'              => 'ultra_doc',
			'post_status'            => 'publish',
			'posts_per_page'         => 500,
			'orderby'                => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'has_password'           => false,
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
		)
	);

	foreach ( $query->posts as $post ) {
		$text = wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
		$text = trim( (string) preg_replace( '/\s+/u', ' ', $text ) );

		$summary = trim( wp_strip_all_tags( $post->post_excerpt ) );
		if ( '' === $summary ) {
			$summary = wp_html_excerpt( $text, 140, '…' );
		}

		// A doc is listed under its first category only, so it never appears twice.
		$doc_terms = get_the_terms( $post, 'doc_category' );
		$term_id   = 0;
		$term_name = '';
		if ( is_array( $doc_terms ) && $doc_terms ) {
			$first     = reset( $doc_terms );
			$term_id   = (int) $first->term_id;
			$term_name = $first->name;
		}

		$dataset['docs'][ $post->ID ] = array(
			'id'      => (int) $post->ID,
			'title'   => get_the_title( $post ),
			'url'     => get_permalink( $post ),
			'parent'  => (int) $post->post_parent,
			'summary' => $summary,
			'text'    => wp_html_excerpt( $text, 500 ),
			'term'    => $term_id,
			'cat'     => $term_name,
		);
	}

	set_transient( 'ultra_service_docs_dataset', $dataset, WEEK_IN_SECONDS );

	return $dataset;
}

/**
 * Flatten one group of docs into display order, adding a depth for children.
 *
 * @param array<int, array> $docs   Docs of one group, keyed by id.
 * @param int|null          $parent Parent id, or null for the top level.
 * @param int               $depth  Current depth.
 * @param array<int, bool>  $seen   Docs already placed.
 * @return array<int, array>
 */
function ultra_service_docs_flatten( $docs, $parent = null, $depth = 0, &$seen = array() ) {
	$out = array();

	foreach ( $docs as $doc ) {
		if ( isset( $seen[ $doc['id'] ] ) ) {
			continue;
		}

		$is_top   = null === $parent && ! isset( $docs[ $doc['parent'] ] );
		$is_child = null !== $parent && $doc['parent'] === $parent;
		if ( ! $is_top && ! $is_child ) {
			continue;
		}

		$seen[ $doc['id'] ] = true;
		$doc['depth']       = $depth;
		$out[]              = $doc;
		$out                = array_merge( $out, ultra_service_docs_flatten( $docs, $doc['id'], $depth + 1, $seen ) );
	}

	return $out;
}

/**
 * @return array<int, array{term: array|null, docs: array<int, array>}>
 */
function ultra_service_docs_groups() {
	static $groups = null;

	if ( null !== $groups ) {
		return $groups;
	}

	$data    = ultra_service_docs_dataset();
	$by_term = array();
	foreach ( $data['docs'] as $doc ) {
		$by_term[ $doc['term'] ][ $doc['id'] ] = $doc;
	}

	$groups = array();
	foreach ( $data['terms'] as $term ) {
		if ( empty( $by_term[ $term['id'] ] ) ) {
			continue;
		}

		$groups[] = array(
			'term' => $term,
			'docs' => ultra_service_docs_flatten( $by_term[ $term['id'] ] ),
		);
		unset( $by_term[ $term['id'] ] );
	}

	$rest = array();
	foreach ( $by_term as $docs ) {
		$rest += $docs;
	}
	if ( $rest ) {
		$groups[] = array(
			'term' => null,
			'docs' => ultra_service_docs_flatten( $rest ),
		);
	}

	return $groups;
}

/**
 * @param int $term_id Category id.
 * @return array<int, array>|null Group for the term, or null.
 */
function ultra_service_docs_group_for_term( $term_id ) {
	foreach ( ultra_service_docs_groups() as $group ) {
		if ( $group['term'] && (int) $group['term']['id'] === (int) $term_id ) {
			return $group;
		}
	}

	return null;
}

/**
 * @param int $post_id Current doc id.
 * @return array{prev: array|null, next: array|null}
 */
function ultra_service_docs_neighbors( $post_id ) {
	foreach ( ultra_service_docs_groups() as $group ) {
		foreach ( $group['docs'] as $i => $doc ) {
			if ( (int) $doc['id'] === (int) $post_id ) {
				return array(
					'prev' => isset( $group['docs'][ $i - 1 ] ) ? $group['docs'][ $i - 1 ] : null,
					'next' => isset( $group['docs'][ $i + 1 ] ) ? $group['docs'][ $i + 1 ] : null,
				);
			}
		}
	}

	return array(
		'prev' => null,
		'next' => null,
	);
}

/* -------------------------------------------------------------------------
 * Table of contents
 * ---------------------------------------------------------------------- */

/**
 * Adds ids to h2/h3 headings and returns the table of contents items.
 *
 * @param string $html Rendered content.
 * @return array{0: string, 1: array<int, array{id: string, text: string, level: int}>}
 */
function ultra_service_docs_prepare_content( $html ) {
	$items = array();
	$count = 0;

	$result = preg_replace_callback(
		'/<h([23])([^>]*)>(.*?)<\/h\1>/is',
		function ( $m ) use ( &$items, &$count ) {
			$text = trim( wp_strip_all_tags( $m[3] ) );
			if ( '' === $text ) {
				return $m[0];
			}

			$attrs = $m[2];
			if ( preg_match( '/\sid=(["\'])(.*?)\1/i', $attrs, $existing ) ) {
				$anchor = $existing[2];
			} else {
				++$count;
				$anchor = 'section-' . $count;
				$attrs .= ' id="' . esc_attr( $anchor ) . '"';
			}

			$items[] = array(
				'id'    => $anchor,
				'text'  => $text,
				'level' => (int) $m[1],
			);

			return '<h' . $m[1] . $attrs . '>' . $m[3] . '</h' . $m[1] . '>';
		},
		$html
	);

	return array( null === $result ? $html : $result, $items );
}

/* -------------------------------------------------------------------------
 * Search index (REST), breadcrumbs and assets
 * ---------------------------------------------------------------------- */

function ultra_service_docs_register_rest() {
	if ( ! ultra_service_docs_enabled() ) {
		return;
	}

	register_rest_route(
		'ultra-service/v1',
		'/docs-index',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'ultra_service_docs_rest_index',
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'ultra_service_docs_register_rest' );

function ultra_service_docs_rest_index() {
	$items = array();

	foreach ( ultra_service_docs_dataset()['docs'] as $doc ) {
		$items[] = array(
			't' => $doc['title'],
			'u' => $doc['url'],
			'c' => $doc['cat'],
			'x' => $doc['text'],
		);
	}

	$response = new WP_REST_Response( $items );
	$response->header( 'Cache-Control', 'public, max-age=3600' );

	return $response;
}

function ultra_service_docs_breadcrumbs() {
	$crumbs = array(
		array(
			'label' => __( 'خانه', 'ultra-service' ),
			'url'   => home_url( '/' ),
		),
		array(
			'label' => ultra_service_mod( 'docs_title' ),
			'url'   => get_post_type_archive_link( 'ultra_doc' ),
		),
	);

	$data = ultra_service_docs_dataset();
	if ( is_singular( 'ultra_doc' ) ) {
		$doc = isset( $data['docs'][ get_the_ID() ] ) ? $data['docs'][ get_the_ID() ] : null;
		if ( $doc && $doc['term'] && isset( $data['terms'][ $doc['term'] ] ) ) {
			$crumbs[] = array(
				'label' => $data['terms'][ $doc['term'] ]['name'],
				'url'   => $data['terms'][ $doc['term'] ]['url'],
			);
		}
	}

	echo '<nav class="docs-breadcrumbs" aria-label="' . esc_attr__( 'مسیر صفحه', 'ultra-service' ) . '"><ol>';
	foreach ( $crumbs as $crumb ) {
		echo '<li><a href="' . esc_url( $crumb['url'] ) . '">' . esc_html( $crumb['label'] ) . '</a></li>';
	}
	echo '</ol></nav>';
}

function ultra_service_docs_register_assets() {
	if ( ! ultra_service_docs_enabled() ) {
		return;
	}

	wp_register_style(
		'ultra-service-docs',
		get_template_directory_uri() . '/assets/css/docs.css',
		array( 'ultra-service-main' ),
		ULTRA_SERVICE_VERSION
	);

	wp_register_script(
		'ultra-service-docs',
		get_template_directory_uri() . '/assets/js/docs.js',
		array(),
		ULTRA_SERVICE_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_localize_script(
		'ultra-service-docs',
		'UltraDocs',
		array(
			'indexUrl' => esc_url_raw( rest_url( 'ultra-service/v1/docs-index' ) ),
			'version'  => (string) get_option( 'ultra_service_docs_index_ver', '1' ),
			'i18n'     => array(
				'noResults' => __( 'نتیجه‌ای پیدا نشد.', 'ultra-service' ),
				'results'   => __( 'نتیجه یافت شد.', 'ultra-service' ),
				'error'     => __( 'جستجو در دسترس نیست.', 'ultra-service' ),
			),
		)
	);
}

/**
 * Enqueue the registered docs assets; used by docs pages and the Elementor search widget.
 */
function ultra_service_docs_enqueue_assets() {
	if ( ! wp_style_is( 'ultra-service-docs', 'registered' ) ) {
		return;
	}

	wp_enqueue_style( 'ultra-service-docs' );
	wp_enqueue_script( 'ultra-service-docs' );
}

function ultra_service_docs_assets() {
	if ( ultra_service_is_docs() ) {
		ultra_service_docs_enqueue_assets();
	}
}
add_action( 'wp_enqueue_scripts', 'ultra_service_docs_register_assets', 5 );
add_action( 'wp_enqueue_scripts', 'ultra_service_docs_assets' );

function ultra_service_docs_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'ultra_service_docs',
		array(
			'title'       => __( 'پایگاه دانش', 'ultra-service' ),
			'description' => __( 'با غیرفعال کردن پایگاه دانش، نوع محتوای مستندات و صفحه‌های آن کاملاً حذف می‌شوند. محتوای ثبت‌شده پاک نمی‌شود.', 'ultra-service' ),
			'panel'       => 'ultra_service_home',
		)
	);

	$wp_customize->add_setting(
		'ultra_service_docs_enabled',
		array(
			'default'           => true,
			'sanitize_callback' => 'rest_sanitize_boolean',
		)
	);
	$wp_customize->add_control(
		'ultra_service_docs_enabled',
		array(
			'label'   => __( 'فعال‌سازی پایگاه دانش', 'ultra-service' ),
			'section' => 'ultra_service_docs',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'ultra_service_docs_slug',
		array(
			'default'           => 'docs',
			'sanitize_callback' => 'sanitize_title',
		)
	);
	$wp_customize->add_control(
		'ultra_service_docs_slug',
		array(
			'label'       => __( 'نامک آدرس', 'ultra-service' ),
			'description' => __( 'مثلاً docs. اگر برگه‌ای با همین نامک وجود دارد، آن را تغییر دهید یا نامک دیگری انتخاب کنید.', 'ultra-service' ),
			'section'     => 'ultra_service_docs',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		'ultra_service_docs_title',
		array(
			'default'           => ultra_service_defaults()['docs_title'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'ultra_service_docs_title',
		array(
			'label'   => __( 'عنوان صفحه اصلی پایگاه دانش', 'ultra-service' ),
			'section' => 'ultra_service_docs',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'ultra_service_docs_subtitle',
		array(
			'default'           => ultra_service_defaults()['docs_subtitle'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'ultra_service_docs_subtitle',
		array(
			'label'   => __( 'توضیح کوتاه', 'ultra-service' ),
			'section' => 'ultra_service_docs',
			'type'    => 'text',
		)
	);
}
add_action( 'customize_register', 'ultra_service_docs_customize_register' );
