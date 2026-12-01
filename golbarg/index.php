<?php
/**
 * Fallback template: blog index, archives and search results.
 *
 * @package Golbarg
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( is_search() ) {
	/* translators: %s: search query */
	$golbarg_title = sprintf( __( 'نتایج جستجو برای «%s»', 'golbarg' ), get_search_query() );
} elseif ( is_archive() ) {
	$golbarg_title = wp_strip_all_tags( get_the_archive_title() );
} elseif ( is_home() && get_option( 'page_for_posts' ) ) {
	$golbarg_title = get_the_title( get_option( 'page_for_posts' ) );
} else {
	$golbarg_title = __( 'مجله‌ی گلبرگ', 'golbarg' );
}
?>
<main id="main" class="container-x pt-8 pb-20">
	<header class="relative mb-12 overflow-hidden rounded-blob bg-powder px-8 py-14 text-center sm:px-14">
		<div class="absolute -top-16 left-1/3 h-56 w-56 rounded-full bg-blush/60 blur-3xl" aria-hidden="true"></div>
		<h1 class="relative text-3xl font-black sm:text-5xl"><?php echo esc_html( $golbarg_title ); ?></h1>
		<?php if ( is_archive() && get_the_archive_description() ) : ?>
			<div class="relative mx-auto mt-4 max-w-2xl leading-8 text-ink/70"><?php echo wp_kses_post( get_the_archive_description() ); ?></div>
		<?php endif; ?>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
			<?php
			while ( have_posts() ) {
				the_post();
				get_template_part( 'template-parts/content/card' );
			}
			?>
		</div>

		<div class="mt-14 flex justify-center">
			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 1,
					'prev_text' => '→',
					'next_text' => '←',
					'class'     => 'gb-pagination',
				)
			);
			?>
		</div>
	<?php else : ?>
		<div class="mx-auto max-w-md rounded-3xl bg-white p-10 text-center shadow-card">
			<p class="mb-6 text-lg font-bold"><?php esc_html_e( 'چیزی پیدا نشد 🌸', 'golbarg' ); ?></p>
			<?php get_search_form(); ?>
		</div>
	<?php endif; ?>
</main>
<?php
get_footer();
