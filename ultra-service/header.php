<?php
/**
 * Site header.
 *
 * @package Ultra_Service
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'پرش به محتوا', 'ultra-service' ); ?></a>

<?php if ( ! ultra_service_elementor_location( 'header' ) ) : ?>
<header class="site-header">
	<div class="container header-inner">
		<div class="site-branding">
			<?php
			if ( has_custom_logo() ) {
				the_custom_logo();
			} else {
				?>
				<a class="site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
				<?php
			}
			?>
		</div>

		<button class="menu-toggle" type="button" aria-controls="site-navigation" aria-expanded="false">
			<span class="screen-reader-text"><?php esc_html_e( 'باز و بسته کردن منو', 'ultra-service' ); ?></span>
			<span class="menu-toggle-bars" aria-hidden="true"></span>
		</button>

		<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'منوی اصلی', 'ultra-service' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_id'        => 'primary-menu',
					'container'      => false,
					'fallback_cb'    => 'ultra_service_fallback_menu',
				)
			);
			?>
		</nav>

		<?php if ( ultra_service_mod( 'hero_button_text' ) ) : ?>
			<?php
			$cta_url = ultra_service_mod( 'hero_button_url' );
			if ( $cta_url && '#' !== $cta_url[0] && 0 !== strpos( $cta_url, 'http' ) ) {
				$cta_url = home_url( $cta_url );
			}
			?>
			<a class="btn btn-small header-cta" href="<?php echo esc_url( $cta_url ); ?>">
				<?php echo esc_html( ultra_service_mod( 'hero_button_text' ) ); ?>
			</a>
		<?php endif; ?>
	</div>
</header>
<?php get_template_part( 'template-parts/pages/aside/drawer' ); ?>
<?php endif; ?>
