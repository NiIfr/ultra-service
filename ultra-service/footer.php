<?php
/**
 * Site footer.
 *
 * @package Ultra_Service
 */
?>

<?php if ( ! ultra_service_elementor_location( 'footer' ) ) : ?>
<footer class="site-footer">
	<div class="container footer-grid">
		<div class="footer-widgets">
			<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
				<?php dynamic_sidebar( 'footer-1' ); ?>
			<?php endif; ?>
		</div>

		<div class="footer-contact">
			<h2 class="widget-title"><?php esc_html_e( 'تماس با ما', 'ultra-service' ); ?></h2>
			<?php ultra_service_contact_details(); ?>
		</div>

		<nav class="footer-navigation" aria-label="<?php esc_attr_e( 'منوی فوتر', 'ultra-service' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
			?>
		</nav>
	</div>

	<div class="site-info">
		<div class="container">
			<p>
				&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>.
				<?php esc_html_e( 'تمامی حقوق محفوظ است.', 'ultra-service' ); ?>
			</p>
		</div>
	</div>
</footer>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
