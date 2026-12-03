<?php
/**
 * Single-service CTA band: primary path is the calculator.
 *
 * @package Ultra_Service
 */

$build_url   = ultra_service_build_site_url();
$build_label = ultra_service_build_site_label();
$consult_url = ultra_service_consult_fallback_url();
?>
<section class="section us-service-cta" id="build-site">
	<div class="container us-cta-panel">
		<div>
			<p class="home-eyebrow"><span class="home-dot" aria-hidden="true"></span><?php esc_html_e( 'شروع سفارش آنلاین', 'ultra-service' ); ?></p>
			<h2 class="home-title"><?php esc_html_e( 'سایت خودت رو بساز', 'ultra-service' ); ?></h2>
			<p class="home-lead"><?php esc_html_e( 'امکانات را در فاکتورساز انتخاب کنید، برآورد تومانی ببینید و پیش‌فاکتور بگیرید. شماره موبایل فقط هنگام ثبت پیش‌فاکتور یا پرداخت لازم است.', 'ultra-service' ); ?></p>
		</div>
		<div class="us-cta-actions">
			<a class="btn home-btn-primary" href="<?php echo esc_url( $build_url ); ?>"><?php echo esc_html( $build_label ); ?></a>
			<a class="btn home-btn-soft" href="<?php echo esc_url( $consult_url ); ?>"><?php esc_html_e( 'مشاوره سریع', 'ultra-service' ); ?></a>
		</div>
	</div>
</section>
