<?php
/**
 * Client name strip. Plain text names until real logos are supplied.
 *
 * @package Ultra_Service
 */

$c     = ultra_service_home_section( 'brands', $args ?? array() );
$names = ultra_service_home_lines( $c['names'] );

if ( ! $names ) {
	return;
}
?>
<section class="home-brands" aria-label="<?php echo esc_attr( $c['title'] ); ?>">
	<div class="container home-brands-inner">
		<p class="home-brands-title"><?php echo esc_html( $c['title'] ); ?></p>
		<ul class="home-brands-list">
			<?php foreach ( $names as $name ) : ?>
				<li><?php echo esc_html( $name ); ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
