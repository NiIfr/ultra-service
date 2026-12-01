<?php
/**
 * Single document with sidebar navigation and table of contents.
 *
 * @package Ultra_Service
 */

get_header();
?>

<main id="primary" class="site-main docs-page">
	<?php
	while ( have_posts() ) :
		the_post();

		$locked    = post_password_required();
		$toc       = array();
		$content   = '';
		$neighbors = ultra_service_docs_neighbors( get_the_ID() );

		if ( ! $locked ) {
			list( $content, $toc ) = ultra_service_docs_prepare_content( apply_filters( 'the_content', get_the_content() ) );
		}
		?>
		<div class="container docs-layout<?php echo count( $toc ) > 1 ? ' docs-layout-toc' : ''; ?>">
			<aside class="docs-sidebar">
				<?php get_template_part( 'template-parts/docs-sidebar' ); ?>
			</aside>

			<article <?php post_class( 'docs-main' ); ?>>
				<?php ultra_service_docs_breadcrumbs(); ?>

				<header class="entry-header">
					<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
					<div class="entry-meta">
						<?php esc_html_e( 'آخرین به‌روزرسانی:', 'ultra-service' ); ?>
						<time datetime="<?php echo esc_attr( get_the_modified_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_modified_date() ); ?></time>
					</div>
				</header>

				<div class="entry-content docs-content">
					<?php
					if ( $locked ) {
						echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core password form.
					} else {
						echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- already passed through the_content.
					}
					?>
				</div>

				<?php if ( $neighbors['prev'] || $neighbors['next'] ) : ?>
					<nav class="docs-pager" aria-label="<?php esc_attr_e( 'مستند قبلی و بعدی', 'ultra-service' ); ?>">
						<?php if ( $neighbors['prev'] ) : ?>
							<a class="docs-pager-link docs-pager-prev" href="<?php echo esc_url( $neighbors['prev']['url'] ); ?>">
								<span><?php esc_html_e( 'قبلی', 'ultra-service' ); ?></span>
								<?php echo esc_html( $neighbors['prev']['title'] ); ?>
							</a>
						<?php endif; ?>
						<?php if ( $neighbors['next'] ) : ?>
							<a class="docs-pager-link docs-pager-next" href="<?php echo esc_url( $neighbors['next']['url'] ); ?>">
								<span><?php esc_html_e( 'بعدی', 'ultra-service' ); ?></span>
								<?php echo esc_html( $neighbors['next']['title'] ); ?>
							</a>
						<?php endif; ?>
					</nav>
				<?php endif; ?>
			</article>

			<?php if ( count( $toc ) > 1 ) : ?>
				<aside class="docs-toc" aria-label="<?php esc_attr_e( 'فهرست این مستند', 'ultra-service' ); ?>">
					<p class="docs-toc-title"><?php esc_html_e( 'در این مستند', 'ultra-service' ); ?></p>
					<ul>
						<?php foreach ( $toc as $item ) : ?>
							<li class="docs-toc-level-<?php echo esc_attr( $item['level'] ); ?>">
								<a href="#<?php echo esc_attr( $item['id'] ); ?>"><?php echo esc_html( $item['text'] ); ?></a>
							</li>
						<?php endforeach; ?>
					</ul>
				</aside>
			<?php endif; ?>
		</div>
		<?php
	endwhile;
	?>
</main>

<?php
get_footer();
