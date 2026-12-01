<?php
/**
 * Customizer: brand color, announcement bar, hero and social links.
 *
 * @package Golbarg
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default values in one place, so templates and the Customizer agree.
 */
function golbarg_defaults() {
	return apply_filters(
		'golbarg_defaults',
		array(
			'primary_color' => '#c77d8a',
			'announcement'  => __( 'ارسال رایگان برای خریدهای بالای ۱ میلیون تومان ✨', 'golbarg' ),
			'hero_kicker'   => __( 'کالکشن جدید زمستان', 'golbarg' ),
			'hero_title'    => __( 'زیبایی تو، به لطافت یک گلبرگ', 'golbarg' ),
			'hero_text'     => __( 'محصولات اصل مراقبت پوست و آرایشی، انتخاب‌شده برای نوع پوست تو. با مشاوره‌ی رایگان و ارسال سریع.', 'golbarg' ),
			'hero_btn_text' => __( 'مشاهده‌ی محصولات', 'golbarg' ),
			'hero_btn_url'  => '',
			'hero_image'    => 0,
			'instagram'     => '',
			'phone'         => '',
		)
	);
}

/**
 * Read one theme option with its default.
 *
 * @param string $key Option key without prefix.
 * @return mixed
 */
function golbarg_option( $key ) {
	$defaults = golbarg_defaults();
	return get_theme_mod( 'golbarg_' . $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

add_action( 'customize_register', 'golbarg_customize_register' );

function golbarg_customize_register( WP_Customize_Manager $wp_customize ) {
	$d = golbarg_defaults();

	$wp_customize->add_panel(
		'golbarg',
		array(
			'title'    => __( 'تنظیمات گلبرگ', 'golbarg' ),
			'priority' => 30,
		)
	);

	// Brand.
	$wp_customize->add_section( 'golbarg_brand', array( 'title' => __( 'رنگ و نوار اعلان', 'golbarg' ), 'panel' => 'golbarg' ) );

	$wp_customize->add_setting( 'golbarg_primary_color', array( 'default' => $d['primary_color'], 'sanitize_callback' => 'sanitize_hex_color' ) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'golbarg_primary_color', array( 'label' => __( 'رنگ اصلی', 'golbarg' ), 'section' => 'golbarg_brand' ) ) );

	golbarg_add_text( $wp_customize, 'announcement', __( 'متن نوار بالای سایت (خالی = مخفی)', 'golbarg' ), 'golbarg_brand' );

	// Hero.
	$wp_customize->add_section( 'golbarg_hero', array( 'title' => __( 'بخش اول صفحه‌ی اصلی', 'golbarg' ), 'panel' => 'golbarg' ) );

	golbarg_add_text( $wp_customize, 'hero_kicker', __( 'متن کوچک بالای تیتر', 'golbarg' ), 'golbarg_hero' );
	golbarg_add_text( $wp_customize, 'hero_title', __( 'تیتر', 'golbarg' ), 'golbarg_hero' );
	golbarg_add_text( $wp_customize, 'hero_text', __( 'توضیح', 'golbarg' ), 'golbarg_hero', 'textarea' );
	golbarg_add_text( $wp_customize, 'hero_btn_text', __( 'متن دکمه', 'golbarg' ), 'golbarg_hero' );

	$wp_customize->add_setting( 'golbarg_hero_btn_url', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( 'golbarg_hero_btn_url', array( 'label' => __( 'لینک دکمه (خالی = فروشگاه)', 'golbarg' ), 'section' => 'golbarg_hero', 'type' => 'url' ) );

	$wp_customize->add_setting( 'golbarg_hero_image', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'golbarg_hero_image',
			array(
				'label'     => __( 'تصویر (ترجیحاً PNG بدون پس‌زمینه)', 'golbarg' ),
				'section'   => 'golbarg_hero',
				'mime_type' => 'image',
			)
		)
	);

	// Social.
	$wp_customize->add_section( 'golbarg_social', array( 'title' => __( 'شبکه‌های اجتماعی و تماس', 'golbarg' ), 'panel' => 'golbarg' ) );

	$wp_customize->add_setting( 'golbarg_instagram', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( 'golbarg_instagram', array( 'label' => __( 'لینک اینستاگرام', 'golbarg' ), 'section' => 'golbarg_social', 'type' => 'url' ) );

	golbarg_add_text( $wp_customize, 'phone', __( 'شماره تماس', 'golbarg' ), 'golbarg_social' );
}

/**
 * Shortcut for a plain text setting + control.
 */
function golbarg_add_text( WP_Customize_Manager $wp_customize, $key, $label, $section, $type = 'text' ) {
	$d = golbarg_defaults();

	$wp_customize->add_setting(
		'golbarg_' . $key,
		array(
			'default'           => isset( $d[ $key ] ) ? $d[ $key ] : '',
			'sanitize_callback' => 'textarea' === $type ? 'sanitize_textarea_field' : 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'golbarg_' . $key,
		array(
			'label'   => $label,
			'section' => $section,
			'type'    => $type,
		)
	);
}

/**
 * Darken a hex color by a percentage (0–100).
 */
function golbarg_darken( $hex, $percent ) {
	$hex = ltrim( $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	$out = '#';
	foreach ( str_split( $hex, 2 ) as $channel ) {
		$value = (int) round( hexdec( $channel ) * ( 100 - $percent ) / 100 );
		$out  .= str_pad( dechex( max( 0, $value ) ), 2, '0', STR_PAD_LEFT );
	}
	return $out;
}

/**
 * Override the Tailwind color tokens when the brand color changes.
 * Tailwind v4 reads colors from CSS variables, so this re-themes every utility.
 */
add_action( 'wp_enqueue_scripts', 'golbarg_inline_colors', 20 );

function golbarg_inline_colors() {
	$primary = sanitize_hex_color( golbarg_option( 'primary_color' ) );
	if ( ! $primary || strtolower( $primary ) === golbarg_defaults()['primary_color'] ) {
		return;
	}
	wp_add_inline_style(
		'golbarg',
		sprintf( ':root{--color-primary:%1$s;--color-primary-deep:%2$s;}', $primary, golbarg_darken( $primary, 22 ) )
	);
}
