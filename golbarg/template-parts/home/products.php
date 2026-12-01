<?php
/**
 * Tabbed product grids: best sellers / newest / on sale.
 * Uses WooCommerce's own [products] shortcode, so caching and visibility rules apply.
 *
 * @package Golbarg
 */

defined( 'ABSPATH' ) || exit;

$golbarg_tabs = apply_filters(
	'golbarg_product_tabs',
	array(
		'best' => array( __( 'پرفروش‌ها', 'golbarg' ), '[products limit="8" columns="4" best_selling="true"]' ),
		'new'  => array( __( 'جدیدترین‌ها', 'golbarg' ), '[products limit="8" columns="4" orderby="date" order="DESC"]' ),
		'sale' => array( __( 'تخفیف‌دارها', 'golbarg' ), '[products limit="8" columns="4" on_sale="true"]' ),
	)
);
?>
<section class="bg-gradient-to-b from-transparent via-powder/50 to-transparent py-20">
	<div class="container-x" data-tabs>
		<div class="mb-10 flex flex-wrap items-end justify-between gap-6">
			<div>
				<p class="section-kicker"><?php esc_html_e( 'انتخاب‌های گلبرگ', 'golbarg' ); ?></p>
				<h2 class="section-title"><?php esc_html_e( 'محبوب‌ترین‌های این هفته', 'golbarg' ); ?></h2>
			</div>
			<div class="flex gap-1 rounded-full bg-white p-1.5 shadow-card" role="tablist">
				<?php $golbarg_first = true; ?>
				<?php foreach ( $golbarg_tabs as $golbarg_key => $golbarg_tab ) : ?>
					<button
						type="button"
						role="tab"
						id="tab-<?php echo esc_attr( $golbarg_key ); ?>"
						aria-controls="panel-<?php echo esc_attr( $golbarg_key ); ?>"
						aria-selected="<?php echo $golbarg_first ? 'true' : 'false'; ?>"
						class="rounded-full px-5 py-2 text-sm font-semibold text-muted transition aria-selected:bg-primary aria-selected:text-white"
					><?php echo esc_html( $golbarg_tab[0] ); ?></button>
					<?php $golbarg_first = false; ?>
				<?php endforeach; ?>
			</div>
		</div>

		<?php $golbarg_first = true; ?>
		<?php foreach ( $golbarg_tabs as $golbarg_key => $golbarg_tab ) : ?>
			<div id="panel-<?php echo esc_attr( $golbarg_key ); ?>" role="tabpanel" aria-labelledby="tab-<?php echo esc_attr( $golbarg_key ); ?>" <?php echo $golbarg_first ? '' : 'hidden'; ?>>
				<?php echo do_shortcode( $golbarg_tab[1] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
			<?php $golbarg_first = false; ?>
		<?php endforeach; ?>
	</div>
</section>
