<?php
/**
 * Not found.
 *
 * @package Golbarg
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="container-x grid min-h-[60vh] place-items-center py-20 text-center">
	<div>
		<p class="shimmer-text mb-2 text-8xl font-black sm:text-9xl">۴۰۴</p>
		<h1 class="mb-4 text-2xl font-black"><?php esc_html_e( 'این گلبرگ گم شده!', 'golbarg' ); ?></h1>
		<p class="mb-8 text-muted"><?php esc_html_e( 'صفحه‌ای که دنبالش بودی پیدا نشد. شاید بخوای جستجو کنی:', 'golbarg' ); ?></p>
		<div class="mx-auto mb-8 max-w-md"><?php get_search_form(); ?></div>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn"><?php esc_html_e( 'برگرد به خانه', 'golbarg' ); ?></a>
	</div>
</main>
<?php
get_footer();
