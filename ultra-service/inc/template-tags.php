<?php
/**
 * Template helper functions.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ultra_service_pagination() {
	the_posts_pagination(
		array(
			'mid_size'           => 1,
			'prev_text'          => __( 'قبلی', 'ultra-service' ),
			'next_text'          => __( 'بعدی', 'ultra-service' ),
			'screen_reader_text' => __( 'صفحه‌بندی نوشته‌ها', 'ultra-service' ),
		)
	);
}

/**
 * @return string Phone link href (tel:...) or empty string.
 */
function ultra_service_phone_href() {
	$phone = preg_replace( '/[^0-9+]/', '', ultra_service_mod( 'phone' ) );

	return $phone ? 'tel:' . $phone : '';
}

function ultra_service_contact_details() {
	$phone   = ultra_service_mod( 'phone' );
	$email   = ultra_service_mod( 'email' );
	$address = ultra_service_mod( 'address' );

	if ( ! $phone && ! $email && ! $address ) {
		return;
	}

	echo '<ul class="contact-details">';
	if ( $phone ) {
		echo '<li><a href="' . esc_url( ultra_service_phone_href() ) . '">' . esc_html( $phone ) . '</a></li>';
	}
	if ( $email ) {
		echo '<li><a href="' . esc_url( 'mailto:' . antispambot( $email ) ) . '">' . esc_html( antispambot( $email ) ) . '</a></li>';
	}
	if ( $address ) {
		echo '<li>' . esc_html( $address ) . '</li>';
	}
	echo '</ul>';
}
