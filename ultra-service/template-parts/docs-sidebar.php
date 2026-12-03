<?php
/**
 * Docs sidebar: search and the three-level product → category → article tree.
 *
 * @package Ultra_Service
 */

$tree         = function_exists( 'ultra_service_docs_tree' ) ? ultra_service_docs_tree() : array();
$current_doc  = function_exists( 'is_singular' ) && is_singular( 'ultra_doc' ) ? get_queried_object_id() : 0;
$current_term = function_exists( 'is_tax' ) && is_tax( 'doc_category' ) ? get_queried_object_id() : 0;
$total        = 0;

foreach ( $tree as $product ) {
	$total += (int) $product['doc_count'];
}
?>
<div class="us-docs-side-card">
	<?php get_template_part( 'template-parts/docs-search', null, array( 'id' => 'docs-search-side' ) ); ?>

	<?php if ( $tree ) : ?>
		<nav class="docs-nav" aria-label="<?php esc_attr_e( 'فهرست مستندات', 'ultra-service' ); ?>">
			<?php foreach ( $tree as $product ) : ?>
				<?php
				$term_id      = $product['term'] ? (int) $product['term']['id'] : 0;
				$product_name = $product['term'] ? $product['term']['name'] : __( 'سایر مستندات', 'ultra-service' );
				$product_url  = $product['term'] ? $product['term']['url'] : '';
				$product_open = $total <= 30 || ( $current_term && $current_term === $term_id );

				if ( ! $product_open ) {
					foreach ( $product['children'] as $child ) {
						if ( $current_term && $current_term === (int) $child['term']['id'] ) {
							$product_open = true;
							break;
						}
						foreach ( $child['docs'] as $doc ) {
							if ( (int) $doc['id'] === (int) $current_doc ) {
								$product_open = true;
								break 2;
							}
						}
					}
				}
				if ( ! $product_open ) {
					foreach ( $product['docs'] as $doc ) {
						if ( (int) $doc['id'] === (int) $current_doc ) {
							$product_open = true;
							break;
						}
					}
				}
				?>
				<details class="docs-nav-group docs-nav-product"<?php echo $product_open ? ' open' : ''; ?>>
					<summary><?php echo esc_html( $product_name ); ?></summary>

					<?php
					$overview_url = $product_url;
					$archive_url  = get_post_type_archive_link( 'ultra_doc' );
					if ( $archive_url && $product['term'] && ! empty( $product['term']['slug'] ) ) {
						$overview_url = add_query_arg( 'product', $product['term']['slug'], $archive_url );
					}
					?>
					<?php if ( $overview_url ) : ?>
						<p class="docs-nav-overview">
							<a href="<?php echo esc_url( $overview_url ); ?>">
								<?php esc_html_e( 'نمای کلی محصول', 'ultra-service' ); ?>
							</a>
						</p>
					<?php endif; ?>

					<?php if ( $product['children'] ) : ?>
						<?php foreach ( $product['children'] as $child ) : ?>
							<?php
							$child_id   = (int) $child['term']['id'];
							$child_open = $total <= 30 || ( $current_term && $current_term === $child_id );
							if ( ! $child_open ) {
								foreach ( $child['docs'] as $doc ) {
									if ( (int) $doc['id'] === (int) $current_doc ) {
										$child_open = true;
										break;
									}
								}
							}
							?>
							<details class="docs-nav-group docs-nav-section"<?php echo $child_open ? ' open' : ''; ?>>
								<summary><?php echo esc_html( $child['term']['name'] ); ?></summary>
								<ul>
									<li class="docs-nav-overview-item">
										<a href="<?php echo esc_url( $child['term']['url'] ); ?>"<?php echo $current_term === $child_id ? ' aria-current="page"' : ''; ?>>
											<?php esc_html_e( 'همه عناوین این دسته', 'ultra-service' ); ?>
										</a>
									</li>
									<?php foreach ( $child['docs'] as $doc ) : ?>
										<li class="docs-depth-<?php echo esc_attr( min( 3, (int) $doc['depth'] ) ); ?>">
											<a href="<?php echo esc_url( $doc['url'] ); ?>"<?php echo (int) $doc['id'] === (int) $current_doc ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $doc['title'] ); ?></a>
										</li>
									<?php endforeach; ?>
								</ul>
							</details>
						<?php endforeach; ?>
					<?php endif; ?>

					<?php if ( $product['docs'] ) : ?>
						<ul class="<?php echo $product['children'] ? 'docs-nav-direct' : ''; ?>">
							<?php foreach ( $product['docs'] as $doc ) : ?>
								<li class="docs-depth-<?php echo esc_attr( min( 3, (int) $doc['depth'] ) ); ?>">
									<a href="<?php echo esc_url( $doc['url'] ); ?>"<?php echo (int) $doc['id'] === (int) $current_doc ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $doc['title'] ); ?></a>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</details>
			<?php endforeach; ?>
		</nav>
	<?php endif; ?>
</div>
