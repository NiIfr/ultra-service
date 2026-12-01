<?php
/**
 * Knowledge base home: categories with their latest documents.
 *
 * @package Ultra_Service
 */

get_header();

$groups = ultra_service_docs_groups();
?>

<main id="primary" class="site-main docs-home">
	<section class="docs-hero">
		<div class="container">
			<h1 class="docs-hero-title"><?php echo esc_html( ultra_service_mod( 'docs_title' ) ); ?></h1>
			<?php if ( ultra_service_mod( 'docs_subtitle' ) ) : ?>
				<p class="docs-hero-subtitle"><?php echo esc_html( ultra_service_mod( 'docs_subtitle' ) ); ?></p>
			<?php endif; ?>
			<?php get_template_part( 'template-parts/docs-search', null, array( 'id' => 'docs-search-main' ) ); ?>
		</div>
	</section>

	<section class="section">
		<div class="container">
			<?php if ( $groups ) : ?>
				<div class="docs-categories">
					<?php
					foreach ( $groups as $group ) :
						$shown = array_slice( $group['docs'], 0, 6 );
						?>
						<article class="docs-card">
							<h2 class="docs-card-title">
								<?php if ( $group['term'] ) : ?>
									<a href="<?php echo esc_url( $group['term']['url'] ); ?>"><?php echo esc_html( $group['term']['name'] ); ?></a>
								<?php else : ?>
									<?php esc_html_e( 'سایر مستندات', 'ultra-service' ); ?>
								<?php endif; ?>
							</h2>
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
			<?php else : ?>
				<?php get_template_part( 'template-parts/content', 'none' ); ?>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
