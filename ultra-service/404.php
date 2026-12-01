<?php
/**
 * 404 error template.
 *
 * @package Ultra_Service
 */

get_header();
?>

<main id="primary" class="site-main">
	<div class="container section narrow not-found-wrap">
		<h1 class="page-title"><?php esc_html_e( 'صفحه پیدا نشد', 'ultra-service' ); ?></h1>
		<p><?php esc_html_e( 'به نظر می‌رسد صفحه‌ای که دنبال آن بودید وجود ندارد یا جابه‌جا شده است.', 'ultra-service' ); ?></p>
		<?php get_search_form(); ?>
		<p>
			<a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'بازگشت به صفحه اصلی', 'ultra-service' ); ?></a>
		</p>
	</div>
</main>

<?php
get_footer();
