<?php
/**
 * Homepage copy and helpers.
 *
 * The same defaults feed the template parts (front page) and the Elementor
 * widgets, which expose every key as a control with this text as default.
 *
 * @package Ultra_Service
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @return array<string, array<string, mixed>>
 */
function ultra_service_home_content() {
	return array(
		'hero'         => array(
			'eyebrow'          => 'استودیو تخصصی وب‌لبز • معماری مدرن وب، فرانت‌اند و وردپرس اختصاصی',
			'title_start'      => 'آژانس مهندسی و استودیو تخصصی',
			'title_highlight'  => 'توسعه وب',
			'title_end'        => 'وب‌لبز',
			'description'      => 'در فضای رقابت دیجیتال امروز، ما سامانه‌هایی با کدنویسی تمیز، بارگذاری زیر ۱ ثانیه و طراحی اختصاصی مقیاس‌پذیر می‌سازیم. از پلتفرم‌های تعاملی Next.js تا قالب‌های وردپرس و اکوسیستم‌های پیشرفته، کسب‌وکار آنلاین شما را به استاندارد نخبگان نزدیک می‌کنیم.',
			'badges'           => array(
				array( 'text' => 'تضمین کیفیت و کد پاک' ),
				array( 'text' => 'لود زیر ۱ ثانیه و سئو' ),
				array( 'text' => 'پشتیبانی پایدار فنی' ),
			),
			'primary_text'     => 'سایت خودت رو بساز',
			'primary_url'      => '/calculator/',
			'secondary_text'   => 'شروع همکاری و مشاوره',
			'secondary_url'    => '#consult',
			'code_title'       => 'WebLabs.CoreEngine.tsx',
			'code'             => "// WebLabs High-Performance Architecture\nconst performanceScore = await benchmark(weblabsApp);\n> CoreWebVitals: 100/100 LCP & FID\n> SecurityAudit: PASSED (Strict Zero-Bloat)",
			'stats'            => array(
				array(
					'value' => '۰.۸ ثانیه',
					'label' => 'سرعت لودینگ',
				),
				array(
					'value' => '۱۴۰۰+ پروژه',
					'label' => 'پروژه‌های تحویلی',
				),
			),
			'experience'       => '۶ سال سابقه تخصصی توسعه نرم‌افزار',
			'experience_badge' => 'فعال',
		),
		'brands'       => array(
			'title'          => 'برندهایی که به تخصص وب‌لبز اعتماد کردند:',
			'content_source' => 'auto',
			'names'          => "تهران جم\nشیدی دولز\nکیارش نادری\nاولترا مارکت\nخراز خونه\nراز باکس",
		),
		'services'     => array(
			'eyebrow'         => 'خدمات آژانس تخصصی وب‌لبز',
			'title'           => 'ارکان شش‌گانه خدمات مهندسی وب‌لبز',
			'description'     => 'ما با بهره‌گیری از تکنولوژی‌های روز و معماری استاندارد نرم‌افزار، زیرساختی مطمئن جهت فروش و رشد دیجیتال شما فراهم می‌سازیم.',
			'more_text'       => 'مشاهده تمامی خدمات',
			'more_url'        => '/services/',
			'content_source'  => 'auto',
			'items'           => array(
				array(
					'icon'        => 'monitor',
					'title'       => 'طراحی سایت اختصاصی و مدرن',
					'text'        => 'طراحی اختصاصی با فریم‌ورک‌های مدرن Next.js یا وردپرس؛ بدون کدهای اضافه، کاملاً بهینه، ریسپانسیو و استاندارد برای تجربه کاربری عالی.',
					'action_text' => 'سفارش طراحی',
					'action_url'  => '#consult',
					'tag'         => 'تحویل بهینه با کدهای تمیز',
				),
				array(
					'icon'        => 'cart',
					'title'       => 'پلتفرم‌های فروشگاهی مقیاس‌پذیر',
					'text'        => 'فروشگاه‌های پرسرعت، نظیر قالب اختصاصی اولترا مارکت، همراه با اتصال به درگاه‌های پرداخت، سامانه پیامک و انبارداری. آماده برای رشد بدون محدودیت.',
					'action_text' => 'سفارش فروشگاه',
					'action_url'  => '#consult',
					'tag'         => 'اتصال درگاه و سیستم پیامک',
				),
				array(
					'icon'        => 'gauge',
					'title'       => 'سئو تکنیکال و Core Web Vitals',
					'text'        => 'کسب رتبه بهتر در گوگل با اصلاح زیرساخت معماری سایت، رسیدن به لود زیر یک ثانیه و پاک‌سازی دیتابیس، همراه با بهینه‌سازی شاخص‌های Lighthouse.',
					'action_text' => 'بررسی سئو',
					'action_url'  => '#consult',
					'tag'         => 'لود فوق‌سریع کمتر از ۱ ثانیه',
				),
				array(
					'icon'        => 'puzzle',
					'title'       => 'توسعه افزونه و وب‌اپلیکیشن',
					'text'        => 'توسعه تخصصی افزونه‌های وردپرس، پنل‌های کاربری تعاملی، داشبوردهای مدیریتی و سرویس‌های API اختصاصی، با کدنویسی استاندارد و ایمن.',
					'action_text' => 'درخواست مشاوره',
					'action_url'  => '#consult',
					'tag'         => 'کدنویسی استاندارد و ایمن',
				),
				array(
					'icon'        => 'palette',
					'title'       => 'طراحی رابط و تجربه کاربری (UI/UX)',
					'text'        => 'خلق دیزاین سیستم‌های یکپارچه بر اساس اصول روز و وای‌فریم‌ینگ دقیق، با تمرکز بر رفتار کاربران در مسیر خرید و تبدیل.',
					'action_text' => 'سفارش دیزاین',
					'action_url'  => '#consult',
					'tag'         => 'طراحی کاربرمحور در فیگما',
				),
				array(
					'icon'        => 'shield',
					'title'       => 'پشتیبانی و امنیت مداوم سرور',
					'text'        => 'پایش شبانه‌روزی، به‌روزرسانی، تهیه پشتیبان خودکار و رفع سریع خطاهای پایگاه‌داده توسط تیم توسعه وب‌لبز، برای آرامش خاطر شما.',
					'action_text' => 'درخواست پشتیبانی',
					'action_url'  => '#consult',
					'tag'         => 'مانیتورینگ ۲۴/۷ فعال',
				),
			),
		),
		'projects'     => array(
			'eyebrow'         => 'نمونه‌کارهای مهندسی وب‌لبز',
			'title'           => 'برخی از پروژه‌های اخیر و پیاده‌سازی‌شده',
			'more_text'       => 'مشاهده آرشیو کامل',
			'more_url'        => '/projects/',
			'content_source'  => 'auto',
			'items'           => array(
				array(
					'title' => 'پلتفرم اولترا پت (Ultra Pet)',
					'tag'   => 'فروشگاهی',
					'meta'  => 'توسعه اختصاصی • لود ۰.۷ ثانیه',
					'text'  => 'سامانه فروشگاهی و رزرو خدمات کلینیک حیوانات خانگی، همراه با سیستم مدیریت یکپارچه.',
					'stack' => 'WooCommerce & Next',
				),
				array(
					'title' => 'وب‌سایت کیارش نادری',
					'tag'   => 'پرسونال برندینگ',
					'meta'  => 'شخصی و آموزشی • طراحی الا مینیمال',
					'text'  => 'سایت معرفی خدمات، رزومه تعاملی و ثبت‌نام دوره‌های مسترکلاس با سرعت بالا.',
					'stack' => 'Tailwind & JS',
				),
				array(
					'title' => 'قالب اولترا مارکت (Ultra Market)',
					'tag'   => 'قالب تجاری',
					'meta'  => 'محصول آکادمی • بیش از ۵۰۰ نصب',
					'text'  => 'قالب فروشگاهی اختصاصی المنتور، کدنویسی بدون نقص و سازگار با انواع افزونه‌های معتبر.',
					'stack' => 'Elementor & PHP',
				),
				array(
					'title' => 'فروشگاه شیدی دولز',
					'tag'   => 'فروشگاه هنری',
					'meta'  => 'فروشگاهی و گالری • طراحی اختصاصی',
					'text'  => 'سامانه فروش آثار هنری و عروسک‌های کلکسیونی، با گالری ۳۶۰ درجه و پرداخت آنلاین.',
					'stack' => 'Custom UI & WP',
				),
			),
		),
		'why'          => array(
			'eyebrow'     => 'چرا آزمایشگاه وب‌لبز؟',
			'title'       => 'تصمیم قطعی کسب‌وکارهای آینده‌نگر است؟',
			'description' => 'ما صرفاً یک مجری ساده سایت نیستیم؛ ما شریک فنی شما در تمام مسیر رشد دیجیتال هستیم. وب‌لبز وب‌سایت‌هایی تحویل می‌دهد که از نظر امنیت، سرعت و سئو با بهترین نمونه‌های جهانی رقابت می‌کنند.',
			'features'    => array(
				array(
					'icon'  => 'timer',
					'title' => 'تحویل متعهدانه در کوتاه‌ترین زمان',
					'text'  => 'برنامه‌ریزی فازبندی‌شده و تحویل در زمان توافق‌شده.',
				),
				array(
					'icon'  => 'eye-off',
					'title' => 'کدنویسی بدون پلاگین اضافی (Zero-Bloat)',
					'text'  => 'حفظ سرعت و جلوگیری از سنگینی سیستم و باگ‌های آینده.',
				),
				array(
					'icon'  => 'book',
					'title' => 'مستندات ویدیویی و آموزش اختصاصی',
					'text'  => 'ارائه فیلم آموزشی کار با پنل شما برای خودتان و کارمندانتان.',
				),
				array(
					'icon'  => 'headset',
					'title' => 'ارتباط مستقیم با توسعه‌دهنده ارشد',
					'text'  => 'پاسخگویی سریع فنی، بدون واسطه‌های اداری.',
				),
			),
			'stat_value'  => '۹۹.۴٪',
			'stat_label'  => 'نرخ رضایت کارفرمایان',
			'stat_text'   => 'تعهد در تحویل به‌موقع، پشتیبانی فنی مستمر و کدهای کاملاً مستندسازی‌شده.',
			'mini_stats'  => array(
				array(
					'label' => 'دانشجویان آکادمی',
					'value' => '۱,۲۰۰+ نفر',
				),
				array(
					'label' => 'سابقه فعالیت',
					'value' => '۶+ سال',
				),
			),
			'cta_text'    => 'دریافت نقشه راه فنی پروژه',
		),
		'pricing'      => array(
			'eyebrow'     => 'تعرفه خدمات و پلن‌ها',
			'title'       => 'پلن‌های شفاف توسعه وب متناسب با بودجه شما',
			'description' => 'انتخاب آسان، بدون هزینه‌های پنهان؛ کلیه پلن‌ها شامل هاست، دامنه و آموزش کامل نحوه مدیریت محتوا هستند.',
			'plans'       => array(
				array(
					'badge'       => 'اقتصادی',
					'name'        => 'پلن نقره‌ای (شروع سریع)',
					'price_from'  => '۹',
					'price_to'    => '۱۲',
					'unit'        => 'میلیون تومان',
					'text'        => 'مناسب برای کسب‌وکارهای نوپا، پزشکان و شرکت‌هایی که به سایت معرفی سریع نیاز دارند.',
					'features'    => "طراحی واکنش‌گرا (موبایل و تبلت)\nهاست ۵ گیگابایت رایگان یکساله\nدامنه ir رایگان\nپیکربندی سئو مقدماتی\nزمان تحویل: ۱۰ الی ۱۵ روز کاری",
					'cta_text'    => 'مشاوره و سفارش پلن نقره‌ای',
					'recommended' => false,
				),
				array(
					'badge'       => 'فروشگاه و برندینگ',
					'name'        => 'پلن طلایی (رشد و فروش)',
					'price_from'  => '۱۵',
					'price_to'    => '۲۴',
					'unit'        => 'میلیون تومان',
					'text'        => 'ایده‌آل برای فروشگاه‌های اینترنتی با پرداخت آنلاین و پیج‌های اینستاگرامی.',
					'features'    => "طراحی اختصاصی با هویت برند شما\nاتصال ۱۲ درگاه بانکی مستقیم و واسط\nهاست NVMe و دامنه com/.ir\nبهینه‌سازی ویژه لود سریع زیر ۱.۲ ثانیه\nسامانه پیامکی و باشگاه مشتریان\nزمان تحویل: ۱۸ الی ۲۵ روز کاری",
					'cta_text'    => 'انتخاب پلن طلایی و مشاوره',
					'recommended' => true,
				),
				array(
					'badge'       => 'سازمانی و مدرن',
					'name'        => 'پلن الماس (معماری فرانت‌اند)',
					'price_from'  => '۲۵',
					'price_to'    => '۴۰',
					'unit'        => 'میلیون تومان',
					'text'        => 'طراحی فول‌استک با Next.js و Headless CMS، متناسب با سامانه‌های بزرگ مقیاس.',
					'features'    => "معماری مدرن Next.js یا وب‌اپلیکیشن اختصاصی\nامنیت پیشرفته و تست نفوذ\nطراحی دیزاین سیستم اختصاصی در فیگما\nسرعت لود ۰.۷ ثانیه (ریدایرکت آنی)\nپشتیبانی VIP اختصاصی ۶ ماهه رایگان",
					'cta_text'    => 'مشاوره و سفارش پلن الماس',
					'recommended' => false,
				),
			),
		),
		'promo'        => array(
			'eyebrow'     => 'تخفیف ویژه جشنواره وب‌لبز',
			'title'       => 'طرح شتاب‌دهی کسب‌وکارهای آنلاین: تا ۳۰٪ تخفیف روی پلن‌های کامل',
			'text'        => 'با سفارش یکپارچه طراحی سایت و سئو در این ماه، دامنه بین‌المللی و ۲ ماه پشتیبانی اختصاصی رایگان هدیه بگیرید.',
			'button_text' => 'ثبت درخواست تخفیف جشنواره',
			'button_url'  => '#consult',
		),
		'testimonials' => array(
			'eyebrow'         => 'نظرات کارفرمایان',
			'title'           => 'آنچه مشتریان درباره همکاری با وب‌لبز می‌گویند',
			'content_source'  => 'auto',
			'items'           => array(
				array(
					'name'     => 'کیارش نادری',
					'role'     => 'مدرس و مشاور کسب‌وکار',
					'quote'    => 'همکاری با استودیو وب‌لبز نقطه عطفی در فروشگاه ما بود. لود سایت به‌طور چشمگیری بالا رفت و سئو با کلمات کلیدی اصلی به صفحه اول گوگل رسید.',
					'initials' => 'ک.ن',
				),
				array(
					'name'     => 'علی محمودی',
					'role'     => 'مدیر دیجیتال مارکتینگ',
					'quote'    => 'با اولترا پنل، دسترسی به ادمین وردپرس برای تیم ما ساده و روان شد. برنامه‌نویسی تمیز و پاسخگویی مستقیم باعث شد پروژه به‌موقع تحویل شود.',
					'initials' => 'ع.م',
				),
				array(
					'name'     => 'شیدا محمدیاری',
					'role'     => 'بنیان‌گذار گالری شیدی دولز',
					'quote'    => 'طراحی فوق‌العاده زیبا و دقیقی برای پیج شیدی دولز انجام دادند. نظم زمانی در تحویل و پاسخگویی سریع به دغدغه‌های ما ویژگی بارز تیم وب‌لبز است.',
					'initials' => 'ش.م',
				),
				array(
					'name'     => 'مهندس تقوی',
					'role'     => 'مدیر مارکتینگ تهران جم',
					'quote'    => 'از قالب اولترا مارکت برای فروشگاه قطعات صنعتی استفاده کردیم. پایداری و عدم تداخل با افزونه‌های متعدد واقعاً در سطح استانداردهای جهانی است.',
					'initials' => 'م.ت',
				),
			),
		),
		'blog'         => array(
			'eyebrow'         => 'دانش فنی و مقالات تخصصی',
			'title'           => 'جدیدترین مقالات و آموزش‌های وب‌لبز',
			'more_text'       => 'مشاهده تمامی مقالات',
			'more_url'        => '/blog/',
			'content_source'  => 'auto',
			'items'           => array(
				array(
					'title' => 'چگونه لود سایت را زیر ۱ ثانیه نگه داریم؟ راهنمای Core Web Vitals',
					'tag'   => 'سئو و پرفورمنس',
					'meta'  => '۵ دقیقه مطالعه',
					'url'   => '#',
				),
				array(
					'title' => 'مقایسه وردپرس با فریم‌ورک‌های مدرن: کدام راهکار برای سایت شما مناسب‌تر است؟',
					'tag'   => 'معماری نرم‌افزار',
					'meta'  => '۸ دقیقه مطالعه',
					'url'   => '#',
				),
				array(
					'title' => 'اصول طراحی صفحات فرود (Landing Pages) با بالاترین نرخ تبدیل',
					'tag'   => 'دیزاین و فروش',
					'meta'  => '۶ دقیقه مطالعه',
					'url'   => '#',
				),
			),
		),
		'consult'      => array(
			'eyebrow'           => 'با ما در ارتباط باشید',
			'title'             => 'سوالی دارید؟ یا نیازمند جلسه مشاوره رایگان هستید؟',
			'text'              => 'تیم مهندسی وب‌لبز در سریع‌ترین زمان ممکن جزئیات پروژه، تخمین دقیق هزینه و نقشه راه اختصاصی را بررسی و برای شما ارسال خواهد کرد.',
			'contacts'          => array(
				array(
					'icon'  => 'phone',
					'label' => 'تماس مستقیم با واحد پشتیبانی و مشاوره',
					'value' => '۰۹۳۰ ۰۸۲ ۲۶۹۵',
				),
				array(
					'icon'  => 'mail',
					'label' => 'ایمیل رسمی آزمایشگاه وب‌لبز',
					'value' => 'weblabs.ir@gmail.com',
				),
				array(
					'icon'  => 'clock',
					'label' => 'ساعات پاسخگویی',
					'value' => 'شنبه تا چهارشنبه ۹ الی ۱۹',
				),
			),
			'form_title'        => 'درخواست مشاوره تخصصی آنلاین',
			'form_text'         => 'اطلاعات اولیه پروژه خود را وارد کنید تا کارشناسان فنی در کمترین زمان با شما تماس بگیرند.',
			'name_label'       => 'نام و نام خانوادگی',
			'name_placeholder' => 'مثال: علی رضایی',
			'mobile_label'      => 'شماره موبایل',
			'mobile_placeholder' => '09120000000',
			'type_label'        => 'نوع وب‌سایت یا پروژه',
			'type_options'      => "فروشگاهی پیشرفته (Next / Woo)\nسایت معرفی و شرکتی\nپلتفرم و وب‌اپلیکیشن\nسایر",
			'method_label'      => 'نحوه ارتباط ترجیحی',
			'method_options'    => "تماس تلفنی\nپیام در تلگرام / واتساپ",
			'message_label'     => 'توضیحات و اهداف کلی پروژه (اختیاری)',
			'message_placeholder' => 'توضیحاتی درباره پروژه، نمونه سایت‌های مدنظرتان یا بودجه تقریبی بنویسید.',
			'submit_text'       => 'ثبت نهایی و دریافت مشاوره رایگان',
			'build_eyebrow'     => 'مسیر سریع‌تر بدون انتظار مشاوره',
			'build_title'       => 'سایت خودت رو بساز',
			'build_text'        => 'امکانات را خودت انتخاب کن، برآورد تومانی ببین و همان‌جا پیش‌فاکتور بگیر.',
			'build_button'      => 'مشاهده قیمت و ساخت سایت',
			'build_url'         => '/calculator/',
		),
	);
}

