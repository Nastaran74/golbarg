<?php
/**
 * Search form.
 *
 * @package Golbarg
 */

defined( 'ABSPATH' ) || exit;

$golbarg_search_id = 'gb-search-' . wp_unique_id();
?>
<form role="search" method="get" class="relative" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="sr-only" for="<?php echo esc_attr( $golbarg_search_id ); ?>"><?php esc_html_e( 'جستجو', 'golbarg' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $golbarg_search_id ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" class="rounded-full pr-12" placeholder="<?php esc_attr_e( 'جستجو…', 'golbarg' ); ?>">
	<button type="submit" class="absolute top-1/2 right-2 grid h-9 w-9 -translate-y-1/2 place-items-center rounded-full bg-primary text-white" aria-label="<?php esc_attr_e( 'جستجو', 'golbarg' ); ?>">
		<?php golbarg_icon( 'search', 'h-4 w-4' ); ?>
	</button>
</form>
