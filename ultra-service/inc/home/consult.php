<?php
/**
 * Lead/consultation form submission handler (nonce, honeypot, rate limit, mail).
 *
 * Reused by the homepage consultation form, contact page and order page.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Resolve a client IP string for transient rate limiting.
 *
 * @return string
 */
function ultra_service_client_ip() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';

	return $ip ? $ip : 'unknown';
}

/**
 * Simple IP-based rate limit using transients (default 5 requests per 15 minutes).
 *
 * @param string $bucket Form bucket name.
 * @param int    $limit  Max attempts within window.
 * @param int    $window Window in seconds.
 * @return bool True when within limit, false when throttled.
 */
function ultra_service_check_rate_limit( $bucket, $limit = 5, $window = 900 ) {
	$key   = 'ultra_rl_' . md5( $bucket . '|' . ultra_service_client_ip() );
	$count = (int) get_transient( $key );

	if ( $count >= $limit ) {
		return false;
	}

	set_transient( $key, $count + 1, $window );
	return true;
}

/**
 * Normalize Persian/Arabic digits to ASCII and verify a plausible Iranian/international phone number.
 *
 * @param string $raw Raw phone string.
 * @return string Cleaned phone number or empty string if invalid.
 */
function ultra_service_clean_phone( $raw ) {
	$persian = array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹', '٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩' );
	$latin   = array( '0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9' );
	$value   = str_replace( $persian, $latin, trim( (string) $raw ) );
	$digits  = preg_replace( '/[^0-9+]/', '', $value );

	if ( strlen( preg_replace( '/[^0-9]/', '', $digits ) ) < 10 ) {
		return '';
	}

	return $digits;
}

/**
 * Safe redirect back to the originating page with a query status and anchor.
 *
 * @param string $param  Query parameter name.
 * @param string $status Status slug.
 * @param string $anchor Fragment identifier without #.
 */
function ultra_service_form_redirect( $param, $status, $anchor ) {
	$referer = wp_get_referer();
	$target  = $referer ? remove_query_arg( array( 'consult', 'order' ), $referer ) : home_url( '/' );
	$target  = add_query_arg( $param, $status, $target ) . '#' . $anchor;

	wp_safe_redirect( $target );
	exit;
}

/**
 * Handle consultation form submission.
 */
function ultra_service_handle_consult() {
	$nonce = isset( $_POST['consult_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['consult_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'ultra_service_consult' ) ) {
		ultra_service_form_redirect( 'consult', 'failed', 'consult' );
	}

	// Honeypot filled by bots: silently pretend success.
	$honeypot = isset( $_POST['company_website'] ) ? trim( (string) wp_unslash( $_POST['company_website'] ) ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	if ( '' !== $honeypot ) {
		ultra_service_form_redirect( 'consult', 'ok', 'consult' );
	}

	if ( ! ultra_service_check_rate_limit( 'consult', 5, 15 * MINUTE_IN_SECONDS ) ) {
		ultra_service_form_redirect( 'consult', 'limit', 'consult' );
	}

	$name         = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$mobile_raw   = isset( $_POST['mobile'] ) ? sanitize_text_field( wp_unslash( $_POST['mobile'] ) ) : '';
	$mobile       = ultra_service_clean_phone( $mobile_raw );
	$email        = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$project_type = isset( $_POST['project_type'] ) ? sanitize_text_field( wp_unslash( $_POST['project_type'] ) ) : '';
	$method       = isset( $_POST['contact_method'] ) ? sanitize_text_field( wp_unslash( $_POST['contact_method'] ) ) : '';
	$subject_in   = isset( $_POST['subject'] ) ? sanitize_text_field( wp_unslash( $_POST['subject'] ) ) : '';
	$message      = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	if ( '' === $name || '' === $mobile ) {
		ultra_service_form_redirect( 'consult', 'invalid', 'consult' );
	}

	$to      = apply_filters( 'ultra_service_consult_email', get_option( 'admin_email' ) );
	$subject = sprintf(
		/* translators: %s: sender name */
		__( 'درخواست مشاوره جدید از %s', 'ultra-service' ),
		$name
	);

	$lines = array(
		'نام و نام خانوادگی: ' . $name,
		'شماره موبایل: ' . $mobile,
	);
	if ( $email ) {
		$lines[] = 'ایمیل: ' . $email;
	}
	if ( $subject_in ) {
		$lines[] = 'موضوع: ' . $subject_in;
	}
	if ( $project_type ) {
		$lines[] = 'نوع پروژه: ' . $project_type;
	}
	if ( $method ) {
		$lines[] = 'روش ارتباط ترجیحی: ' . $method;
	}
	if ( $message ) {
		$lines[] = "توضیحات:\n" . $message;
	}

	$sent = wp_mail( $to, $subject, implode( "\n", $lines ) );
	do_action(
		'ultra_service_consult_submitted',
		array(
			'name'           => $name,
			'mobile'         => $mobile,
			'email'          => $email,
			'subject'        => $subject_in,
			'project_type'   => $project_type,
			'contact_method' => $method,
			'message'        => $message,
			'mail_sent'      => (bool) $sent,
		)
	);

	ultra_service_form_redirect( 'consult', $sent ? 'ok' : 'failed', 'consult' );
}
add_action( 'admin_post_ultra_service_consult', 'ultra_service_handle_consult' );
add_action( 'admin_post_nopriv_ultra_service_consult', 'ultra_service_handle_consult' );
