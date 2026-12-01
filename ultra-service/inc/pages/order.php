<?php
/**
 * Website Order page defaults and hardened admin-post submission handler.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

ultra_service_pages_registry(
	'order',
	array(
		'hero'       => array(
			'eyebrow'         => 'ثبت سفارش طراحی سایت اختصاصی وب‌لبز',
			'title_start'     => 'سفارش طراحی سایت حرفه‌ای با',
			'title_highlight' => 'ضمانت سرعت و فروش',
			'title_end'       => '',
			'description'     => 'از ایده و وایرفریم فیگما تا کدنویسی تمیز و تحویل نهایی؛ وب‌سایت کسب‌وکار شما را بدون قالب‌های سنگین، آماده رقابت در صفحه اول گوگل و فروش آنلاین می‌سازیم.',
			'primary_text'    => 'ثبت سفارش آنلاین',
			'primary_url'     => '#order-form',
			'secondary_text'  => 'محاسبه آنلاین در فاکتورساز',
			'secondary_url'   => '/calculator/',
			'metrics'         => array(
				array(
					'icon'  => 'file-text',
					'value' => 'قرارداد رسمی',
					'label' => 'زمان‌بندی و تعهد شفاف',
				),
				array(
					'icon'  => 'credit-card',
					'value' => 'پرداخت مرحله‌ای',
					'label' => 'یا اقساطی آنلاین',
				),
				array(
					'icon'  => 'zap',
					'value' => 'لود زیر ۱ ثانیه',
					'label' => 'تضمین فنی عملکرد',
				),
				array(
					'icon'  => 'shield',
					'value' => 'پشتیبانی رایگان',
					'label' => 'پس از تحویل پروژه',
				),
			),
		),
		'types'      => array(
			'eyebrow'     => 'انتخاب نوع وب‌سایت',
			'title'       => 'چه نوع وب‌سایتی برای کسب‌وکار شما مناسب‌تر است؟',
			'description' => 'ساختار فنی هر نوع پروژه بر اساس هدف فروش، مخاطب و نیاز توسعه‌پذیری طراحی می‌شود.',
			'items'       => array(
				array(
					'icon'        => 'cart',
					'title'       => 'فروشگاه اینترنتی',
					'text'        => 'فروش ۲۴ ساعته با اتصال درگاه‌های بانکی و اقساطی، پیامک، محاسبه پست و مدیریت انبار.',
					'price'       => 'از ۱۵ میلیون تومان',
					'action_text' => 'سفارش فروشگاه',
					'action_url'  => '#order-form',
				),
				array(
					'icon'        => 'monitor',
					'title'       => 'سایت شرکتی و خدماتی',
					'text'        => 'معرفی حرفه‌ای برند، نمونه‌کارها، فرم‌های دریافت لید و زیرساخت کامل سئو برای جذب مشتری.',
					'price'       => 'از ۹ میلیون تومان',
					'action_text' => 'سفارش سایت شرکتی',
					'action_url'  => '#order-form',
				),
				array(
					'icon'        => 'layers',
					'title'       => 'پلتفرم و وب‌اپلیکیشن',
					'text'        => 'سامانه‌های اختصاصی با Next.js، پنل کاربری تعاملی، API اختصاصی و معماری مقیاس‌پذیر.',
					'price'       => 'از ۲۵ میلیون تومان',
					'action_text' => 'مشاوره وب‌اپلیکیشن',
					'action_url'  => '#order-form',
				),
				array(
					'icon'        => 'sparkles',
					'title'       => 'لندینگ‌پیج و برند شخصی',
					'text'        => 'صفحات فرود با نرخ تبدیل بالا برای کمپین‌های فروش، مدرسان، پزشکان و مشاوران.',
					'price'       => 'از ۸ میلیون تومان',
					'action_text' => 'سفارش لندینگ‌پیج',
					'action_url'  => '#order-form',
				),
			),
		),
		'compare'    => array(
			'eyebrow'     => 'مقایسه شفاف پلن‌ها',
			'title'       => 'تفاوت دقیق امکانات در پلن‌های طراحی سایت وب‌لبز',
			'description' => 'تمامی پلن‌ها شامل کدنویسی تمیز، مالکیت کامل سورس‌کد و آموزش ویدیویی مدیریت پنل هستند.',
			'rows'        => array(
				array(
					'label'   => 'طراحی رابط کاربری در فیگما',
					'silver'  => 'قالب اختصاصی سبک',
					'gold'    => 'طراحی اختصاصی برند',
					'diamond' => 'دیزاین سیستم کامل',
				),
				array(
					'label'   => 'سرعت بارگذاری هدف (LCP)',
					'silver'  => 'زیر ۱.۵ ثانیه',
					'gold'    => 'زیر ۱.۲ ثانیه',
					'diamond' => 'زیر ۰.۸ ثانیه',
				),
				array(
					'label'   => 'درگاه پرداخت و اقساطی',
					'silver'  => 'درگاه پایه',
					'gold'    => 'درگاه بانکی + اقساطی',
					'diamond' => 'اختصاصی + API کامل',
				),
				array(
					'label'   => 'بهینه‌سازی سئو تکنیکال',
					'silver'  => 'پیکربندی پایه',
					'gold'    => 'سئو کامل + اسکیما',
					'diamond' => 'معماری SSR / پیشرفته',
				),
				array(
					'label'   => 'پشتیبانی فنی رایگان',
					'silver'  => '۱ ماه',
					'gold'    => '۳ ماه',
					'diamond' => '۶ ماه VIP',
				),
				array(
					'label'   => 'زمان تحویل تقریبی',
					'silver'  => '۱۰ تا ۱۵ روز کاری',
					'gold'    => '۱۸ تا ۲۵ روز کاری',
					'diamond' => '۳۰ تا ۴۵ روز کاری',
				),
			),
		),
		'guarantees' => array(
			'eyebrow'     => 'تعهدات و ضمانت‌های وب‌لبز',
			'title'       => 'با خیال آسوده پروژه خود را بسپارید',
			'description' => 'شفافیت در قرارداد و کیفیت فنی، پایه‌های همکاری بلندمدت ما با کارفرمایان است.',
			'steps'       => array(
				array(
					'step'  => '۰۱',
					'icon'  => 'shield',
					'title' => 'ضمانت کدنویسی بدون افزونه اضافی',
					'text'  => 'عدم استفاده از قالب‌های نال‌شده یا افزونه‌های سنگین که سرعت و امنیت سایت را خراب می‌کنند.',
				),
				array(
					'step'  => '۰۲',
					'icon'  => 'clock',
					'title' => 'تعهد به تحویل طبق تقویم پروژه',
					'text'  => 'گزارش پیشرفت مرحله‌به‌مرحله در طول پروژه و تحویل در تاریخ قیدشده در قرارداد.',
				),
				array(
					'step'  => '۰۳',
					'icon'  => 'book',
					'title' => 'آموزش ویدیویی اختصاصی پنل شما',
					'text'  => 'پس از تحویل، فیلم‌های کوتاه کار با تمامی بخش‌های سایت برای شما و تیمتان ضبط می‌شود.',
				),
				array(
					'step'  => '۰۴',
					'icon'  => 'headset',
					'title' => 'ارتباط مستقیم با تیم فنی',
					'text'  => 'پشتیبانی پاسخگو و مستقیم با مهندس پروژه برای رفع هرگونه سوال یا توسعه آینده.',
				),
			),
		),
		'form'       => array(
			'eyebrow'             => 'فرم ثبت سفارش آنلاین',
			'title'               => 'جزئیات پروژه خود را ثبت کنید',
			'text'                => 'اطلاعات اولیه را وارد کنید تا کارشناسان فنی وب‌لبز ظرف حداکثر ۲ ساعت کاری با پروپوزال و برآورد دقیق با شما تماس بگیرند.',
			'name_label'          => 'نام و نام خانوادگی',
			'name_placeholder'    => 'مثال: سارا محمدی',
			'mobile_label'        => 'شماره موبایل',
			'mobile_placeholder'  => '09120000000',
			'email_label'         => 'ایمیل (اختیاری)',
			'type_label'          => 'نوع وب‌سایت موردنظر',
			'type_options'        => "فروشگاه اینترنتی\nسایت شرکتی و خدماتی\nپلتفرم و وب‌اپلیکیشن اختصاصی\nلندینگ‌پیج و برند شخصی\nبازطراحی سایت فعلی",
			'budget_options'      => "۹ تا ۱۵ میلیون تومان (پلن نقره‌ای)\n۱۵ تا ۲۵ میلیون تومان (پلن طلایی)\n۲۵ تا ۴۰ میلیون تومان (پلن الماس)\nبالای ۴۰ میلیون / سازمانی\nنیاز به مشاوره بودجه دارم",
			'addons_options'      => "طراحی اختصاصی UI/UX در فیگما\nاتصال درگاه بانکی و اقساطی\nسئو تکنیکال و افزایش سرعت\nچندزبانه (فارسی / انگلیسی / عربی)\nفاکتورساز آنلاین و محاسبه قیمت\nسیستم پایگاه دانش و مستندات",
			'message_label'       => 'شرح کوتاه پروژه، سایت‌های نمونه یا زمان مدنظر',
			'message_placeholder' => 'درباره محصولات/خدمات، آدرس سایت فعلی (در صورت وجود) و اهداف اصلی پروژه بنویسید...',
			'submit_text'         => 'ثبت سفارش و دریافت پروپوزال رایگان',
		),
		'faq'        => array(
			'eyebrow' => 'سوالات متداول ثبت سفارش',
			'title'   => 'پاسخ به سوالات رایج پیش از عقد قرارداد',
			'items'   => array(
				array(
					'question' => 'آیا امکان پرداخت اقساطی برای طراحی سایت وجود دارد؟',
					'answer'   => 'بله؛ علاوه بر پرداخت مرحله‌ای متناسب با پیشرفت فازها، امکان تسویه اقساطی از طریق درگاه‌های فعال در فاکتورساز آنلاین وب‌لبز نیز فراهم است.',
				),
				array(
					'question' => 'اگر محتوا و عکس محصولات آماده نباشد می‌توانیم سفارش را شروع کنیم؟',
					'answer'   => 'بله؛ در مرحله اول ساختار و طراحی با محتوای نمونه استاندارد آماده می‌شود و هم‌زمان راهنمای آماده‌سازی محتوا در اختیارتان قرار می‌گیرد تا زمان پروژه هدر نرود.',
				),
				array(
					'question' => 'بعد از تحویل سایت امکان اضافه کردن امکانات جدید وجود دارد؟',
					'answer'   => 'کاملاً؛ تمام پروژه‌ها با ساختار ماژولار، CPTهای استاندارد و ویجت‌های اختصاصی المنتور پیاده‌سازی می‌شوند تا هر زمان بتوانید امکانات جدید اضافه کنید.',
				),
				array(
					'question' => 'آیا هاست و دامنه هم توسط وب‌لبز تهیه می‌شود؟',
					'answer'   => 'در صورت تمایل، خرید هاست NVMe و دامنه مستقیماً به نام خود شما انجام و پیکربندی کامل SSL، ایمیل و بکاپ روی آن ست می‌شود.',
				),
			),
		),
	)
);

/**
 * Handle order brief form submission (nonce, honeypot, rate limit, wp_mail).
 */
