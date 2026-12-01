<?php
/**
 * Latest articles. Prefers blog posts; otherwise Elementor items or demo.
 *
 * @package Ultra_Service
 */

$args = isset( $args ) && is_array( $args ) ? $args : array();
$c    = ultra_service_home_section( 'blog', $args );
$live = array();

$query = new WP_Query(
	array(
		'posts_per_page'      => 3,
		'no_found_rows'       => true,
		'ignore_sticky_posts' => true,
	)
);
if ( $query->have_posts() ) {
	while ( $query->have_posts() ) {
		$query->the_post();
		$cats   = get_the_category();
		$live[] = array(
			'title' => get_the_title(),
			'url'   => get_permalink(),
			'tag'   => $cats ? $cats[0]->name : '',
			'meta'  => get_the_date(),
		);
	}
	wp_reset_postdata();
}

$resolved = ultra_service_resolve_cards( $live, is_array( $c['items'] ) ? $c['items'] : array(), $c );
$cards    = $resolved['cards'];
$more_url = $c['more_url'];
if ( get_option( 'page_for_posts' ) ) {
	$more_url = get_permalink( (int) get_option( 'page_for_posts' ) );
} elseif ( 'posts' === get_option( 'show_on_front' ) ) {
	$more_url = home_url( '/' );
}
?>
<section class="section home-blog" id="blog">
	<div class="container">
		<header class="home-heading home-heading-row">
			<div>
				<?php if ( $c['eyebrow'] ) : ?>
					<p class="home-eyebrow"><span class="home-dot" aria-hidden="true"></span><?php echo esc_html( $c['eyebrow'] ); ?></p>
				<?php endif; ?>
				<h2 class="home-title"><?php echo esc_html( $c['title'] ); ?></h2>
			</div>
			<?php if ( $c['more_text'] && $more_url && '#' !== $more_url ) : ?>
				<a class="btn home-btn-outline" href="<?php echo esc_url( $more_url ); ?>"><?php echo esc_html( $c['more_text'] ); ?> <span aria-hidden="true">←</span></a>
			<?php endif; ?>
		</header>

		<?php ultra_service_demo_badge( $resolved['is_demo'] ); ?>

		<?php if ( $cards ) : ?>
			<div class="home-blog-grid">
				<?php foreach ( $cards as $card ) : ?>
					<article class="home-blog-card">
						<?php if ( ! empty( $card['tag'] ) ) : ?>
							<span class="home-blog-tag"><?php echo esc_html( $card['tag'] ); ?></span>
						<?php endif; ?>
						<h3><a href="<?php echo esc_url( $card['url'] ?? '#' ); ?>"><?php echo esc_html( $card['title'] ); ?></a></h3>
						<?php if ( ! empty( $card['meta'] ) ) : ?>
							<p class="home-blog-meta"><?php echo esc_html( $card['meta'] ); ?></p>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<?php
			ultra_service_empty_state(
				__( 'هنوز مقاله‌ای منتشر نشده است', 'ultra-service' ),
				__( 'یک نوشته معمولی وردپرس منتشر کنید تا اینجا نمایش داده شود.', 'ultra-service' ),
				__( 'افزودن نوشته', 'ultra-service' ),
				admin_url( 'post-new.php' )
			);
			?>
		<?php endif; ?>
	</div>
</section>
