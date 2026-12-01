<?php
/**
 * Homepage, built from sections in template-parts/home/.
 *
 * Add, remove or reorder sections with the `golbarg_home_sections` filter:
 *
 *     add_filter( 'golbarg_home_sections', function ( $s ) {
 *         unset( $s['journal'] );
 *         return $s;
 *     } );
 *
 * @package Golbarg
 */

defined( 'ABSPATH' ) || exit;

get_header();

$golbarg_sections = array(
	'hero'       => 'template-parts/home/hero',
	'benefits'   => 'template-parts/home/benefits',
	'categories' => 'template-parts/home/categories',
	'products'   => 'template-parts/home/products',
	'skin'       => 'template-parts/home/skin-finder',
	'promo'      => 'template-parts/home/promo',
	'journal'    => 'template-parts/home/journal',
);

if ( ! class_exists( 'WooCommerce' ) ) {
	unset( $golbarg_sections['categories'], $golbarg_sections['products'] );
}

$golbarg_sections = apply_filters( 'golbarg_home_sections', $golbarg_sections );
?>
<main id="main">
	<?php
	foreach ( $golbarg_sections as $golbarg_key => $golbarg_part ) {
		do_action( "golbarg_before_section_{$golbarg_key}" );
		get_template_part( $golbarg_part );
		do_action( "golbarg_after_section_{$golbarg_key}" );
	}
	?>
</main>
<?php
get_footer();
