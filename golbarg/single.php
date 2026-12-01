<?php
/**
 * Single blog post.
 *
 * @package Golbarg
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<main id="main" class="pt-8 pb-20">
		<article <?php post_class(); ?>>
			<header class="container-x mb-10 max-w-3xl text-center">
				<?php
				$golbarg_cats = get_the_category();
				if ( $golbarg_cats ) {
					printf( '<a href="%s" class="chip mb-5">%s</a>', esc_url( get_category_link( $golbarg_cats[0] ) ), esc_html( $golbarg_cats[0]->name ) );
				}
				?>
				<h1 class="mb-5 text-3xl leading-tight font-black sm:text-5xl"><?php the_title(); ?></h1>
				<div class="flex justify-center"><?php golbarg_post_meta(); ?></div>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="container-x mb-12 max-w-5xl">
					<?php the_post_thumbnail( 'large', array( 'class' => 'aspect-[16/9] w-full rounded-blob object-cover shadow-soft' ) ); ?>
				</div>
			<?php endif; ?>

			<div class="container-x prose-golbarg max-w-3xl text-lg">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>

			<?php
			$golbarg_tags = get_the_tags();
			if ( $golbarg_tags ) :
				?>
				<div class="container-x mt-10 flex max-w-3xl flex-wrap gap-2">
					<?php foreach ( $golbarg_tags as $golbarg_tag ) : ?>
						<a class="chip bg-white" href="<?php echo esc_url( get_tag_link( $golbarg_tag ) ); ?>">#<?php echo esc_html( $golbarg_tag->name ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</article>

		<?php if ( comments_open() || get_comments_number() ) : ?>
			<div class="container-x mt-16 max-w-3xl"><?php comments_template(); ?></div>
		<?php endif; ?>
	</main>
	<?php
endwhile;

get_footer();
