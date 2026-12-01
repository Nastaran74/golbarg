<?php
/**
 * Post card used on the homepage and in archives.
 *
 * @package Golbarg
 */

defined( 'ABSPATH' ) || exit;
?>
<article <?php post_class( 'reveal group overflow-hidden rounded-3xl bg-white shadow-card transition hover:-translate-y-1 hover:shadow-soft' ); ?>>
	<a href="<?php the_permalink(); ?>" class="block aspect-[4/3] overflow-hidden bg-powder">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'golbarg-card', array( 'class' => 'h-full w-full object-cover transition duration-700 group-hover:scale-105' ) ); ?>
		<?php else : ?>
			<span class="grid h-full place-items-center text-5xl text-blush" aria-hidden="true">✿</span>
		<?php endif; ?>
	</a>
	<div class="p-6">
		<?php golbarg_post_meta(); ?>
		<h3 class="mt-3 mb-3 text-lg leading-8 font-bold">
			<a href="<?php the_permalink(); ?>" class="hover:text-primary-deep"><?php the_title(); ?></a>
		</h3>
		<p class="line-clamp-2 text-sm leading-7 text-muted"><?php echo esc_html( get_the_excerpt() ); ?></p>
	</div>
</article>
