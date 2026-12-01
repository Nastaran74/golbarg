<?php
/**
 * WooCommerce integration.
 *
 * The theme re-arranges WooCommerce output with hooks instead of copying
 * template files, so WooCommerce updates never leave outdated templates behind.
 *
 * @package Golbarg
 */

defined( 'ABSPATH' ) || exit;

/* -------------------------------------------------------------------------
 * Page wrappers
 * ---------------------------------------------------------------------- */

remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );

add_action( 'woocommerce_before_main_content', 'golbarg_wc_wrapper_open', 10 );
add_action( 'woocommerce_after_main_content', 'golbarg_wc_wrapper_close', 10 );

function golbarg_wc_wrapper_open() {
	echo '<main id="main" class="container-x pt-8 pb-20">';
	woocommerce_breadcrumb();
}

function golbarg_wc_wrapper_close() {
	echo '</main>';
}

add_filter(
	'woocommerce_breadcrumb_defaults',
	static function ( $defaults ) {
		$defaults['wrap_before'] = '<nav class="mb-8 flex flex-wrap items-center gap-2 text-xs text-muted" aria-label="breadcrumb">';
		$defaults['wrap_after']  = '</nav>';
		$defaults['delimiter']   = '<span class="text-blush" aria-hidden="true">/</span>';
		return $defaults;
	}
);

/* -------------------------------------------------------------------------
 * Shop archive header + layout
 * ---------------------------------------------------------------------- */

add_filter( 'woocommerce_show_page_title', '__return_false' );
remove_action( 'woocommerce_archive_description', 'woocommerce_taxonomy_archive_description', 10 );
remove_action( 'woocommerce_archive_description', 'woocommerce_product_archive_description', 10 );

add_action( 'woocommerce_archive_description', 'golbarg_archive_header', 5 );

function golbarg_archive_header() {
	$description = is_product_taxonomy() ? term_description() : '';
	?>
	<header class="relative mb-10 overflow-hidden rounded-blob bg-powder px-8 py-12 sm:px-14">
		<div class="absolute -top-16 -left-10 h-56 w-56 rounded-full bg-blush/60 blur-3xl" aria-hidden="true"></div>
		<p class="section-kicker relative"><?php esc_html_e( 'فروشگاه گلبرگ', 'golbarg' ); ?></p>
		<h1 class="relative text-3xl font-black sm:text-5xl"><?php woocommerce_page_title(); ?></h1>
		<?php if ( $description ) : ?>
			<div class="relative mt-4 max-w-2xl leading-8 text-ink/75"><?php echo wp_kses_post( $description ); ?></div>
		<?php endif; ?>
	</header>
	<?php
}

add_action( 'woocommerce_before_shop_loop', 'golbarg_toolbar_open', 15 );
add_action( 'woocommerce_before_shop_loop', 'golbarg_toolbar_close', 35 );

function golbarg_toolbar_open() {
	echo '<div class="mb-8 flex flex-wrap items-center justify-between gap-4">';
}

function golbarg_toolbar_close() {
	echo '</div>';
}

add_filter(
	'loop_shop_columns',
	static function () {
		return 4;
	}
);
add_filter(
	'loop_shop_per_page',
	static function () {
		return 12;
	}
);

/* -------------------------------------------------------------------------
 * Product card
 * ---------------------------------------------------------------------- */

