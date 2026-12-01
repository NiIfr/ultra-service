<?php
/**
 * Technology stack pills section.
 *
 * @package Ultra_Service
 */

$c    = ultra_service_page_section( 'services', 'stack', $args ?? array() );
$tags = ultra_service_home_lines( $c['tags'] );
?>
<section class="section" id="stack">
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

		<?php if ( $tags ) : ?>
			<ul class="us-stack-pills">
				<?php foreach ( $tags as $tag ) : ?>
					<li><?php echo esc_html( $tag ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
