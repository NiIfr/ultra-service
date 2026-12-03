<?php
/**
 * Docs archive: product tabs → category topic cards → article titles.
 *
 * Level 1 = tabs (product / theme).
 * Level 2 = cards inside the active tab (sections like WooCommerce).
 * Level 3 = clickable titles under each card.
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

/**
 * Render one product tab panel of topic cards.
 *
 * @param array $sections List of arrays with title/url/icon/docs.
 * @return void
 */
$render_sections = static function ( $sections ) {
	if ( ! $sections ) {
		return;
	}
	echo '<div class="docs-categories docs-sections">';
	foreach ( $sections as $section ) {
		get_template_part(
			'template-parts/docs-topic-card',
			null,
			array(
				'title' => $section['title'] ?? '',
				'url'   => $section['url'] ?? '',
				'icon'  => $section['icon'] ?? 'book',
				'docs'  => $section['docs'] ?? array(),
				'limit' => isset( $section['limit'] ) ? (int) $section['limit'] : 12,
			)
		);
	}
	echo '</div>';
};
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

				<div class="docs-tabs" data-docs-tabs>
					<div class="docs-tablist" role="tablist" aria-label="<?php esc_attr_e( 'محصولات و قالب‌ها', 'ultra-service' ); ?>">
						<?php foreach ( $products as $index => $product ) : ?>
							<?php
							$term      = $product['term'];
							$tab_id    = $term ? (int) $term['id'] : ( 'orphan-' . $index );
							$tab_slug  = $term && ! empty( $term['slug'] ) ? (string) $term['slug'] : ( 'product-' . $index );
							$tab_name  = $term ? $term['name'] : __( 'سایر مستندات', 'ultra-service' );
							$selected  = 0 === (int) $index;
							?>
							<button
								type="button"
								class="docs-tab"
								role="tab"
								id="docs-tab-<?php echo esc_attr( (string) $tab_id ); ?>"
								aria-controls="docs-panel-<?php echo esc_attr( (string) $tab_id ); ?>"
								aria-selected="<?php echo $selected ? 'true' : 'false'; ?>"
								tabindex="<?php echo $selected ? '0' : '-1'; ?>"
								data-docs-tab="<?php echo esc_attr( $tab_slug ); ?>"
							>
								<?php echo esc_html( $tab_name ); ?>
								<span class="docs-tab-count"><?php echo esc_html( number_format_i18n( (int) $product['doc_count'] ) ); ?></span>
							</button>
						<?php endforeach; ?>
					</div>

					<?php foreach ( $products as $index => $product ) : ?>
						<?php
						$term     = $product['term'];
						$tab_id   = $term ? (int) $term['id'] : ( 'orphan-' . $index );
						$tab_slug = $term && ! empty( $term['slug'] ) ? (string) $term['slug'] : ( 'product-' . $index );
						$hidden   = 0 !== (int) $index;
						$sections = array();

						if ( $product['children'] ) {
							foreach ( $product['children'] as $child ) {
								$sections[] = array(
									'title' => $child['term']['name'],
									'url'   => $child['term']['url'],
									'icon'  => ultra_service_docs_category_icon( $child['term']['name'] ),
									'docs'  => $child['docs'],
								);
							}
						}

						if ( $product['docs'] ) {
							$sections[] = array(
								'title' => $product['children']
									? __( 'عناوین مستقیم', 'ultra-service' )
									: ( $term ? $term['name'] : __( 'عناوین', 'ultra-service' ) ),
								'url'   => $term ? $term['url'] : '',
								'icon'  => $product['children'] ? 'file-text' : ultra_service_docs_category_icon( $term ? $term['name'] : '' ),
								'docs'  => $product['docs'],
							);
						}
						?>
						<div
							class="docs-tabpanel"
							role="tabpanel"
							id="docs-panel-<?php echo esc_attr( (string) $tab_id ); ?>"
							aria-labelledby="docs-tab-<?php echo esc_attr( (string) $tab_id ); ?>"
							data-docs-panel="<?php echo esc_attr( $tab_slug ); ?>"
							<?php echo $hidden ? ' hidden' : ''; ?>
						>
							<?php $render_sections( $sections ); ?>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		<?php elseif ( $use_manual ) : ?>
			<div class="docs-tabs" data-docs-tabs>
				<div class="docs-tablist" role="tablist" aria-label="<?php esc_attr_e( 'محصولات و قالب‌ها', 'ultra-service' ); ?>">
					<?php foreach ( $manual as $index => $item ) : ?>
						<?php
						$tab_slug = sanitize_title( (string) ( $item['title'] ?? ( 'demo-' . $index ) ) );
						$selected = 0 === (int) $index;
						?>
						<button
							type="button"
							class="docs-tab"
							role="tab"
							id="docs-tab-demo-<?php echo esc_attr( (string) $index ); ?>"
							aria-controls="docs-panel-demo-<?php echo esc_attr( (string) $index ); ?>"
							aria-selected="<?php echo $selected ? 'true' : 'false'; ?>"
							tabindex="<?php echo $selected ? '0' : '-1'; ?>"
							data-docs-tab="<?php echo esc_attr( $tab_slug ); ?>"
						>
							<?php echo esc_html( $item['title'] ?? '' ); ?>
						</button>
					<?php endforeach; ?>
				</div>

				<?php foreach ( $manual as $index => $item ) : ?>
					<?php
					$tab_slug   = sanitize_title( (string) ( $item['title'] ?? ( 'demo-' . $index ) ) );
					$categories = is_array( $item['categories'] ?? null ) ? $item['categories'] : array();
					$sections   = array();

					foreach ( $categories as $category ) {
						$titles = ultra_service_home_lines( $category['titles'] ?? '' );
						$docs   = array();
						foreach ( $titles as $line ) {
							$docs[] = array(
								'title' => $line,
								'url'   => $item['url'] ?? '#docs-categories',
							);
						}
						$sections[] = array(
							'title' => $category['title'] ?? '',
							'url'   => $item['url'] ?? '',
							'icon'  => ultra_service_docs_category_icon( $category['title'] ?? '' ),
							'docs'  => $docs,
							'limit' => 0,
						);
					}

					if ( ! $sections ) {
						$lines = ultra_service_home_lines( $item['checklist'] ?? '' );
						$docs  = array();
						foreach ( $lines as $line ) {
							$docs[] = array(
								'title' => $line,
								'url'   => $item['url'] ?? '#docs-categories',
							);
						}
						$sections[] = array(
							'title' => $item['title'] ?? '',
							'url'   => $item['url'] ?? '',
							'icon'  => $item['icon'] ?? 'book',
							'docs'  => $docs,
							'limit' => 0,
						);
					}
					?>
					<div
						class="docs-tabpanel"
						role="tabpanel"
						id="docs-panel-demo-<?php echo esc_attr( (string) $index ); ?>"
						aria-labelledby="docs-tab-demo-<?php echo esc_attr( (string) $index ); ?>"
						data-docs-panel="<?php echo esc_attr( $tab_slug ); ?>"
						<?php echo 0 !== (int) $index ? ' hidden' : ''; ?>
					>
						<?php $render_sections( $sections ); ?>
					</div>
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
