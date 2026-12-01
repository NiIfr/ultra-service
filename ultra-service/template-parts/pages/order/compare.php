<?php
/**
 * Plans feature comparison table.
 *
 * @package Ultra_Service
 */

$c    = ultra_service_page_section( 'order', 'compare', $args ?? array() );
$rows = is_array( $c['rows'] ) ? $c['rows'] : array();
?>
<section class="section" id="compare">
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

		<?php if ( $rows ) : ?>
			<div class="us-table-wrap">
				<table class="us-compare-table">
					<thead>
						<tr>
							<th scope="col"><?php esc_html_e( 'ویژگی / تحویل‌پذیر', 'ultra-service' ); ?></th>
							<th scope="col"><?php esc_html_e( 'پلن نقره‌ای', 'ultra-service' ); ?></th>
							<th scope="col" class="is-highlight"><?php esc_html_e( 'پلن طلایی (پیشنهادی)', 'ultra-service' ); ?></th>
							<th scope="col"><?php esc_html_e( 'پلن الماس', 'ultra-service' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $rows as $row ) : ?>
							<tr>
								<td><?php echo esc_html( $row['label'] ); ?></td>
								<td><?php echo esc_html( $row['silver'] ); ?></td>
								<td><strong><?php echo esc_html( $row['gold'] ); ?></strong></td>
								<td><?php echo esc_html( $row['diamond'] ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		<?php endif; ?>
	</div>
</section>
