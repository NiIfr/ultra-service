<?php
/**
 * Ultra Service functions and definitions.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ULTRA_SERVICE_VERSION', '0.4.3' );

require_once get_template_directory() . '/inc/setup.php';
require_once get_template_directory() . '/inc/post-types.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/template-tags.php';
require_once get_template_directory() . '/inc/integrations/ultrafact.php';
require_once get_template_directory() . '/inc/docs.php';
require_once get_template_directory() . '/inc/content-types.php';
require_once get_template_directory() . '/inc/meta-boxes.php';
require_once get_template_directory() . '/inc/home/content.php';
require_once get_template_directory() . '/inc/home/icons.php';
require_once get_template_directory() . '/inc/home/consult.php';
require_once get_template_directory() . '/inc/pages/helpers.php';
require_once get_template_directory() . '/inc/content-source.php';
require_once get_template_directory() . '/inc/pages/services.php';
require_once get_template_directory() . '/inc/pages/projects.php';
require_once get_template_directory() . '/inc/pages/order.php';
require_once get_template_directory() . '/inc/pages/calculator.php';
require_once get_template_directory() . '/inc/pages/docs.php';
require_once get_template_directory() . '/inc/pages/contact.php';
require_once get_template_directory() . '/inc/pages/aside.php';

require_once get_template_directory() . '/inc/elementor/location.php';
require_once get_template_directory() . '/inc/elementor/globals.php';

if ( did_action( 'elementor/loaded' ) ) {
	require_once get_template_directory() . '/inc/elementor/bootstrap.php';
}
