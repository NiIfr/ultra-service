<?php
/**
 * Featured projects. Uses project posts when any exist, otherwise the defaults.
 *
 * @package Ultra_Service
 */

$c     = ultra_service_home_section( 'projects', $args ?? array() );
$cards = array();

$query = ultra_service_get_projects( 4, false );
if ( $query->have_posts() ) {
	while ( $query->have_posts() ) {
		$query->the_post();
		$terms   = get_the_terms( get_the_ID(), 'ultra_project_cat' );
		$cards[] = array(
			'title' => get_the_title(),
			'url'   => get_permalink(),
			'tag'   => is_array( $terms ) && $terms ? $terms[0]->name : '',
			'meta'  => (string) get_post_meta( get_the_ID(), '_ultra_project_year', true ),
			'text'  => get_the_excerpt(),
			'stack' => '',
			'thumb' => has_post_thumbnail() ? get_the_post_thumbnail( null, 'ultra-service-card', array( 'loading' => 'lazy' ) ) : '',
		);
	}
	wp_reset_postdata();
} elseif ( is_array( $c['items'] ) ) {
	foreach ( $c['items'] as $item ) {
		$cards[] = array_merge(
			array(
				'url'   => '#',
				'stack' => '',
				'thumb' => '',
			),
			$item
		);
	}
}
?>
<section class="section home-projects" id="projects">
	<div class="container">
		<header class="home-heading home-heading-row">
			<div>
				<?php if ( $c['eyebrow'] ) : ?>
					<p class="home-eyebrow"><span class="home-dot" aria-hidden="true"></span><?php echo esc_html( $c['eyebrow'] ); ?></p>
				<?php endif; ?>
				<h2 class="home-title"><?php echo esc_html( $c['title'] ); ?></h2>
			</div>
			<?php if ( $c['more_text'] ) : ?>
				<a class="btn home-btn-outline" href="<?php echo esc_url( $c['more_url'] ); ?>"><?php echo esc_html( $c['more_text'] ); ?> <span aria-hidden="true">←</span></a>
			<?php endif; ?>
		</header>

		<?php if ( $cards ) : ?>
			<div class="home-project-grid">
				<?php foreach ( $cards as $card ) : ?>
					<article class="home-project-card">
						<a class="home-project-thumb" href="<?php echo esc_url( $card['url'] ); ?>" tabindex="-1" aria-hidden="true">
							<?php if ( $card['thumb'] ) : ?>
								<?php echo $card['thumb']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core image markup. ?>
							<?php endif; ?>
							<?php if ( $card['tag'] ) : ?>
								<span class="home-project-tag"><?php echo esc_html( $card['tag'] ); ?></span>
							<?php endif; ?>
						</a>
						<div class="home-project-body">
							<?php if ( $card['meta'] ) : ?>
								<p class="home-project-meta"><?php echo esc_html( $card['meta'] ); ?></p>
							<?php endif; ?>
							<h3><a href="<?php echo esc_url( $card['url'] ); ?>"><?php echo esc_html( $card['title'] ); ?></a></h3>
							<?php if ( $card['text'] ) : ?>
								<p><?php echo esc_html( wp_strip_all_tags( $card['text'] ) ); ?></p>
							<?php endif; ?>
							<?php if ( $card['stack'] ) : ?>
								<span class="home-project-stack"><?php echo esc_html( $card['stack'] ); ?></span>
							<?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
