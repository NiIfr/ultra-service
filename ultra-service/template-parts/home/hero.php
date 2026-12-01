<?php
/**
 * Homepage hero: headline, trust badges, CTAs and a code-style stats card.
 *
 * @package Ultra_Service
 */

$c     = ultra_service_home_section( 'hero', $args ?? array() );
$stats = is_array( $c['stats'] ) ? $c['stats'] : array();
?>
<section class="section home-hero" id="top">
	<div class="container home-hero-grid">
		<div class="home-hero-copy">
			<?php if ( $c['eyebrow'] ) : ?>
				<p class="home-eyebrow"><span class="home-dot" aria-hidden="true"></span><?php echo esc_html( $c['eyebrow'] ); ?></p>
			<?php endif; ?>

			<h1 class="home-hero-title">
				<?php echo esc_html( $c['title_start'] ); ?>
				<mark><?php echo esc_html( $c['title_highlight'] ); ?></mark>
				<?php echo esc_html( $c['title_end'] ); ?>
			</h1>

			<?php if ( $c['description'] ) : ?>
				<p class="home-hero-desc"><?php echo esc_html( $c['description'] ); ?></p>
			<?php endif; ?>

			<?php if ( ! empty( $c['badges'] ) ) : ?>
				<ul class="home-badges">
					<?php foreach ( $c['badges'] as $badge ) : ?>
						<li><?php echo ultra_service_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><?php echo esc_html( $badge['text'] ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<div class="home-actions">
				<?php if ( $c['primary_text'] ) : ?>
					<a class="btn home-btn-primary" href="<?php echo esc_url( $c['primary_url'] ); ?>"><?php echo esc_html( $c['primary_text'] ); ?></a>
				<?php endif; ?>
				<?php if ( $c['secondary_text'] ) : ?>
					<a class="btn home-btn-soft" href="<?php echo esc_url( $c['secondary_url'] ); ?>"><?php echo esc_html( $c['secondary_text'] ); ?></a>
				<?php endif; ?>
			</div>
		</div>

		<div class="home-hero-visual">
			<div class="home-code-card">
				<div class="home-code-bar">
					<span><?php echo esc_html( $c['code_title'] ); ?></span>
					<span class="home-code-dots" aria-hidden="true"><i></i><i></i><i></i></span>
				</div>
				<pre class="home-code"><code><?php echo esc_html( $c['code'] ); ?></code></pre>

				<?php if ( $stats ) : ?>
					<div class="home-code-stats">
						<?php foreach ( $stats as $index => $stat ) : ?>
							<div class="home-code-stat<?php echo 0 === $index ? ' is-accent' : ''; ?>">
								<span class="home-code-stat-label"><?php echo esc_html( $stat['label'] ); ?></span>
								<strong><?php echo esc_html( $stat['value'] ); ?></strong>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php if ( $c['experience'] ) : ?>
					<div class="home-code-experience">
						<span><?php echo esc_html( $c['experience'] ); ?></span>
						<?php if ( $c['experience_badge'] ) : ?>
							<em><?php echo esc_html( $c['experience_badge'] ); ?></em>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
