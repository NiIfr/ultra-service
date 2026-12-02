<?php
/**
 * Integration with the UltraFact / CalcWeb (اولترا فکت) public interface.
 *
 * Theme boundary (documented by CalcWeb):
 * - Calculator form:  [ultrafact id="N"]
 * - Order link page:  [ultrafact_order] or [ultrafact_order token="…"]
 *                     token also from ?token= / ?ultrafact_token=
 * - PDF downloads:    ?ultrafact_file=invoice|contract&token=…
 * - Gateway return:   ?ultrafact_pay=…&token=… and ?ultrafact_result=TOKEN
 *
 * Pricing, ownership, payment decisions, documents and CRM stay in CalcWeb.
 * If the plugin or a shortcode is missing, the theme shows the consult path
 * and never fatals.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @return bool
 */
function ultra_service_ultrafact_active() {
	return defined( 'ULTRAFACT_VERSION' ) && shortcode_exists( 'ultrafact' );
}

/**
 * @return bool
 */
function ultra_service_ultrafact_order_shortcode_available() {
	return ultra_service_ultrafact_active() && shortcode_exists( 'ultrafact_order' );
}

/**
 * @return bool
 */
function ultra_service_calculator_enabled() {
	return ultra_service_mod_bool( 'calc_enabled' ) && ultra_service_ultrafact_active();
}

/**
 * Resolve a published page id: Customizer value, else first page using a template.
 *
 * @param string $mod_key   Theme mod key without ultra_service_ prefix helper (full key via ultra_service_mod).
 * @param string $template  Page template file name.
 * @return int
 */
function ultra_service_find_page_id( $mod_key, $template ) {
	$page_id = absint( ultra_service_mod( $mod_key ) );
	if ( $page_id && 'publish' === get_post_status( $page_id ) ) {
		return $page_id;
	}

	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => 20,
			'meta_key'       => '_wp_page_template',
			'meta_value'     => $template,
			'orderby'        => 'menu_order date',
			'order'          => 'ASC',
		)
	);

	if ( $pages ) {
		return (int) $pages[0]->ID;
	}

	return 0;
}

/**
 * Permalink of the calculator / «سایت خودت رو بساز» page.
 *
 * Always prefers a real page (Customizer or template-calculator.php) so CTAs
 * keep working even when the plugin is temporarily off; the page itself shows
 * the consult fallback when UltraFact is inactive.
 *
 * @return string
 */
function ultra_service_calculator_url() {
	$page_id = ultra_service_find_page_id( 'calc_page', 'template-calculator.php' );
	if ( $page_id ) {
		return (string) get_permalink( $page_id );
	}

	return home_url( '/#consult' );
}

/**
 * Alias used by «سایت خودت رو بساز» entry points.
 *
 * @return string
 */
function ultra_service_build_site_url() {
	return ultra_service_calculator_url();
}

/**
 * Permalink of the public order-link page (SMS / gateway return).
 *
 * @param string $token Optional order token to append.
 * @return string
 */
function ultra_service_order_link_url( $token = '' ) {
	$page_id = ultra_service_find_page_id( 'order_page', 'template-order-status.php' );
	$url     = $page_id ? (string) get_permalink( $page_id ) : '';

	if ( ! $url ) {
		// Plugin-native result path remains a valid public fallback.
		$url = home_url( '/' );
		if ( $token ) {
			return add_query_arg( 'ultrafact_result', rawurlencode( (string) $token ), $url );
		}
		return $url;
	}

	if ( $token ) {
		$url = add_query_arg( 'token', rawurlencode( (string) $token ), $url );
	}

	return $url;
}

/**
 * Consult / contact URL used when the calculator cannot run.
 *
 * @return string
 */
function ultra_service_consult_fallback_url() {
	$contact = ultra_service_find_page_id( 'contact_page', 'template-contact.php' );
	if ( $contact ) {
		return (string) get_permalink( $contact );
	}

	return home_url( '/#consult' );
}

/**
 * Label for the primary build-your-site CTA.
 *
 * @return string
 */
function ultra_service_build_site_label() {
	$text = ultra_service_mod( 'calc_button_text' );

	return $text ? $text : __( 'سایت خودت رو بساز', 'ultra-service' );
}

/**
 * Map legacy hard-coded paths onto the configured calculator / order / contact pages.
 *
 * @param string $url Raw href from content schema or Customizer.
 * @return string
 */
