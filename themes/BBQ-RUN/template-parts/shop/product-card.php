<?php
/** Carte produit du catalogue uniquement. */
defined( 'ABSPATH' ) || exit;
$catalogue_product = wc_get_product( get_the_ID() );
if ( ! $catalogue_product || ! $catalogue_product->is_visible() ) {
	return;
}
$product_url = $catalogue_product->get_permalink();
$image_id    = $catalogue_product->get_image_id();
$image_alt   = $image_id ? get_post_meta( $image_id, '_wp_attachment_image_alt', true ) : '';
$terms       = get_the_terms( $catalogue_product->get_id(), 'product_cat' );
$excerpt     = wp_trim_words( wp_strip_all_tags( strip_shortcodes( $catalogue_product->get_short_description() ) ), 18 );
?>
<article class="bbq-shop__card">
	<a class="bbq-shop__image" href="<?php echo esc_url( $product_url ); ?>" aria-label="<?php echo esc_attr( $catalogue_product->get_name() ); ?>">
		<?php echo $catalogue_product->get_image( 'woocommerce_thumbnail', array( 'alt' => $image_alt ? $image_alt : $catalogue_product->get_name(), 'loading' => 'lazy' ) ); ?>
	</a>
	<div class="bbq-shop__card-body">
		<?php if ( $terms && ! is_wp_error( $terms ) ) : ?><p class="bbq-shop__category"><?php echo esc_html( $terms[0]->name ); ?></p><?php endif; ?>
		<h3 class="bbq-shop__product-title"><a href="<?php echo esc_url( $product_url ); ?>"><?php echo esc_html( $catalogue_product->get_name() ); ?></a></h3>
		<?php if ( $excerpt ) : ?><p class="bbq-shop__excerpt"><?php echo esc_html( $excerpt ); ?></p><?php endif; ?>
		<p class="bbq-shop__price"><?php echo $catalogue_product->get_price_html() ? wp_kses_post( $catalogue_product->get_price_html() ) : esc_html__( 'Prix sur demande', 'bbq-run' ); ?></p>
		<a class="bbq-cta bbq-cta--compact bbq-shop__product-link" href="<?php echo esc_url( $product_url ); ?>">Voir le produit<span class="screen-reader-text"> : <?php echo esc_html( $catalogue_product->get_name() ); ?></span></a>
	</div>
</article>