remove_action( 'woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open', 10 );
remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_product_link_close', 5 );
remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10 );
remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10 );
remove_action( 'woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10 );

add_action( 'woocommerce_before_shop_loop_item_title', 'golbarg_loop_media', 10 );
add_action( 'woocommerce_shop_loop_item_title', 'golbarg_loop_title', 10 );

add_filter(
	'woocommerce_post_class',
	static function ( $classes ) {
		if ( ! is_product() || wc_get_loop_prop( 'name' ) ) {
			$classes[] = 'group flex flex-col rounded-3xl bg-white p-3 shadow-card transition duration-300 hover:-translate-y-1 hover:shadow-soft';
		}
		return $classes;
	}
);

/**
 * Card image: first gallery image fades in on hover, plus a discount badge.
 */
function golbarg_loop_media() {
	global $product;

	$gallery = $product->get_gallery_image_ids();
	$hover   = $gallery ? wp_get_attachment_image( $gallery[0], 'golbarg-card', false, array( 'class' => 'absolute inset-0 h-full w-full object-cover opacity-0 transition duration-500 group-hover:opacity-100' ) ) : '';
	?>
	<a href="<?php the_permalink(); ?>" class="relative mb-4 block aspect-[4/5] overflow-hidden rounded-2xl bg-cream-deep">
		<?php
		echo $product->get_image( 'golbarg-card', array( 'class' => 'h-full w-full object-cover transition duration-700 group-hover:scale-105' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
		echo $hover; // phpcs:ignore WordPress.Security.EscapeOutput
		golbarg_sale_badge( $product );
		if ( ! $product->is_in_stock() ) {
			echo '<span class="absolute inset-x-3 bottom-3 rounded-full bg-white/90 py-1.5 text-center text-xs font-bold text-muted">' . esc_html__( 'ناموجود', 'golbarg' ) . '</span>';
		}
		/**
		 * Extra actions on the card image (wishlist, quick view...).
		 */
		do_action( 'golbarg_product_card_media', $product );
		?>
	</a>
	<?php
}

function golbarg_loop_title() {
	global $product;

	$terms = get_the_terms( $product->get_id(), 'product_cat' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		printf( '<span class="mb-1 px-1 text-[11px] text-muted">%s</span>', esc_html( $terms[0]->name ) );
	}
	printf(
		'<h3 class="mb-2 line-clamp-2 px-1 text-sm font-bold leading-6"><a href="%1$s" class="hover:text-primary-deep">%2$s</a></h3>',
		esc_url( get_permalink() ),
		esc_html( get_the_title() )
	);
}

/**
 * Percentage badge, e.g. "٪۲۰-".
 *
 * @param WC_Product $product Product.
 */
function golbarg_sale_badge( $product ) {
	if ( ! $product->is_on_sale() ) {
		return;
	}

	$percent = 0;
	if ( $product->is_type( 'variable' ) ) {
		foreach ( $product->get_children() as $child_id ) {
			$child = wc_get_product( $child_id );
			if ( $child && $child->get_regular_price() && $child->get_sale_price() ) {
				$percent = max( $percent, golbarg_percent_off( $child->get_regular_price(), $child->get_sale_price() ) );
			}
		}
	} elseif ( $product->get_regular_price() && $product->get_sale_price() ) {
		$percent = golbarg_percent_off( $product->get_regular_price(), $product->get_sale_price() );
	}

	$label = $percent ? '٪' . number_format_i18n( $percent ) . '-' : __( 'حراج', 'golbarg' );

	printf( '<span class="absolute top-3 right-3 rounded-full bg-primary px-3 py-1 text-xs font-bold text-white shadow-soft">%s</span>', esc_html( $label ) );
}

function golbarg_percent_off( $regular, $sale ) {
	return (int) round( ( (float) $regular - (float) $sale ) / (float) $regular * 100 );
}

add_filter(
	'woocommerce_loop_add_to_cart_args',
	static function ( $args ) {
		$args['class'] .= ' mt-auto w-full';
		return $args;
	}
);

/* -------------------------------------------------------------------------
 * Single product
 * ---------------------------------------------------------------------- */

remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10 );
add_action( 'woocommerce_single_product_summary', 'golbarg_single_badges', 4 );
add_action( 'woocommerce_single_product_summary', 'golbarg_trust_row', 35 );

function golbarg_single_badges() {
	global $product;

	echo '<div class="mb-4 flex flex-wrap gap-2">';
	if ( $product->is_on_sale() ) {
		echo '<span class="chip">' . esc_html__( 'تخفیف ویژه', 'golbarg' ) . '</span>';
	}
	foreach ( golbarg_skin_types() as $key => $type ) {
		if ( has_term( 'skin-' . $key, 'product_tag', $product->get_id() ) ) {
			printf( '<span class="chip bg-cream-deep text-ink">%s %s</span>', esc_html( $type['emoji'] ), esc_html( $type['label'] ) );
		}
	}
	echo '</div>';
}

function golbarg_trust_row() {
	$items = apply_filters(
		'golbarg_trust_items',
		array(
			array( 'shield', __( 'ضمانت اصالت کالا', 'golbarg' ) ),
			array( 'truck', __( 'ارسال سریع', 'golbarg' ) ),
			array( 'sparkle', __( 'مشاوره‌ی رایگان پوست', 'golbarg' ) ),
		)
	);

	echo '<ul class="my-6 grid grid-cols-3 gap-3">';
	foreach ( $items as $item ) {
		echo '<li class="flex flex-col items-center gap-2 rounded-2xl bg-white p-4 text-center text-xs font-semibold shadow-card">';
		golbarg_icon( $item[0], 'h-6 w-6 text-primary' );
		echo esc_html( $item[1] ) . '</li>';
	}
	echo '</ul>';
}

add_filter(
	'woocommerce_output_related_products_args',
	static function ( $args ) {
		$args['posts_per_page'] = 4;
		$args['columns']        = 4;
		return $args;
	}
);

/* -------------------------------------------------------------------------
 * Live cart count in the header
 * ---------------------------------------------------------------------- */

add_filter( 'woocommerce_add_to_cart_fragments', 'golbarg_cart_fragment' );

function golbarg_cart_fragment( $fragments ) {
	ob_start();
	golbarg_cart_count();
	$fragments['span.gb-cart-count'] = ob_get_clean();
	return $fragments;
}
