<?php
/**
 * Meta boxes for projects, clients and testimonials.
 *
 * Fields are plain post meta edited through classic meta boxes; none of them
 * is registered for the REST API.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @return array<string, array<string, array<string, array<string, mixed>>>> Boxes grouped by post type.
 */
function ultra_service_meta_boxes() {
	return array(
		'ultra_project'     => array(
			'ultra_project_details' => array(
				'title'  => __( 'جزئیات پروژه', 'ultra-service' ),
				'fields' => array(
					'_ultra_project_url'    => array(
						'label' => __( 'آدرس سایت پروژه', 'ultra-service' ),
						'type'  => 'url',
					),
					'_ultra_project_year'   => array(
						'label' => __( 'سال انجام', 'ultra-service' ),
						'type'  => 'number',
					),
					'_ultra_project_client' => array(
						'label' => __( 'مشتری', 'ultra-service' ),
						'type'  => 'client',
					),
					'_ultra_project_sample' => array(
						'label' => __( 'نمونه‌کار شاخص (نمایش در صفحه اصلی)', 'ultra-service' ),
						'type'  => 'checkbox',
					),
				),
			),
		),
		'ultra_client'      => array(
			'ultra_client_public'  => array(
				'title'  => __( 'نمایش در سایت', 'ultra-service' ),
				'fields' => array(
					'_ultra_client_url'  => array(
						'label' => __( 'آدرس وب‌سایت مشتری', 'ultra-service' ),
						'type'  => 'url',
					),
					'_ultra_client_show' => array(
						'label' => __( 'نمایش لوگو در بخش مشتریان سایت (نیازمند لوگو)', 'ultra-service' ),
						'type'  => 'checkbox',
					),
				),
			),
			'ultra_client_private' => array(
				'title'  => __( 'اطلاعات خصوصی (هرگز در سایت نمایش داده نمی‌شود)', 'ultra-service' ),
				'fields' => array(
					'_ultra_client_phone' => array(
						'label' => __( 'شماره تماس', 'ultra-service' ),
						'type'  => 'text',
					),
					'_ultra_client_email' => array(
						'label' => __( 'ایمیل', 'ultra-service' ),
						'type'  => 'email',
					),
					'_ultra_client_notes' => array(
						'label' => __( 'یادداشت داخلی', 'ultra-service' ),
						'type'  => 'textarea',
					),
				),
			),
		),
		'ultra_testimonial' => array(
			'ultra_testimonial_details' => array(
				'title'  => __( 'جزئیات نظر', 'ultra-service' ),
				'fields' => array(
					'_ultra_testimonial_role'   => array(
						'label' => __( 'سمت یا نام کسب‌وکار', 'ultra-service' ),
						'type'  => 'text',
					),
					'_ultra_testimonial_rating' => array(
						'label' => __( 'امتیاز', 'ultra-service' ),
						'type'  => 'rating',
					),
					'_ultra_testimonial_client' => array(
						'label' => __( 'مشتری مرتبط', 'ultra-service' ),
						'type'  => 'client',
					),
				),
			),
		),
	);
}

function ultra_service_add_meta_boxes() {
	foreach ( ultra_service_meta_boxes() as $post_type => $boxes ) {
		foreach ( $boxes as $box_id => $box ) {
			add_meta_box(
				$box_id,
				$box['title'],
				'ultra_service_render_meta_box',
				$post_type,
				'normal',
				'default',
				array( 'fields' => $box['fields'] )
			);
		}
	}
}
add_action( 'add_meta_boxes', 'ultra_service_add_meta_boxes' );

