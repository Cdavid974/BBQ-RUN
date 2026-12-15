<?php
/**
 * Articles du panier présentés en cartes, avec les actions WooCommerce.
 *
 * @package WooCommerce\Templates
 * @version 11.3.0
 */
defined( 'ABSPATH' ) || exit;
do_action( 'woocommerce_before_cart' );
?>
<div class="bbq-cart__layout">
	<form id="bbq-cart-form" class="woocommerce-cart-form bbq-cart__form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
		<?php do_action( 'woocommerce_before_cart_table' ); ?>
		<h2 class="bbq-cart__count"><?php echo esc_html( sprintf( _n( '%s article dans votre panier', '%s articles dans votre panier', WC()->cart->get_cart_contents_count(), 'bbq-run' ), number_format_i18n( WC()->cart->get_cart_contents_count() ) ) ); ?></h2>
		<div class="woocommerce-cart-form__contents bbq-cart__items">
			<?php do_action( 'woocommerce_before_cart_contents' ); ?>
			<?php foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) : ?>
				<?php
				$item_product = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
				$product_id   = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );
				if ( ! $item_product instanceof WC_Product || ! $item_product->exists() || $cart_item['quantity'] <= 0 || ! apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key ) ) { continue; }
				$item_name = WC()->cart->get_item_product_name( $cart_item, $item_product );
				$item_name = apply_filters( 'woocommerce_cart_item_name', $item_name, $cart_item, $cart_item_key );
				$item_url  = apply_filters( 'woocommerce_cart_item_permalink', $item_product->is_visible() ? $item_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
				$parent    = wc_get_product( $product_id );
				$category  = $parent ? bbq_run_product_category( $parent ) : '';
				$qty_id    = 'cart-qty-' . $cart_item_key;
				?>
				<article class="woocommerce-cart-form__cart-item bbq-cart__item <?php echo esc_attr( apply_filters( 'woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key ) ); ?>">
					<div class="bbq-cart__image product-thumbnail">
						<?php
						$image = apply_filters( 'woocommerce_cart_item_thumbnail', $item_product->get_image( 'woocommerce_thumbnail', array( 'alt' => wp_strip_all_tags( $item_name ) ) ), $cart_item, $cart_item_key );
						if ( $item_url ) { echo '<a href="' . esc_url( $item_url ) . '">' . $image . '</a>'; } else { echo $image; }
						?>
					</div>
					<div class="bbq-cart__details">
						<?php if ( $category ) : ?><p class="bbq-cart__category"><?php echo esc_html( $category ); ?></p><?php endif; ?>
						<h3 class="product-name"><?php if ( $item_url ) : ?><a href="<?php echo esc_url( $item_url ); ?>"><?php echo wp_kses_post( $item_name ); ?></a><?php else : ?><?php echo wp_kses_post( $item_name ); ?><?php endif; ?></h3>
						<?php do_action( 'woocommerce_after_cart_item_name', $cart_item, $cart_item_key ); ?>
						<?php echo wc_get_formatted_cart_item_data( $cart_item, false, wp_strip_all_tags( $item_name ) ); ?>
						<?php if ( $item_product->backorders_require_notification() && $item_product->is_on_backorder( $cart_item['quantity'] ) ) : ?><p class="backorder_notification">Disponible sur commande</p><?php endif; ?>
						<div class="bbq-cart__item-values">
							<div class="bbq-cart__quantity-field product-quantity">
								<label for="<?php echo esc_attr( $qty_id ); ?>">Quantité</label>
								<?php
								$qty_html = woocommerce_quantity_input( array( 'input_id' => $qty_id, 'input_name' => "cart[{$cart_item_key}][qty]", 'input_value' => $cart_item['quantity'], 'max_value' => $item_product->is_sold_individually() ? 1 : $item_product->get_max_purchase_quantity(), 'min_value' => $item_product->is_sold_individually() ? 1 : 0, 'product_name' => wp_strip_all_tags( $item_name ) ), $item_product, false );
								echo apply_filters( 'woocommerce_cart_item_quantity', $qty_html, $cart_item_key, $cart_item );
								?>
							</div>
							<div class="bbq-cart__unit-price product-price"><span>Prix unitaire</span><p><?php echo wp_kses_post( apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $item_product ), $cart_item, $cart_item_key ) ); ?></p></div>
							<div class="bbq-cart__line-total product-subtotal"><span>Total article</span><p><?php echo wp_kses_post( apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $item_product, $cart_item['quantity'] ), $cart_item, $cart_item_key ) ); ?></p></div>
						</div>
						<div class="bbq-cart__remove product-remove">
							<?php echo apply_filters( 'woocommerce_cart_item_remove_link', '<a href="' . esc_url( wc_get_cart_remove_url( $cart_item_key ) ) . '" aria-label="' . esc_attr( sprintf( 'Retirer %s du panier', wp_strip_all_tags( $item_name ) ) ) . '" data-product_id="' . esc_attr( $product_id ) . '" data-product_sku="' . esc_attr( $item_product->get_sku() ) . '">Retirer l’article</a>', $cart_item_key ); ?>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
			<?php do_action( 'woocommerce_cart_contents' ); ?>
			<?php do_action( 'woocommerce_after_cart_contents' ); ?>
		</div>
		<div class="bbq-cart__actions">
			<button class="bbq-cta bbq-cart__cta button" type="submit" name="update_cart" value="1">Mettre à jour le panier</button>
			<a class="bbq-cta bbq-cart__cta" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">Continuer mes achats</a>
			<?php do_action( 'woocommerce_cart_actions' ); ?>
		</div>
		<?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
		<?php do_action( 'woocommerce_after_cart_table' ); ?>
	</form>
	<aside class="bbq-cart__summary" aria-label="Récapitulatif de commande">
		<?php do_action( 'woocommerce_before_cart_collaterals' ); ?>
		<div class="cart-collaterals"><?php do_action( 'woocommerce_cart_collaterals' ); ?></div>
	</aside>
</div>
<?php do_action( 'woocommerce_after_cart' ); ?>
