<?php
/**
 * Contact page hero + 4 direct contact cards.
 *
 * @package Ultra_Service
 */

$args     = isset( $args ) && is_array( $args ) ? $args : array();
$c        = ultra_service_page_section( 'contact', 'hero', $args );
$contacts = is_array( $c['contacts'] ) ? $c['contacts'] : array();

if ( ! ultra_service_args_from_widget( $c ) && function_exists( 'ultra_service_apply_customizer_contacts' ) ) {
	$contacts = ultra_service_apply_customizer_contacts( $contacts );
}
?>
<section class="page-hero">
	<div class="container">
		<div class="page-hero-center">
			<?php if ( $c['eyebrow'] ) : ?>
				<p class="home-eyebrow"><span class="home-dot" aria-hidden="true"></span><?php echo esc_html( $c['eyebrow'] ); ?></p>
			<?php endif; ?>

			<h1 class="page-hero-title">
				<?php echo esc_html( $c['title_start'] ); ?>
				<?php if ( $c['title_highlight'] ) : ?>
					<mark><?php echo esc_html( $c['title_highlight'] ); ?></mark>
				<?php endif; ?>
				<?php echo esc_html( $c['title_end'] ); ?>
			</h1>

			<?php if ( $c['description'] ) : ?>
				<p class="page-hero-desc"><?php echo esc_html( $c['description'] ); ?></p>
			<?php endif; ?>
		</div>

		<?php if ( $contacts ) : ?>
			<div class="us-contact-cards">
				<?php foreach ( $contacts as $item ) : ?>
					<article class="us-card us-contact-card">
						<span class="home-contact-icon"><?php echo ultra_service_icon( $item['icon'] ?? 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
						<span><?php echo esc_html( $item['label'] ); ?></span>
						<strong><?php echo esc_html( $item['value'] ); ?></strong>
						<?php if ( ! empty( $item['text'] ) ) : ?>
							<span><?php echo esc_html( $item['text'] ); ?></span>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
