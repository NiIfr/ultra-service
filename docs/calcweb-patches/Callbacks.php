<?php
/**
 * Gateway returns, the result page, and PDF downloads.
 *
 * @package UltraFact
 */

namespace UltraFact\Frontend;

use UltraFact\Payments\Checkout;
use UltraFact\Pdf\Agreement;
use UltraFact\Pdf\Invoice;
use UltraFact\Quotes;
use UltraFact\Store;

defined( 'ABSPATH' ) || exit;

/**
 * Handles front-end URLs that are not the shortcode.
 */
final class Callbacks {

	/**
	 * Listen for payment returns and downloads.
	 */
	public function hooks(): void {
		add_action( 'template_redirect', array( $this, 'handle' ) );
	}

	/**
	 * Dispatch query arguments.
	 */
	public function handle(): void {
		if ( isset( $_GET['ultrafact_pay'], $_GET['token'] ) ) {
			$gateway = sanitize_key( wp_unslash( $_GET['ultrafact_pay'] ) );
			$token    = sanitize_text_field( wp_unslash( $_GET['token'] ) );
			Checkout::returned( $gateway, $token );
		}

		if ( isset( $_GET['ultrafact_file'], $_GET['token'] ) ) {
			$this->file(
				sanitize_key( wp_unslash( $_GET['ultrafact_file'] ) ),
				sanitize_text_field( wp_unslash( $_GET['token'] ) )
			);
		}

		if ( isset( $_GET['ultrafact_result'] ) ) {
			$this->result( sanitize_text_field( wp_unslash( $_GET['ultrafact_result'] ) ) );
		}
	}

	/**
	 * Stream a PDF.
	 */
	private function file( string $kind, string $token ): void {
		$order = Store::orderByToken( $token );
		if ( ! $order ) {
			wp_die( esc_html__( 'فایل پیدا نشد.', 'ultrafact' ), '', array( 'response' => 404 ) );
		}

		ob_start();

		try {
			if ( 'contract' === $kind ) {
				if ( ! in_array( $order['status'], array( 'paid', 'deposit' ), true ) ) {
					$this->discardBuffers();
					wp_die( esc_html__( 'قرارداد بعد از تأیید پرداخت ساخته می‌شود.', 'ultrafact' ), '', array( 'response' => 403 ) );
				}
				$binary = Agreement::binary( $order );
				$name   = 'ultrafact-contract-' . $order['public_number'] . '.pdf';
			} else {
				$binary = Invoice::binary( $order );
				$name   = 'ultrafact-invoice-' . $order['public_number'] . '.pdf';
			}
		} catch ( \Throwable $error ) {
			$this->discardBuffers();
			wp_die( esc_html( $error->getMessage() ), '', array( 'response' => 500 ) );
		}

		$this->discardBuffers();

		$name = preg_replace( '/[^A-Za-z0-9._-]/', '', $name );
		if ( ! is_string( $name ) || '' === $name ) {
			$name = 'ultrafact.pdf';
		}

		nocache_headers();
		header( 'Content-Type: application/pdf' );
		header( 'Content-Disposition: inline; filename="' . $name . '"' );
		header( 'Content-Length: ' . strlen( $binary ) );
		echo $binary; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- binary PDF.
		exit;
	}

	/**
	 * Drop anything printed while the PDF was built, including PHP warnings.
	 */
	private function discardBuffers(): void {
		while ( ob_get_level() > 0 ) {
			ob_end_clean();
		}
	}

	/**
	 * Prefer the themed order page when one hosts [ultrafact_order]; otherwise the bare result screen.
	 */
	private function result( string $token ): void {
		$order_page = $this->orderPageUrl();
		if ( '' !== $order_page ) {
			wp_safe_redirect(
				add_query_arg(
					array(
						'token' => $token,
					),
					$order_page
				)
			);
			exit;
		}

		$order = Store::orderByToken( $token );
		if ( ! $order ) {
			wp_die( esc_html__( 'سفارش پیدا نشد.', 'ultrafact' ), '', array( 'response' => 404 ) );
		}

		nocache_headers();
		status_header( 200 );
		echo '<!DOCTYPE html><html lang="fa" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '<title>' . esc_html__( 'وضعیت سفارش', 'ultrafact' ) . '</title>';
		echo '<link rel="stylesheet" href="' . esc_url( ULTRAFACT_URL . 'assets/css/frontend.css?ver=' . ULTRAFACT_VERSION ) . '"></head><body class="uf-result-body"><main class="uf-result">';
		echo do_shortcode( '[ultrafact_order token="' . esc_attr( $token ) . '"]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- shortcode HTML.
		echo '</main></body></html>';
		exit;
	}

	/**
	 * First published page that contains the order shortcode.
	 */
	private function orderPageUrl(): string {
		$pages = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => 'publish',
				'posts_per_page' => 50,
				'orderby'        => 'menu_order date',
				'order'          => 'ASC',
			)
		);

		foreach ( $pages as $page ) {
			$content = (string) $page->post_content;
			if ( has_shortcode( $content, 'ultrafact_order' ) || false !== strpos( $content, '[ultrafact_order' ) ) {
				return (string) get_permalink( $page );
			}
		}

		return '';
	}
}
