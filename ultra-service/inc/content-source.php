<?php
/**
 * Content source helpers: live CPT data vs demo defaults vs Elementor.
 *
 * Demo copy in `inc/home/content.php` and `inc/pages/*.php` is seed data for
 * Elementor widget defaults and optional PHP fallbacks. Front-end archives
 * only show that seed when "demo content" is enabled in the Customizer.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether PHP templates may fall back to design-seed lists when CPTs are empty.
 *
 * Elementor widgets always use their own saved settings (editable), regardless.
 *
 * @return bool
 */
function ultra_service_use_demo_content() {
	return ultra_service_mod_bool( 'demo_content' );
}

/**
 * Mark args as coming from an Elementor widget render.
 *
 * @param array<string, mixed> $args Section args.
 * @return array<string, mixed>
 */
function ultra_service_mark_widget_args( array $args ) {
	$args['_from_widget'] = true;

	return $args;
}

/**
 * @param array<string, mixed> $args Section args.
 * @return bool
 */
function ultra_service_args_from_widget( array $args ) {
	return ! empty( $args['_from_widget'] );
}

/**
 * Resolve list cards for a CPT-backed section.
 *
 * Sources:
 * - posts: only live CPT/query results
 * - manual: only schema / Elementor repeater items
 * - auto: live posts if any; else Elementor items when rendered by a widget;
 *   else demo items only when demo content is enabled; else empty
 *
 * @param array<int, array<string, mixed>> $live    Live cards.
 * @param array<int, array<string, mixed>> $manual  Schema / widget items.
 * @param array<string, mixed>             $args    Full section args.
 * @return array{cards: array<int, array<string, mixed>>, is_demo: bool, source: string}
 */
function ultra_service_resolve_cards( $live, $manual, $args = array() ) {
	$args   = is_array( $args ) ? $args : array();
	$live   = is_array( $live ) ? array_values( $live ) : array();
	$manual = is_array( $manual ) ? array_values( $manual ) : array();
	$source = isset( $args['content_source'] ) ? (string) $args['content_source'] : 'auto';

	if ( ! in_array( $source, array( 'auto', 'posts', 'manual' ), true ) ) {
		$source = 'auto';
	}

	if ( 'posts' === $source ) {
		return array(
			'cards'   => $live,
			'is_demo' => false,
			'source'  => 'posts',
		);
	}

	if ( 'manual' === $source ) {
		return array(
			'cards'   => $manual,
			'is_demo' => ! ultra_service_args_from_widget( $args ),
			'source'  => 'manual',
		);
	}

	if ( $live ) {
		return array(
			'cards'   => $live,
			'is_demo' => false,
			'source'  => 'posts',
		);
	}

	// Widget path: repeater values are the editor's content source.
	if ( ultra_service_args_from_widget( $args ) ) {
		return array(
			'cards'   => $manual,
			'is_demo' => false,
			'source'  => 'manual',
		);
	}

	if ( ultra_service_use_demo_content() && $manual ) {
		return array(
			'cards'   => $manual,
			'is_demo' => true,
			'source'  => 'demo',
		);
	}

	return array(
		'cards'   => array(),
		'is_demo' => false,
		'source'  => 'empty',
	);
}

/**
 * Resolve a newline-separated text list (e.g. brand names) the same way.
 *
 * @param string[]             $live   Live names.
 * @param string[]             $manual Manual / demo names.
 * @param array<string, mixed> $args   Section args.
 * @return array{items: string[], is_demo: bool, source: string}
 */
function ultra_service_resolve_lines( $live, $manual, $args = array() ) {
	$live_cards   = array();
	$manual_cards = array();

	foreach ( (array) $live as $name ) {
		$live_cards[] = array( 'title' => (string) $name );
	}
	foreach ( (array) $manual as $name ) {
		$manual_cards[] = array( 'title' => (string) $name );
	}

	$resolved = ultra_service_resolve_cards( $live_cards, $manual_cards, $args );
	$items    = array();
	foreach ( $resolved['cards'] as $card ) {
		if ( ! empty( $card['title'] ) ) {
			$items[] = (string) $card['title'];
		}
	}

	return array(
		'items'   => $items,
		'is_demo' => $resolved['is_demo'],
		'source'  => $resolved['source'],
	);
}

