<?php
/** Carte produit partagée entre l’accueil, le catalogue et les produits associés. */
defined( 'ABSPATH' ) || exit;

$product_card = wp_parse_args(
	$args,
	array(
		'url'          => '',
		'name'         => '',
		'type'         => '',
		'image_url'    => '',
		'image_alt'    => '',
		'image_width'  => 0,
		'image_height' => 0,
		'mobile_image' => '',
		'image_html'   => '',
		'price_html'   => '',
		'class'        => '',
	)
);

// Les mêmes ajustements de détourage s’appliquent au modèle sur chaque page.
$image_modifier = '';
if ( preg_match( '/\bhexagon[\s-]+(800|1000)\b/i', $product_card['name'], $model_match ) ) {
	$image_modifier = 'bbq-product-card--hexagon-' . $model_match[1];
} elseif ( preg_match( '/\b800[\s-]+super[\s-]+deluxe\b/i', $product_card['name'] ) ) {
	$image_modifier = 'bbq-product-card--800-super-deluxe';
}
?>
<article class="bbq-product-card <?php echo esc_attr( trim( $product_card['class'] . ' ' . $image_modifier ) ); ?>">
	<a class="bbq-product-card__image" href="<?php echo esc_url( $product_card['url'] ); ?>" aria-label="<?php echo esc_attr( $product_card['name'] ); ?>">
		<?php if ( $product_card['image_html'] ) : ?>
			<?php echo wp_kses_post( $product_card['image_html'] ); ?>
		<?php elseif ( $product_card['mobile_image'] ) : ?>
			<picture>
				<source media="(max-width: 767px)" srcset="<?php echo esc_url( $product_card['mobile_image'] ); ?>" width="1020" height="954">
				<img src="<?php echo esc_url( $product_card['image_url'] ); ?>" alt="<?php echo esc_attr( $product_card['image_alt'] ); ?>" loading="lazy" width="<?php echo esc_attr( $product_card['image_width'] ); ?>" height="<?php echo esc_attr( $product_card['image_height'] ); ?>">
			</picture>
		<?php elseif ( $product_card['image_url'] ) : ?>
			<img src="<?php echo esc_url( $product_card['image_url'] ); ?>" alt="<?php echo esc_attr( $product_card['image_alt'] ); ?>" loading="lazy" width="<?php echo esc_attr( $product_card['image_width'] ); ?>" height="<?php echo esc_attr( $product_card['image_height'] ); ?>">
		<?php endif; ?>
	</a>
	<div class="bbq-product-card__details">
		<?php if ( $product_card['type'] ) : ?><p class="bbq-product-card__type"><?php echo esc_html( $product_card['type'] ); ?></p><?php endif; ?>
		<h3 class="bbq-product-card__name"><a href="<?php echo esc_url( $product_card['url'] ); ?>"><?php echo esc_html( $product_card['name'] ); ?></a></h3>
		<?php if ( '' !== $product_card['price_html'] ) : ?><p class="bbq-product-card__price"><?php echo wp_kses_post( $product_card['price_html'] ); ?></p><?php endif; ?>
	</div>
	<a class="bbq-cta bbq-cta--compact bbq-product-card__action" href="<?php echo esc_url( $product_card['url'] ); ?>"><?php esc_html_e( 'Voir le modèle', 'bbq-run' ); ?><span class="screen-reader-text"> : <?php echo esc_html( $product_card['name'] ); ?></span></a>
</article>
