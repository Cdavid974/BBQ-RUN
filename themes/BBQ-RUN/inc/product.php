<?php
/** Présentation des fiches produits et contrôles natifs WooCommerce. */
defined( 'ABSPATH' ) || exit;

add_filter( 'template_include', function ( $template ) {
	return function_exists( 'is_product' ) && is_product() ? get_stylesheet_directory() . '/product.php' : $template;
}, 100 );

add_filter( 'body_class', function ( $classes ) {
	if ( function_exists( 'is_product' ) && is_product() ) {
		$classes[] = 'bbq-single-product';
	}
	return $classes;
} );

add_action( 'after_setup_theme', function () {
	add_theme_support( 'wc-product-gallery-slider' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-zoom' );
}, 20 );

add_filter( 'astra_add_to_cart_quantity_btn_enabled', function ( $enabled ) {
	return function_exists( 'is_product' ) && is_product() ? false : $enabled;
} );

add_action( 'wp_enqueue_scripts', function () {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	// Réutiliser les cartes compactes du catalogue pour les produits associés.
	wp_enqueue_style( 'bbq-run-shop', get_theme_file_uri( 'assets/css/shop.css' ), array( 'bbq-run-global-style' ), filemtime( get_theme_file_path( 'assets/css/shop.css' ) ) );
	wp_enqueue_style( 'bbq-run-product', get_theme_file_uri( 'assets/css/product.css' ), array( 'bbq-run-shop' ), filemtime( get_theme_file_path( 'assets/css/product.css' ) ) );
	wp_enqueue_script( 'bbq-run-quantity', get_theme_file_uri( 'assets/js/quantity.js' ), array(), filemtime( get_theme_file_path( 'assets/js/quantity.js' ) ), true );
	// Conserver le handle public sans charger une seconde implémentation.
	wp_register_script( 'bbq-run-product', false, array( 'wc-single-product', 'wc-add-to-cart-variation', 'bbq-run-quantity' ), null, true );
	wp_enqueue_script( 'bbq-run-product' );
}, 30 );

add_action( 'woocommerce_before_quantity_input_field', function () {
	if ( function_exists( 'is_product' ) && is_product() ) {
		echo '<button type="button" class="bbq-quantity__minus" aria-label="Diminuer la quantité">−</button>';
	}
} );

add_action( 'woocommerce_after_quantity_input_field', function () {
	if ( function_exists( 'is_product' ) && is_product() ) {
		echo '<button type="button" class="bbq-quantity__plus" aria-label="Augmenter la quantité">+</button>';
	}
} );

/** Fournir un texte alternatif aux vues dont la médiathèque n’en définit pas. */
add_filter( 'woocommerce_gallery_image_html_attachment_image_params', function ( $attributes, $attachment_id ) {
	global $product;
	if ( empty( $attributes['alt'] ) && $product instanceof WC_Product ) {
		$attributes['alt'] = $product->get_name();
	}
	return $attributes;
}, 10, 2 );

add_filter( 'woocommerce_single_product_image_thumbnail_html', function ( $html ) {
	global $product;
	if ( $product instanceof WC_Product ) {
		$html = str_replace( 'data-thumb-alt=""', 'data-thumb-alt="' . esc_attr( $product->get_name() ) . '"', $html );
	}
	return $html;
} );

/** Libellé de la catégorie sans inventer de gamme pour les produits non classés. */
function bbq_run_product_category( $product ) {
	$terms = get_the_terms( $product->get_id(), 'product_cat' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return '';
	}
	$terms = array_filter( $terms, static function ( $term ) {
		return (int) get_option( 'default_product_cat' ) !== (int) $term->term_id;
	} );
	return implode( ' · ', wp_list_pluck( $terms, 'name' ) );
}

add_filter( 'woocommerce_display_product_attributes', function ( $attributes, $product ) {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return $attributes;
	}
	$identity = array();
	$category = bbq_run_product_category( $product );
	if ( $category ) {
		$identity['bbq_type'] = array( 'label' => 'Gamme', 'value' => esc_html( $category ) );
	}
	if ( $product->get_sku() ) {
		$identity['bbq_reference'] = array( 'label' => 'Référence', 'value' => esc_html( $product->get_sku() ) );
	}
	return $identity + $attributes;
}, 10, 2 );
