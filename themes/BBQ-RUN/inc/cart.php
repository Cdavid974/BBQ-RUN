<?php
/** Panier personnalisé, avec les calculs et les actions natifs WooCommerce. */
defined( 'ABSPATH' ) || exit;

function bbq_run_is_cart_view() {
	return ( function_exists( 'is_cart' ) && is_cart() ) || ( wp_doing_ajax() && isset( $_GET['wc-ajax'] ) && 'get_cart_totals' === $_GET['wc-ajax'] );
}


add_filter( 'template_include', function ( $template ) {
	return function_exists( 'is_cart' ) && is_cart() ? get_stylesheet_directory() . '/cart.php' : $template;
}, 101 );

add_filter( 'body_class', function ( $classes ) {
	if ( function_exists( 'is_cart' ) && is_cart() ) {
		$classes[] = 'bbq-cart-page-body';
	}
	return $classes;
} );

add_action( 'wp_enqueue_scripts', function () {
	if ( ! function_exists( 'is_cart' ) || ! is_cart() ) {
		return;
	}
	wp_enqueue_style( 'bbq-run-cart', get_theme_file_uri( 'assets/css/cart.css' ), array( 'bbq-run-global-style' ), filemtime( get_theme_file_path( 'assets/css/cart.css' ) ) );
	wp_enqueue_script( 'bbq-run-quantity', get_theme_file_uri( 'assets/js/quantity.js' ), array(), filemtime( get_theme_file_path( 'assets/js/quantity.js' ) ), true );
	wp_enqueue_script( 'bbq-run-cart', get_theme_file_uri( 'assets/js/cart.js' ), array( 'wc-cart', 'bbq-run-quantity' ), filemtime( get_theme_file_path( 'assets/js/cart.js' ) ), true );
}, 30 );

add_action( 'wp', function () {
	if ( function_exists( 'is_cart' ) && is_cart() ) {
		remove_action( 'woocommerce_cart_collaterals', 'woocommerce_cross_sell_display' );
	}
} );

add_filter( 'astra_add_to_cart_quantity_btn_enabled', function ( $enabled ) {
	return function_exists( 'is_cart' ) && is_cart() ? false : $enabled;
} );

add_action( 'woocommerce_before_quantity_input_field', function () {
	if ( function_exists( 'is_cart' ) && is_cart() ) {
		echo '<button type="button" class="bbq-cart__minus" aria-label="Diminuer la quantité">−</button>';
	}
} );
add_action( 'woocommerce_after_quantity_input_field', function () {
	if ( function_exists( 'is_cart' ) && is_cart() ) {
		echo '<button type="button" class="bbq-cart__plus" aria-label="Augmenter la quantité">+</button>';
	}
} );

add_filter( 'gettext_woocommerce', function ( $translated, $text ) {
	return 'Cart totals' === $text && bbq_run_is_cart_view() ? 'Récapitulatif' : $translated;
}, 10, 2 );

/** Formulaire séparé pour éviter de l’imbriquer dans le calculateur de livraison. */
add_action( 'woocommerce_proceed_to_checkout', function () {
	if ( ! bbq_run_is_cart_view() ) {
		return;
	}
	if ( wc_coupons_enabled() ) {
		?>
		<form class="bbq-cart__coupon" method="post" action="<?php echo esc_url( wc_get_cart_url() ); ?>">
			<label for="coupon_code">Code promo (facultatif)</label>
			<div class="bbq-cart__coupon-fields">
				<input id="coupon_code" class="input-text" type="text" name="coupon_code" placeholder="Votre code" autocomplete="off">
			<button class="bbq-cta bbq-cart__cta" type="submit" name="apply_coupon" value="1">Appliquer</button>
			</div>
			<?php wp_nonce_field( 'woocommerce-cart', '_wpnonce' ); ?>
			<?php do_action( 'woocommerce_cart_coupon' ); ?>
		</form>
		<?php
	}
}, 5 );

add_action( 'woocommerce_after_cart_totals', function () {
	if ( ! bbq_run_is_cart_view() ) {
		return;
	}
	echo '<p class="bbq-cart__summary-note">Vous pourrez vérifier vos coordonnées et les modalités de livraison à l’étape suivante.</p>';
	if ( ! is_user_logged_in() ) {
		echo '<a class="bbq-cart__login" href="' . esc_url( wc_get_page_permalink( 'myaccount' ) ) . '">Déjà client ? Se connecter</a>';
	}
} );
