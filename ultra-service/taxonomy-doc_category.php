<?php
/**
 * Documents taxonomy archive.
 *
 * Level 1 (product parent): shows level-2 topic cards with nested titles.
 * Level 2 (section child) or flat legacy term: shows level-3 article titles + summaries.
 *
 * @package Ultra_Service
 */

get_header();

$term       = get_queried_object();
$term_id    = $term instanceof WP_Term ? (int) $term->term_id : 0;
$children   = $term_id ? ultra_service_docs_children( $term_id ) : array();
$group      = $term_id ? ultra_service_docs_group_for_term( $term_id ) : null;
$is_product = (bool) $children;
?>

<main id="primary" class="site-main docs-page">
	<div class="container docs-layout">
		<aside class="docs-sidebar">
			<?php get_template_part( 'template-parts/docs-sidebar' ); ?>
		</aside>

		<div class="docs-main">
			<?php ultra_service_docs_breadcrumbs(); ?>

			<header class="page-header">
				<p class="docs-card-kicker">
					<?php echo $is_product ? esc_html__( 'محصول / قالب', 'ultra-service' ) : esc_html__( 'دسته مستندات', 'ultra-service' ); ?>
				</p>
				<h1 class="page-title"><?php echo esc_html( $term instanceof WP_Term ? $term->name : '' ); ?></h1>
				<?php if ( $term instanceof WP_Term && $term->description ) : ?>
					<div class="archive-description"><?php echo esc_html( $term->description ); ?></div>
				<?php endif; ?>
			</header>

			<?php if ( $is_product ) : ?>
				<div class="docs-categories docs-sections">
					<?php foreach ( $children as $child ) : ?>
						<?php
						get_template_part(
							'template-parts/docs-topic-card',
							null,
							array(
								'title' => $child['term']['name'],
								'url'   => $child['term']['url'],
								'icon'  => ultra_service_docs_category_icon( $child['term']['name'] ),
								'docs'  => $child['docs'],
								'limit' => 12,
							)
						);
						?>
					<?php endforeach; ?>

					<?php if ( $group && $group['docs'] ) : ?>
						<?php
						get_template_part(
							'template-parts/docs-topic-card',
							null,
							array(
								'title' => __( 'عناوین مستقیم', 'ultra-service' ),
								'url'   => '',
								'icon'  => 'file-text',
								'docs'  => $group['docs'],
								'limit' => 0,
							)
						);
						?>
					<?php endif; ?>
				</div>
			<?php elseif ( $group ) : ?>
				<ul class="docs-list">
					<?php foreach ( $group['docs'] as $doc ) : ?>
						<li class="docs-list-item docs-depth-<?php echo esc_attr( min( 3, $doc['depth'] ) ); ?>">
							<a class="docs-list-title" href="<?php echo esc_url( $doc['url'] ); ?>"><?php echo esc_html( $doc['title'] ); ?></a>
							<?php if ( $doc['summary'] ) : ?>
								<p class="docs-list-summary"><?php echo esc_html( $doc['summary'] ); ?></p>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php else : ?>
				<?php get_template_part( 'template-parts/content', 'none' ); ?>
			<?php endif; ?>
		</div>
	</div>
</main>

<?php
get_footer();