/**
 * Merge a section's saved values over its defaults.
 *
 * @param string              $key  Section key from ultra_service_home_content().
 * @param array<string,mixed> $args Values from the template call or the widget settings.
 * @return array<string,mixed>
 */
function ultra_service_home_section( $key, $args = array() ) {
	$content  = ultra_service_home_content();
	$defaults = isset( $content[ $key ] ) ? $content[ $key ] : array();
	$args     = is_array( $args ) ? $args : array();
	$merged   = array_merge( $defaults, $args );

	// Customizer titles apply on the PHP template path only (Elementor owns its copy).
	if ( empty( $args['_from_widget'] ) && function_exists( 'ultra_service_mod' ) ) {
		$map = array(
			'services'     => 'services_title',
			'projects'     => 'projects_title',
			'testimonials' => 'testimonials_title',
			'brands'       => 'clients_title',
		);
		if ( isset( $map[ $key ] ) && ! array_key_exists( 'title', $args ) ) {
			$mod_title = ultra_service_mod( $map[ $key ] );
			if ( $mod_title ) {
				$merged['title'] = $mod_title;
			}
		}
	}

	return function_exists( 'ultra_service_resolve_section_urls' )
		? ultra_service_resolve_section_urls( $merged )
		: $merged;
}

/**
 * @param string $value Textarea value, one item per line.
 * @return string[]
 */
