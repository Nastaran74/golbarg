<?php
/**
 * Two promo banners.
 *
 * @package Golbarg
 */

defined( 'ABSPATH' ) || exit;

$golbarg_shop = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );

$golbarg_promos = apply_filters(
	'golbarg_promos',
	array(
		array(
			'kicker' => __( 'فقط این هفته', 'golbarg' ),
			'title'  => __( 'تا ۴۰٪ تخفیف روی مراقبت پوست', 'golbarg' ),
			'url'    => $golbarg_shop,
			'class'  => 'bg-gradient-to-br from-primary to-primary-deep text-white',
			'mark'   => '٪',
		),
		array(
			'kicker' => __( 'هدیه‌ی خاص', 'golbarg' ),
			'title'  => __( 'باکس‌های هدیه‌ی آماده برای عزیزانت', 'golbarg' ),
			'url'    => $golbarg_shop,
			'class'  => 'bg-cream-deep text-ink',
			'mark'   => '✿',
		),
	)
);
?>
<section class="container-x grid gap-6 md:grid-cols-2">
	<?php foreach ( $golbarg_promos as $golbarg_promo ) : ?>
		<a href="<?php echo esc_url( $golbarg_promo['url'] ); ?>" class="reveal group relative flex min-h-64 flex-col justify-end overflow-hidden rounded-blob p-10 <?php echo esc_attr( $golbarg_promo['class'] ); ?>">
			<span class="pointer-events-none absolute -top-10 -left-6 text-[12rem] leading-none font-black opacity-10 transition duration-700 group-hover:rotate-12" aria-hidden="true"><?php echo esc_html( $golbarg_promo['mark'] ); ?></span>
			<span class="mb-2 text-sm font-semibold opacity-80"><?php echo esc_html( $golbarg_promo['kicker'] ); ?></span>
			<span class="mb-6 max-w-xs text-2xl leading-snug font-black sm:text-3xl"><?php echo esc_html( $golbarg_promo['title'] ); ?></span>
			<span class="inline-flex items-center gap-2 text-sm font-bold">
				<?php esc_html_e( 'مشاهده', 'golbarg' ); ?>
				<?php golbarg_icon( 'arrow', 'h-4 w-4 transition group-hover:-translate-x-1' ); ?>
			</span>
		</a>
	<?php endforeach; ?>
</section>
