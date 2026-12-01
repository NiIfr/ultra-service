<?php
/**
 * Shared mobile slide-over Aside drawer (from Aside.svg).
 *
 * Renders as a fixed off-canvas drawer in header.php, or as an inline card
 * when `$args['inline']` is true (e.g. inside the Elementor widget).
 *
 * @package Ultra_Service
 */

$c         = ultra_service_page_section( 'aside', 'drawer', $args ?? array() );
$links     = is_array( $c['links'] ) ? $c['links'] : array();
$is_inline = ! empty( $args['inline'] );
$req_path  = isset( $_SERVER['REQUEST_URI'] ) ? strtok( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ), '?' ) : '/';
$req_path  = '/' . trim( (string) $req_path, '/' ) . '/';
if ( '//' === $req_path ) {
	$req_path = '/';
}
?>
<?php if ( ! $is_inline ) : ?>
	<div class="us-drawer-backdrop" id="us-drawer-backdrop" hidden></div>
<?php endif; ?>

<aside
	class="us-drawer<?php echo $is_inline ? ' is-inline' : ''; ?>"
	<?php echo $is_inline ? '' : 'id="us-mobile-drawer" aria-hidden="true"'; ?>
	aria-label="<?php esc_attr_e( 'منوی موبایل', 'ultra-service' ); ?>"
>
	<div class="us-drawer-head">
		<div class="us-drawer-brand">
			<strong><?php echo esc_html( $c['brand_name'] ); ?></strong>
			<?php if ( $c['brand_tagline'] ) : ?>
				<span><?php echo esc_html( $c['brand_tagline'] ); ?></span>
			<?php endif; ?>
		</div>
		<button class="us-drawer-close" type="button" data-us-drawer-close aria-label="<?php esc_attr_e( 'بستن منو', 'ultra-service' ); ?>">
			<?php echo ultra_service_icon( 'x' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
		</button>
	</div>

	<?php if ( $links ) : ?>
		<nav aria-label="<?php esc_attr_e( 'لینک‌های ناوبری', 'ultra-service' ); ?>">
			<ul class="us-drawer-nav">
				<?php
				foreach ( $links as $index => $link ) :
					$link_path = '/' . trim( (string) wp_parse_url( $link['url'], PHP_URL_PATH ), '/' ) . '/';
					if ( '//' === $link_path ) {
						$link_path = '/';
					}
					$is_active = ( $link_path === $req_path ) || ( $is_inline && 0 === $index );
					?>
					<li>
						<a
							href="<?php echo esc_url( $link['url'] ); ?>"
							class="<?php echo $is_active ? 'is-active' : ''; ?>"
							<?php echo $is_active ? 'aria-current="page"' : ''; ?>
						>
							<?php echo ultra_service_icon( $link['icon'] ?? 'home' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
							<span><?php echo esc_html( $link['label'] ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</nav>
	<?php endif; ?>

	<div class="us-drawer-foot">
		<?php if ( $c['primary_text'] ) : ?>
			<a class="btn home-btn-primary" href="<?php echo esc_url( $c['primary_url'] ); ?>"><?php echo esc_html( $c['primary_text'] ); ?></a>
		<?php endif; ?>
		<?php if ( $c['secondary_text'] ) : ?>
			<a class="btn home-btn-outline" href="<?php echo esc_url( $c['secondary_url'] ); ?>"><?php echo esc_html( $c['secondary_text'] ); ?></a>
		<?php endif; ?>

		<?php if ( $c['phone'] || $c['email'] ) : ?>
			<div class="us-drawer-contact">
				<?php if ( $c['phone'] ) : ?>
					<span><?php echo esc_html( $c['phone'] ); ?></span>
				<?php endif; ?>
				<?php if ( $c['email'] ) : ?>
					<span><?php echo esc_html( $c['email'] ); ?></span>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</aside>
