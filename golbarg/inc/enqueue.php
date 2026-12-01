<?php
/**
 * Styles and scripts.
 *
 * @package Golbarg
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', 'golbarg_assets' );

function golbarg_assets() {
	$css = '/assets/dist/main.css';
	$js  = '/assets/js/main.js';

	// filemtime() busts the browser cache on every rebuild.
	wp_enqueue_style(
		'golbarg',
		GOLBARG_URI . $css,
		array(),
		file_exists( GOLBARG_DIR . $css ) ? filemtime( GOLBARG_DIR . $css ) : GOLBARG_VERSION
	);

	wp_enqueue_script(
		'golbarg',
		GOLBARG_URI . $js,
		array(),
		file_exists( GOLBARG_DIR . $js ) ? filemtime( GOLBARG_DIR . $js ) : GOLBARG_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_localize_script(
		'golbarg',
		'golbargData',
		array(
			// Full endpoint URL: works with pretty and plain (?rest_route=) permalinks.
			'skinUrl' => esc_url_raw( rest_url( 'golbarg/v1/skin-finder' ) ),
			'i18n'    => array(
				'loading' => __( 'در حال پیدا کردن بهترین‌ها…', 'golbarg' ),
				'empty'   => __( 'فعلاً محصولی برای این نوع پوست ثبت نشده.', 'golbarg' ),
				'error'   => __( 'مشکلی پیش آمد، دوباره تلاش کنید.', 'golbarg' ),
			),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}

/**
 * Preload the font so text does not flash.
 */
add_action(
	'wp_head',
	static function () {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( GOLBARG_URI . '/assets/fonts/Vazirmatn-Variable.woff2' )
		);
	},
	1
);

/**
 * WooCommerce ships its own layout CSS; the theme styles everything itself.
 */
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );
