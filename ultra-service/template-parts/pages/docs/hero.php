<?php
/**
 * Docs hero with live knowledge-base search and topic tags.
 *
 * @package Ultra_Service
 */

if ( function_exists( 'ultra_service_docs_enqueue_assets' ) ) {
	ultra_service_docs_enqueue_assets();
}

$c     = ultra_service_page_section( 'docs', 'hero', $args ?? array() );
$tags  = ultra_service_home_lines( $c['tags'] );
$title = $c['title'];
if ( '' === $title && function_exists( 'ultra_service_mod' ) ) {
	$title = (string) ultra_service_mod( 'docs_title' );
}
?>
<section class="us-docs-hero">
	<div class="container">
		<?php if ( $c['eyebrow'] ) : ?>
			<p class="home-eyebrow"><span class="home-dot" aria-hidden="true"></span><?php echo esc_html( $c['eyebrow'] ); ?></p>
		<?php endif; ?>

		<h1 class="page-hero-title"><?php echo esc_html( $title ); ?></h1>

		<?php if ( $c['description'] ) : ?>
			<p class="page-hero-desc"><?php echo esc_html( $c['description'] ); ?></p>
		<?php endif; ?>

		<?php get_template_part( 'template-parts/docs-search', null, array( 'id' => 'docs-search-main' ) ); ?>

		<?php if ( $tags ) : ?>
			<div class="us-quick-tags" aria-label="<?php esc_attr_e( 'موضوعات پرتکرار', 'ultra-service' ); ?>">
				<?php foreach ( $tags as $tag ) : ?>
					<span><?php echo esc_html( $tag ); ?></span>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