function ultra_service_resolve_public_url( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url || '#' === $url[0] || 0 === strpos( $url, 'mailto:' ) || 0 === strpos( $url, 'tel:' ) ) {
		return $url;
	}

	$path = function_exists( 'wp_parse_url' ) ? wp_parse_url( $url, PHP_URL_PATH ) : parse_url( $url, PHP_URL_PATH );
	$path = is_string( $path ) ? untrailingslashit( $path ) : '';

	if ( in_array( $path, array( '/calculator', '/calc', '/فاکتورساز' ), true ) || false !== strpos( $url, 'template-calculator' ) ) {
		return ultra_service_calculator_url();
	}

	if ( in_array( $path, array( '/order-status', '/order-link', '/پیگیری-سفارش' ), true ) ) {
		return ultra_service_order_link_url();
	}

	if ( in_array( $path, array( '/contact', '/تماس' ), true ) ) {
		return ultra_service_consult_fallback_url();
	}

	if ( 0 === strpos( $url, 'http' ) || 0 === strpos( $url, '//' ) ) {
		return $url;
	}

	return home_url( $url );
}

/**
 * @param int $form_id Form id; 0 lets the plugin use the first published form.
 * @return string Calculator HTML or empty string.
 */
function ultra_service_render_calculator( $form_id = 0 ) {
	if ( ! ultra_service_ultrafact_active() ) {
		return '';
	}

	$form_id = $form_id ? absint( $form_id ) : absint( ultra_service_mod( 'calc_form_id' ) );

	return do_shortcode( sprintf( '[ultrafact id="%d"]', $form_id ) );
}

/**
 * Public order-link markup from CalcWeb, or a safe theme fallback.
 *
 * @param string $token Optional explicit token.
 * @return string
 */
