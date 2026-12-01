<?php
/**
 * Documents of one knowledge base category.
 *
 * @package Ultra_Service
 */

get_header();

$term  = get_queried_object();
$group = $term ? ultra_service_docs_group_for_term( $term->term_id ) : null;
?>

<main id="primary" class="site-main docs-page">
	<div class="container docs-layout">
		<aside class="docs-sidebar">
			<?php get_template_part( 'template-parts/docs-sidebar' ); ?>
		</aside>

		<div class="docs-main">
			<?php ultra_service_docs_breadcrumbs(); ?>

			<header class="page-header">
				<h1 class="page-title"><?php echo esc_html( $term ? $term->name : '' ); ?></h1>
				<?php if ( $term && $term->description ) : ?>
					<div class="archive-description"><?php echo esc_html( $term->description ); ?></div>
				<?php endif; ?>
			</header>

			<?php if ( $group ) : ?>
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
