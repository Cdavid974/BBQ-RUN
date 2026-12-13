<?php
/** Personnalisation des archives du catalogue WooCommerce. */
defined( 'ABSPATH' ) || exit;

function bbq_run_is_catalogue() {
	return function_exists( 'is_shop' ) && ( is_shop() || is_product_taxonomy() || ( is_search() && 'product' === get_query_var( 'post_type' ) ) );
}

add_filter( 'template_include', function ( $template ) {
	return bbq_run_is_catalogue() ? get_stylesheet_directory() . '/shop.php' : $template;
}, 99 );

add_filter( 'body_class', function ( $classes ) {
	if ( bbq_run_is_catalogue() ) {
		$classes[] = 'bbq-shop-page';
	}
	return $classes;
} );

add_action( 'wp_enqueue_scripts', function () {
	if ( bbq_run_is_catalogue() ) {
		wp_enqueue_style( 'bbq-run-shop', get_theme_file_uri( 'assets/css/shop.css' ), array( 'bbq-run-global-style' ), filemtime( get_theme_file_path( 'assets/css/shop.css' ) ) );
	}
}, 30 );

/** Valeurs de recherche uniquement : aucun changement de données. */
function bbq_run_shop_value( $name ) {
	return isset( $_GET[ $name ] ) && is_string( $_GET[ $name ] ) ? sanitize_text_field( wp_unslash( $_GET[ $name ] ) ) : '';
}

function bbq_run_shop_types() {
	$types = isset( $_GET['bbq_type'] ) && is_array( $_GET['bbq_type'] ) ? wp_unslash( $_GET['bbq_type'] ) : array();
	return array_values( array_unique( array_map( 'sanitize_title', array_filter( $types, 'is_string' ) ) ) );
}

/** Les catégories et l'attribut Usage proviennent du catalogue réel. */
function bbq_run_shop_categories() {
	$terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true, 'parent' => 0 ) );
	if ( is_wp_error( $terms ) ) {
		return array();
	}
	$default_category = (int) get_option( 'default_product_cat' );
	return array_values( array_filter( $terms, static function ( $term ) use ( $default_category ) {
		return $default_category !== (int) $term->term_id;
	} ) );
}

function bbq_run_shop_usages() {
	if ( ! taxonomy_exists( 'pa_usage' ) ) {
		return array();
	}
	$terms = get_terms( array( 'taxonomy' => 'pa_usage', 'hide_empty' => true ) );
	return is_wp_error( $terms ) ? array() : $terms;
}

add_action( 'woocommerce_product_query', function ( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	// Un champ de budget vide ne doit pas devenir un plafond de zéro dans WooCommerce.
	foreach ( array( 'min_price', 'max_price' ) as $price_key ) {
		$price = bbq_run_shop_value( $price_key );
		if ( '' === $price || ! is_numeric( $price ) || (float) $price < 0 ) {
			unset( $_GET[ $price_key ] );
		}
	}
	if ( isset( $_GET['min_price'] ) || isset( $_GET['max_price'] ) ) {
		// Un produit sans prix ne doit pas être présenté comme un produit gratuit.
		$meta_query   = (array) $query->get( 'meta_query' );
		$meta_query[] = array( 'key' => '_price', 'value' => '', 'compare' => '!=' );
		$query->set( 'meta_query', $meta_query );
	}
	$tax_query = (array) $query->get( 'tax_query' );
	$types     = bbq_run_shop_types();
	if ( $types ) {
		$tax_query[] = array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => $types, 'operator' => 'IN' );
	}
	$usage = sanitize_title( bbq_run_shop_value( 'bbq_usage' ) );
	if ( $usage && taxonomy_exists( 'pa_usage' ) ) {
		$tax_query[] = array( 'taxonomy' => 'pa_usage', 'field' => 'slug', 'terms' => array( $usage ) );
	}
	$query->set( 'tax_query', $tax_query );
	$query->set( 'posts_per_page', 9 );
} );
