<?php
/**
 * فایل اصلی توابع قالب BajiStyle
 *
 * این فایل شامل تمام هوک‌ها، فیلترها، تنظیمات Customizer،
 * بارگذاری استایل‌ها و اسکریپت‌ها، پشتیبانی از ووکامرس،
 * Custom Post Type ها و توابع کمکی قالب است.
 *
 * @package BajiStyle
 * @since 1.0.0
 */

// جلوگیری از دسترسی مستقیم به فایل
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------------
 * ثابت‌های قالب
 * ---------------------------------------------------------------------- */
define( 'BAJISTYLE_VERSION', '1.0.74' );
define( 'BAJISTYLE_DIR', get_template_directory() );
define( 'BAJISTYLE_URI', get_template_directory_uri() );


/* -------------------------------------------------------------------------
 * راه‌اندازی اولیه قالب
 * ---------------------------------------------------------------------- */
if ( ! function_exists( 'bajistyle_setup' ) ) :
	/**
	 * تنظیمات اولیه و قابلیت‌های قالب را راه‌اندازی می‌کند.
	 *
	 * این تابع در هوک after_setup_theme فراخوانی می‌شود چون تمام
	 * APIهای مورد نیاز در آن لحظه در دسترس هستند.
	 *
	 * @since 1.0.0
	 */
	function bajistyle_setup() {
		// بارگذاری فایل ترجمه قالب
		load_theme_textdomain( 'bajistyle', BAJISTYLE_DIR . '/languages' );

		// افزودن RSS feed لینک به <head>
		add_theme_support( 'automatic-feed-links' );

		// اجازه به وردپرس برای مدیریت عنوان صفحه (title tag)
		add_theme_support( 'title-tag' );

		// پشتیبانی از تصویر شاخص (Post Thumbnail)
		add_theme_support( 'post-thumbnails' );
		set_post_thumbnail_size( 800, 1000, true );

		// اندازه‌های تصویر اختصاصی قالب
		add_image_size( 'bajistyle-product-grid', 600, 800, true );
		add_image_size( 'bajistyle-hero', 1920, 1080, true );
		add_image_size( 'bajistyle-hero-mobile', 1080, 1350, true );
		add_image_size( 'bajistyle-category', 700, 900, true );
		add_image_size( 'bajistyle-thumbnail-small', 150, 200, true );

		// ثبت منوهای ناوبری
		register_nav_menus(
			array(
				'primary'   => __( 'منوی اصلی', 'bajistyle' ),
				'mobile'    => __( 'منوی موبایل', 'bajistyle' ),
				'footer-1'  => __( 'فوتر - درباره ما', 'bajistyle' ),
				'footer-2'  => __( 'فوتر - راهنمای خرید', 'bajistyle' ),
				'footer-3'  => __( 'فوتر - ارتباط با ما', 'bajistyle' ),
			)
		);

		// پشتیبانی از HTML5 برای عناصر مختلف
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
				'navigation-widgets',
			)
		);

		// پشتیبانی از Custom Logo
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 80,
				'width'       => 200,
				'flex-width'  => true,
				'flex-height' => true,
			)
		);

		// پشتیبانی از Custom Background
		add_theme_support(
			'custom-background',
			array(
				'default-color' => 'FFFFFF',
			)
		);

		// پشتیبانی کامل از ووکامرس
		add_theme_support( 'woocommerce' );
		add_theme_support(
			'wc-product-gallery-zoom'
		);
		add_theme_support(
			'wc-product-gallery-lightbox'
		);
		add_theme_support(
			'wc-product-gallery-slider'
		);

		// پشتیبانی از ادیتور بلوک (Gutenberg)
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/css/tailwind.css' );

		// تعریف پالت رنگی برند برای ادیتور بلوک
		add_theme_support(
			'editor-color-palette',
			array(
				array(
					'name'  => __( 'طلایی برند', 'bajistyle' ),
					'slug'  => 'baji-gold',
					'color' => '#C9A227',
				),
				array(
					'name'  => __( 'مشکی', 'bajistyle' ),
					'slug'  => 'baji-black',
					'color' => '#111111',
				),
				array(
					'name'  => __( 'سفید', 'bajistyle' ),
					'slug'  => 'baji-white',
					'color' => '#FFFFFF',
				),
				array(
					'name'  => __( 'کرم روشن', 'bajistyle' ),
					'slug'  => 'baji-cream',
					'color' => '#F8F5EF',
				),
			)
		);

		// عرض پیش‌فرض محتوا (برای جاسازی صحیح ویدیو/تصویر)
		$GLOBALS['content_width'] = 1200;
	}
endif;
add_action( 'after_setup_theme', 'bajistyle_setup' );

/* -------------------------------------------------------------------------
 * تنظیمات عرض محتوای ووکامرس
 * ---------------------------------------------------------------------- */
/**
 * عرض گالری تصاویر محصول ووکامرس را تنظیم می‌کند.
 *
 * @return array تنظیمات عرض تصویر گالری محصول.
 */
function bajistyle_woocommerce_image_dimensions() {
	$catalog = array(
		'width'  => 600,
		'height' => 800,
		'crop'   => 1,
	);
	$single = array(
		'width'  => 800,
		'height' => 1000,
		'crop'   => 1,
	);
	$thumbnail = array(
		'width'  => 150,
		'height' => 200,
		'crop'   => 1,
	);

	update_option( 'shop_catalog_image_size', $catalog );
	update_option( 'shop_single_image_size', $single );
	update_option( 'shop_thumbnail_image_size', $thumbnail );
}
add_action( 'after_switch_theme', 'bajistyle_woocommerce_image_dimensions' );

/* -------------------------------------------------------------------------
 * ثبت منوهای ابزارک (Widget Areas)
 * ---------------------------------------------------------------------- */
/**
 * نواحی ابزارک قالب را ثبت می‌کند.
 *
 * @since 1.0.0
 */
function bajistyle_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'سایدبار وبلاگ', 'bajistyle' ),
			'id'            => 'sidebar-blog',
			'description'   => __( 'این ناحیه در صفحات وبلاگ و آرشیو مقالات نمایش داده می‌شود.', 'bajistyle' ),
			'before_widget' => '<div id="%1$s" class="baji-widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="baji-widget-title">',
			'after_title'   => '</h3>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'فیلتر فروشگاه (ووکامرس)', 'bajistyle' ),
			'id'            => 'shop-sidebar',
			'description'   => __( 'این ناحیه در سایدبار فیلتر صفحه آرشیو فروشگاه نمایش داده می‌شود. در صورت خالی بودن، فیلترهای پیش‌فرض قالب نمایش داده می‌شوند.', 'bajistyle' ),
			'before_widget' => '<div id="%1$s" class="baji-filter-group %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="text-sm tracking-widest uppercase mb-4">',
			'after_title'   => '</h3>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'فوتر - ستون درباره ما', 'bajistyle' ),
			'id'            => 'footer-about',
			'description'   => __( 'ستون اول فوتر.', 'bajistyle' ),
			'before_widget' => '<div id="%1$s" class="baji-footer-widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4 class="baji-footer-widget-title">',
			'after_title'   => '</h4>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'فوتر - شبکه‌های اجتماعی', 'bajistyle' ),
			'id'            => 'footer-social',
			'description'   => __( 'ستون چهارم فوتر برای آیکون‌های شبکه‌های اجتماعی.', 'bajistyle' ),
			'before_widget' => '<div id="%1$s" class="baji-footer-widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4 class="baji-footer-widget-title">',
			'after_title'   => '</h4>',
		)
	);
}
add_action( 'widgets_init', 'bajistyle_widgets_init' );

/* -------------------------------------------------------------------------
 * بارگذاری استایل‌ها و اسکریپت‌ها (Enqueue)
 * ---------------------------------------------------------------------- */
/**
 * استایل‌ها و اسکریپت‌های قالب را به‌درستی بارگذاری می‌کند.
 *
 * @since 1.0.0
 */
