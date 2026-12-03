<?php
/**
 * Client name strip. Prefers `ultra_client` titles; otherwise Elementor/demo names.
 *
 * @package Ultra_Service
 */

$args = isset( $args ) && is_array( $args ) ? $args : array();
$c    = ultra_service_home_section( 'brands', $args );
$live = array();

if ( function_exists( 'ultra_service_get_clients' ) ) {
	$query = ultra_service_get_clients( 12 );
	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$live[] = get_the_title();
		}
		wp_reset_postdata();
	}
}

$resolved = ultra_service_resolve_lines( $live, ultra_service_home_lines( $c['names'] ), $c );
$names    = $resolved['items'];

if ( ! $names && ! current_user_can( 'edit_theme_options' ) ) {
	return;
}
?>
<section class="home-brands" aria-label="<?php echo esc_attr( $c['title'] ); ?>">
	<div class="container home-brands-inner">
		<p class="home-brands-title"><?php echo esc_html( $c['title'] ); ?></p>
		<?php ultra_service_demo_badge( $resolved['is_demo'] ); ?>
		<?php if ( $names ) : ?>
			<ul class="home-brands-list">
				<?php foreach ( $names as $name ) : ?>
					<li><?php echo esc_html( $name ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<?php
			ultra_service_empty_state(
				__( 'هنوز مشتری‌ای ثبت نشده است', 'ultra-service' ),
				__( 'از نوع محتوای «مشتریان» نام برندها را اضافه کنید یا ویجت برندها را در المنتور ویرایش کنید.', 'ultra-service' ),
				__( 'افزودن مشتری', 'ultra-service' ),
				admin_url( 'post-new.php?post_type=ultra_client' )
			);
			?>
		<?php endif; ?>
	</div>
</section>
