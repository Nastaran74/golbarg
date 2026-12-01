<?php
/**
 * Top-level product categories as round tiles.
 *
 * @package Golbarg
 */

defined( 'ABSPATH' ) || exit;

$golbarg_terms = get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'parent'     => 0,
		'hide_empty' => true,
		'number'     => 6,
		'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		'orderby'    => 'menu_order',
	)
);

if ( empty( $golbarg_terms ) || is_wp_error( $golbarg_terms ) ) {
	return;
}
?>
<section class="container-x py-24">
	<?php golbarg_section_heading( __( 'دسته‌بندی‌ها', 'golbarg' ), __( 'از کجا شروع کنیم؟', 'golbarg' ), wc_get_page_permalink( 'shop' ), __( 'همه‌ی محصولات', 'golbarg' ) ); ?>

	<ul class="reveal grid grid-cols-3 gap-6 sm:grid-cols-6">
		<?php foreach ( $golbarg_terms as $golbarg_term ) : ?>
			<?php $golbarg_thumb = (int) get_term_meta( $golbarg_term->term_id, 'thumbnail_id', true ); ?>
			<li>
				<a href="<?php echo esc_url( get_term_link( $golbarg_term ) ); ?>" class="group flex flex-col items-center gap-3 text-center">
					<span class="relative grid aspect-square w-full place-items-center overflow-hidden rounded-full bg-gradient-to-br from-powder to-cream-deep ring-4 ring-white transition duration-300 group-hover:ring-blush">
						<?php if ( $golbarg_thumb ) : ?>
							<?php echo wp_get_attachment_image( $golbarg_thumb, 'golbarg-round', false, array( 'class' => 'h-full w-full object-cover transition duration-500 group-hover:scale-110' ) ); ?>
						<?php else : ?>
							<span class="text-3xl font-black text-primary/60"><?php echo esc_html( mb_substr( $golbarg_term->name, 0, 1 ) ); ?></span>
						<?php endif; ?>
					</span>
					<span class="text-sm font-bold group-hover:text-primary-deep"><?php echo esc_html( $golbarg_term->name ); ?></span>
					<span class="-mt-2 text-[11px] text-muted">
						<?php
						/* translators: %s: product count */
						echo esc_html( sprintf( __( '%s محصول', 'golbarg' ), number_format_i18n( $golbarg_term->count ) ) );
						?>
					</span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
