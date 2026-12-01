<?php
/**
 * Latest blog posts ("journal").
 *
 * @package Golbarg
 */

defined( 'ABSPATH' ) || exit;

$golbarg_posts = new WP_Query(
	array(
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

if ( ! $golbarg_posts->have_posts() ) {
	return;
}

$golbarg_blog = get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : '';
?>
<section class="container-x py-24">
	<?php golbarg_section_heading( __( 'مجله‌ی گلبرگ', 'golbarg' ), __( 'یاد بگیر، بعد انتخاب کن', 'golbarg' ), $golbarg_blog, __( 'همه‌ی مقاله‌ها', 'golbarg' ) ); ?>

	<div class="grid gap-6 md:grid-cols-3">
		<?php
		while ( $golbarg_posts->have_posts() ) {
			$golbarg_posts->the_post();
			get_template_part( 'template-parts/content/card' );
		}
		wp_reset_postdata();
		?>
	</div>
</section>
