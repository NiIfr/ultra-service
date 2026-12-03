<?php
/**
 * Public order-link shortcode.
 *
 * @package UltraFact
 */

namespace UltraFact\Frontend;

use UltraFact\Documents;
use UltraFact\Options;
use UltraFact\Quotes;
use UltraFact\Store;

defined( 'ABSPATH' ) || exit;

/**
 * Renders [ultrafact_order] / [ultrafact_order token="…"].
 *
 * Token in the shortcode attribute, ?token=, or ?ultrafact_token= proves ownership
 * of the order link (the same secret sent in the SMS). Pricing, payment decisions,
 * documents and CRM stay inside CalcWeb; themes only print this markup.
 */
final class OrderShortcode {

	/**
	 * Register the shortcode.
	 */
	public function hooks(): void {
		add_shortcode( 'ultrafact_order', array( $this, 'render' ) );
	}

	/**
	 * Shortcode callback.
	 *
	 * @param array<string,string>|string $atts Attributes.
	 */
	public function render( $atts ): string {
		if ( ! defined( 'DONOTCACHEPAGE' ) ) {
			define( 'DONOTCACHEPAGE', true );
		}
		if ( ! headers_sent() ) {
			nocache_headers();
		}

		$atts  = shortcode_atts( array( 'token' => '' ), is_array( $atts ) ? $atts : array(), 'ultrafact_order' );
		$token = sanitize_text_field( (string) $atts['token'] );

		if ( '' === $token && isset( $_GET['ultrafact_token'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- public order link.
			$token = sanitize_text_field( wp_unslash( (string) $_GET['ultrafact_token'] ) );
		}
		if ( '' === $token && isset( $_GET['token'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- public order link.
			$token = sanitize_text_field( wp_unslash( (string) $_GET['token'] ) );
		}
		if ( '' === $token && isset( $_GET['ultrafact_result'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- gateway return alias.
			$token = sanitize_text_field( wp_unslash( (string) $_GET['ultrafact_result'] ) );
		}

		wp_enqueue_style( 'ultrafact' );

		if ( '' === $token ) {
			return self::shell(
				'missing',
				'لینک سفارش ناقص است',
				'<p>برای مشاهده پیش‌فاکتور و پرداخت، از لینک اختصاصی پیامک استفاده کنید.</p>'
			);
		}

		$order = Store::orderByToken( $token );
		if ( ! $order ) {
			return self::shell(
				'error',
				'سفارش پیدا نشد',
				'<p>این لینک نامعتبر است یا سفارش حذف شده است. اگر فکر می‌کنید اشتباهی رخ داده، با پشتیبانی وبلبز تماس بگیرید.</p>'
			);
		}

		$present = Quotes::present( $order );
		$status  = self::resolveStatus( $order, $present );
		$body    = self::body( $order, $present, $status );

		return self::shell( $status, self::title( $status ), $body );
	}

	/**
	 * Map stored order + payments onto customer-facing states.
	 *
	 * @param array<string,mixed> $order   Order row.
	 * @param array<string,mixed> $present Public present payload.
	 */
	private static function resolveStatus( array $order, array $present ): string {
		$status = (string) ( $present['status'] ?? $order['status'] ?? '' );

		if ( in_array( $status, array( 'paid', 'deposit', 'pending', 'failed' ), true ) ) {
			return $status;
		}

		if ( 'quote' === $status && self::isExpired( $order ) ) {
			return 'expired';
		}

		if ( 'quote' === $status ) {
			return 'quote';
		}

		return 'error';
	}

	/**
	 * Whether a quote has passed the configured validity window.
	 *
	 * @param array<string,mixed> $order Order.
	 */
	private static function isExpired( array $order ): bool {
		$days = max( 1, (int) ( Options::all()['validity_days'] ?? 7 ) );
		$created = strtotime( (string) ( $order['created_at'] ?? '' ) );
		if ( ! $created ) {
			return false;
		}

		return ( time() - $created ) > ( $days * DAY_IN_SECONDS );
	}

	/**
	 * Heading for each state.
	 */
	private static function title( string $status ): string {
		$titles = array(
			'quote'   => 'پیش‌فاکتور معتبر',
			'expired' => 'پیش‌فاکتور منقضی شده',
			'pending' => 'پرداخت در انتظار تأیید',
			'deposit' => 'بیعانه تأیید شد',
			'paid'    => 'پرداخت کامل ثبت شد',
			'failed'  => 'پرداخت انجام نشد',
			'error'   => 'خطا در نمایش سفارش',
			'missing' => 'لینک سفارش',
		);

		return $titles[ $status ] ?? Documents::status( $status );
	}

	/**
	 * Inner HTML for a known order.
	 *
	 * @param array<string,mixed> $order   Order.
	 * @param array<string,mixed> $present Public present payload.
	 */
	private static function body( array $order, array $present, string $status ): string {
		$pricing   = is_array( $present['pricing'] ?? null ) ? $present['pricing'] : array();
		$total     = (int) ( $pricing['total_toman'] ?? 0 );
		$paid      = (int) ( $pricing['paid_toman'] ?? 0 );
		$remaining = (int) ( $pricing['remaining_toman'] ?? max( 0, $total - $paid ) );
		$deposit   = (int) ( $pricing['deposit_toman'] ?? 0 );
		$failure   = (string) ( $order['pricing']['failure'] ?? '' );
		$number    = (string) ( $present['number'] ?? '' );
		$invoice   = (string) ( $present['invoice_url'] ?? '' );
		$contract  = (string) ( $present['contract_url'] ?? '' );
		$calc_url  = self::calculatorUrl();

		ob_start();
		?>
		<p class="uf-order-meta">شماره سفارش <strong><?php echo esc_html( $number ); ?></strong></p>
		<p class="uf-order-status-label"><?php echo esc_html( self::title( $status ) ); ?></p>

		<ul class="uf-order-amounts">
			<li><span>مبلغ کل</span><strong><?php echo esc_html( number_format_i18n( $total ) ); ?> تومان</strong></li>
			<?php if ( $paid > 0 ) : ?>
				<li><span>پرداخت‌شده</span><strong><?php echo esc_html( number_format_i18n( $paid ) ); ?> تومان</strong></li>
			<?php endif; ?>
			<?php if ( 'deposit' === $status || ( $paid > 0 && $remaining > 0 ) ) : ?>
				<li><span>مانده</span><strong><?php echo esc_html( number_format_i18n( $remaining ) ); ?> تومان</strong></li>
			<?php endif; ?>
			<?php if ( 'quote' === $status && $deposit > 0 ) : ?>
				<li><span>بیعانه پیشنهادی</span><strong><?php echo esc_html( number_format_i18n( $deposit ) ); ?> تومان</strong></li>
			<?php endif; ?>
		</ul>

		<?php if ( 'failed' === $status && '' !== $failure ) : ?>
			<p class="uf-error"><?php echo esc_html( $failure ); ?></p>
		<?php endif; ?>

		<?php if ( 'expired' === $status ) : ?>
			<p>مهلت این پیش‌فاکتور تمام شده است. برای برآورد تازه، دوباره امکانات را در ماشین‌حساب انتخاب کنید.</p>
		<?php elseif ( 'pending' === $status ) : ?>
			<p>پرداخت شما ثبت شده و در انتظار تأیید درگاه است. چند لحظه دیگر همین صفحه را تازه کنید.</p>
		<?php elseif ( 'quote' === $status ) : ?>
			<p>پیش‌فاکتور آماده است. می‌توانید فایل را دانلود کنید یا پرداخت را ادامه دهید.</p>
		<?php elseif ( 'deposit' === $status ) : ?>
			<p>بیعانه تأیید شد. مانده را می‌توانید بعداً تسویه کنید و مدارک فعلی را دانلود کنید.</p>
		<?php elseif ( 'paid' === $status ) : ?>
			<p>پرداخت کامل تأیید شد. فاکتور و قرارداد از دکمه‌های زیر در دسترس است.</p>
		<?php endif; ?>

		<p class="uf-actions uf-order-actions">
			<?php if ( '' !== $invoice ) : ?>
				<a class="uf-button" href="<?php echo esc_url( $invoice ); ?>">دانلود فاکتور / پیش‌فاکتور</a>
			<?php endif; ?>
			<?php if ( '' !== $contract ) : ?>
				<a class="uf-button uf-button-ghost" href="<?php echo esc_url( $contract ); ?>">دانلود قرارداد</a>
			<?php endif; ?>
			<?php if ( in_array( $status, array( 'quote', 'failed' ), true ) && '' !== $calc_url ) : ?>
				<a class="uf-button uf-button-line" href="<?php echo esc_url( add_query_arg( 'token', (string) $present['token'], $calc_url ) ); ?>">ادامه پرداخت در ماشین‌حساب</a>
			<?php endif; ?>
			<?php if ( 'expired' === $status && '' !== $calc_url ) : ?>
				<a class="uf-button" href="<?php echo esc_url( $calc_url ); ?>">ساخت پیش‌فاکتور جدید</a>
			<?php endif; ?>
			<?php if ( 'deposit' === $status && $remaining > 0 && '' !== $calc_url ) : ?>
				<a class="uf-button uf-button-line" href="<?php echo esc_url( add_query_arg( 'token', (string) $present['token'], $calc_url ) ); ?>">پرداخت مانده</a>
			<?php endif; ?>
		</p>
		<?php
		return (string) ob_get_clean();
	}

	/**
	 * Best-effort link back to a published page that hosts [ultrafact].
	 */
	private static function calculatorUrl(): string {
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
			if ( has_shortcode( (string) $page->post_content, 'ultrafact' ) || false !== strpos( (string) $page->post_content, '[ultrafact' ) ) {
				return (string) get_permalink( $page );
			}
		}

		return home_url( '/' );
	}

	/**
	 * Outer card wrapper.
	 */
	private static function shell( string $status, string $title, string $body ): string {
		return '<div class="uf uf-order" data-status="' . esc_attr( $status ) . '">'
			. '<div class="uf-order-card">'
			. '<p class="uf-kicker">وبلبز</p>'
			. '<h2 class="uf-title">' . esc_html( $title ) . '</h2>'
			. $body
			. '</div></div>';
	}
}
