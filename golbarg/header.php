<?php
/**
 * Site header.
 *
 * @package Golbarg
 */

defined( 'ABSPATH' ) || exit;

$golbarg_has_wc = function_exists( 'wc_get_page_permalink' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:right-3 focus:z-[100] focus:rounded-full focus:bg-white focus:px-4 focus:py-2" href="#main"><?php esc_html_e( 'رفتن به محتوا', 'golbarg' ); ?></a>

<?php $golbarg_announcement = golbarg_option( 'announcement' ); ?>
<?php if ( $golbarg_announcement ) : ?>
	<div class="bg-ink py-2 text-center text-xs font-medium text-cream">
		<?php echo esc_html( $golbarg_announcement ); ?>
	</div>
<?php endif; ?>

<?php do_action( 'golbarg_before_header' ); ?>

<header id="site-header" class="sticky top-0 z-50 transition-all duration-300 data-[scrolled=true]:bg-cream/80 data-[scrolled=true]:shadow-card data-[scrolled=true]:backdrop-blur-xl">
	<div class="container-x flex h-20 items-center justify-between gap-6">

		<button type="button" class="grid h-11 w-11 place-items-center rounded-full hover:bg-powder lg:hidden" data-drawer-open aria-controls="mobile-drawer" aria-expanded="false" aria-label="<?php esc_attr_e( 'منو', 'golbarg' ); ?>">
			<?php golbarg_icon( 'menu', 'h-6 w-6' ); ?>
		</button>

		<div class="shrink-0">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-2 text-2xl font-black tracking-tight" rel="home">
					<span class="grid h-9 w-9 place-items-center rounded-full bg-gradient-to-br from-blush to-primary text-base text-white">✿</span>
					<?php bloginfo( 'name' ); ?>
				</a>
			<?php endif; ?>
		</div>

		<nav class="hidden flex-1 justify-center lg:flex" aria-label="<?php esc_attr_e( 'منوی اصلی', 'golbarg' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'flex gap-8',
					'depth'          => 1,
					'fallback_cb'    => 'golbarg_menu_fallback',
				)
			);
			?>
		</nav>

		<div class="flex items-center gap-1">
			<button type="button" class="grid h-11 w-11 place-items-center rounded-full hover:bg-powder" data-search-open aria-label="<?php esc_attr_e( 'جستجو', 'golbarg' ); ?>">
				<?php golbarg_icon( 'search' ); ?>
			</button>
			<?php if ( $golbarg_has_wc ) : ?>
				<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="hidden h-11 w-11 place-items-center rounded-full hover:bg-powder sm:grid" aria-label="<?php esc_attr_e( 'حساب کاربری', 'golbarg' ); ?>">
					<?php golbarg_icon( 'user' ); ?>
				</a>
				<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="relative grid h-11 w-11 place-items-center rounded-full bg-ink text-white transition hover:bg-primary-deep" aria-label="<?php esc_attr_e( 'سبد خرید', 'golbarg' ); ?>">
					<?php golbarg_icon( 'bag' ); ?>
					<?php golbarg_cart_count(); ?>
				</a>
			<?php endif; ?>
		</div>
	</div>
</header>

<?php // Mobile drawer. ?>
<div id="mobile-drawer" class="fixed inset-0 z-[60] invisible" data-drawer aria-hidden="true">
	<div class="absolute inset-0 bg-ink/40 opacity-0 backdrop-blur-sm transition-opacity duration-300" data-drawer-close></div>
	<aside class="absolute inset-y-0 right-0 flex w-80 max-w-[85%] translate-x-full flex-col bg-cream p-6 shadow-2xl transition-transform duration-300">
		<div class="mb-8 flex items-center justify-between">
			<span class="text-xl font-black"><?php bloginfo( 'name' ); ?></span>
			<button type="button" class="grid h-10 w-10 place-items-center rounded-full bg-powder" data-drawer-close aria-label="<?php esc_attr_e( 'بستن', 'golbarg' ); ?>">
				<?php golbarg_icon( 'close' ); ?>
			</button>
		</div>
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'flex flex-col gap-1 text-lg',
				'depth'          => 2,
				'fallback_cb'    => 'golbarg_menu_fallback',
			)
		);
		?>
	</aside>
</div>

<?php // Search overlay. ?>
<div class="fixed inset-0 z-[70] hidden items-start justify-center bg-ink/40 p-4 pt-28 backdrop-blur-sm" data-search role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'جستجو', 'golbarg' ); ?>">
	<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="relative w-full max-w-2xl">
		<input type="search" name="s" class="rounded-full border-0 py-5 pr-14 pl-6 text-base shadow-soft" placeholder="<?php esc_attr_e( 'دنبال چه محصولی هستی؟ مثلاً سرم ویتامین C', 'golbarg' ); ?>">
		<?php if ( $golbarg_has_wc ) : ?>
			<input type="hidden" name="post_type" value="product">
		<?php endif; ?>
		<span class="pointer-events-none absolute top-1/2 right-5 -translate-y-1/2 text-muted"><?php golbarg_icon( 'search' ); ?></span>
	</form>
</div>

<?php do_action( 'golbarg_after_header' ); ?>
