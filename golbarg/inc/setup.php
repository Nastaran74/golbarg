<?php
/**
 * Theme supports, menus and image sizes.
 *
 * @package Golbarg
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', 'golbarg_setup' );

function golbarg_setup() {
	load_theme_textdomain( 'golbarg', GOLBARG_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 220,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// WooCommerce.
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 600,
			'single_image_width'    => 900,
			'product_grid'          => array(
				'default_columns' => 4,
				'min_columns'     => 2,
				'max_columns'     => 4,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'golbarg' ),
			'footer'  => __( 'Footer menu', 'golbarg' ),
		)
	);

	add_image_size( 'golbarg-card', 640, 800, true );   // 4:5 product / post cards.
	add_image_size( 'golbarg-round', 320, 320, true );  // Category circles.
}

/**
 * The layout is designed right-to-left. A Persian site without the fa_IR
 * language pack would still render left-to-right, so force RTL for fa_* locales.
 */
add_action( 'after_setup_theme', 'golbarg_force_rtl', 1 );

function golbarg_force_rtl() {
	global $wp_locale;

	$force = apply_filters( 'golbarg_force_rtl', 0 === strpos( determine_locale(), 'fa' ) );

	if ( $force && $wp_locale instanceof WP_Locale ) {
		$wp_locale->text_direction = 'rtl';
	}
}

add_action( 'widgets_init', 'golbarg_widgets' );

function golbarg_widgets() {
	register_sidebar(
		array(
			'name'          => __( 'Shop filters', 'golbarg' ),
			'id'            => 'shop-filters',
			'before_widget' => '<section id="%1$s" class="widget %2$s mb-8">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="mb-3 text-sm font-bold text-ink">',
			'after_title'   => '</h3>',
		)
	);
}

/**
 * Cleaner excerpts for cards.
 */
add_filter(
	'excerpt_length',
	static function () {
		return 22;
	}
);
add_filter(
	'excerpt_more',
	static function () {
		return '…';
	}
);
