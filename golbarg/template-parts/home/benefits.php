<?php
/**
 * Benefits strip under the hero.
 *
 * @package Golbarg
 */

defined( 'ABSPATH' ) || exit;

$golbarg_benefits = apply_filters(
	'golbarg_benefits',
	array(
		array( 'shield', __( 'ضمانت اصالت', 'golbarg' ), __( 'مستقیم از نمایندگی‌ها', 'golbarg' ) ),
		array( 'truck', __( 'ارسال سریع', 'golbarg' ), __( 'تهران: همان روز', 'golbarg' ) ),
		array( 'leaf', __( 'انتخاب آگاهانه', 'golbarg' ), __( 'ترکیبات شفاف هر محصول', 'golbarg' ) ),
		array( 'gift', __( 'بسته‌بندی هدیه', 'golbarg' ), __( 'رایگان برای همه‌ی سفارش‌ها', 'golbarg' ) ),
	)
);
?>
<section class="container-x">
	<ul class="reveal grid grid-cols-2 gap-4 rounded-blob bg-white p-6 shadow-card lg:grid-cols-4 lg:p-8">
		<?php foreach ( $golbarg_benefits as $golbarg_item ) : ?>
			<li class="flex items-center gap-4">
				<span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-powder text-primary-deep">
					<?php golbarg_icon( $golbarg_item[0], 'h-6 w-6' ); ?>
				</span>
				<span>
					<span class="block text-sm font-bold"><?php echo esc_html( $golbarg_item[1] ); ?></span>
					<span class="block text-xs text-muted"><?php echo esc_html( $golbarg_item[2] ); ?></span>
				</span>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
