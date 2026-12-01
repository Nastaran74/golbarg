<?php
/**
 * Golbarg theme bootstrap.
 *
 * Keep this file small: every feature lives in its own file under /inc.
 *
 * @package Golbarg
 */

defined( 'ABSPATH' ) || exit;

define( 'GOLBARG_VERSION', '1.0.0' );
define( 'GOLBARG_DIR', get_template_directory() );
define( 'GOLBARG_URI', get_template_directory_uri() );

$golbarg_includes = array(
	'inc/setup.php',
	'inc/template-tags.php',
	'inc/enqueue.php',
	'inc/customizer.php',
	'inc/skin-finder.php',
);

if ( class_exists( 'WooCommerce' ) ) {
	$golbarg_includes[] = 'inc/woocommerce.php';
	$golbarg_includes[] = 'inc/swatches.php';
}

/**
 * Filter the list of files the theme loads, so a child theme can add or drop features.
 */
$golbarg_includes = apply_filters( 'golbarg_includes', $golbarg_includes );

foreach ( $golbarg_includes as $golbarg_file ) {
	require_once GOLBARG_DIR . '/' . $golbarg_file;
}
