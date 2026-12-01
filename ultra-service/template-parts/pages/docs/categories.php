<?php
/**
 * Docs categories grid with optional live sidebar tree.
 *
 * Uses live `ultra_service_docs_groups()` when docs exist; otherwise renders
 * the six default documentation category cards.
 *
 * @package Ultra_Service
 */

if ( function_exists( 'ultra_service_docs_enqueue_assets' ) ) {
	ultra_service_docs_enqueue_assets();
}

$c      = ultra_service_page_section( 'docs', 'categories', $args ?? array() );
$groups = function_exists( 'ultra_service_docs_groups' ) ? ultra_service_docs_groups() : array();
$items  = is_array( $c['items'] ) ? $c['items'] : array();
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

		<?php if ( $groups ) : ?>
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
		<?php elseif ( $items ) : ?>
			<div class="us-docs-grid">
				<?php foreach ( $items as $item ) : ?>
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
		<?php endif; ?>
	</div>
</section>
