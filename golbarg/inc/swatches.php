<?php
/**
 * Color and label swatches for variable products.
 *
 * Admin: every product attribute term (e.g. pa_color) gets a "swatch color" field.
 * Front: the variation <select> stays in the DOM (WooCommerce needs it) but is
 * visually hidden, and clickable swatches drive it from assets/js/main.js.
 *
 * @package Golbarg
 */

defined( 'ABSPATH' ) || exit;

const GOLBARG_SWATCH_META = 'golbarg_swatch';

/* -------------------------------------------------------------------------
 * Admin: term meta field
 * ---------------------------------------------------------------------- */

add_action( 'admin_init', 'golbarg_swatch_term_hooks' );

function golbarg_swatch_term_hooks() {
	foreach ( wc_get_attribute_taxonomies() as $attribute ) {
		$taxonomy = wc_attribute_taxonomy_name( $attribute->attribute_name );

		add_action( "{$taxonomy}_add_form_fields", 'golbarg_swatch_add_field' );
		add_action( "{$taxonomy}_edit_form_fields", 'golbarg_swatch_edit_field' );
		add_action( "created_{$taxonomy}", 'golbarg_swatch_save' );
		add_action( "edited_{$taxonomy}", 'golbarg_swatch_save' );
	}
}

function golbarg_swatch_add_field() {
	wp_nonce_field( 'golbarg_swatch', 'golbarg_swatch_nonce' );
	?>
	<div class="form-field">
		<label for="golbarg-swatch"><?php esc_html_e( 'رنگ نمونه (اختیاری)', 'golbarg' ); ?></label>
		<input type="text" id="golbarg-swatch" name="<?php echo esc_attr( GOLBARG_SWATCH_META ); ?>" class="golbarg-color" value="">
		<p><?php esc_html_e( 'برای رژ، کرم‌پودر و… رنگ واقعی را انتخاب کنید تا دایره‌ی رنگی نمایش داده شود.', 'golbarg' ); ?></p>
	</div>
	<?php
}

function golbarg_swatch_edit_field( $term ) {
	$value = get_term_meta( $term->term_id, GOLBARG_SWATCH_META, true );
	?>
	<tr class="form-field">
		<th scope="row"><label for="golbarg-swatch"><?php esc_html_e( 'رنگ نمونه', 'golbarg' ); ?></label></th>
		<td>
			<?php wp_nonce_field( 'golbarg_swatch', 'golbarg_swatch_nonce' ); ?>
			<input type="text" id="golbarg-swatch" name="<?php echo esc_attr( GOLBARG_SWATCH_META ); ?>" class="golbarg-color" value="<?php echo esc_attr( $value ); ?>">
		</td>
	</tr>
	<?php
}

function golbarg_swatch_save( $term_id ) {
	if ( ! isset( $_POST['golbarg_swatch_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['golbarg_swatch_nonce'] ), 'golbarg_swatch' ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_product_terms' ) ) {
		return;
	}

	$color = isset( $_POST[ GOLBARG_SWATCH_META ] ) ? sanitize_hex_color( wp_unslash( $_POST[ GOLBARG_SWATCH_META ] ) ) : '';

	if ( $color ) {
		update_term_meta( $term_id, GOLBARG_SWATCH_META, $color );
	} else {
		delete_term_meta( $term_id, GOLBARG_SWATCH_META );
	}
}

add_action( 'admin_enqueue_scripts', 'golbarg_swatch_admin_assets' );

function golbarg_swatch_admin_assets( $hook ) {
	if ( ! in_array( $hook, array( 'edit-tags.php', 'term.php' ), true ) ) {
		return;
	}
	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_script( 'wp-color-picker' );
	wp_add_inline_script( 'wp-color-picker', 'jQuery(function($){$(".golbarg-color").wpColorPicker();});' );
}

/* -------------------------------------------------------------------------
 * Front: render swatches next to the hidden select
 * ---------------------------------------------------------------------- */

add_filter( 'woocommerce_dropdown_variation_attribute_options_html', 'golbarg_render_swatches', 20, 2 );

function golbarg_render_swatches( $html, $args ) {
	if ( ! apply_filters( 'golbarg_use_swatches', true, $args ) || empty( $args['options'] ) ) {
		return $html;
	}

	$attribute = $args['attribute'];
	$product   = $args['product'];
	$selected  = (string) $args['selected'];
	$buttons   = array();

	if ( $product && taxonomy_exists( $attribute ) ) {
		$terms = wc_get_product_terms( $product->get_id(), $attribute, array( 'fields' => 'all' ) );
		foreach ( $terms as $term ) {
			if ( in_array( $term->slug, $args['options'], true ) ) {
				$buttons[] = array( $term->slug, $term->name, get_term_meta( $term->term_id, GOLBARG_SWATCH_META, true ) );
			}
		}
	} else {
		foreach ( $args['options'] as $option ) {
			$buttons[] = array( $option, $option, '' );
		}
	}

	ob_start();
	?>
	<div class="gb-swatch-wrap">
		<?php echo $html; // phpcs:ignore WordPress.Security.EscapeOutput -- WooCommerce output. ?>
		<div class="gb-swatches" role="radiogroup" data-attribute="<?php echo esc_attr( 'attribute_' . sanitize_title( $attribute ) ); ?>">
			<?php foreach ( $buttons as $button ) : ?>
				<button
					type="button"
					role="radio"
					class="gb-swatch<?php echo $selected === $button[0] ? ' is-selected' : ''; ?>"
					aria-checked="<?php echo $selected === $button[0] ? 'true' : 'false'; ?>"
					data-value="<?php echo esc_attr( $button[0] ); ?>"
					data-tip="<?php echo esc_attr( $button[1] ); ?>"
					<?php if ( $button[2] ) : ?>
						data-color="<?php echo esc_attr( $button[2] ); ?>"
						style="background-color: <?php echo esc_attr( $button[2] ); ?>"
					<?php endif; ?>
				><?php echo esc_html( $button[1] ); ?></button>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
