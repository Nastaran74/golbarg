<?php
/**
 * Static pages, including WooCommerce cart, checkout and my account.
 *
 * @package Golbarg
 */

defined( 'ABSPATH' ) || exit;

get_header();

$golbarg_is_shop_page = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );

while ( have_posts() ) :
	the_post();
	?>
	<main id="main" class="container-x pt-8 pb-20">
		<header class="mb-10">
			<h1 class="text-3xl font-black sm:text-4xl"><?php the_title(); ?></h1>
		</header>
		<div class="<?php echo $golbarg_is_shop_page ? '' : 'prose-golbarg max-w-3xl'; ?>">
			<?php
			the_content();
			wp_link_pages();
			?>
		</div>
	</main>
	<?php
endwhile;

get_footer();
