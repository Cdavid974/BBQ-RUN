<?php
/** Prix WooCommerce des cartes partagées. */
defined( 'ABSPATH' ) || exit;

/**
 * Retourne le prix adapté à une carte produit.
 *
 * @param WC_Product $product Produit WooCommerce.
 * @return string HTML du prix, ou « Prix sur demande » si aucun prix n'est défini.
 */
function bbq_run_product_card_price_html( $product ) {
	if ( ! is_object( $product ) || ! method_exists( $product, 'get_price' ) ) {
		return esc_html__( 'Prix sur demande', 'bbq-run' );
	}

	$price = $product->get_price();
	if ( '' === $price || null === $price ) {
		return esc_html__( 'Prix sur demande', 'bbq-run' );
	}

	if ( ! method_exists( $product, 'is_type' ) || ! $product->is_type( 'variable' ) ) {
		return $product->get_price_html();
	}

	$prices = $product->get_variation_prices( true );
	$display_prices = isset( $prices['price'] ) ? array_map( 'floatval', $prices['price'] ) : array();
	if ( count( array_unique( $display_prices, SORT_REGULAR ) ) < 2 ) {
		return $product->get_price_html();
	}

	$minimum = min( $display_prices );
	$variation_id = array_search( $minimum, $display_prices, true );
	$regular_prices = isset( $prices['regular_price'] ) ? $prices['regular_price'] : array();
	$regular = isset( $regular_prices[ $variation_id ] ) ? (float) $regular_prices[ $variation_id ] : $minimum;
	$formatted_price = $regular > $minimum
		? wc_format_sale_price( wc_price( $regular ), wc_price( $minimum ) )
		: wc_price( $minimum );
	$minimum_variation = function_exists( 'wc_get_product' ) ? wc_get_product( $variation_id ) : false;
	if ( $minimum_variation && method_exists( $minimum_variation, 'get_price_suffix' ) ) {
		// The variation method uses its raw price and tax class for suffix placeholders.
		$formatted_price .= $minimum_variation->get_price_suffix();
	}

	return '<span class="bbq-product-card__price-from">' . esc_html__( 'À partir de', 'bbq-run' ) . '</span> ' . $formatted_price;
}