function ultra_service_render_meta_box( $post, $box ) {
	wp_nonce_field( 'ultra_service_meta_' . $post->post_type, 'ultra_service_meta_nonce' );

	echo '<table class="form-table" role="presentation"><tbody>';

	foreach ( $box['args']['fields'] as $key => $field ) {
		$value = get_post_meta( $post->ID, $key, true );
		$id    = 'f' . $key;

		echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $field['label'] ) . '</label></th><td>';

		switch ( $field['type'] ) {
			case 'checkbox':
				printf(
					'<input type="checkbox" id="%1$s" name="%2$s" value="1"%3$s>',
					esc_attr( $id ),
					esc_attr( $key ),
					checked( '1', (string) $value, false )
				);
				break;

			case 'textarea':
				printf(
					'<textarea id="%1$s" name="%2$s" rows="4" class="large-text">%3$s</textarea>',
					esc_attr( $id ),
					esc_attr( $key ),
					esc_textarea( (string) $value )
				);
				break;

			case 'rating':
				echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $key ) . '">';
				echo '<option value="">—</option>';
				for ( $i = 5; $i >= 1; $i-- ) {
					printf( '<option value="%1$d"%2$s>%1$d</option>', $i, selected( (int) $value, $i, false ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- integers and core helper.
				}
				echo '</select>';
				break;

			case 'client':
				$clients = get_posts(
					array(
						'post_type'      => 'ultra_client',
						'post_status'    => array( 'publish', 'draft', 'private' ),
						'posts_per_page' => 200,
						'orderby'        => 'title',
						'order'          => 'ASC',
						'no_found_rows'  => true,
					)
				);
				echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $key ) . '">';
				echo '<option value="">—</option>';
				foreach ( $clients as $client ) {
					printf(
						'<option value="%1$d"%2$s>%3$s</option>',
						(int) $client->ID,
						selected( (int) $value, $client->ID, false ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core helper.
						esc_html( get_the_title( $client ) )
					);
				}
				echo '</select>';
				break;

			default:
				printf(
					'<input type="%1$s" id="%2$s" name="%3$s" value="%4$s" class="regular-text"%5$s>',
					esc_attr( $field['type'] ),
					esc_attr( $id ),
					esc_attr( $key ),
					esc_attr( (string) $value ),
					'url' === $field['type'] || 'email' === $field['type'] ? ' dir="ltr"' : ''
				);
		}

		echo '</td></tr>';
	}

	echo '</tbody></table>';
}

/**
 * @param string $type  Field type.
 * @param mixed  $value Raw submitted value.
 * @return string Sanitized value; an empty string removes the meta.
 */
function ultra_service_sanitize_meta_value( $type, $value ) {
	$value = is_string( $value ) ? wp_unslash( $value ) : '';

	switch ( $type ) {
		case 'url':
			return esc_url_raw( $value );
		case 'email':
			return sanitize_email( $value );
		case 'number':
			return $value ? (string) absint( $value ) : '';
		case 'textarea':
			return sanitize_textarea_field( $value );
		case 'checkbox':
			return '1' === $value ? '1' : '';
		case 'rating':
			$rating = (int) $value;
			return $rating >= 1 && $rating <= 5 ? (string) $rating : '';
		case 'client':
			$client_id = absint( $value );
			return $client_id && 'ultra_client' === get_post_type( $client_id ) ? (string) $client_id : '';
		default:
			return sanitize_text_field( $value );
	}
}

function ultra_service_save_meta( $post_id, $post ) {
	$boxes = ultra_service_meta_boxes();

	if ( ! isset( $boxes[ $post->post_type ] ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	$nonce = isset( $_POST['ultra_service_meta_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['ultra_service_meta_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'ultra_service_meta_' . $post->post_type ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( $boxes[ $post->post_type ] as $box ) {
		foreach ( $box['fields'] as $key => $field ) {
			$raw   = isset( $_POST[ $key ] ) ? $_POST[ $key ] : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized by type below.
			$value = ultra_service_sanitize_meta_value( $field['type'], $raw );

			if ( '' === $value ) {
				delete_post_meta( $post_id, $key );
			} else {
				update_post_meta( $post_id, $key, $value );
			}
		}
	}
}
add_action( 'save_post', 'ultra_service_save_meta', 10, 2 );
