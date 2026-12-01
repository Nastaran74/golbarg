<?php
/**
 * Comments.
 *
 * @package Golbarg
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="rounded-3xl bg-white p-6 shadow-card sm:p-10">
	<?php if ( have_comments() ) : ?>
		<h2 class="mb-6 text-xl font-black">
			<?php
			/* translators: %s: comment count */
			echo esc_html( sprintf( __( '%s دیدگاه', 'golbarg' ), number_format_i18n( get_comments_number() ) ) );
			?>
		</h2>
		<ol class="mb-10 space-y-6">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'avatar_size' => 44,
					'short_ping'  => true,
				)
			);
			?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'class_submit'       => 'btn mt-2 border-0',
			'title_reply_before' => '<h3 id="reply-title" class="mb-4 text-lg font-black">',
			'title_reply_after'  => '</h3>',
		)
	);
	?>
</section>
