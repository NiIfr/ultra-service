<?php
/**
 * Docs archive level-1: product / theme cards.
 *
 * Live data uses hierarchical `doc_category` roots (products). Demo/manual
 * items may nest categories + article titles for a three-step preview.
 *
 * @package Ultra_Service
 */

if ( function_exists( 'ultra_service_docs_enqueue_assets' ) ) {
	ultra_service_docs_enqueue_assets();
}

$args     = isset( $args ) && is_array( $args ) ? $args : array();
$c        = ultra_service_page_section( 'docs', 'categories', $args );
$products = function_exists( 'ultra_service_docs_products' ) ? ultra_service_docs_products() : array();
$manual   = is_array( $c['items'] ) ? $c['items'] : array();

$source = isset( $c['content_source'] ) ? (string) $c['content_source'] : 'auto';
if ( ! in_array( $source, array( 'auto', 'posts', 'manual' ), true ) ) {
	$source = 'auto';
}

$use_live   = false;
$use_manual = false;
$is_demo    = false;

if ( 'posts' === $source ) {
	$use_live = (bool) $products;
} elseif ( 'manual' === $source ) {
	$use_manual = (bool) $manual;
	$is_demo    = $use_manual && ! ultra_service_args_from_widget( $c );
} else {
	if ( $products ) {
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
				<div class="docs-categories docs-products">
					<?php foreach ( $products as $product ) : ?>
						<?php
						$term = $product['term'];
						$url  = $term ? $term['url'] : get_post_type_archive_link( 'ultra_doc' );
						$name = $term ? $term['name'] : __( 'سایر مستندات', 'ultra-service' );
						$desc = $term ? $term['description'] : '';
						?>
						<article class="us-card docs-card docs-product-card">
							<p class="docs-card-kicker"><?php esc_html_e( 'محصول / قالب', 'ultra-service' ); ?></p>
							<h3 class="docs-card-title">
								<a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $name ); ?></a>
							</h3>
							<?php if ( $desc ) : ?>
								<p class="docs-card-desc"><?php echo esc_html( $desc ); ?></p>
							<?php endif; ?>
							<ul class="docs-card-meta">
								<?php if ( $product['category_count'] > 0 ) : ?>
									<li>
										<?php
										printf(
											/* translators: %s: number of categories. */
											esc_html__( '%s دسته', 'ultra-service' ),
											esc_html( number_format_i18n( $product['category_count'] ) )
										);
										?>
									</li>
								<?php endif; ?>
								<li>
									<?php
									printf(
										/* translators: %s: number of documents. */
										esc_html__( '%s عنوان', 'ultra-service' ),
										esc_html( number_format_i18n( $product['doc_count'] ) )
									);
									?>
								</li>
							</ul>
							<?php if ( $product['children'] ) : ?>
								<ul class="docs-card-list">
									<?php foreach ( array_slice( $product['children'], 0, 4 ) as $child ) : ?>
										<li>
											<a href="<?php echo esc_url( $child['term']['url'] ); ?>"><?php echo esc_html( $child['term']['name'] ); ?></a>
										</li>
									<?php endforeach; ?>
								</ul>
							<?php elseif ( $product['docs'] ) : ?>
								<ul class="docs-card-list">
									<?php foreach ( array_slice( $product['docs'], 0, 4 ) as $doc ) : ?>
										<li>
											<a href="<?php echo esc_url( $doc['url'] ); ?>"><?php echo esc_html( $doc['title'] ); ?></a>
										</li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
							<a class="docs-card-more" href="<?php echo esc_url( $url ); ?>">
								<?php echo $product['children'] ? esc_html__( 'مشاهده دسته‌ها', 'ultra-service' ) : esc_html__( 'مشاهده عناوین', 'ultra-service' ); ?>
							</a>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		<?php elseif ( $use_manual ) : ?>
			<div class="us-docs-grid docs-products">
				<?php foreach ( $manual as $item ) : ?>
					<?php
					$categories = is_array( $item['categories'] ?? null ) ? $item['categories'] : array();
					$lines      = ultra_service_home_lines( $item['checklist'] ?? '' );
					?>
					<article class="us-card docs-card docs-product-card">
						<span class="home-service-icon"><?php echo ultra_service_icon( $item['icon'] ?? 'book' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
						<p class="docs-card-kicker"><?php esc_html_e( 'محصول / قالب', 'ultra-service' ); ?></p>
						<h3 class="docs-card-title"><a href="<?php echo esc_url( $item['url'] ?? '#docs-categories' ); ?>"><?php echo esc_html( $item['title'] ); ?></a></h3>
						<p class="docs-card-desc"><?php echo esc_html( $item['text'] ); ?></p>
						<?php if ( $categories ) : ?>
							<ul class="docs-card-list">
								<?php foreach ( $categories as $category ) : ?>
									<li><strong><?php echo esc_html( $category['title'] ?? '' ); ?></strong>
										<?php
										$titles = ultra_service_home_lines( $category['titles'] ?? '' );
										if ( $titles ) :
											?>
											<span class="docs-card-sublist"><?php echo esc_html( implode( ' · ', array_slice( $titles, 0, 3 ) ) ); ?></span>
										<?php endif; ?>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php elseif ( $lines ) : ?>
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
				__( 'ابتدا یک دسته والد برای محصول/قالب بسازید، زیر آن دسته‌هایی مثل «همگانی» و «ووکامرس»، سپس مقالات را به دسته سطح ۲ وصل کنید.', 'ultra-service' ),
				__( 'افزودن مستند', 'ultra-service' ),
				admin_url( 'post-new.php?post_type=ultra_doc' )
			);
			?>
		<?php endif; ?>
	</div>
</section>
