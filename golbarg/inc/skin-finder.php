<?php
/**
 * Skin-type finder: a short quiz on the homepage + a REST endpoint
 * that returns products tagged for the resulting skin type.
 *
 * Tag products with product tags named skin-dry, skin-oily, skin-combination,
 * skin-sensitive or skin-normal to make them appear in the results.
 *
 * @package Golbarg
 */

defined( 'ABSPATH' ) || exit;

/**
 * Skin types shown as quiz results.
 */
function golbarg_skin_types() {
	return apply_filters(
		'golbarg_skin_types',
		array(
			'dry'         => array(
				'label' => __( 'پوست خشک', 'golbarg' ),
				'text'  => __( 'پوستت آب‌رسانی عمیق و چربی سالم می‌خواد. دنبال هیالورونیک اسید و سرامید باش.', 'golbarg' ),
				'emoji' => '🌵',
			),
			'oily'        => array(
				'label' => __( 'پوست چرب', 'golbarg' ),
				'text'  => __( 'آبرسان‌های سبک و ژلی و شوینده‌ی ملایم با نیاسینامید بهترین دوستاتن.', 'golbarg' ),
				'emoji' => '💧',
			),
			'combination' => array(
				'label' => __( 'پوست مختلط', 'golbarg' ),
				'text'  => __( 'ناحیه‌ی T چرب، گونه‌ها خشک. یه روتین متعادل با محصولات سبک لازم داری.', 'golbarg' ),
				'emoji' => '🌗',
			),
			'sensitive'   => array(
				'label' => __( 'پوست حساس', 'golbarg' ),
				'text'  => __( 'محصولات بدون عطر و الکل، با سنتلا و پانتنول انتخاب کن.', 'golbarg' ),
				'emoji' => '🌸',
			),
			'normal'      => array(
				'label' => __( 'پوست نرمال', 'golbarg' ),
				'text'  => __( 'خوش‌شانسی! روی محافظت (ضدآفتاب) و آنتی‌اکسیدان‌ها تمرکز کن.', 'golbarg' ),
				'emoji' => '✨',
			),
		)
	);
}

/**
 * Quiz questions. Each answer adds one point to a skin type.
 */
function golbarg_skin_questions() {
	return apply_filters(
		'golbarg_skin_questions',
		array(
			array(
				'q'       => __( 'چند ساعت بعد از شستن صورت، پوستت چه حسی داره؟', 'golbarg' ),
				'answers' => array(
					array( __( 'کشیده و خشک', 'golbarg' ), 'dry' ),
					array( __( 'براق و چرب', 'golbarg' ), 'oily' ),
					array( __( 'فقط پیشونی و بینی براقه', 'golbarg' ), 'combination' ),
					array( __( 'راحت و معمولی', 'golbarg' ), 'normal' ),
				),
			),
			array(
				'q'       => __( 'با یه محصول جدید معمولاً چی می‌شی؟', 'golbarg' ),
				'answers' => array(
					array( __( 'قرمز می‌شم یا می‌سوزه', 'golbarg' ), 'sensitive' ),
					array( __( 'جوش می‌زنم', 'golbarg' ), 'oily' ),
					array( __( 'پوسته پوسته می‌شم', 'golbarg' ), 'dry' ),
					array( __( 'مشکلی ندارم', 'golbarg' ), 'normal' ),
				),
			),
			array(
				'q'       => __( 'منافذ پوستت چطوره؟', 'golbarg' ),
				'answers' => array(
					array( __( 'تقریباً دیده نمی‌شن', 'golbarg' ), 'dry' ),
					array( __( 'همه‌جا بازن', 'golbarg' ), 'oily' ),
					array( __( 'فقط وسط صورت بازن', 'golbarg' ), 'combination' ),
					array( __( 'گاهی قرمزی دورشون هست', 'golbarg' ), 'sensitive' ),
				),
			),
		)
	);
}

add_action( 'rest_api_init', 'golbarg_skin_routes' );

function golbarg_skin_routes() {
	register_rest_route(
		'golbarg/v1',
		'/skin-finder',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'golbarg_skin_products',
			'permission_callback' => '__return_true', // Public catalog data only.
			'args'                => array(
				'type' => array(
					'required'          => true,
					'type'              => 'string',
					'enum'              => array_keys( golbarg_skin_types() ),
					'sanitize_callback' => 'sanitize_key',
				),
			),
		)
	);
}

/**
 * GET /wp-json/golbarg/v1/skin-finder?type=dry
 */
function golbarg_skin_products( WP_REST_Request $request ) {
	$type      = $request->get_param( 'type' );
	$cache_key = 'golbarg_skin_' . $type;
	$cached    = get_transient( $cache_key );

	if ( false !== $cached ) {
		return rest_ensure_response( $cached );
	}

	$items = array();

	if ( function_exists( 'wc_get_products' ) ) {
		$products = wc_get_products(
			array(
				'status'     => 'publish',
				'limit'      => apply_filters( 'golbarg_skin_limit', 4 ),
				'tag'        => array( 'skin-' . $type ),
				'orderby'    => 'popularity',
				'visibility' => 'catalog',
			)
		);

		foreach ( $products as $product ) {
			$items[] = array(
				'id'    => $product->get_id(),
				'name'  => $product->get_name(),
				'url'   => $product->get_permalink(),
				'price' => wp_kses_post( $product->get_price_html() ),
				'image' => wp_get_attachment_image_url( $product->get_image_id(), 'golbarg-card' ) ?: wc_placeholder_img_src( 'golbarg-card' ),
			);
		}
	}

	set_transient( $cache_key, $items, HOUR_IN_SECONDS );

	return rest_ensure_response( $items );
}

/**
 * Clear cached results whenever a product changes.
 */
add_action( 'save_post_product', 'golbarg_flush_skin_cache' );

function golbarg_flush_skin_cache() {
	foreach ( array_keys( golbarg_skin_types() ) as $type ) {
		delete_transient( 'golbarg_skin_' . $type );
	}
}