function ultra_service_home_lines( $value ) {
	$lines = preg_split( '/\r\n|\r|\n/', (string) $value );

	return array_values( array_filter( array_map( 'trim', (array) $lines ), 'strlen' ) );
}

/**
 * Elementor switchers and saved booleans both reach templates.
 *
 * @param mixed $value Raw value.
 * @return bool
 */
function ultra_service_home_flag( $value ) {
	return in_array( $value, array( true, 'yes', '1', 1 ), true );
}

/**
 * @param string $key Field name.
 * @return string Persian label for the Elementor control.
 */
function ultra_service_home_label( $key ) {
	$labels = array(
		'eyebrow'            => 'تیتر کوچک',
		'title'              => 'عنوان',
		'title_start'        => 'عنوان (ابتدای خط)',
		'title_highlight'    => 'عبارت رنگی',
		'title_end'          => 'عنوان (انتهای خط)',
		'description'        => 'توضیحات',
		'text'               => 'متن',
		'badges'             => 'نشان‌ها',
		'primary_text'       => 'متن دکمه اصلی',
		'primary_url'        => 'لینک دکمه اصلی',
		'secondary_text'     => 'متن دکمه دوم',
		'secondary_url'      => 'لینک دکمه دوم',
		'code_title'         => 'عنوان کارت کد',
		'code'               => 'خطوط کارت کد (هر خط یک سطر)',
		'stats'              => 'آمار',
		'value'              => 'مقدار',
		'label'              => 'برچسب',
		'experience'         => 'متن سابقه',
		'experience_badge'   => 'نشان وضعیت',
		'names'              => 'نام برندها (هر خط یک برند)',
		'more_text'          => 'متن لینک مشاهده همه',
		'more_url'           => 'لینک مشاهده همه',
		'items'              => 'موارد',
		'content_source'     => 'منبع داده لیست',
		'icon'               => 'آیکون',
		'action_text'        => 'متن لینک کارت',
		'action_url'         => 'لینک کارت',
		'tag'                => 'برچسب',
		'meta'               => 'اطلاعات کوتاه',
		'stack'              => 'تکنولوژی',
		'quote'              => 'متن نظر',
		'role'               => 'سمت',
		'name'               => 'نام',
		'initials'           => 'حروف آواتار',
		'features'           => 'امکانات (هر خط یک مورد)',
		'plans'              => 'پلن‌ها',
		'badge'              => 'نشان',
		'price_from'         => 'قیمت از',
		'price_to'           => 'قیمت تا',
		'unit'               => 'واحد قیمت',
		'recommended'        => 'پلن پیشنهادی',
		'cta_text'           => 'متن دکمه',
		'button_text'        => 'متن دکمه',
		'button_url'         => 'لینک دکمه',
		'stat_value'         => 'عدد آمار',
		'stat_label'         => 'برچسب آمار',
		'stat_text'          => 'متن آمار',
		'mini_stats'         => 'آمار کوچک',
		'contacts'           => 'اطلاعات تماس',
		'form_title'         => 'عنوان فرم',
		'form_text'          => 'متن فرم',
		'name_label'         => 'برچسب نام',
		'name_placeholder'   => 'راهنمای نام',
		'mobile_label'       => 'برچسب موبایل',
		'mobile_placeholder' => 'راهنمای موبایل',
		'type_label'         => 'برچسب نوع پروژه',
		'type_options'       => 'گزینه‌های نوع پروژه (هر خط یک گزینه)',
		'method_label'       => 'برچسب روش ارتباط',
		'method_options'     => 'گزینه‌های روش ارتباط (هر خط یک گزینه)',
		'message_label'      => 'برچسب توضیحات',
		'message_placeholder' => 'راهنمای توضیحات',
		'build_eyebrow'      => 'تیتر کوچک بنر ساخت سایت',
		'build_title'        => 'عنوان بنر ساخت سایت',
		'build_text'         => 'متن بنر ساخت سایت',
		'build_button'       => 'متن دکمه ساخت سایت',
		'build_url'          => 'لینک ساخت سایت / ماشین‌حساب',
		'submit_text'        => 'متن دکمه ارسال',
		'step'               => 'شماره مرحله',
		'question'           => 'سوال',
		'answer'             => 'پاسخ',
		'price'              => 'قیمت / تعرفه',
		'delivery'           => 'زمان تحویل',
		'checklist'          => 'موارد شامل‌شده (هر خط یک مورد)',
		'metrics'            => 'شاخص‌ها',
		'category'           => 'دسته‌بندی',
		'challenge'          => 'چالش',
		'solution'           => 'راهکار',
		'subtitle'           => 'زیرعنوان',
		'silver'             => 'پلن نقره‌ای',
		'gold'               => 'پلن طلایی',
		'diamond'            => 'پلن الماس',
		'rows'               => 'ردیف‌های مقایسه',
		'steps'              => 'مراحل',
		'gateways'           => 'درگاه‌ها و روش‌های پرداخت',
		'tags'               => 'برچسب‌ها (هر خط یک مورد)',
		'email'              => 'ایمیل',
		'phone'              => 'تلفن',
		'brand_name'         => 'نام برند',
		'brand_tagline'      => 'شعار برند',
		'links'              => 'لینک‌ها',
		'active'             => 'فعال',
		'budget_options'     => 'بازه بودجه (هر خط یک گزینه)',
		'addons_options'     => 'امکانات اضافه (هر خط یک گزینه)',
		'email_label'        => 'برچسب ایمیل',
		'subject_label'      => 'برچسب موضوع',
		'subject_options'    => 'موضوعات (هر خط یک گزینه)',
		'sla_title'          => 'عنوان ضمانت پاسخگویی',
		'sla_text'           => 'متن ضمانت پاسخگویی',
		'office_title'       => 'عنوان دفتر و همکاری',
		'office_text'        => 'متن دفتر و همکاری',
		'secondary_cta_text' => 'متن دکمه دوم',
		'secondary_cta_url'  => 'لینک دکمه دوم',
		'count'              => 'تعداد',
	);

	return isset( $labels[ $key ] ) ? $labels[ $key ] : $key;
}

/**
 * @param string $key Field name.
 * @return bool Whether the field gets a multi-line textarea control.
 */
function ultra_service_home_is_multiline( $key ) {
	return in_array(
		$key,
		array( 'description', 'text', 'code', 'names', 'features', 'quote', 'type_options', 'method_options', 'message_placeholder', 'form_text', 'stat_text', 'checklist', 'answer', 'challenge', 'solution', 'tags', 'budget_options', 'addons_options', 'subject_options', 'sla_text', 'office_text' ),
		true
	);
}
