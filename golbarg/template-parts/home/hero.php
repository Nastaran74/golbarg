<?php
/**
 * Homepage hero.
 *
 * @package Golbarg
 */

defined( 'ABSPATH' ) || exit;

$golbarg_btn_url = golbarg_option( 'hero_btn_url' );
if ( ! $golbarg_btn_url && function_exists( 'wc_get_page_permalink' ) ) {
	$golbarg_btn_url = wc_get_page_permalink( 'shop' );
}
$golbarg_image = (int) golbarg_option( 'hero_image' );
?>
<section class="relative overflow-hidden">
	<?php // Soft background blobs. ?>
	<div class="pointer-events-none absolute -top-40 -right-32 h-[32rem] w-[32rem] rounded-full bg-powder blur-3xl" aria-hidden="true"></div>
	<div class="pointer-events-none absolute top-40 -left-40 h-96 w-96 rounded-full bg-cream-deep blur-3xl" aria-hidden="true"></div>

	<div class="container-x relative grid items-center gap-12 pt-10 pb-20 lg:grid-cols-2 lg:pt-16 lg:pb-28">
		<div class="reveal">
			<span class="chip mb-6">
				<?php golbarg_icon( 'sparkle', 'h-3.5 w-3.5' ); ?>
				<?php echo esc_html( golbarg_option( 'hero_kicker' ) ); ?>
			</span>
			<h1 class="mb-6 text-4xl leading-[1.35] font-black tracking-tight sm:text-5xl lg:text-6xl">
				<?php echo esc_html( golbarg_option( 'hero_title' ) ); ?>
				<span class="shimmer-text mt-2 block"><?php esc_html_e( 'درخشان و طبیعی', 'golbarg' ); ?></span>
			</h1>
			<p class="mb-9 max-w-lg text-base leading-8 text-ink/70 sm:text-lg">
				<?php echo esc_html( golbarg_option( 'hero_text' ) ); ?>
			</p>
			<div class="flex flex-wrap gap-3">
				<?php if ( $golbarg_btn_url ) : ?>
					<a href="<?php echo esc_url( $golbarg_btn_url ); ?>" class="btn">
						<?php echo esc_html( golbarg_option( 'hero_btn_text' ) ); ?>
						<?php golbarg_icon( 'arrow', 'h-4 w-4' ); ?>
					</a>
				<?php endif; ?>
				<a href="#skin-finder" class="btn-ghost"><?php esc_html_e( 'نوع پوستم چیه؟', 'golbarg' ); ?></a>
			</div>

			<dl class="mt-12 grid max-w-md grid-cols-3 gap-6">
				<?php
				$golbarg_stats = apply_filters(
					'golbarg_hero_stats',
					array(
						array( '+۱۲۰۰', __( 'محصول اصل', 'golbarg' ) ),
						array( '۴.۹', __( 'رضایت مشتری', 'golbarg' ) ),
						array( '+۸۰', __( 'برند معتبر', 'golbarg' ) ),
					)
				);
				foreach ( $golbarg_stats as $golbarg_stat ) :
					?>
					<div>
						<dt class="sr-only"><?php echo esc_html( $golbarg_stat[1] ); ?></dt>
						<dd class="text-2xl font-black text-primary-deep"><?php echo esc_html( $golbarg_stat[0] ); ?></dd>
						<dd class="text-xs text-muted"><?php echo esc_html( $golbarg_stat[1] ); ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>
		</div>

		<div class="reveal relative mx-auto aspect-square w-full max-w-lg">
			<?php // Arch frame. ?>
			<div class="absolute inset-x-8 top-0 bottom-0 overflow-hidden rounded-t-full bg-gradient-to-b from-blush via-powder to-cream-deep shadow-soft">
				<?php if ( $golbarg_image ) : ?>
					<?php echo wp_get_attachment_image( $golbarg_image, 'large', false, array( 'class' => 'absolute inset-0 h-full w-full object-cover', 'fetchpriority' => 'high' ) ); ?>
				<?php else : ?>
					<?php // Illustrated fallback: bottles drawn with CSS. ?>
					<div class="absolute inset-x-0 bottom-10 flex items-end justify-center gap-4" aria-hidden="true">
						<div class="h-44 w-20 rounded-t-3xl rounded-b-2xl bg-white/80 shadow-card">
							<div class="mx-auto -mt-6 h-8 w-10 rounded-t-xl bg-primary-deep"></div>
							<div class="mx-3 mt-10 h-12 rounded-xl bg-powder"></div>
						</div>
						<div class="h-64 w-24 rounded-t-[3rem] rounded-b-2xl bg-gradient-to-b from-white to-cream shadow-card">
							<div class="mx-auto -mt-10 h-12 w-6 rounded-t-lg bg-gold"></div>
							<div class="mx-4 mt-16 h-16 rounded-xl border border-primary/30"></div>
						</div>
						<div class="h-32 w-28 rounded-[2rem] bg-white/90 shadow-card">
							<div class="mx-auto -mt-4 h-6 w-24 rounded-full bg-primary"></div>
						</div>
					</div>
				<?php endif; ?>
			</div>

			<?php // Floating glass cards. ?>
			<div class="absolute top-16 -right-2 animate-float rounded-2xl bg-white/70 px-4 py-3 shadow-card backdrop-blur-md sm:-right-6">
				<p class="text-xs text-muted"><?php esc_html_e( 'ضمانت', 'golbarg' ); ?></p>
				<p class="text-sm font-black text-primary-deep"><?php esc_html_e( '۱۰۰٪ اصل', 'golbarg' ); ?></p>
			</div>
			<a href="#skin-finder" class="absolute bottom-16 -left-2 flex animate-float items-center gap-3 rounded-2xl bg-white/80 px-4 py-3 shadow-card backdrop-blur-md [animation-delay:-3s] sm:-left-6">
				<span class="grid h-9 w-9 place-items-center rounded-full bg-powder text-lg">🌸</span>
				<span>
					<span class="block text-xs text-muted"><?php esc_html_e( 'تست ۳۰ ثانیه‌ای', 'golbarg' ); ?></span>
					<span class="block text-sm font-bold"><?php esc_html_e( 'روتین مخصوص پوستت', 'golbarg' ); ?></span>
				</span>
			</a>
			<span class="absolute top-0 left-14 text-3xl text-gold" aria-hidden="true">✦</span>
			<span class="absolute right-16 bottom-4 text-xl text-primary" aria-hidden="true">✦</span>
		</div>
	</div>
</section>
