<?php
/**
 * Skin-type quiz. Logic lives in assets/js/main.js, products come from
 * the REST endpoint in inc/skin-finder.php.
 *
 * @package Golbarg
 */

defined( 'ABSPATH' ) || exit;

$golbarg_questions = golbarg_skin_questions();
$golbarg_types     = golbarg_skin_types();
?>
<section id="skin-finder" class="container-x scroll-mt-28 py-24">
	<div class="reveal relative grid overflow-hidden rounded-blob bg-ink text-cream lg:grid-cols-5">
		<div class="pointer-events-none absolute -bottom-24 -left-24 h-80 w-80 rounded-full bg-primary/40 blur-3xl" aria-hidden="true"></div>

		<div class="relative p-8 sm:p-12 lg:col-span-2">
			<span class="chip mb-5 bg-white/10 text-blush"><?php esc_html_e( 'تست ۳۰ ثانیه‌ای', 'golbarg' ); ?></span>
			<h2 class="mb-4 text-3xl leading-snug font-black text-white sm:text-4xl"><?php esc_html_e( 'پوستت چی لازم داره؟', 'golbarg' ); ?></h2>
			<p class="leading-8 text-cream/70"><?php esc_html_e( 'به سه سؤال کوتاه جواب بده تا نوع پوستت رو بشناسیم و محصولات مناسبت رو پیشنهاد بدیم.', 'golbarg' ); ?></p>
			<div class="mt-8 h-1.5 overflow-hidden rounded-full bg-white/10">
				<div class="h-full w-0 rounded-full bg-gradient-to-l from-blush to-primary transition-all duration-500" data-quiz-progress></div>
			</div>
		</div>

		<div
			class="relative bg-white/5 p-8 sm:p-12 lg:col-span-3"
			data-quiz
			data-questions="<?php echo esc_attr( wp_json_encode( $golbarg_questions ) ); ?>"
			data-types="<?php echo esc_attr( wp_json_encode( $golbarg_types ) ); ?>"
			aria-live="polite"
		>
			<?php // Question view, filled by JS. ?>
			<div data-quiz-step>
				<p class="mb-2 text-sm text-blush" data-quiz-count></p>
				<h3 class="mb-6 text-xl font-bold text-white" data-quiz-question></h3>
				<div class="grid gap-3 sm:grid-cols-2" data-quiz-answers></div>
			</div>

			<?php // Result view. ?>
			<div class="hidden" data-quiz-result>
				<div class="mb-6 flex items-center gap-4">
					<span class="grid h-16 w-16 place-items-center rounded-2xl bg-white/10 text-3xl" data-result-emoji></span>
					<div>
						<p class="text-sm text-blush"><?php esc_html_e( 'نوع پوست تو:', 'golbarg' ); ?></p>
						<p class="text-2xl font-black text-white" data-result-label></p>
					</div>
				</div>
				<p class="mb-8 leading-8 text-cream/80" data-result-text></p>
				<div class="grid grid-cols-2 gap-3 sm:grid-cols-4" data-result-products></div>
				<button type="button" class="mt-8 text-sm text-blush underline underline-offset-4" data-quiz-restart><?php esc_html_e( 'دوباره تست بده', 'golbarg' ); ?></button>
			</div>

			<noscript><p class="text-cream/70"><?php esc_html_e( 'برای استفاده از تست، جاوااسکریپت مرورگر را فعال کنید.', 'golbarg' ); ?></p></noscript>
		</div>
	</div>
</section>
