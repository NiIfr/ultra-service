<?php
/**
 * Docs categories grid with optional live sidebar tree.
 *
 * Uses live `ultra_service_docs_groups()` when docs exist; otherwise Elementor
 * items or optional demo category cards.
 *
 * @package Ultra_Service
 */

if ( function_exists( 'ultra_service_docs_enqueue_assets' ) ) {
	ultra_service_docs_enqueue_assets();
}

$args   = isset( $args ) && is_array( $args ) ? $args : array();
$c      = ultra_service_page_section( 'docs', 'categories', $args );
$groups = function_exists( 'ultra_service_docs_groups' ) ? ultra_service_docs_groups() : array();
$manual = is_array( $c['items'] ) ? $c['items'] : array();

$source = isset( $c['content_source'] ) ? (string) $c['content_source'] : 'auto';
if ( ! in_array( $source, array( 'auto', 'posts', 'manual' ), true ) ) {
	$source = 'auto';
}

$use_live = false;
$use_manual = false;
$is_demo = false;

if ( 'posts' === $source ) {
	$use_live = (bool) $groups;
} elseif ( 'manual' === $source ) {
	$use_manual = (bool) $manual;
	$is_demo    = $use_manual && ! ultra_service_args_from_widget( $c );
} else {
	if ( $groups ) {
		$use_live = true;
	} elseif ( ultra_service_args_from_widget( $c ) && $manual ) {
		$use_manual = true;
	} elseif ( ultra_service_use_demo_content() && $manual ) {
		$use_manual = true;
		$is_demo    = true;
	}
}
?>
<section class="section" id="docs-categories">
	<div class="container">
		<header class="home-heading">
			<?php if ( $c['eyebrow'] ) : ?>
				<p class="home-eyebrow"><span class="home-dot" aria-hidden="true"></span><?php echo esc_html( $c['eyebrow'] ); ?></p>
			<?php endif; ?>
			<h2 class="home-title"><?php echo esc_html( $c['title'] ); ?></h2>
			<?php if ( $c['description'] ) : ?>
				<p class="home-lead"><?php echo esc_html( $c['description'] ); ?></p>
			<?php endif; ?>
		</header>

		<?php ultra_service_demo_badge( $is_demo ); ?>

		<?php if ( $use_live ) : ?>
			<div class="us-docs-split">
				<aside class="docs-sidebar">
					<?php get_template_part( 'template-parts/docs-sidebar' ); ?>
				</aside>
				<div class="docs-categories">
					<?php
					foreach ( $groups as $group ) :
						$shown = array_slice( $group['docs'], 0, 6 );
						?>
						<article class="us-card docs-card">
							<h3 class="docs-card-title">
								<?php if ( $group['term'] ) : ?>
									<a href="<?php echo esc_url( $group['term']['url'] ); ?>"><?php echo esc_html( $group['term']['name'] ); ?></a>
								<?php else : ?>
									<?php esc_html_e( 'سایر مستندات', 'ultra-service' ); ?>
								<?php endif; ?>
							</h3>
							<?php if ( $group['term'] && $group['term']['description'] ) : ?>
								<p class="docs-card-desc"><?php echo esc_html( $group['term']['description'] ); ?></p>
							<?php endif; ?>
							<ul class="docs-card-list">
								<?php foreach ( $shown as $doc ) : ?>
									<li><a href="<?php echo esc_url( $doc['url'] ); ?>"><?php echo esc_html( $doc['title'] ); ?></a></li>
								<?php endforeach; ?>
							</ul>
							<?php if ( $group['term'] && count( $group['docs'] ) > count( $shown ) ) : ?>
								<a class="docs-card-more" href="<?php echo esc_url( $group['term']['url'] ); ?>">
									<?php
									/* translators: %s: number of documents. */
									printf( esc_html__( 'مشاهده همه (%s)', 'ultra-service' ), esc_html( number_format_i18n( count( $group['docs'] ) ) ) );
									?>
								</a>
							<?php endif; ?>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		<?php elseif ( $use_manual ) : ?>
			<div class="us-docs-grid">
				<?php foreach ( $manual as $item ) : ?>
					<?php $lines = ultra_service_home_lines( $item['checklist'] ?? '' ); ?>
					<article class="us-card us-service-card">
						<span class="home-service-icon"><?php echo ultra_service_icon( $item['icon'] ?? 'book' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
						<h3><a href="<?php echo esc_url( $item['url'] ?? '#' ); ?>"><?php echo esc_html( $item['title'] ); ?></a></h3>
						<p><?php echo esc_html( $item['text'] ); ?></p>
						<?php if ( $lines ) : ?>
							<ul class="us-checklist">
								<?php foreach ( $lines as $line ) : ?>
									<li><?php echo ultra_service_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><?php echo esc_html( $line ); ?></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<?php
			ultra_service_empty_state(
				__( 'هنوز مستندی منتشر نشده است', 'ultra-service' ),
				__( 'یک نوشته در نوع «مستندات» منتشر کنید تا دسته‌ها و سایدبار به‌صورت خودکار ساخته شوند.', 'ultra-service' ),
				__( 'افزودن مستند', 'ultra-service' ),
				admin_url( 'post-new.php?post_type=ultra_doc' )
			);
			?>
		<?php endif; ?>
	</div>
</section>
