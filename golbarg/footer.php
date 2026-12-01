<?php
/**
 * Site footer.
 *
 * @package Golbarg
 */

defined( 'ABSPATH' ) || exit;

$golbarg_instagram = golbarg_option( 'instagram' );
$golbarg_phone     = golbarg_option( 'phone' );
?>

<?php do_action( 'golbarg_before_footer' ); ?>

<footer class="relative mt-24 overflow-hidden rounded-t-[3rem] bg-ink text-cream/80">
	<div class="absolute -top-24 left-1/4 h-64 w-64 rounded-full bg-primary/30 blur-3xl" aria-hidden="true"></div>

	<div class="container-x relative grid gap-12 py-16 md:grid-cols-4">
		<div class="md:col-span-2">
			<p class="mb-4 text-2xl font-black text-white"><?php bloginfo( 'name' ); ?></p>
			<p class="max-w-sm text-sm leading-7"><?php bloginfo( 'description' ); ?></p>
			<div class="mt-6 flex gap-3">
				<?php if ( $golbarg_instagram ) : ?>
					<a href="<?php echo esc_url( $golbarg_instagram ); ?>" class="grid h-11 w-11 place-items-center rounded-full bg-white/10 hover:bg-primary" target="_blank" rel="noopener" aria-label="Instagram">
						<?php golbarg_icon( 'insta' ); ?>
					</a>
				<?php endif; ?>
				<?php if ( $golbarg_phone ) : ?>
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $golbarg_phone ) ); ?>" class="inline-flex h-11 items-center gap-2 rounded-full bg-white/10 px-5 text-sm hover:bg-primary">
						<?php golbarg_icon( 'phone', 'h-4 w-4' ); ?>
						<span dir="ltr"><?php echo esc_html( $golbarg_phone ); ?></span>
					</a>
				<?php endif; ?>
			</div>
		</div>

		<div>
			<p class="mb-4 font-bold text-white"><?php esc_html_e( 'دسترسی سریع', 'golbarg' ); ?></p>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'space-y-3 text-sm',
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
			?>
		</div>

		<div>
			<p class="mb-4 font-bold text-white"><?php esc_html_e( 'خیالت راحت', 'golbarg' ); ?></p>
			<ul class="space-y-3 text-sm">
				<li class="flex items-center gap-2"><?php golbarg_icon( 'shield', 'h-4 w-4 text-blush' ); ?><?php esc_html_e( 'ضمانت اصالت', 'golbarg' ); ?></li>
				<li class="flex items-center gap-2"><?php golbarg_icon( 'truck', 'h-4 w-4 text-blush' ); ?><?php esc_html_e( 'ارسال به سراسر ایران', 'golbarg' ); ?></li>
				<li class="flex items-center gap-2"><?php golbarg_icon( 'gift', 'h-4 w-4 text-blush' ); ?><?php esc_html_e( 'بسته‌بندی هدیه', 'golbarg' ); ?></li>
			</ul>
		</div>
	</div>

	<div class="border-t border-white/10">
		<p class="container-x py-6 text-center text-xs text-cream/50">
			<?php
			/* translators: 1: year, 2: site name */
			echo esc_html( sprintf( __( '© %1$s %2$s — تمام حقوق محفوظ است.', 'golbarg' ), date_i18n( 'Y' ), get_bloginfo( 'name' ) ) );
			?>
		</p>
	</div>
</footer>

<?php do_action( 'golbarg_after_footer' ); ?>
<?php wp_footer(); ?>
</body>
</html>