function ultra_service_render_order_link( $token = '' ) {
	$token = sanitize_text_field( (string) $token );

	if ( ! $token ) {
		if ( isset( $_GET['ultrafact_token'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- public order link.
			$token = sanitize_text_field( wp_unslash( (string) $_GET['ultrafact_token'] ) );
		} elseif ( isset( $_GET['token'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- public order link.
			$token = sanitize_text_field( wp_unslash( (string) $_GET['token'] ) );
		} elseif ( isset( $_GET['ultrafact_result'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- gateway alias.
			$token = sanitize_text_field( wp_unslash( (string) $_GET['ultrafact_result'] ) );
		}
	}

	if ( ultra_service_ultrafact_order_shortcode_available() ) {
		if ( $token ) {
			return do_shortcode( sprintf( '[ultrafact_order token="%s"]', esc_attr( $token ) ) );
		}

		return do_shortcode( '[ultrafact_order]' );
	}

	return ultra_service_order_link_fallback( $token );
}

/**
 * Fallback when [ultrafact_order] is not in the installed plugin yet.
 *
 * @param string $token Order token if any.
 * @return string
 */
function ultra_service_order_link_fallback( $token = '' ) {
	$consult = ultra_service_consult_fallback_url();
	$calc    = ultra_service_calculator_url();

	ob_start();
	?>
	<div class="us-order-fallback us-card">
		<?php if ( ultra_service_ultrafact_active() && $token ) : ?>
			<p class="home-eyebrow"><span class="home-dot" aria-hidden="true"></span><?php esc_html_e( 'پیگیری سفارش', 'ultra-service' ); ?></p>
			<h2 class="home-title"><?php esc_html_e( 'لینک سفارش شناسایی شد', 'ultra-service' ); ?></h2>
			<p class="home-lead">
				<?php esc_html_e( 'نسخه افزونه اولترا فکت روی این سایت هنوز شورت‌کد عمومی صفحه سفارش را ندارد. می‌توانید پیش‌فاکتور و پرداخت را از ماشین‌حساب ادامه دهید یا با پشتیبانی تماس بگیرید.', 'ultra-service' ); ?>
			</p>
			<p class="us-order-fallback-actions">
				<a class="btn home-btn-primary" href="<?php echo esc_url( add_query_arg( 'ultrafact_result', rawurlencode( $token ), home_url( '/' ) ) ); ?>">
					<?php esc_html_e( 'مشاهده وضعیت سفارش', 'ultra-service' ); ?>
				</a>
				<a class="btn home-btn-soft" href="<?php echo esc_url( $calc ); ?>"><?php echo esc_html( ultra_service_build_site_label() ); ?></a>
				<a class="btn home-btn-outline" href="<?php echo esc_url( $consult ); ?>"><?php esc_html_e( 'درخواست مشاوره', 'ultra-service' ); ?></a>
			</p>
		<?php elseif ( ultra_service_ultrafact_active() ) : ?>
			<p class="home-eyebrow"><span class="home-dot" aria-hidden="true"></span><?php esc_html_e( 'پیگیری سفارش', 'ultra-service' ); ?></p>
			<h2 class="home-title"><?php esc_html_e( 'لینک سفارش را از پیامک باز کنید', 'ultra-service' ); ?></h2>
			<p class="home-lead">
				<?php esc_html_e( 'برای دیدن پیش‌فاکتور، بیعانه، مانده و مدارک، وارد لینک اختصاصی سفارش شوید. اگر لینک ندارید، دوباره از ماشین‌حساب پیش‌فاکتور بگیرید.', 'ultra-service' ); ?>
			</p>
			<p class="us-order-fallback-actions">
				<a class="btn home-btn-primary" href="<?php echo esc_url( $calc ); ?>"><?php echo esc_html( ultra_service_build_site_label() ); ?></a>
				<a class="btn home-btn-outline" href="<?php echo esc_url( $consult ); ?>"><?php esc_html_e( 'درخواست مشاوره', 'ultra-service' ); ?></a>
			</p>
		<?php else : ?>
			<p class="home-eyebrow"><span class="home-dot" aria-hidden="true"></span><?php esc_html_e( 'سفارش آنلاین', 'ultra-service' ); ?></p>
			<h2 class="home-title"><?php esc_html_e( 'سیستم سفارش موقتاً در دسترس نیست', 'ultra-service' ); ?></h2>
			<p class="home-lead">
				<?php esc_html_e( 'افزونه فاکتورساز فعال نیست. برای برآورد و شروع همکاری از فرم مشاوره استفاده کنید.', 'ultra-service' ); ?>
			</p>
			<p class="us-order-fallback-actions">
				<a class="btn home-btn-primary" href="<?php echo esc_url( $consult ); ?>"><?php esc_html_e( 'درخواست مشاوره', 'ultra-service' ); ?></a>
			</p>
		<?php endif; ?>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Markup shown inside calculator shell when UltraFact is off.
 *
 * @return string
 */
function ultra_service_calculator_unavailable_notice() {
	$consult = ultra_service_consult_fallback_url();

	ob_start();
	?>
	<div class="us-calc-fallback us-card">
		<h2 class="home-title"><?php esc_html_e( 'ماشین‌حساب سفارش فعلاً فعال نیست', 'ultra-service' ); ?></h2>
		<p class="home-lead">
			<?php
			if ( current_user_can( 'activate_plugins' ) ) {
				esc_html_e( 'افزونه «اولترا فکت» را نصب و فعال کنید و در سفارشی‌سازی، ماشین‌حساب را روشن بگذارید.', 'ultra-service' );
			} else {
				esc_html_e( 'در حال به‌روزرسانی سیستم فاکتورساز هستیم. برای استعلام قیمت و شروع پروژه از مشاوره استفاده کنید.', 'ultra-service' );
			}
			?>
		</p>
		<p>
			<a class="btn home-btn-primary" href="<?php echo esc_url( $consult ); ?>"><?php esc_html_e( 'درخواست مشاوره', 'ultra-service' ); ?></a>
		</p>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Load theme overrides only when the calculator or order shortcode renders.
 */
function ultra_service_ultrafact_register_assets() {
	wp_register_style(
		'ultra-service-ultrafact',
		get_template_directory_uri() . '/assets/css/ultrafact.css',
		array( 'ultra-service-main', 'ultrafact' ),
		ULTRA_SERVICE_VERSION
	);

	$post = is_singular() ? get_post() : null;
	if ( ! $post ) {
		return;
	}

	$needs = is_page_template( 'template-calculator.php' )
		|| is_page_template( 'template-order-status.php' )
		|| has_shortcode( $post->post_content, 'ultrafact' )
		|| has_shortcode( $post->post_content, 'ultrafact_order' );

	if ( $needs ) {
		wp_enqueue_style( 'ultra-service-ultrafact' );
	}
}
add_action( 'wp_enqueue_scripts', 'ultra_service_ultrafact_register_assets', 20 );

/**
 * @param string $output Shortcode output.
 * @param string $tag    Shortcode tag.
 * @return string
 */
function ultra_service_ultrafact_enqueue_on_render( $output, $tag ) {
	if ( in_array( $tag, array( 'ultrafact', 'ultrafact_order' ), true ) ) {
		wp_enqueue_style( 'ultra-service-ultrafact' );
	}

	return $output;
}
add_filter( 'do_shortcode_tag', 'ultra_service_ultrafact_enqueue_on_render', 10, 2 );

/**
 * Admin notice when calculator is enabled but plugin missing.
 */
function ultra_service_ultrafact_missing_notice() {
	if ( ultra_service_ultrafact_active() || ! ultra_service_mod_bool( 'calc_enabled' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->id, array( 'themes', 'dashboard' ), true ) ) {
		return;
	}

	printf(
		'<div class="notice notice-warning is-dismissible"><p>%s</p></div>',
		esc_html__( 'ماشین‌حساب قیمت قالب «اولترا سرویس» به افزونه «اولترا فکت» نیاز دارد. افزونه را نصب و فعال کنید یا ماشین‌حساب را از بخش سفارشی‌سازی غیرفعال کنید.', 'ultra-service' )
	);
}
add_action( 'admin_notices', 'ultra_service_ultrafact_missing_notice' );

/**
 * Customizer: calculator + order-link pages.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function ultra_service_ultrafact_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'ultra_service_calculator',
		array(
			'title'       => __( 'ماشین‌حساب قیمت', 'ultra-service' ),
			'description' => ultra_service_ultrafact_active()
				? __( 'افزونه اولترا فکت فعال است. مسیر اصلی سفارش: صفحه ماشین‌حساب با شورت‌کد [ultrafact].', 'ultra-service' )
				: __( 'افزونه اولترا فکت نصب یا فعال نیست؛ دکمه‌ها به برگه ماشین‌حساب می‌روند و همان‌جا مسیر مشاوره نشان داده می‌شود.', 'ultra-service' ),
			'panel'       => 'ultra_service_home',
		)
	);

	$wp_customize->add_setting(
		'ultra_service_calc_enabled',
		array(
			'default'           => true,
			'sanitize_callback' => 'rest_sanitize_boolean',
		)
	);
	$wp_customize->add_control(
		'ultra_service_calc_enabled',
		array(
			'label'   => __( 'فعال‌سازی ماشین‌حساب قیمت', 'ultra-service' ),
			'section' => 'ultra_service_calculator',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'ultra_service_calc_page',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'ultra_service_calc_page',
		array(
			'label'       => __( 'برگه ماشین‌حساب / سایت خودت رو بساز', 'ultra-service' ),
			'description' => __( 'برگه‌ای با قالب «محاسبه قیمت». همه دکمه‌های ورود سفارش به این برگه می‌رسند.', 'ultra-service' ),
			'section'     => 'ultra_service_calculator',
			'type'        => 'dropdown-pages',
		)
	);

	$wp_customize->add_setting(
		'ultra_service_order_page',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'ultra_service_order_page',
		array(
			'label'       => __( 'برگه لینک اختصاصی سفارش', 'ultra-service' ),
			'description' => __( 'برگه‌ای با قالب «پیگیری سفارش» یا شورت‌کد [ultrafact_order] برای لینک پیامک و بازگشت درگاه.', 'ultra-service' ),
			'section'     => 'ultra_service_calculator',
			'type'        => 'dropdown-pages',
		)
	);

	$wp_customize->add_setting(
		'ultra_service_calc_form_id',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'ultra_service_calc_form_id',
		array(
			'label'       => __( 'شناسه فرم', 'ultra-service' ),
			'description' => __( 'شناسه فرم در اولترا فکت. با صفر، اولین فرم منتشرشده استفاده می‌شود.', 'ultra-service' ),
			'section'     => 'ultra_service_calculator',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 0 ),
		)
	);

	$wp_customize->add_setting(
		'ultra_service_calc_button_text',
		array(
			'default'           => ultra_service_defaults()['calc_button_text'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'ultra_service_calc_button_text',
		array(
			'label'   => __( 'متن دکمه «سایت خودت رو بساز»', 'ultra-service' ),
			'section' => 'ultra_service_calculator',
			'type'    => 'text',
		)
	);
}
add_action( 'customize_register', 'ultra_service_ultrafact_customize_register' );
