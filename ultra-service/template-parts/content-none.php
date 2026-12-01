<?php
/**
 * Shown when a query returns no results.
 *
 * @package Ultra_Service
 */
?>
<section class="no-results not-found">
	<header class="page-header">
		<h1 class="page-title"><?php esc_html_e( 'چیزی پیدا نشد', 'ultra-service' ); ?></h1>
	</header>
	<div class="page-content">
		<p><?php esc_html_e( 'محتوایی برای نمایش وجود ندارد. لطفاً عبارت دیگری را جستجو کنید.', 'ultra-service' ); ?></p>
		<?php get_search_form(); ?>
	</div>
</section>
