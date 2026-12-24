<?php
/** Adaptateur WooCommerce vers la carte produit partagée. */
defined( 'ABSPATH' ) || exit;
$catalogue_product = wc_get_product( get_the_ID() );
if ( ! $catalogue_product || ! $catalogue_product->is_visible() ) {
	return;
}
$image_id = $catalogue_product->get_image_id();
$image_alt = $image_id ? get_post_meta( $image_id, '_wp_attachment_image_alt', true ) : '';
$terms = get_the_terms( $catalogue_product->get_id(), 'product_cat' );
$product_type = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
get_template_part(
	'template-parts/product-card',
	null,
	array(
		'url'        => $catalogue_product->get_permalink(),
		'name'       => $catalogue_product->get_name(),
		'type'       => $product_type,
		'image_html' => $catalogue_product->get_image( 'large', array( 'alt' => $image_alt ? $image_alt : $catalogue_product->get_name(), 'loading' => 'lazy' ) ),
		'price_html' => bbq_run_product_card_price_html( $catalogue_product ),
	)
);