function bajistyle_enqueue_assets() {
	// فونت وزیرمتن از فایل محلی
	wp_enqueue_style(
		'bajistyle-vazirmatn-font',
		BAJISTYLE_URI . '/assets/fonts/vazirmatn/vazirmatn.css',
		array(),
		BAJISTYLE_VERSION
	);

	// خروجی Tailwind (فایل کامپایل‌شده)
	wp_enqueue_style(
		'bajistyle-tailwind',
		BAJISTYLE_URI . '/assets/css/tailwind.css',
		array(),
		BAJISTYLE_VERSION
	);

	// استایل‌های اختصاصی قالب (وابسته به تیلویند)
	wp_enqueue_style(
		'bajistyle-custom',
		BAJISTYLE_URI . '/assets/css/custom.css',
		array( 'bajistyle-tailwind' ),
		BAJISTYLE_VERSION
	);

	wp_enqueue_style(
		'bajistyle-mobile-menu',
		BAJISTYLE_URI . '/assets/css/mobile-menu.css',
		array( 'bajistyle-custom' ),
		BAJISTYLE_VERSION
	);

	wp_enqueue_style(
		'bajistyle-snapp-banner',
		BAJISTYLE_URI . '/assets/css/snapp-banner.css',
		array( 'bajistyle-custom' ),
		BAJISTYLE_VERSION
	);
	
	// لود فونت‌اوسام پرو (نسخه مینیفای شده و سبک) - وابستگی‌های اشتباه حذف شدند
	wp_enqueue_style(
		'bajistyle-fontawesome-pro',
		BAJISTYLE_URI . '/assets/css/all.min.css',
		array(),
		BAJISTYLE_VERSION
	);

	// استایل style.css برای شناسایی استاندارد قالب وردپرس
	wp_enqueue_style(
		'bajistyle-style',
		get_stylesheet_uri(),
		array(),
		BAJISTYLE_VERSION
	);

	// اسکریپت‌های اصلی قالب
	wp_enqueue_script(
		'bajistyle-navigation',
		BAJISTYLE_URI . '/assets/js/navigation.js',
		array(),
		BAJISTYLE_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_enqueue_script(
		'bajistyle-animations',
		BAJISTYLE_URI . '/assets/js/animations.js',
		array(),
		BAJISTYLE_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_enqueue_script(
		'bajistyle-main',
		BAJISTYLE_URI . '/assets/js/main.js',
		array( 'swiper-js', 'bajistyle-navigation', 'bajistyle-animations' ),
		BAJISTYLE_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	// اسکریپت‌های اختصاصی ووکامرس فقط در صفحات مرتبط
	if ( class_exists( 'WooCommerce' ) ) {
		if ( is_front_page() ) {
			wp_enqueue_style(
				'bajistyle-hero-slider',
				BAJISTYLE_URI . '/assets/css/hero-slider.css',
				array( 'bajistyle-custom' ),
				BAJISTYLE_VERSION
			);

		}

		wp_enqueue_script(
			'bajistyle-woocommerce',
			BAJISTYLE_URI . '/assets/js/woocommerce.js',
			array( 'jquery' ),
			BAJISTYLE_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		wp_enqueue_script(
			'bajistyle-cart',
			BAJISTYLE_URI . '/assets/js/cart.js',
			array( 'jquery', 'bajistyle-woocommerce' ),
			BAJISTYLE_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		if ( is_shop() || is_product_category() || is_product_tag() ) {
			wp_enqueue_style(
				'bajistyle-shop-page',
				BAJISTYLE_URI . '/assets/css/shop-page.css',
				array( 'bajistyle-custom' ),
				BAJISTYLE_VERSION
			);

			wp_enqueue_script(
				'bajistyle-shop-page',
				BAJISTYLE_URI . '/assets/js/shop-page.js',
				array(),
				BAJISTYLE_VERSION,
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
		}

		if ( is_cart() ) {
			wp_enqueue_style(
				'bajistyle-cart-page',
				BAJISTYLE_URI . '/assets/css/cart-page.css',
				array( 'bajistyle-custom' ),
				BAJISTYLE_VERSION
			);
		}

		if ( is_checkout() ) {
			wp_enqueue_style(
				'bajistyle-checkout-style',
				BAJISTYLE_URI . '/assets/css/checkout.css',
				array( 'bajistyle-custom' ),
				BAJISTYLE_VERSION
			);

			wp_enqueue_script(
				'bajistyle-checkout',
				BAJISTYLE_URI . '/assets/js/checkout.js',
				array( 'jquery', 'bajistyle-woocommerce' ),
				BAJISTYLE_VERSION,
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
		}

		if ( function_exists( 'is_account_page' ) && is_account_page() ) {
			wp_enqueue_style(
				'bajistyle-account-style',
				BAJISTYLE_URI . '/assets/css/account.css',
				array( 'bajistyle-custom' ),
				BAJISTYLE_VERSION
			);
		}

		/**
		 * اسکریپت AJAX صفحه تک‌محصول (افزودن به سبد بدون رفرش، سوییچ
		 * رنگ/سایز، دکمه‌های تعداد، لایت‌باکس گالری).
		 *
		 * توجه فنی مهم: این اسکریپت قبلاً به‌صورت <script> درون‌خطی
		 * وسط فایل woocommerce/single-product.php قرار داشت. مشکل این
		 * روش این است که ترتیب اجرای آن به محل دقیق بارگذاری jQuery در
		 * صفحه بستگی دارد؛ اگر jQuery (مثلاً توسط یک افزونه کش/بهینه‌ساز
		 * مانند LiteSpeed Cache یا WP Rocket با گزینه «انتقال jQuery به
		 * پایین صفحه») دیرتر از این اسکریپت اجرا شود، کل اسکریپت با خطای
		 * «jQuery is not defined» متوقف می‌شود و دکمه افزودن به سبد هیچ
		 * واکنشی نشان نمی‌دهد — دقیقاً همان رفتاری که گزارش شده است.
		 * با enqueue کردن این فایل و اعلام صریح وابستگی به 'jquery'،
		 * وردپرس تضمین می‌کند jQuery همیشه پیش از این اسکریپت بارگذاری
		 * شود، صرف‌نظر از تنظیمات کش/بهینه‌سازی سایت.
		 */
		if ( is_product() ) {
			wp_enqueue_script(
				'bajistyle-single-product-ajax',
				BAJISTYLE_URI . '/assets/js/single-product-ajax.js',
				array( 'jquery' ),
				BAJISTYLE_VERSION,
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);

			wp_enqueue_style(
				'bajistyle-size-guide',
				BAJISTYLE_URI . '/assets/css/size-guide.css',
				array( 'bajistyle-custom' ),
				BAJISTYLE_VERSION
			);

			wp_enqueue_script(
				'bajistyle-size-guide',
				BAJISTYLE_URI . '/assets/js/size-guide.js',
				array(),
				BAJISTYLE_VERSION,
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
		} elseif ( is_product_category() ) {
			wp_enqueue_style(
				'bajistyle-size-guide',
				BAJISTYLE_URI . '/assets/css/size-guide.css',
				array( 'bajistyle-custom' ),
				BAJISTYLE_VERSION
			);
		}

		// ارسال داده‌های لازم از PHP به جاوااسکریپت به‌صورت امن
		wp_localize_script(
			'bajistyle-woocommerce',
			'bajistyleWC',
			array(
				'ajaxUrl'        => admin_url( 'admin-ajax.php' ),
				'nonce'          => wp_create_nonce( 'bajistyle_wc_nonce' ),
				'cartUrl'        => wc_get_cart_url(),
				'checkoutUrl'    => wc_get_checkout_url(),
				'currencySymbol' => get_woocommerce_currency_symbol(),
				'i18n'           => array(
					'addedToCart'   => __( 'به سبد خرید اضافه شد', 'bajistyle' ),
					'addToWishlist' => __( 'افزودن به علاقه‌مندی‌ها', 'bajistyle' ),
					'removeFromWishlist' => __( 'حذف از علاقه‌مندی‌ها', 'bajistyle' ),
					'outOfStock'    => __( 'ناموجود', 'bajistyle' ),
					'error'         => __( 'خطایی رخ داد. لطفاً دوباره تلاش کنید.', 'bajistyle' ),
				),
			)
		);
	}

	// پشتیبانی از کامنت‌های تو در تو
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'bajistyle_enqueue_assets' );

/**
 * بارگذاری اسکریپت‌های جاوااسکریپت به‌صورت ماژول (type="module").
 *
 * @param string $tag    تگ اسکریپت اصلی.
 * @param string $handle نام دستگیره اسکریپت.
 * @return string تگ اصلاح‌شده.
 */
function bajistyle_add_module_type( $tag, $handle ) {
	$module_scripts = array(
		'bajistyle-main',
		'bajistyle-navigation',
		'bajistyle-animations',
		'bajistyle-woocommerce',
		'bajistyle-cart',
		'bajistyle-checkout',
	);

	if ( in_array( $handle, $module_scripts, true ) ) {
		$tag = str_replace( ' src', ' type="module" src', $tag );
	}

	return $tag;
}
add_filter( 'script_loader_tag', 'bajistyle_add_module_type', 10, 2 );

/* -------------------------------------------------------------------------
 * بارگذاری فایل‌های اضافی قالب (inc)
 * ---------------------------------------------------------------------- */
require BAJISTYLE_DIR . '/inc/class-mega-menu-walker.php';
require BAJISTYLE_DIR . '/inc/customizer.php';
require BAJISTYLE_DIR . '/inc/custom-post-types.php';
require BAJISTYLE_DIR . '/inc/woocommerce-hooks.php';
require BAJISTYLE_DIR . '/inc/wishlist.php';
require BAJISTYLE_DIR . '/inc/recently-viewed.php';
require BAJISTYLE_DIR . '/inc/newsletter.php';
require BAJISTYLE_DIR . '/inc/template-tags.php';
require BAJISTYLE_DIR . '/inc/security.php';
require BAJISTYLE_DIR . '/inc/seo.php';
require BAJISTYLE_DIR . '/inc/order-attribution-recovered.php';
require BAJISTYLE_DIR . '/inc/product-video.php';
require BAJISTYLE_DIR . '/inc/size-guide.php';

/* -------------------------------------------------------------------------
 * ثبت بلوک‌های قالب برای Gutenberg
 * ---------------------------------------------------------------------- */
/**
 * استایل‌های سفارشی بلوک Gutenberg را اضافه می‌کند.
 *
 * @since 1.0.0
 */
function bajistyle_register_block_styles() {
	if ( ! function_exists( 'register_block_style' ) ) {
		return;
	}

	register_block_style(
		'core/button',
		array(
			'name'  => 'baji-outline-gold',
			'label' => __( 'حاشیه طلایی', 'bajistyle' ),
		)
	);

	register_block_style(
		'core/group',
		array(
			'name'  => 'baji-cream-bg',
			'label' => __( 'پس‌زمینه کرم', 'bajistyle' ),
		)
	);
}
add_action( 'init', 'bajistyle_register_block_styles' );

/**
 * پهنای صف بلوک‌های گوتنبرگ را با Tailwind هماهنگ می‌کند.
 *
 * @since 1.0.0
 */
function bajistyle_block_editor_assets() {
	wp_enqueue_style(
		'bajistyle-block-editor-style',
		BAJISTYLE_URI . '/assets/css/custom.css',
		array(),
		BAJISTYLE_VERSION
	);
}
add_action( 'enqueue_block_editor_assets', 'bajistyle_block_editor_assets' );

/* -------------------------------------------------------------------------
 * بهینه‌سازی و عملکرد
 * ---------------------------------------------------------------------- */
/**
 * حذف نسخه کوئری‌استرینگ از فایل‌های استایل و اسکریپت برای بهبود کش مرورگر.
 *
 * @param string $src آدرس فایل.
 * @return string آدرس بدون نسخه.
 */
function bajistyle_remove_version_query_string( $src ) {
	if ( strpos( $src, 'ver=' ) ) {
		$src = remove_query_arg( 'ver', $src );
	}
	return $src;
}



/**
 * غیرفعال‌سازی Emoji های پیش‌فرض وردپرس برای افزایش سرعت بارگذاری.
 *
 * @since 1.0.0
 */
function bajistyle_disable_emojis() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
}
add_action( 'init', 'bajistyle_disable_emojis' );

/**
 * فعال‌سازی lazy load بومی برای تصاویر محتوا (پشتیبانی پیش‌فرض وردپرس).
 * این فیلتر صرفاً برای اطمینان از سازگاری اعمال شده است.
 */
add_filter( 'wp_lazy_loading_enabled', '__return_true' );

/* -------------------------------------------------------------------------
 * پشتیبانی از Child Theme
 * ---------------------------------------------------------------------- */
/**
 * در صورت استفاده از قالب فرزند، استایل آن را پس از استایل والد بارگذاری می‌کند.
 *
 * @since 1.0.0
 */
function bajistyle_child_theme_support() {
	if ( is_child_theme() ) {
		wp_enqueue_style(
			'bajistyle-child-style',
			get_stylesheet_directory_uri() . '/style.css',
			array( 'bajistyle-custom' ),
			wp_get_theme()->get( 'Version' )
		);
	}
}
add_action( 'wp_enqueue_scripts', 'bajistyle_child_theme_support', 20 );

/* -------------------------------------------------------------------------
 * محدودیت‌های امنیتی پایه (تکمیلی در inc/security.php)
 * ---------------------------------------------------------------------- */
/**
 * نسخه وردپرس را از خروجی head و RSS مخفی می‌کند.
 *
 * @return string رشته خالی.
 */
function bajistyle_remove_wp_version() {
	return '';
}
add_filter( 'the_generator', 'bajistyle_remove_wp_version' );



/**
 * BajiStyle - Redirect WooCommerce My Account to Custom Login
 */

// 1. Redirect anyone accessing /my-account/ to /login/
add_action('template_redirect', 'baji_redirect_my_account_to_login');
function baji_redirect_my_account_to_login() {
    // Check if we're on the my-account page and user is not logged in
    if (is_page('my-account') || (function_exists('is_account_page') && is_account_page())) {
        if (!is_user_logged_in()) {
            wp_redirect(home_url('/login'), 301);
            exit;
        }
    }
}

// 2. Override WooCommerce's account page endpoint for non-logged-in users
add_filter('woocommerce_account_menu_items', 'baji_custom_my_account_menu', 999);
function baji_custom_my_account_menu($menu_items) {
    // If user is not logged in, remove all menu items except login/register
    if (!is_user_logged_in()) {
        return array(); // Return empty array to hide menu
    }
    return $menu_items;
}

// 3. Redirect all WooCommerce login/register endpoints
add_action('init', 'baji_redirect_woocommerce_login_endpoints');
function baji_redirect_woocommerce_login_endpoints() {
    if (!is_user_logged_in()) {
        global $wp;
        
        // Check for WooCommerce login/register endpoints
        if (isset($wp->query_vars['lost-password']) || 
            isset($wp->query_vars['register']) || 
            isset($wp->query_vars['edit-account'])) {
            
            wp_redirect(home_url('/login'), 301);
            exit;
        }
    }
}

// 4. Change WooCommerce My Account endpoint for non-logged-in users
add_filter('woocommerce_login_redirect', 'baji_redirect_to_home', 999);
add_filter('woocommerce_registration_redirect', 'baji_redirect_to_home', 999);
function baji_redirect_to_home($redirect) {
    return home_url('/');
}

// 5. If using page template, force redirect
add_action('wp', 'baji_force_redirect_from_my_account');
function baji_force_redirect_from_my_account() {
    if (is_page('my-account') && !is_user_logged_in()) {
        wp_redirect(home_url('/login'), 301);
        exit;
    }
}

// 6. Hide WooCommerce My Account from menu for guests (optional)
add_filter('wp_nav_menu_objects', 'baji_hide_my_account_from_menu', 10, 2);
function baji_hide_my_account_from_menu($items, $args) {
    if (!is_user_logged_in()) {
        foreach ($items as $key => $item) {
            // Hide if menu item links to my-account
            if (strpos($item->url, '/my-account') !== false) {
                unset($items[$key]);
            }
        }
    }
    return $items;
}


function baji_enqueue_swiper() {
    wp_enqueue_style(
        'swiper-css',
        BAJISTYLE_URI . '/assets/vendor/swiper/swiper-bundle.min.css',
        array(),
        '11.0.0'
    );
    wp_enqueue_script(
        'swiper-js',
        BAJISTYLE_URI . '/assets/vendor/swiper/swiper-bundle.min.js',
        array(),
        '11.0.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'baji_enqueue_swiper');


add_filter( 'woocommerce_get_price_html', 'remove_toman_from_regular_price', 10, 2 );

function remove_toman_from_regular_price( $price, $product ) {
    // بررسی اینکه آیا محصول در حراج است یا خیر
    if ( $product->is_on_sale() ) {
        // حذف کلمه تومان از داخل تگ <del> (قیمت خط‌خورده)
        // این عبارت منظم (Regex) فقط داخل تگ del را هدف قرار می‌دهد
        $price = preg_replace( '/(<del[^>]*>.*?)(تومان)(.*?<\/del>)/u', '$1$3', $price );
    }
    return $price;
}


// در فایل functions.php قالب
add_filter('woocommerce_product_tabs', 'customize_product_tabs_with_icons', 98);
function customize_product_tabs_with_icons($tabs) {
    // افزودن آیکون به تب توضیحات
    $tabs['description']['title'] = '<i class="fas fa-align-left"></i> توضیحات';
    
    // افزودن آیکون به تب اطلاعات
    if (isset($tabs['additional_information'])) {
        $tabs['additional_information']['title'] = '<i class="fas fa-tags"></i> مشخصات';
    }
    
    // افزودن آیکون به تب نظرات
    if (isset($tabs['reviews'])) {
        $tabs['reviews']['title'] = '<i class="fas fa-star"></i> نظرات';
    }
    
    return $tabs;
}



/**
 * افزودن کلاس‌های Tailwind به دکمه‌های مینی‌کارت
 */
add_filter( 'woocommerce_widget_shopping_cart_buttons', function( $buttons ) {
    return str_replace( 
        array( 'button wc-forward', 'button checkout wc-forward' ), 
        array( 
            'button wc-forward block w-full text-center py-3 bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium rounded-lg transition-all', 
            'button checkout wc-forward block w-full text-center py-3 bg-baji-black hover:bg-baji-gold text-white hover:text-black font-medium rounded-lg transition-all mt-2' 
        ), 
        $buttons 
    );
}, 10 );



/**
 * ۱. مدیریت فیلدهای تسویه‌حساب، تغییر اولویت و غیرفعال کردن اعتبارسنجی فیلدهای مخفی
 */
add_filter( 'woocommerce_checkout_fields', 'baji_fix_and_customize_checkout_fields', 9999 );
function baji_fix_and_customize_checkout_fields( $fields ) {

    // تنظیم ترتیب و اولویت نمایش
    $fields['billing']['billing_first_name']['priority'] = 10;
    $fields['billing']['billing_last_name']['priority']  = 20;
    $fields['billing']['billing_phone']['priority']      = 30;
    $fields['billing']['billing_state']['priority']      = 40; // استان
    $fields['billing']['billing_city']['priority']       = 50; // شهر
    $fields['billing']['billing_address_1']['priority']  = 60; // آدرس کامل
    $fields['billing']['billing_postcode']['priority']   = 70; // کد پستی

    // اجباری کردن شماره تماس، آدرس و کد پستی
    $fields['billing']['billing_phone']['required']      = true;
    $fields['billing']['billing_phone']['label']         = 'شماره موبایل';
    $fields['billing']['billing_phone']['placeholder']   = 'مثلاً 09123456789';
    $fields['billing']['billing_phone']['type']          = 'tel';
    $fields['billing']['billing_phone']['autocomplete']  = 'tel';
    $fields['billing']['billing_phone']['custom_attributes'] = array(
        'inputmode' => 'tel',
        'maxlength' => '18',
    );
    $fields['billing']['billing_address_1']['required']  = true;
    $fields['billing']['billing_address_1']['label']     = 'آدرس کامل';

    // کد پستی برای ارسال سفارش ضروری است.
    $fields['billing']['billing_postcode']['required']    = true;
    $fields['billing']['billing_postcode']['label']       = 'کد پستی';
    $fields['billing']['billing_postcode']['placeholder'] = 'کد پستی ۱۰ رقمی';
    $fields['billing']['billing_postcode']['class']       = array( 'form-row-wide' );
    $fields['billing']['billing_postcode']['autocomplete']= 'postal-code';
    $fields['billing']['billing_postcode']['custom_attributes'] = array(
        'inputmode' => 'numeric',
        'maxlength' => '10',
        'minlength' => '10',
        'pattern'   => '[0-9۰-۹٠-٩]{10}',
    );

    // کشور و ایمیل در فرم نمایش داده نمی‌شوند.
    $fields['billing']['billing_country']['required'] = false;
    $fields['billing']['billing_email']['required']   = false;

    // مخفی کردن فیلدهای اضافه با کلاس CSS
    $fields['billing']['billing_country']['class'][] = 'hidden';
    $fields['billing']['billing_email']['class'][]   = 'hidden';

    // حذف کامل فیلدهای شرکتی و آدرس دوم
    unset( $fields['billing']['billing_company'] );
    unset( $fields['billing']['billing_address_2'] );
 
    return $fields;
}

/**
 * ۲. تنظیم کشور پیش‌فرض روی ایران (IR) برای جلوگیری از ارور کشور
 */
/**
 * نرمال‌سازی و اعتبارسنجی کد پستی ایران.
 * ارقام فارسی/عربی را به انگلیسی تبدیل می‌کند و فقط کد ۱۰ رقمی را می‌پذیرد.
 */
/**
 * Normalize Iranian mobile numbers before WooCommerce validates or saves the checkout.
 * This supports Latin, Persian and Arabic digits and the +98/0098/98 prefixes.
 */
function baji_checkout_normalize_mobile( $input ) {
    $phone = strtr( trim( (string) $input ), array(
        '۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9',
        '٠'=>'0','١'=>'1','٢'=>'2','٣'=>'3','٤'=>'4','٥'=>'5','٦'=>'6','٧'=>'7','٨'=>'8','٩'=>'9',
    ) );
    $phone = preg_replace( '/[\\s().-]+/u', '', $phone );
    if ( str_starts_with( $phone, '+98' ) ) {
        $phone = '0' . substr( $phone, 3 );
    } elseif ( str_starts_with( $phone, '0098' ) ) {
        $phone = '0' . substr( $phone, 4 );
    } elseif ( str_starts_with( $phone, '98' ) && strlen( $phone ) === 12 ) {
        $phone = '0' . substr( $phone, 2 );
    } elseif ( strlen( $phone ) === 10 && str_starts_with( $phone, '9' ) ) {
        $phone = '0' . $phone;
    }
    return preg_match( '/^09[0-9]{9}$/D', $phone ) ? $phone : '';
}

add_filter( 'woocommerce_checkout_posted_data', 'baji_checkout_normalize_posted_mobile', 19 );
function baji_checkout_normalize_posted_mobile( $data ) {
    if ( isset( $data['billing_phone'] ) ) {
        $valid = baji_checkout_normalize_mobile( $data['billing_phone'] );
        if ( $valid !== '' ) {
            $data['billing_phone'] = $valid;
        }
    }
    return $data;
}

add_action( 'woocommerce_after_checkout_validation', 'baji_checkout_validate_mobile', 20, 2 );
function baji_checkout_validate_mobile( $data, $errors ) {
    if ( baji_checkout_normalize_mobile( $data['billing_phone'] ?? '' ) === '' ) {
        $errors->add( 'billing_phone', 'برای ثبت سفارش، شماره موبایل معتبر ۱۱ رقمی (مانند 09123456789) را وارد کنید.' );
    }
}

/** Last safeguard before WooCommerce saves an order or redirects to the gateway. */
add_action( 'woocommerce_checkout_create_order', 'baji_checkout_enforce_order_mobile', 8, 2 );
function baji_checkout_enforce_order_mobile( $order, $data ) {
    $phone = baji_checkout_normalize_mobile( $data['billing_phone'] ?? '' );
    if ( $phone === '' ) {
        throw new Exception( 'برای ادامه خرید، شماره موبایل معتبر وارد کنید.' );
    }
    $order->set_billing_phone( $phone );
}

add_filter( 'woocommerce_checkout_posted_data', 'baji_normalize_billing_postcode', 20 );
function baji_normalize_billing_postcode( $data ) {
    if ( isset( $data['billing_postcode'] ) ) {
        $postcode = strtr( (string) $data['billing_postcode'], array(
            '۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9',
            '٠'=>'0','١'=>'1','٢'=>'2','٣'=>'3','٤'=>'4','٥'=>'5','٦'=>'6','٧'=>'7','٨'=>'8','٩'=>'9',
        ) );
        $data['billing_postcode'] = preg_replace( '/\D+/', '', $postcode );
    }
    return $data;
}

add_action( 'woocommerce_after_checkout_validation', 'baji_validate_billing_postcode', 20, 2 );
function baji_validate_billing_postcode( $data, $errors ) {
    $postcode = isset( $data['billing_postcode'] ) ? (string) $data['billing_postcode'] : '';
    if ( ! preg_match( '/^\d{10}$/', $postcode ) ) {
        $errors->add( 'billing_postcode', 'لطفاً کد پستی ۱۰ رقمی معتبر را وارد کنید.' );
    }
}

add_filter( 'default_checkout_billing_country', 'baji_set_default_country' );
function baji_set_default_country() {
    return 'IR'; // کد دو حرفی کشور ایران
}

/**
 * ۳. مقداردهی ایمیل پیش‌فرض در صورت خالی بودن
 */
add_action( 'woocommerce_checkout_create_order', 'baji_set_default_checkout_email', 10, 2 );
function baji_set_default_checkout_email( $order, $data ) {
    if ( empty( $data['billing_email'] ) ) {
        $order->set_billing_email( 'no-reply@bajistyle.ir' );
    }
}

/**
 * ۴. استایل CSS برای مخفی‌سازی کامل عناصر در فرانت‌اند
 */
add_action( 'wp_head', 'baji_checkout_custom_css' );
function baji_checkout_custom_css() {
    if ( is_checkout() ) {
        echo '<style>
            .woocommerce-billing-fields .form-row.hidden { display: none !important; }
            .woocommerce-billing-fields > h3 { display: none !important; }
        </style>';
    }
}


/**
 * Allow customers to complete checkout as guests.
 *
 * Forcing account login before checkout adds friction and can block first-time
 * customers. WooCommerce can still offer account creation after/beside checkout.
 */
add_filter( 'woocommerce_checkout_registration_required', '__return_false', 99 );



/**
 * حل مشکل انکودینگ نام ویژگی‌های فارسی در درخواست‌های AJAX افزودن به سبد خرید ووکامرس
 */
add_action('woocommerce_before_add_to_cart_handler', function() {
    if (isset($_GET['wc-ajax']) && $_GET['wc-ajax'] === 'add_to_cart') {
        $decoded_post = array();
        foreach ($_POST as $key => $value) {
            $decoded_key = urldecode($key);
            $decoded_post[$decoded_key] = $value;
        }
        $_POST = array_merge($_POST, $decoded_post);
    }
}, 5);


/**
 * جایگزینی هاندر AJAX ووکامرس برای پشتیبانی کامل از محصولات متغیر
 */
/**
 * هاندر اصلاح‌شده AJAX ووکامرس برای پشتیبانی کامل از محصولات متغیر و ساده
 */
remove_action( 'wc_ajax_add_to_cart', array( 'WC_AJAX', 'add_to_cart' ) );
add_action( 'wc_ajax_add_to_cart', 'baji_custom_ajax_add_to_cart' );

function baji_custom_ajax_add_to_cart() {
    ob_start();

    // پاکسازی پیام‌های قبلی
    wc_clear_notices();

    $product_id   = absint( $_POST['product_id'] ?? $_POST['add-to-cart'] ?? 0 );
    $quantity     = empty( $_POST['quantity'] ) ? 1 : wc_stock_amount( wp_unslash( $_POST['quantity'] ) );
    $variation_id = isset( $_POST['variation_id'] ) ? absint( $_POST['variation_id'] ) : 0;
    $variations   = array();

    // اگر متغیر انتخاب شده، شناسه محصول اصلی (Parent ID) را استخراج می‌کنیم
    if ( $variation_id > 0 ) {
        $variation_obj = wc_get_product( $variation_id );
        if ( $variation_obj ) {
            $product_id = $variation_obj->get_parent_id();
        }
    }

    $product_id = apply_filters( 'woocommerce_add_to_cart_product_id', $product_id );

    // استخراج و Decode ویژگی‌های انتخابی (رنگ، سایز و ...)
    foreach ( $_POST as $key => $value ) {
        if ( strpos( $key, 'attribute_' ) === 0 ) {
            $variations[ urldecode( $key ) ] = wp_unslash( $value );
        }
    }

    // اعتبارسنجی اولیه ووکامرس
    $passed_validation = apply_filters( 'woocommerce_add_to_cart_validation', true, $product_id, $quantity, $variation_id, $variations );

    if ( $passed_validation && $product_id ) {
        // افزودن به سبد خرید (در صورت موفقیت، کلید آیتم سبد خرید را برمی‌گرداند)
        $cart_item_key = WC()->cart->add_to_cart( $product_id, $quantity, $variation_id, $variations );

        if ( $cart_item_key ) {
            do_action( 'woocommerce_ajax_added_to_cart', $product_id );

            if ( 'yes' === get_option( 'woocommerce_cart_redirect_after_add' ) ) {
                wc_add_to_cart_message( array( $product_id => $quantity ), true );
            }

            // پاکسازی خطاهای احتمالی ناشی از تداخل و ارسال قطعات جدید سبد خرید
            wc_clear_notices();
            WC_AJAX::get_refreshed_fragments();
            wp_die();
        }
    }

    // اگر به هر دلیلی افزوده نشد (مثل اتمام واقعی موجودی)، متن خطا ارسال می‌شود
    $notices = wc_get_notices( 'error' );
    wc_clear_notices();

    $error_message = ! empty( $notices ) ? strip_tags( $notices[0]['notice'] ) : 'امکان افزودن این محصول به سبد خرید وجود ندارد.';

    wp_send_json( array(
        'error'       => true,
        'message'     => $error_message,
        'product_url' => apply_filters( 'woocommerce_cart_redirect_after_error', get_permalink( $product_id ), $product_id ),
    ) );

    wp_die();
}


/**
 * تنظیمات اختصاصی برای نمایش بدون مشکل سایت در آی‌فریم بازار (Digify / Bazaar)
 */

// ۱. تنظیم هدرهای CSP و حذف X-Frame-Options
add_action('send_headers', 'baji_allow_iframe_and_set_csp', 9999);
function baji_allow_iframe_and_set_csp() {
    // حذف هدر مسدودکننده آی‌فریم
    if (function_exists('header_remove')) {
        header_remove('X-Frame-Options');
    }

    // تنظیم هدر Content-Security-Policy برای دامنه‌های مجاز بازار
    $allowed_domains = array(
        "'self'",
        "https://bazaar.digify.shop",
        "https://bazaar.staging.digifyteam.ir",
        "https://buy-with-digikala.digify.shop"
    );

    header("Content-Security-Policy: frame-ancestors " . implode(' ', $allowed_domains) . ";", true);
}

// ۲. تزریق مشخصه‌های SameSite=None; Secure; Partitioned به تمامی کوکی‌های ارسال‌شده
header_register_callback(function() {
    $headers = headers_list();
    $updated_cookies = array();

    foreach ($headers as $header) {
        if (stripos($header, 'Set-Cookie:') === 0) {
            $cookie_str = $header;

            // تنظیم SameSite=None
            if (stripos($cookie_str, 'SameSite=') !== false) {
                $cookie_str = preg_replace('/SameSite=[a-zA-Z]+/i', 'SameSite=None', $cookie_str);
            } else {
                $cookie_str .= '; SameSite=None';
            }

            // تنظیم Secure
            if (stripos($cookie_str, 'Secure') === false) {
                $cookie_str .= '; Secure';
            }

            // تنظیم Partitioned (سازگاری با CHIPS در کروم)
            if (stripos($cookie_str, 'Partitioned') === false) {
                $cookie_str .= '; Partitioned';
            }

            $updated_cookies[] = $cookie_str;
        }
    }

    // جایگزینی کوکی‌ها با نسخه اصلاح‌شده
    if (!empty($updated_cookies)) {
        header_remove('Set-Cookie');
        foreach ($updated_cookies as $cookie) {
            header($cookie, false);
        }
    }
});


/**
 * Apply mini-cart coupon via AJAX.
 */
function baji_apply_cart_coupon_ajax() {
    check_ajax_referer( 'baji_cart_coupon', 'nonce' );

    if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
        wp_send_json_error( array( 'message' => 'سبد خرید در دسترس نیست.' ) );
    }

    $code = isset( $_POST['coupon_code'] ) ? wc_format_coupon_code( wp_unslash( $_POST['coupon_code'] ) ) : '';

    if ( '' === $code ) {
        wp_send_json_error( array( 'message' => 'کد تخفیف را وارد کنید.' ) );
    }

    wc_clear_notices();
    $applied = WC()->cart->apply_coupon( $code );
    WC()->cart->calculate_totals();

    if ( $applied ) {
        wc_clear_notices();
        wp_send_json_success( array( 'message' => 'کد تخفیف با موفقیت اعمال شد.' ) );
    }

    $notices = wc_get_notices( 'error' );
    $message = ! empty( $notices ) && ! empty( $notices[0]['notice'] )
        ? wp_strip_all_tags( $notices[0]['notice'] )
        : 'این کد تخفیف معتبر نیست یا قابل استفاده نیست.';

    wc_clear_notices();
    wp_send_json_error( array( 'message' => $message ) );
}
add_action( 'wp_ajax_baji_apply_cart_coupon', 'baji_apply_cart_coupon_ajax' );
add_action( 'wp_ajax_nopriv_baji_apply_cart_coupon', 'baji_apply_cart_coupon_ajax' );


/**
 * Update mini-cart item quantity via AJAX.
 */
function baji_update_mini_cart_quantity_ajax() {
	check_ajax_referer( 'bajistyle_wc_nonce', 'nonce' );

	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		wp_send_json_error( array( 'message' => 'سبد خرید در دسترس نیست.' ) );
	}

	$cart_item_key = isset( $_POST['cart_item_key'] ) ? wc_clean( wp_unslash( $_POST['cart_item_key'] ) ) : '';
	$quantity      = isset( $_POST['quantity'] ) ? max( 0, wc_stock_amount( wp_unslash( $_POST['quantity'] ) ) ) : 0;

	if ( ! $cart_item_key || ! isset( WC()->cart->cart_contents[ $cart_item_key ] ) ) {
		wp_send_json_error( array( 'message' => 'محصول در سبد پیدا نشد.' ) );
	}

	WC()->cart->set_quantity( $cart_item_key, $quantity, true );
	WC()->cart->calculate_totals();

	ob_start();
	woocommerce_mini_cart();
	$mini_cart = ob_get_clean();

	$shipping_target    = 3000000;
	$shipping_current   = (float) WC()->cart->get_subtotal();
	$shipping_remaining = max( 0, $shipping_target - $shipping_current );
	$shipping_percent   = min( 100, ( $shipping_current / $shipping_target ) * 100 );

	wp_send_json_success(
		array(
			'mini_cart'           => $mini_cart,
			'cart_count'          => WC()->cart->get_cart_contents_count(),
			'cart_hash'           => WC()->cart->get_cart_hash(),
			'cart_subtotal'       => $shipping_current,
			'cart_subtotal_html'  => wc_price( $shipping_current ),
			'shipping_remaining'  => $shipping_remaining,
			'shipping_percent'    => $shipping_percent,
			'shipping_is_free'    => $shipping_remaining <= 0,
		)
	);
}
add_action( 'wp_ajax_baji_update_mini_cart_quantity', 'baji_update_mini_cart_quantity_ajax' );
add_action( 'wp_ajax_nopriv_baji_update_mini_cart_quantity', 'baji_update_mini_cart_quantity_ajax' );



/** Secure SMS relay fallback for IPPanel network failures. */
require_once BAJISTYLE_DIR . '/inc/sms-proxy.php';


/**
 * When free shipping is available for a package, hide every paid/other method.
 * This keeps Checkout simple and prevents customers from selecting a paid option
 * after qualifying for free shipping.
 */
function baji_only_free_shipping_when_available( $rates, $package ) {
	if ( empty( $rates ) || ! is_array( $rates ) ) {
		return $rates;
	}

	$free_rates = array();

	foreach ( $rates as $rate_id => $rate ) {
		if ( is_object( $rate ) && isset( $rate->method_id ) && 'free_shipping' === $rate->method_id ) {
			$free_rates[ $rate_id ] = $rate;
		}
	}

	return ! empty( $free_rates ) ? $free_rates : $rates;
}
add_filter( 'woocommerce_package_rates', 'baji_only_free_shipping_when_available', 100, 2 );











/**
 * BAJI login OTP: keep resend countdown at 120 seconds.
 */
function baji_login_otp_timer_120( $content ) {
	if ( is_page( 31 ) ) {
		$content = str_replace( 'startTimer(15);', 'startTimer(120);', $content );
	}
	return $content;
}
add_filter( 'the_content', 'baji_login_otp_timer_120', 99 );


/**
 * One-time LiteSpeed purge after changing the OTP countdown to 120 seconds.
 */
function baji_purge_litespeed_after_otp_timer_120() {
	$key = 'baji_lscache_purge_otp_timer_120_v1';
	if ( 'done' === get_option( $key ) ) {
		return;
	}
	if ( has_action( 'litespeed_purge_all' ) || defined( 'LSCWP_V' ) ) {
		do_action( 'litespeed_purge_all' );
		update_option( $key, 'done', false );
	}
}
add_action( 'init', 'baji_purge_litespeed_after_otp_timer_120', 99 );


/**
 * BAJI account orders: replace WooCommerce email verification prompt
 * with the verified/mobile-first contact channel used by the store.
 */
function baji_remove_account_email_verification_prompt() {
	if ( ! function_exists( 'wc_get_container' ) ) {
		return;
	}

	$controller_class = 'Automattic\\WooCommerce\\Internal\\CustomerEmailVerification\\VerificationController';

	if ( ! class_exists( $controller_class ) ) {
		return;
	}

	try {
		$controller = wc_get_container()->get( $controller_class );
		remove_action( 'woocommerce_before_account_orders', array( $controller, 'render_prompt' ) );
	} catch ( Throwable $e ) {
		return;
	}
}
add_action( 'wp_loaded', 'baji_remove_account_email_verification_prompt', 20 );

function baji_account_orders_mobile_card() {
	if ( ! is_user_logged_in() ) {
		return;
	}

	$user = wp_get_current_user();
	$phone = (string) get_user_meta( $user->ID, 'billing_phone', true );

	if ( '' === $phone && preg_match( '/^09\\d{9}$/', (string) $user->user_login ) ) {
		$phone = (string) $user->user_login;
	}

	$phone_display = $phone ?: 'شماره موبایل ثبت نشده';
	$edit_url = wc_get_endpoint_url( 'edit-address', 'billing', wc_get_page_permalink( 'myaccount' ) );
	?>
	<section class="baji-orders-mobile-card" aria-label="شماره موبایل حساب">
		<div class="baji-orders-mobile-card__icon">
			<i class="fa-solid fa-mobile-screen-button"></i>
		</div>
		<div class="baji-orders-mobile-card__copy">
			<small>راه ارتباطی باجی با شما</small>
			<strong>شماره موبایل حساب</strong>
			<p>پیامک‌های وضعیت سفارش و اطلاع‌رسانی‌های مهم باجی به این شماره ارسال می‌شود.</p>
		</div>
		<div class="baji-orders-mobile-card__phone">
			<span dir="ltr"><?php echo esc_html( $phone_display ); ?></span>
			<a href="<?php echo esc_url( $edit_url ); ?>">
				<i class="fa-solid fa-pen"></i>
				ویرایش
			</a>
		</div>
	</section>
	<?php
}
add_action( 'woocommerce_before_account_orders', 'baji_account_orders_mobile_card', 5 );


/**
 * BAJI account: email is optional. When left blank, keep the current
 * WordPress email internally so WooCommerce does not reject the form.
 */
function baji_optional_account_email_prepare_post() {
	if ( ! is_user_logged_in() || empty( $_POST['save_account_details'] ) ) {
		return;
	}

	if ( isset( $_POST['account_email'] ) && '' === trim( (string) wp_unslash( $_POST['account_email'] ) ) ) {
		$user = wp_get_current_user();
		$_POST['account_email'] = (string) $user->user_email;
	}
}
add_action( 'wp_loaded', 'baji_optional_account_email_prepare_post', 5 );

function baji_optional_account_email_required_fields( $fields ) {
	unset( $fields['account_email'] );
	return $fields;
}
add_filter( 'woocommerce_save_account_details_required_fields', 'baji_optional_account_email_required_fields', 20 );


/**
 * One-time LiteSpeed purge for BAJI mobile menu 1.0.43.
 */
function baji_purge_litespeed_mobile_menu_1043() {
	$key = 'baji_lscache_purge_mobile_menu_1043';
	if ( 'done' === get_option( $key ) ) {
		return;
	}

	if ( has_action( 'litespeed_purge_all' ) || defined( 'LSCWP_V' ) ) {
		do_action( 'litespeed_purge_all' );
		update_option( $key, 'done', false );
	}
}
add_action( 'init', 'baji_purge_litespeed_mobile_menu_1043', 99 );


/**
 * One-time LiteSpeed purge for BAJI mobile menu readability 1.0.44.
 */
function baji_purge_litespeed_mobile_menu_1044() {
	$key = 'baji_lscache_purge_mobile_menu_1044';
	if ( 'done' === get_option( $key ) ) {
		return;
	}
	if ( has_action( 'litespeed_purge_all' ) || defined( 'LSCWP_V' ) ) {
		do_action( 'litespeed_purge_all' );
		update_option( $key, 'done', false );
	}
}
add_action( 'init', 'baji_purge_litespeed_mobile_menu_1044', 99 );


/**
 * One-time LiteSpeed purge after BAJI UI 1.0.44 changes.
 */
function baji_purge_litespeed_ui_1044() {
	$key = 'baji_lscache_purge_ui_1044';
	if ( 'done' === get_option( $key ) ) {
		return;
	}
	if ( has_action( 'litespeed_purge_all' ) || defined( 'LSCWP_V' ) ) {
		do_action( 'litespeed_purge_all' );
		update_option( $key, 'done', false );
	}
}
add_action( 'init', 'baji_purge_litespeed_ui_1044', 99 );

/**
 * One-time LiteSpeed purge after product installment options update.
 */
function baji_purge_litespeed_installment_options_1055() {
    $key = 'baji_lscache_purge_installment_options_1055';
    if ( 'done' === get_option( $key ) ) {
        return;
    }
    if ( has_action( 'litespeed_purge_all' ) || defined( 'LSCWP_V' ) ) {
        do_action( 'litespeed_purge_all' );
        update_option( $key, 'done', false );
    }
}
add_action( 'init', 'baji_purge_litespeed_installment_options_1055', 99 );


/**
 * One-time LiteSpeed purge after related-product card alignment update.
 */
function baji_purge_litespeed_related_cards_1056() {
    $key = 'baji_lscache_purge_related_cards_1056';
    if ( 'done' === get_option( $key ) ) {
        return;
    }
    if ( has_action( 'litespeed_purge_all' ) || defined( 'LSCWP_V' ) ) {
        do_action( 'litespeed_purge_all' );
        update_option( $key, 'done', false );
    }
}
add_action( 'init', 'baji_purge_litespeed_related_cards_1056', 99 );


/**
 * One-time LiteSpeed purge after related-product regular-price styling update.
 */
function baji_purge_litespeed_related_price_1057() {
    $key = 'baji_lscache_purge_related_price_1057';
    if ( 'done' === get_option( $key ) ) {
        return;
    }
    if ( has_action( 'litespeed_purge_all' ) || defined( 'LSCWP_V' ) ) {
        do_action( 'litespeed_purge_all' );
        update_option( $key, 'done', false );
    }
}
add_action( 'init', 'baji_purge_litespeed_related_price_1057', 99 );


/**
 * BAJI short product links for Bale channel attribution.
 *
 * Example: /b/3642 -> product permalink with Bale UTM parameters.
 */
function baji_register_bale_short_product_link() {
	add_rewrite_rule( '^b/([0-9]+)/?$', 'index.php?baji_bale_product=$matches[1]', 'top' );
}
add_action( 'init', 'baji_register_bale_short_product_link', 5 );

function baji_bale_short_link_query_vars( $vars ) {
	$vars[] = 'baji_bale_product';
	return $vars;
}
add_filter( 'query_vars', 'baji_bale_short_link_query_vars' );

function baji_handle_bale_short_product_link() {
	$product_id = absint( get_query_var( 'baji_bale_product' ) );
	if ( ! $product_id ) {
		return;
	}

	$product = get_post( $product_id );
	if ( ! $product || 'product' !== $product->post_type || 'publish' !== $product->post_status ) {
		status_header( 404 );
		nocache_headers();
		exit;
	}

	$target = add_query_arg(
		array(
			'utm_source'   => 'bale',
			'utm_medium'   => 'social',
			'utm_campaign' => 'product_' . $product_id,
			'utm_content'  => 'bajistyle_channel',
		),
		get_permalink( $product_id )
	);

	wp_safe_redirect( $target, 302, 'BAJI Bale' );
	exit;
}
add_action( 'template_redirect', 'baji_handle_bale_short_product_link', 1 );

function baji_flush_bale_short_link_rewrite_once() {
	$key = 'baji_bale_short_link_rewrite_v1';
	if ( 'done' === get_option( $key ) ) {
		return;
	}

	baji_register_bale_short_product_link();
	flush_rewrite_rules( false );
	update_option( $key, 'done', false );
}
add_action( 'init', 'baji_flush_bale_short_link_rewrite_once', 99 );

// BAJI pre-order checkout contact capture, distinct from Woo order SMS.
require_once BAJISTYLE_DIR . '/inc/checkout-lead-capture.php';

// Optional Jalali birthday and consent-gated birthday SMS data.
require_once BAJISTYLE_DIR . '/inc/birthday-fields.php';
// Restrict birthday coupons to the original customer's checkout mobile.
require_once BAJISTYLE_DIR . '/inc/birthday-coupon.php';

// Optional, explicit marketing SMS preference.
require_once BAJISTYLE_DIR . '/inc/sms-marketing-optin.php';

// Validate and persist phone in Digikala's separate AJAX quick-checkout path.
require_once BAJISTYLE_DIR . '/inc/bwdk-mobile-guard.php';


/**
 * One-time LiteSpeed purge to release the cached homepage asset reference
 * after fixing the category product cards' purchase-button alignment.
 */
function baji_purge_category_product_card_alignment_1063() {
	$key = 'baji_lscache_purge_category_cta_1063';
	if ( 'done' === get_option( $key ) ) {
		return;
	}
	if ( has_action( 'litespeed_purge_all' ) || defined( 'LSCWP_V' ) ) {
		do_action( 'litespeed_purge_all' );
		update_option( $key, 'done', false );
	}
}
add_action( 'init', 'baji_purge_category_product_card_alignment_1063', 99 );


/**
 * One-time LiteSpeed purge after BAJI sale-slider card alignment update.
 */
function baji_purge_sale_card_alignment_1064() {
	$key = 'baji_lscache_purge_sale_cta_1064';
	if ( 'done' === get_option( $key ) ) {
		return;
	}
	if ( has_action( 'litespeed_purge_all' ) || defined( 'LSCWP_V' ) ) {
		do_action( 'litespeed_purge_all' );
		update_option( $key, 'done', false );
	}
}
add_action( 'init', 'baji_purge_sale_card_alignment_1064', 99 );


/** Force one fresh asset URL after the sale-card CSS finished deploying. */
function baji_purge_sale_card_alignment_1065() {
	$key = 'baji_lscache_purge_sale_cta_1065';
	if ( 'done' === get_option( $key ) ) return;
	if ( has_action( 'litespeed_purge_all' ) || defined( 'LSCWP_V' ) ) {
		do_action( 'litespeed_purge_all' );
		update_option( $key, 'done', false );
	}
}
add_action( 'init', 'baji_purge_sale_card_alignment_1065', 100 );


/** Final cache-bust after all sale-card alignment files are fully deployed. */
function baji_purge_sale_card_alignment_1066() {
	$key = 'baji_lscache_purge_sale_cta_1066';
	if ( 'done' === get_option( $key ) ) return;
	if ( has_action( 'litespeed_purge_all' ) || defined( 'LSCWP_V' ) ) {
		do_action( 'litespeed_purge_all' );
		update_option( $key, 'done', false );
	}
}
add_action( 'init', 'baji_purge_sale_card_alignment_1066', 101 );


/**
 * Force-refresh homepage product-card CSS after sale CTA alignment.
 */
function baji_lscache_purge_sale_cta_1067() {
	$key = 'baji_lscache_purge_sale_cta_1067';
	if ( 'done' === get_option( $key ) ) {
		return;
	}
	if ( has_action( 'litespeed_purge_all' ) || defined( 'LSCWP_V' ) ) {
		do_action( 'litespeed_purge_all' );
		update_option( $key, 'done', false );
	}
}
add_action( 'init', 'baji_lscache_purge_sale_cta_1067', 999 );


/**
 * Canonicalize the obsolete WooCommerce-style wishlist endpoint to the
 * custom BAJI account tab. This also repairs old cached/bookmarked links.
 */
function baji_redirect_legacy_wishlist_account_url() {
	if ( is_admin() ) {
		return;
	}
	$request_uri = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
	$path = wp_parse_url( $request_uri, PHP_URL_PATH );
	if ( '/my-account/wishlist/' !== trailingslashit( (string) $path ) ) {
		return;
	}
	$target = add_query_arg( 'tab', 'wishlist', wc_get_page_permalink( 'myaccount' ) );
	wp_safe_redirect( $target, 301, 'BAJI Wishlist Canonical' );
	exit;
}
add_action( 'template_redirect', 'baji_redirect_legacy_wishlist_account_url', 0 );

/**
 * One-time LiteSpeed purge after fixing cached wishlist URLs in the header
 * and mobile bottom navigation.
 */
function baji_lscache_purge_wishlist_route_1068() {
	$key = 'baji_lscache_purge_wishlist_route_1068';
	if ( 'done' === get_option( $key ) ) {
		return;
	}
	if ( has_action( 'litespeed_purge_all' ) || defined( 'LSCWP_V' ) ) {
		do_action( 'litespeed_purge_all' );
		update_option( $key, 'done', false );
	}
}
add_action( 'init', 'baji_lscache_purge_wishlist_route_1068', 999 );


/**
 * One-time LiteSpeed purge after best-sellers card alignment update.
 */
function baji_lscache_purge_best_sellers_cta_1069() {
	$key = 'baji_lscache_purge_best_sellers_cta_1069';
	if ( 'done' === get_option( $key ) ) {
		return;
	}
	if ( has_action( 'litespeed_purge_all' ) || defined( 'LSCWP_V' ) ) {
		do_action( 'litespeed_purge_all' );
		update_option( $key, 'done', false );
	}
}
add_action( 'init', 'baji_lscache_purge_best_sellers_cta_1069', 999 );


/**
 * One-time LiteSpeed purge after fixing remaining homepage card alignment
 * and JavaScript fallback wishlist routes.
 */
function baji_lscache_purge_audit_fixes_1070() {
	$key = 'baji_lscache_purge_audit_fixes_1070';
	if ( 'done' === get_option( $key ) ) {
		return;
	}
	if ( has_action( 'litespeed_purge_all' ) || defined( 'LSCWP_V' ) ) {
		do_action( 'litespeed_purge_all' );
		update_option( $key, 'done', false );
	}
}
add_action( 'init', 'baji_lscache_purge_audit_fixes_1070', 999 );


/**
 * Keep old/public BAJI links from landing on a 404 page.
 */
function baji_fix_known_legacy_routes_1071() {
	if ( is_admin() ) {
		return;
	}

	$request_uri = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
	$path = trailingslashit( (string) wp_parse_url( $request_uri, PHP_URL_PATH ) );

	if ( '/contact-us/' === $path ) {
		wp_safe_redirect( home_url( '/contact/' ), 301, 'BAJI Contact Canonical' );
		exit;
	}

	if ( '/my-account/address/' === $path && function_exists( 'wc_get_page_permalink' ) ) {
		$target = add_query_arg( 'tab', 'address', wc_get_page_permalink( 'myaccount' ) );
		wp_safe_redirect( $target, 301, 'BAJI Account Address Canonical' );
		exit;
	}
}
add_action( 'template_redirect', 'baji_fix_known_legacy_routes_1071', 0 );

/**
 * One-time cache purge after route repair and mobile-menu readability update.
 */
function baji_lscache_purge_route_repair_1071() {
	$key = 'baji_lscache_purge_route_repair_1071';
	if ( 'done' === get_option( $key ) ) {
		return;
	}

	if ( has_action( 'litespeed_purge_all' ) || defined( 'LSCWP_V' ) ) {
		do_action( 'litespeed_purge_all' );
		update_option( $key, 'done', false );
	}
}
add_action( 'init', 'baji_lscache_purge_route_repair_1071', 1001 );


/**
 * One-time full cache purge after the mobile navigation/site repair audit.
 */
function baji_purge_litespeed_site_repair_1072() {
	$key = 'baji_lscache_purge_site_repair_1072';
	if ( 'done' === get_option( $key ) ) {
		return;
	}
	if ( has_action( 'litespeed_purge_all' ) || defined( 'LSCWP_V' ) ) {
		do_action( 'litespeed_purge_all' );
		update_option( $key, 'done', false );
	}
}
add_action( 'init', 'baji_purge_litespeed_site_repair_1072', 100 );


/**
 * One-time LiteSpeed purge after removing product stories from the homepage.
 */
function baji_purge_litespeed_product_stories_removed_1073() {
	$key = 'baji_lscache_purge_product_stories_removed_1073';
	if ( 'done' === get_option( $key ) ) {
		return;
	}
	if ( has_action( 'litespeed_purge_all' ) || defined( 'LSCWP_V' ) ) {
		do_action( 'litespeed_purge_all' );
		update_option( $key, 'done', false );
	}
}
add_action( 'init', 'baji_purge_litespeed_product_stories_removed_1073', 1002 );


/**
 * One-time manual LiteSpeed purge requested on 2026-10-03.
 */
function baji_manual_litespeed_purge_20261003_0232() {
	$key = 'baji_manual_litespeed_purge_20261003_0232_done';
	if ( 'done' === get_option( $key ) ) {
		return;
	}
	if ( has_action( 'litespeed_purge_all' ) || defined( 'LSCWP_V' ) ) {
		do_action( 'litespeed_purge_all' );
		update_option( $key, 'done', false );
	}
}
add_action( 'init', 'baji_manual_litespeed_purge_20261003_0232', 2000 );


/**
 * One-time LiteSpeed purge after removing the homepage brand story banner.
 */
function baji_purge_litespeed_brand_story_removed_1074() {
	$key = 'baji_lscache_purge_brand_story_removed_1074';
	if ( 'done' === get_option( $key ) ) {
		return;
	}
	if ( has_action( 'litespeed_purge_all' ) || defined( 'LSCWP_V' ) ) {
		do_action( 'litespeed_purge_all' );
		update_option( $key, 'done', false );
	}
}
add_action( 'init', 'baji_purge_litespeed_brand_story_removed_1074', 2001 );


/**
 * Return the verified mobile number attached to a BAJI customer account.
 *
 * BAJI uses mobile OTP login, so matching a guest order by billing phone lets
 * the same customer see orders placed before/without an attached WP user ID.
 */
function baji_get_account_mobile( $user_id = 0 ) {
	$user_id = $user_id ? absint( $user_id ) : get_current_user_id();
	if ( ! $user_id ) {
		return '';
	}

	$user  = get_userdata( $user_id );
	$phone = (string) get_user_meta( $user_id, 'billing_phone', true );

	if ( function_exists( 'baji_checkout_normalize_mobile' ) ) {
		$phone = baji_checkout_normalize_mobile( $phone );
	}

	if ( '' === $phone && $user && preg_match( '/^09\\d{9}$/', (string) $user->user_login ) ) {
		$phone = (string) $user->user_login;
	}

	return $phone;
}

/**
 * Get every order that belongs to the customer, including older guest orders
 * made with the same verified mobile number.
 */
function baji_get_customer_visible_orders( $user_id = 0, $limit = -1 ) {
	if ( ! function_exists( 'wc_get_orders' ) ) {
		return array();
	}

	$user_id = $user_id ? absint( $user_id ) : get_current_user_id();
	if ( ! $user_id ) {
		return array();
	}

	$orders_by_id = array();

	$owned_orders = wc_get_orders(
		array(
			'customer_id' => $user_id,
			'limit'       => -1,
			'orderby'     => 'date',
			'order'       => 'DESC',
			'return'      => 'objects',
		)
	);

	foreach ( $owned_orders as $order ) {
		$orders_by_id[ $order->get_id() ] = $order;
	}

	$phone = baji_get_account_mobile( $user_id );
	if ( $phone ) {
		$local = substr( $phone, 1 );
		$phone_candidates = array_unique(
			array(
				$phone,
				$local,
				'+98' . $local,
				'98' . $local,
				'0098' . $local,
			)
		);

		foreach ( $phone_candidates as $candidate ) {
			$phone_orders = wc_get_orders(
				array(
					'billing_phone' => $candidate,
					'limit'         => -1,
					'orderby'       => 'date',
					'order'         => 'DESC',
					'return'        => 'objects',
				)
			);

			foreach ( $phone_orders as $order ) {
				$orders_by_id[ $order->get_id() ] = $order;
			}
		}
	}

	$orders = array_values( $orders_by_id );
	usort(
		$orders,
		static function( $a, $b ) {
			$a_date = $a->get_date_created();
			$b_date = $b->get_date_created();
			$a_ts   = $a_date ? $a_date->getTimestamp() : 0;
			$b_ts   = $b_date ? $b_date->getTimestamp() : 0;
			return $b_ts <=> $a_ts;
		}
	);

	if ( -1 !== (int) $limit ) {
		$orders = array_slice( $orders, 0, max( 0, (int) $limit ) );
	}

	return $orders;
}

/** Check whether the signed-in BAJI customer can see an order. */
function baji_customer_can_view_order( $order, $user_id = 0 ) {
	if ( ! $order || ! is_a( $order, 'WC_Order' ) ) {
		return false;
	}

	$user_id = $user_id ? absint( $user_id ) : get_current_user_id();
	if ( ! $user_id ) {
		return false;
	}

	if ( (int) $order->get_user_id() === $user_id ) {
		return true;
	}

	$account_phone = baji_get_account_mobile( $user_id );
	$order_phone   = (string) $order->get_billing_phone();

	if ( function_exists( 'baji_checkout_normalize_mobile' ) ) {
		$order_phone = baji_checkout_normalize_mobile( $order_phone );
	}

	return $account_phone && $order_phone && hash_equals( $account_phone, $order_phone );
}


/** One-time LiteSpeed purge after BAJI homepage section heading refresh. */
function baji_purge_litespeed_section_headings_20261023() {
	$key = 'baji_purge_litespeed_section_headings_20261023_done';
	if ( 'done' === get_option( $key ) ) {
		return;
	}
	do_action( 'litespeed_purge_all' );
	update_option( $key, 'done', false );
}
add_action( 'init', 'baji_purge_litespeed_section_headings_20261023', 2500 );


/** Hide the Hat category card from the homepage category showcase. */
function baji_hide_hat_home_category() {
	if ( ! is_front_page() ) {
		return;
	}
	echo '<style id="baji-hide-hat-home-category">body.home a.baji-category-card[href*="/product-category/hat/"]{display:none!important;visibility:hidden!important;height:0!important;min-height:0!important;margin:0!important;padding:0!important;border:0!important;overflow:hidden!important}</style>';
}
add_action( 'wp_head', 'baji_hide_hat_home_category', 99 );