function ultra_service_handle_order() {
	$nonce = isset( $_POST['order_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['order_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'ultra_service_order' ) ) {
		ultra_service_form_redirect( 'order', 'failed', 'order-form' );
	}

	$honeypot = isset( $_POST['company_website'] ) ? trim( (string) wp_unslash( $_POST['company_website'] ) ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	if ( '' !== $honeypot ) {
		ultra_service_form_redirect( 'order', 'ok', 'order-form' );
	}

	if ( ! ultra_service_check_rate_limit( 'order', 5, 15 * MINUTE_IN_SECONDS ) ) {
		ultra_service_form_redirect( 'order', 'limit', 'order-form' );
	}

	$name         = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$mobile_raw   = isset( $_POST['mobile'] ) ? sanitize_text_field( wp_unslash( $_POST['mobile'] ) ) : '';
	$mobile       = ultra_service_clean_phone( $mobile_raw );
	$email        = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$project_type = isset( $_POST['project_type'] ) ? sanitize_text_field( wp_unslash( $_POST['project_type'] ) ) : '';
	$budget       = isset( $_POST['budget'] ) ? sanitize_text_field( wp_unslash( $_POST['budget'] ) ) : '';
	$raw_addons   = isset( $_POST['addons'] ) && is_array( $_POST['addons'] ) ? wp_unslash( $_POST['addons'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$addons       = array_values( array_filter( array_map( 'sanitize_text_field', $raw_addons ), 'strlen' ) );
	$message      = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	if ( '' === $name || '' === $mobile ) {
		ultra_service_form_redirect( 'order', 'invalid', 'order-form' );
	}

	$to      = apply_filters( 'ultra_service_order_email', get_option( 'admin_email' ) );
	$subject = sprintf(
		/* translators: %s: client name */
		__( 'سفارش طراحی سایت جدید از %s', 'ultra-service' ),
		$name
	);

	$lines = array(
		'نام و نام خانوادگی: ' . $name,
		'شماره موبایل: ' . $mobile,
	);
	if ( $email ) {
		$lines[] = 'ایمیل: ' . $email;
	}
	if ( $project_type ) {
		$lines[] = 'نوع وب‌سایت: ' . $project_type;
	}
	if ( $budget ) {
		$lines[] = 'بازه بودجه: ' . $budget;
	}
	if ( $addons ) {
		$lines[] = 'امکانات انتخاب‌شده: ' . implode( '، ', $addons );
	}
	if ( $message ) {
		$lines[] = "توضیحات:\n" . $message;
	}

	$sent = wp_mail( $to, $subject, implode( "\n", $lines ) );
	do_action(
		'ultra_service_order_submitted',
		array(
			'name'         => $name,
			'mobile'       => $mobile,
			'email'        => $email,
			'project_type' => $project_type,
			'budget'       => $budget,
			'addons'       => $addons,
			'message'      => $message,
			'mail_sent'    => (bool) $sent,
		)
	);

	ultra_service_form_redirect( 'order', $sent ? 'ok' : 'failed', 'order-form' );
}
add_action( 'admin_post_ultra_service_order', 'ultra_service_handle_order' );
add_action( 'admin_post_nopriv_ultra_service_order', 'ultra_service_handle_order' );