/**
 * Admin-only badge when a section is showing seed/demo lists.
 *
 * @param bool $is_demo Whether the resolved source is demo.
 */
function ultra_service_demo_badge( $is_demo ) {
	if ( ! $is_demo || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	?>
	<p class="us-demo-badge" role="status">
		<?php esc_html_e( 'محتوای نمایشی — پس از افزودن داده واقعی یا ویرایش با المنتور، این بخش داینامیک می‌شود. از سفارشی‌سازی → تنظیمات قالب خدماتی می‌توانید نمایش دمو را خاموش کنید.', 'ultra-service' ); ?>
	</p>
	<?php
}

/**
 * Empty state when a CPT-backed list has nothing to show.
 *
 * @param string $title   Heading.
 * @param string $text    Supporting sentence.
 * @param string $cta     Optional button label.
 * @param string $cta_url Optional button URL.
 */
function ultra_service_empty_state( $title, $text, $cta = '', $cta_url = '' ) {
	?>
	<div class="us-empty-state">
		<strong class="us-empty-title"><?php echo esc_html( $title ); ?></strong>
		<?php if ( $text ) : ?>
			<p class="us-empty-text"><?php echo esc_html( $text ); ?></p>
		<?php endif; ?>
		<?php if ( $cta && $cta_url && current_user_can( 'edit_posts' ) ) : ?>
			<p class="us-empty-actions">
				<a class="btn home-btn-outline" href="<?php echo esc_url( $cta_url ); ?>"><?php echo esc_html( $cta ); ?></a>
			</p>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Apply Customizer contact values onto contact-hero cards when set.
 *
 * @param array<int, array<string, mixed>> $contacts Default contact cards.
 * @return array<int, array<string, mixed>>
 */
function ultra_service_apply_customizer_contacts( array $contacts ) {
	$phone = ultra_service_mod( 'phone' );
	$email = ultra_service_mod( 'email' );

	foreach ( $contacts as $i => $card ) {
		$icon = isset( $card['icon'] ) ? $card['icon'] : '';
		if ( 'phone' === $icon && $phone ) {
			$contacts[ $i ]['value'] = $phone;
		}
		if ( 'mail' === $icon && $email ) {
			$contacts[ $i ]['value'] = $email;
		}
	}

	return $contacts;
}

/**
 * Admin notice explaining demo content and missing page setup.
 */
function ultra_service_content_admin_notice() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || ! in_array( $screen->base, array( 'dashboard', 'themes' ), true ) ) {
		return;
	}

	$demo_on = ultra_service_use_demo_content();
	$customizer = admin_url( 'customize.php?autofocus[section]=ultra_service_content_source' );
	?>
	<div class="notice notice-info is-dismissible">
		<p>
			<strong><?php esc_html_e( 'اولترا سرویس — منبع محتوا', 'ultra-service' ); ?></strong>
			<?php if ( $demo_on ) : ?>
				<?php esc_html_e( 'الان «محتوای نمایشی» روشن است؛ آرشیوها حتی بدون پست، کارت‌های دمو نشان می‌دهند.', 'ultra-service' ); ?>
			<?php else : ?>
				<?php esc_html_e( 'محتوای نمایشی خاموش است؛ بخش‌های وابسته به CPT تا وقتی داده واقعی نباشد خالی می‌مانند. متن‌های هیرو/FAQ از طریق ویجت‌های المنتور قابل ویرایش‌اند.', 'ultra-service' ); ?>
			<?php endif; ?>
			<a href="<?php echo esc_url( $customizer ); ?>"><?php esc_html_e( 'تنظیم منبع محتوا', 'ultra-service' ); ?></a>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'ultra_service_content_admin_notice' );
