<?php
/**
 * Contact FAQ accordion.
 *
 * @package Ultra_Service
 */

$c     = ultra_service_page_section( 'contact', 'faq', $args ?? array() );
$items = is_array( $c['items'] ) ? $c['items'] : array();
?>
<section class="section us-faq-section" id="contact-faq">
	<div class="container">
		<header class="home-heading">
			<?php if ( $c['eyebrow'] ) : ?>
				<p class="home-eyebrow"><span class="home-dot" aria-hidden="true"></span><?php echo esc_html( $c['eyebrow'] ); ?></p>
			<?php endif; ?>
			<h2 class="home-title"><?php echo esc_html( $c['title'] ); ?></h2>
		</header>

		<?php if ( $items ) : ?>
			<div class="us-faq-list">
				<?php foreach ( $items as $index => $item ) : ?>
					<details class="us-faq-item"<?php echo 0 === $index ? ' open' : ''; ?>>
						<summary><?php echo esc_html( $item['question'] ); ?></summary>
						<p><?php echo esc_html( $item['answer'] ); ?></p>
					</details>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
