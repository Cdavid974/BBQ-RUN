<?php
/** Fiche produit BBQ RUN, alimentée par WooCommerce. */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="primary" class="bbq-product-page">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php
		global $product;
		$product = wc_get_product( get_the_ID() );
		if ( ! $product ) { continue; }
		do_action( 'woocommerce_before_single_product' );
		if ( post_password_required() ) {
			echo get_the_password_form();
			continue;
		}
		$category    = bbq_run_product_category( $product );
		$contact_url = add_query_arg( 'produit', $product->get_slug(), home_url( '/contact/' ) );
		$underline   = get_theme_file_uri( 'assets/images/presentation-braai/title-underline.svg' );
		$related_ids = wc_get_related_products( $product->get_id(), 3, $product->get_upsell_ids() );
		$related_ids = array_slice( array_unique( array_merge( $product->get_upsell_ids(), $related_ids ) ), 0, 3 );
		if ( count( $related_ids ) < 3 ) {
			$other_ids = wc_get_products( array( 'status' => 'publish', 'visibility' => 'visible', 'exclude' => array_merge( array( $product->get_id() ), $related_ids ), 'limit' => 3 - count( $related_ids ), 'return' => 'ids', 'orderby' => 'date', 'order' => 'DESC' ) );
			$related_ids = array_merge( $related_ids, $other_ids );
		}
		?>
		<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'bbq-product', $product ); ?>>
			<section class="bbq-product__presentation" aria-labelledby="product-title">
				<div class="bbq-product__inner">
					<?php woocommerce_breadcrumb( array( 'wrap_before' => '<nav class="bbq-product__breadcrumb" aria-label="Fil d’Ariane">', 'wrap_after' => '</nav>', 'delimiter' => ' / ' ) ); ?>
					<div class="bbq-product__overview">
						<div class="bbq-product__gallery" aria-label="Photos du produit"><?php woocommerce_show_product_images(); ?></div>
						<div class="bbq-product__summary summary entry-summary">
							<?php if ( $category ) : ?><p class="bbq-product__category"><?php echo esc_html( $category ); ?></p><?php endif; ?>
							<h1 class="product_title entry-title" id="product-title"><?php the_title(); ?></h1>
							<?php woocommerce_template_single_rating(); ?>
							<p class="price bbq-product__price"><?php echo $product->get_price_html() ? wp_kses_post( $product->get_price_html() ) : esc_html__( 'Prix sur demande', 'bbq-run' ); ?></p>
							<?php woocommerce_template_single_excerpt(); ?>
							<div class="bbq-product__meta product_meta">
								<?php if ( $product->get_sku() ) : ?><p>Référence : <span class="sku"><?php echo esc_html( $product->get_sku() ); ?></span></p><?php endif; ?>
							</div>
							<div class="bbq-product__purchase">
								<?php woocommerce_template_single_add_to_cart(); ?>
								<?php if ( ! $product->is_purchasable() && ! $product->is_type( array( 'external', 'grouped' ) ) ) : ?><p>Contactez-nous pour connaître le prix et la disponibilité de ce modèle.</p><?php endif; ?>
							</div>
							<div class="bbq-product__help">
								<h2>Une question avant de choisir ?</h2>
								<p>Contactez-nous pour vérifier les dimensions, les équipements et la compatibilité avec votre installation.</p>
								<a class="bbq-cta bbq-product__cta" href="<?php echo esc_url( $contact_url ); ?>">Demander un conseil</a>
							</div>
						</div>
					</div>
				</div>
			</section>


			<section class="bbq-product__specifications" aria-labelledby="product-specifications-title">
				<div class="bbq-product__inner">
					<h2 id="product-specifications-title" class="titre-h2-section">Caractéristiques techniques<img class="titre-h2-section__trait" src="<?php echo esc_url( $underline ); ?>" alt="" aria-hidden="true" width="76" height="6"></h2>
					<div class="bbq-product__spec-table">
						<?php if ( $category || $product->get_sku() || $product->has_attributes() || $product->has_weight() || $product->has_dimensions() ) : ?>
							<?php wc_display_product_attributes( $product ); ?>
						<?php else : ?><p>Contactez-nous pour obtenir les caractéristiques détaillées de ce produit.</p><?php endif; ?>
					</div>
				</div>
			</section>

			<section class="bbq-product__practical" aria-labelledby="product-practical-title">
				<div class="bbq-product__inner">
					<h2 id="product-practical-title" class="titre-h2-section">Avant de passer commande<img class="titre-h2-section__trait" src="<?php echo esc_url( $underline ); ?>" alt="" aria-hidden="true" width="76" height="6"></h2>
					<div class="bbq-product__practical-grid">
						<article class="bbq-product__practical-card"><h3>Livraison &amp; installation</h3><p>Contactez-nous pour connaître les frais, zones desservies, délais et conditions d’installation.</p></article>
						<article class="bbq-product__practical-card"><h3>Entretien &amp; sécurité</h3><p>Consultez la notice fabricant pour les distances de sécurité, le nettoyage et les précautions d’utilisation.</p></article>
						<article class="bbq-product__practical-card"><h3>Retours &amp; garantie</h3><p>Vérifiez les conditions de retour et les garanties applicables avant de commander. Notre équipe répond à vos questions.</p></article>
					</div>
				</div>
			</section>

			<?php if ( $related_ids ) : ?>
				<section class="bbq-product__related" aria-labelledby="product-related-title">
					<div class="bbq-product__inner">
						<h2 id="product-related-title" class="titre-h2-section">À découvrir aussi<img class="titre-h2-section__trait" src="<?php echo esc_url( $underline ); ?>" alt="" aria-hidden="true" width="76" height="6"></h2>
						<div class="bbq-shop__products">
							<?php
							$related_query = new WP_Query( array( 'post_type' => 'product', 'post_status' => 'publish', 'post__in' => $related_ids, 'orderby' => 'post__in', 'posts_per_page' => 3 ) );
							while ( $related_query->have_posts() ) { $related_query->the_post(); get_template_part( 'template-parts/shop/product-card' ); }
							wp_reset_postdata();
							?>
						</div>
					</div>
				</section>
			<?php endif; ?>
		</div>
		<?php WC()->structured_data->generate_product_data( $product ); ?>
		<?php do_action( 'woocommerce_after_single_product' ); ?>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
