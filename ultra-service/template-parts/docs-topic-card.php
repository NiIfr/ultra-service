<?php
/**
 * Docs level-2 topic card: category title + nested article titles.
 *
 * @package Ultra_Service
 *
 * @var array $args {
 *     @type string               $title Category / section title.
 *     @type string               $url   Optional archive URL for the category.
 *     @type string               $icon  Icon key for ultra_service_icon().
 *     @type array<int, array>    $docs  List of docs with title/url keys.
 *     @type int                  $limit Max titles to show (0 = all).
 * }
 */

$args  = isset( $args ) && is_array( $args ) ? $args : array();
$title = isset( $args['title'] ) ? (string) $args['title'] : '';
$url   = isset( $args['url'] ) ? (string) $args['url'] : '';
$icon  = isset( $args['icon'] ) ? (string) $args['icon'] : 'book';
$docs  = isset( $args['docs'] ) && is_array( $args['docs'] ) ? $args['docs'] : array();
$limit = isset( $args['limit'] ) ? (int) $args['limit'] : 0;

if ( '' === $title ) {
	return;
}

$count     = count( $docs );
$shown     = ( $limit > 0 ) ? array_slice( $docs, 0, $limit ) : $docs;
$remaining = $count - count( $shown );
?>
<article class="docs-topic-card">
	<header class="docs-topic-head">
		<span class="docs-topic-icon" aria-hidden="true">
			<?php echo ultra_service_icon( $icon ? $icon : 'book' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
		</span>
		<h3 class="docs-topic-title">
			<?php if ( $url ) : ?>
				<a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $title ); ?></a>
			<?php else : ?>
				<?php echo esc_html( $title ); ?>
			<?php endif; ?>
		</h3>
		<span class="docs-topic-count" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: number of titles. */ __( '%s عنوان', 'ultra-service' ), number_format_i18n( $count ) ) ); ?>">
			<?php echo esc_html( number_format_i18n( $count ) ); ?>
		</span>
	</header>

	<?php if ( $shown ) : ?>
		<ul class="docs-topic-list">
			<?php foreach ( $shown as $doc ) : ?>
				<?php
				$doc_title = isset( $doc['title'] ) ? (string) $doc['title'] : '';
				$doc_url   = isset( $doc['url'] ) ? (string) $doc['url'] : '#';
				if ( '' === $doc_title ) {
					continue;
				}
				?>
				<li>
					<a href="<?php echo esc_url( $doc_url ); ?>">
						<span class="docs-topic-bullet" aria-hidden="true"></span>
						<span class="docs-topic-label"><?php echo esc_html( $doc_title ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>

	<?php if ( $remaining > 0 && $url ) : ?>
		<a class="docs-topic-more" href="<?php echo esc_url( $url ); ?>">
			<?php
			printf(
				/* translators: %s: remaining title count. */
				esc_html__( 'مشاهده همه (%s)', 'ultra-service' ),
				esc_html( number_format_i18n( $count ) )
			);
			?>
		</a>
	<?php endif; ?>
</article>
