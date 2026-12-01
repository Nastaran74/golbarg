<?php
/**
 * Small helpers used by templates.
 *
 * @package Golbarg
 */

defined( 'ABSPATH' ) || exit;

/**
 * Print an inline SVG icon.
 *
 * @param string $name  Icon key.
 * @param string $class Extra classes.
 */
function golbarg_icon( $name, $class = 'h-5 w-5' ) {
	$paths = array(
		'bag'     => '<path d="M6 7h12l-1 13H7L6 7Z"/><path d="M9 7a3 3 0 0 1 6 0"/>',
		'search'  => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'user'    => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
		'menu'    => '<path d="M4 7h16M4 12h16M4 17h10"/>',
		'close'   => '<path d="M6 6l12 12M18 6 6 18"/>',
		'arrow'   => '<path d="M19 12H5m6-6-6 6 6 6"/>',
		'heart'   => '<path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10Z"/>',
		'sparkle' => '<path d="M12 3v4m0 10v4M3 12h4m10 0h4M6 6l2.5 2.5m7 7L18 18M18 6l-2.5 2.5m-7 7L6 18"/>',
		'leaf'    => '<path d="M5 19c0-8 6-14 15-14 0 9-6 15-14 15"/><path d="M5 19 13 11"/>',
		'truck'   => '<path d="M3 6h11v10H3zM14 10h4l3 3v3h-7"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
		'shield'  => '<path d="M12 3 5 6v6c0 4.5 3 7.5 7 9 4-1.5 7-4.5 7-9V6l-7-3Z"/><path d="m9 12 2 2 4-4"/>',
		'gift'    => '<path d="M4 10h16v10H4zM3 7h18v3H3zM12 7v13"/><path d="M12 7c-2-3-5-3-5-1s3 1 5 1c2 0 5 1 5-1s-3-2-5 1"/>',
		'insta'   => '<rect x="4" y="4" width="16" height="16" rx="5"/><circle cx="12" cy="12" r="3.5"/><circle cx="17" cy="7" r=".8" fill="currentColor"/>',
		'phone'   => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a1 1 0 0 1-1 1A16 16 0 0 1 4 5a1 1 0 0 1 1-1Z"/>',
	);

	$paths = apply_filters( 'golbarg_icons', $paths );

	if ( empty( $paths[ $name ] ) ) {
		return;
	}

	printf(
		'<svg class="%1$s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%2$s</svg>',
		esc_attr( $class ),
		$paths[ $name ] // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG markup above.
	);
}

/**
 * Current cart count, wrapped so WooCommerce fragments can replace it.
 */
function golbarg_cart_count() {
	$count = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;

	printf(
		'<span class="gb-cart-count absolute -top-1 -left-1 grid h-5 min-w-5 place-items-center rounded-full bg-primary px-1 text-[10px] font-bold text-white %1$s">%2$s</span>',
		$count ? '' : 'hidden',
		esc_html( number_format_i18n( $count ) )
	);
}

/**
 * Section heading used across the homepage.
 */
function golbarg_section_heading( $kicker, $title, $link = '', $link_text = '' ) {
	?>
	<div class="mb-10 flex flex-wrap items-end justify-between gap-4">
		<div>
			<p class="section-kicker"><?php echo esc_html( $kicker ); ?></p>
			<h2 class="section-title"><?php echo esc_html( $title ); ?></h2>
		</div>
		<?php if ( $link ) : ?>
			<a href="<?php echo esc_url( $link ); ?>" class="group inline-flex items-center gap-2 text-sm font-bold text-primary-deep">
				<?php echo esc_html( $link_text ); ?>
				<?php golbarg_icon( 'arrow', 'h-4 w-4 transition group-hover:-translate-x-1' ); ?>
			</a>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Fallback for the primary menu when none is assigned.
 */
function golbarg_menu_fallback() {
	$items = array(
		home_url( '/' ) => __( 'خانه', 'golbarg' ),
	);
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		$items[ wc_get_page_permalink( 'shop' ) ] = __( 'فروشگاه', 'golbarg' );
	}
	$items[ home_url( '/#skin-finder' ) ] = __( 'نوع پوست من', 'golbarg' );

	echo '<ul class="flex flex-col gap-1 lg:flex-row lg:gap-8">';
	foreach ( $items as $url => $label ) {
		printf( '<li><a class="block py-2 text-sm font-semibold hover:text-primary" href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}

/**
 * Utility classes on menu links (wp_nav_menu has no argument for this).
 */
add_filter(
	'nav_menu_link_attributes',
	static function ( $atts, $item, $args ) {
		$map = array(
			'primary' => 'block py-2 text-sm font-semibold hover:text-primary',
			'footer'  => 'hover:text-white',
		);
		if ( isset( $args->theme_location, $map[ $args->theme_location ] ) ) {
			$atts['class'] = trim( ( isset( $atts['class'] ) ? $atts['class'] : '' ) . ' ' . $map[ $args->theme_location ] );
		}
		return $atts;
	},
	10,
	3
);

/**
 * Post meta line: date and reading time.
 */
function golbarg_post_meta() {
	// str_word_count() only counts Latin letters, so split on whitespace for Persian.
	$words   = count( preg_split( '/\s+/u', trim( wp_strip_all_tags( get_the_content() ) ), -1, PREG_SPLIT_NO_EMPTY ) );
	$minutes = max( 1, (int) ceil( $words / 200 ) );
	printf(
		'<p class="flex items-center gap-3 text-xs text-muted"><time datetime="%1$s">%2$s</time><span aria-hidden="true">•</span><span>%3$s</span></p>',
		esc_attr( get_the_date( 'c' ) ),
		esc_html( get_the_date() ),
		/* translators: %s: minutes */
		esc_html( sprintf( __( '%s دقیقه مطالعه', 'golbarg' ), number_format_i18n( $minutes ) ) )
	);
}
