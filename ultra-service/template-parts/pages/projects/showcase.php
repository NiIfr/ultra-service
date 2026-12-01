<?php
/**
 * Filterable portfolio grid. Uses live `ultra_project` posts & `ultra_project_cat`
 * taxonomy when present, otherwise renders filterable design defaults.
 *
 * @package Ultra_Service
 */

$c        = ultra_service_page_section( 'projects', 'showcase', $args ?? array() );
$cards    = array();
$live_tax = array();
$current  = function_exists( 'is_tax' ) && is_tax( 'ultra_project_cat' ) ? (int) get_queried_object_id() : 0;

if ( function_exists( 'ultra_service_get_projects' ) ) {
	$query = ultra_service_get_projects( 12, false );
	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$terms   = get_the_terms( get_the_ID(), 'ultra_project_cat' );
			$cat     = is_array( $terms ) && $terms ? $terms[0]->name : __( 'سایر', 'ultra-service' );
			$cards[] = array(
				'title'    => get_the_title(),
				'category' => $cat,
				'meta'     => (string) get_post_meta( get_the_ID(), '_ultra_project_year', true ),
				'text'     => get_the_excerpt(),
				'stack'    => (string) get_post_meta( get_the_ID(), '_ultra_project_client', true ),
				'url'      => get_permalink(),
				'thumb'    => has_post_thumbnail() ? get_the_post_thumbnail( null, 'ultra-service-card', array( 'loading' => 'lazy' ) ) : '',
			);
		}
		wp_reset_postdata();

		$terms = get_terms(
			array(
				'taxonomy'   => 'ultra_project_cat',
				'hide_empty' => true,
			)
		);
		if ( ! is_wp_error( $terms ) && is_array( $terms ) ) {
			$live_tax = $terms;
		}
	}
}

$use_client_filter = false;
if ( ! $cards && is_array( $c['items'] ) ) {
	$use_client_filter = true;
	foreach ( $c['items'] as $item ) {
		$cards[] = array_merge(
			array(
				'category' => '',
				'meta'     => '',
				'stack'    => '',
				'url'      => '#',
				'thumb'    => '',
			),
			$item
		);
	}
}

$filter_cats = array();
foreach ( $cards as $card ) {
	if ( ! empty( $card['category'] ) && ! in_array( $card['category'], $filter_cats, true ) ) {
		$filter_cats[] = $card['category'];
	}
}
?>
<section class="section home-projects" id="portfolio">
	<div class="container">
		<header class="home-heading">
			<?php if ( $c['eyebrow'] ) : ?>
				<p class="home-eyebrow"><span class="home-dot" aria-hidden="true"></span><?php echo esc_html( $c['eyebrow'] ); ?></p>
			<?php endif; ?>
			<h2 class="home-title"><?php echo esc_html( $c['title'] ); ?></h2>
			<?php if ( $c['description'] ) : ?>
				<p class="home-lead"><?php echo esc_html( $c['description'] ); ?></p>
			<?php endif; ?>
		</header>

		<?php if ( $live_tax ) : ?>
			<nav class="us-filter-bar" aria-label="<?php esc_attr_e( 'دسته‌بندی پروژه‌ها', 'ultra-service' ); ?>">
				<a class="us-filter-btn<?php echo $current ? '' : ' is-active'; ?>" href="<?php echo esc_url( get_post_type_archive_link( 'ultra_project' ) ); ?>"<?php echo $current ? '' : ' aria-current="page"'; ?>><?php esc_html_e( 'همه پروژه‌ها', 'ultra-service' ); ?></a>
				<?php foreach ( $live_tax as $term ) : ?>
					<a class="us-filter-btn<?php echo $current === (int) $term->term_id ? ' is-active' : ''; ?>" href="<?php echo esc_url( get_term_link( $term ) ); ?>"<?php echo $current === (int) $term->term_id ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $term->name ); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php elseif ( $use_client_filter && $filter_cats ) : ?>
			<div class="us-filter-bar" role="tablist" aria-label="<?php esc_attr_e( 'فیلتر نمونه‌کارها', 'ultra-service' ); ?>" data-us-filter-group="projects">
				<button class="us-filter-btn is-active" type="button" data-us-filter="all" aria-pressed="true"><?php esc_html_e( 'همه پروژه‌ها', 'ultra-service' ); ?></button>
				<?php foreach ( $filter_cats as $cat ) : ?>
					<button class="us-filter-btn" type="button" data-us-filter="<?php echo esc_attr( $cat ); ?>" aria-pressed="false"><?php echo esc_html( $cat ); ?></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( $cards ) : ?>
			<div class="home-project-grid" data-us-filter-list="projects">
				<?php foreach ( $cards as $card ) : ?>
					<article class="home-project-card us-project-card" data-us-category="<?php echo esc_attr( $card['category'] ); ?>">
						<a class="home-project-thumb" href="<?php echo esc_url( $card['url'] ); ?>" tabindex="-1" aria-hidden="true">
							<?php if ( $card['thumb'] ) : ?>
								<?php echo $card['thumb']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core image markup. ?>
							<?php endif; ?>
							<?php if ( $card['category'] ) : ?>
								<span class="home-project-tag"><?php echo esc_html( $card['category'] ); ?></span>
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
