<?php
/**
 * Docs sidebar: search and the category/document tree.
 *
 * @package Ultra_Service
 */

$groups       = ultra_service_docs_groups();
$current_doc  = is_singular( 'ultra_doc' ) ? get_queried_object_id() : 0;
$current_term = is_tax( 'doc_category' ) ? get_queried_object_id() : 0;
$total        = 0;

foreach ( $groups as $group ) {
	$total += count( $group['docs'] );
}
?>
<?php get_template_part( 'template-parts/docs-search', null, array( 'id' => 'docs-search-side' ) ); ?>

<?php if ( $groups ) : ?>
	<nav class="docs-nav" aria-label="<?php esc_attr_e( 'فهرست مستندات', 'ultra-service' ); ?>">
		<?php
		foreach ( $groups as $group ) :
			$term_id    = $group['term'] ? $group['term']['id'] : 0;
			$is_current = $current_term && $current_term === $term_id;
			$has_doc    = false;
			foreach ( $group['docs'] as $doc ) {
				if ( $doc['id'] === $current_doc ) {
					$has_doc = true;
					break;
				}
			}
			$open = $total <= 30 || $is_current || $has_doc;
			?>
			<details class="docs-nav-group"<?php echo $open ? ' open' : ''; ?>>
				<summary>
					<?php echo esc_html( $group['term'] ? $group['term']['name'] : __( 'سایر مستندات', 'ultra-service' ) ); ?>
				</summary>
				<ul>
					<?php foreach ( $group['docs'] as $doc ) : ?>
						<li class="docs-depth-<?php echo esc_attr( min( 3, $doc['depth'] ) ); ?>">
							<a href="<?php echo esc_url( $doc['url'] ); ?>"<?php echo $doc['id'] === $current_doc ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $doc['title'] ); ?></a>
						</li>
					<?php endforeach; ?>
				</ul>
			</details>
		<?php endforeach; ?>
	</nav>
<?php endif; ?>
