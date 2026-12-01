<?php
/**
 * Latest articles. Uses blog posts when any exist, otherwise the defaults.
 *
 * @package Ultra_Service
 */

$c     = ultra_service_home_section( 'blog', $args ?? array() );
$cards = array();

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
		$cats    = get_the_category();
		$cards[] = array(
			'title' => get_the_title(),
			'url'   => get_permalink(),
			'tag'   => $cats ? $cats[0]->name : '',
			'meta'  => get_the_date(),
		);
	}
	wp_reset_postdata();
} elseif ( is_array( $c['items'] ) ) {
	$cards = $c['items'];
}

$more_url = $c['more_url'];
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
			<?php if ( $c['more_text'] ) : ?>
				<a class="btn home-btn-outline" href="<?php echo esc_url( $more_url ); ?>"><?php echo esc_html( $c['more_text'] ); ?> <span aria-hidden="true">←</span></a>
			<?php endif; ?>
		</header>

		<?php if ( $cards ) : ?>
			<div class="home-blog-grid">
				<?php foreach ( $cards as $card ) : ?>
					<article class="home-blog-card">
						<span class="home-blog-tag"><?php echo esc_html( $card['tag'] ); ?></span>
						<h3><a href="<?php echo esc_url( $card['url'] ); ?>"><?php echo esc_html( $card['title'] ); ?></a></h3>
						<p class="home-project-meta"><?php echo esc_html( $card['meta'] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
