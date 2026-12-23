<?php
/** Catalogue BBQ RUN : mise en page du wireframe et données WooCommerce. */
defined( 'ABSPATH' ) || exit;

$shop_url   = wc_get_page_permalink( 'shop' );
$categories = bbq_run_shop_categories();
$types      = bbq_run_shop_types();
$usages     = bbq_run_shop_usages();
$term       = is_product_taxonomy() ? get_queried_object() : null;
$action_url = $term instanceof WP_Term ? get_term_link( $term ) : $shop_url;
if ( $term instanceof WP_Term && 'product_cat' === $term->taxonomy ) {
	$action_url = $shop_url;
	if ( ! $types ) {
		$types = array( $term->slug );
	}
}
if ( is_wp_error( $action_url ) ) {
	$action_url = $shop_url;
}
$catalogue_title = $term instanceof WP_Term ? $term->name : ( is_search() ? 'Résultats de recherche' : 'Tous les produits' );
$orderby         = bbq_run_shop_value( 'orderby' );
if ( ! $orderby ) {
	$orderby = is_search() ? 'relevance' : get_option( 'woocommerce_default_catalog_orderby', 'menu_order' );
}
$sort_options = array(
	'menu_order' => 'Tri par défaut',
	'popularity' => 'Popularité',
	'rating'     => 'Notes moyennes',
	'date'       => 'Nouveautés',
	'price'      => 'Prix croissant',
	'price-desc' => 'Prix décroissant',
);
if ( is_search() ) {
	$sort_options = array( 'relevance' => 'Pertinence' ) + $sort_options;
}
$sort_options = apply_filters( 'woocommerce_catalog_orderby', $sort_options );
$underline    = get_theme_file_uri( 'assets/images/presentation-braai/title-underline.svg' );
get_header();
?>
<main id="primary" class="bbq-shop">
	<section class="bbq-shop__intro" aria-labelledby="shop-title">
		<img class="bbq-shop__intro-image" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/galerie/braai-piscine.webp' ) ); ?>" alt="Braai encastrable allumé sur une terrasse au bord d’une piscine au crépuscule" width="2000" height="1330" fetchpriority="high">
		<div class="bbq-shop__inner">
			<p class="bbq-shop__eyebrow">LE FEU DE LA TRADITION</p>
			<h1 id="shop-title">Trouvez le braai<br>qui vous ressemble.</h1>
			<p class="bbq-shop__lead">Explorez les gammes et trouvez l’équipement adapté à votre espace et à votre façon de partager.</p>
		</div>
	</section>

	<section class="bbq-shop__categories" aria-labelledby="shop-categories-title">
		<div class="bbq-shop__inner">
			<h2 id="shop-categories-title" class="titre-h2-section">Explorez nos gammes<img class="titre-h2-section__trait" src="<?php echo esc_url( $underline ); ?>" alt="" aria-hidden="true" width="76" height="6"></h2>
			<nav class="bbq-shop__category-nav" aria-label="Catégories de produits">
				<a class="bbq-shop__category-link" href="<?php echo esc_url( $shop_url ); ?>" <?php if ( ! $term && ! $types && ! is_search() ) : ?>aria-current="page"<?php endif; ?>>Tous les produits</a>
				<?php foreach ( $categories as $category ) : ?>
					<?php $category_url = get_term_link( $category ); if ( is_wp_error( $category_url ) ) { continue; } ?>
					<a class="bbq-shop__category-link" href="<?php echo esc_url( $category_url ); ?>" <?php if ( $term && (int) $term->term_id === (int) $category->term_id ) : ?>aria-current="page"<?php endif; ?>><?php echo esc_html( $category->name ); ?></a>
				<?php endforeach; ?>
			</nav>
		</div>
	</section>

	<section class="bbq-shop__catalogue" aria-labelledby="shop-catalogue-title">
		<div class="bbq-shop__inner">
			<?php woocommerce_output_all_notices(); ?>
			<div class="bbq-shop__heading">
				<h2 id="shop-catalogue-title"><?php echo esc_html( $catalogue_title ); ?></h2>
				<p><?php global $wp_query; echo esc_html( sprintf( _n( '%s produit', '%s produits', $wp_query->found_posts, 'bbq-run' ), number_format_i18n( $wp_query->found_posts ) ) ); ?></p>
			</div>

			<div class="bbq-shop__layout">
				<aside class="bbq-shop__filters" aria-labelledby="shop-filter-title">
					<h3 id="shop-filter-title">Affiner la recherche</h3>
					<a class="bbq-shop__reset" href="<?php echo esc_url( $shop_url ); ?>">Réinitialiser les filtres</a>
					<form id="bbq-shop-filters" method="get" action="<?php echo esc_url( $action_url ); ?>">
						<input type="hidden" name="post_type" value="product">
						<fieldset class="bbq-shop__filter-group">
							<legend>Type de braai</legend>
							<?php foreach ( $categories as $category ) : ?>
								<label class="bbq-shop__check"><input type="checkbox" name="bbq_type[]" value="<?php echo esc_attr( $category->slug ); ?>" <?php checked( in_array( $category->slug, $types, true ) ); ?>><span><?php echo esc_html( $category->name ); ?></span></label>
							<?php endforeach; ?>
						</fieldset>
						<fieldset class="bbq-shop__filter-group">
							<legend>Budget (<?php echo esc_html( get_woocommerce_currency_symbol() ); ?>)</legend>
							<div class="bbq-shop__price-fields">
								<label for="shop-min-price">Prix minimum</label>
								<input id="shop-min-price" type="number" name="min_price" min="0" step="0.01" inputmode="decimal" placeholder="Prix minimum" value="<?php echo esc_attr( bbq_run_shop_value( 'min_price' ) ); ?>">
								<label for="shop-max-price">Prix maximum</label>
								<input id="shop-max-price" type="number" name="max_price" min="0" step="0.01" inputmode="decimal" placeholder="Prix maximum" value="<?php echo esc_attr( bbq_run_shop_value( 'max_price' ) ); ?>">
							</div>
						</fieldset>
						<?php if ( $usages ) : ?>
							<fieldset class="bbq-shop__filter-group">
								<legend>Usage</legend>
								<label class="screen-reader-text" for="shop-usage">Choisir un usage</label>
								<select name="bbq_usage" id="shop-usage">
									<option value="">Tous les usages</option>
									<?php foreach ( $usages as $usage ) : ?>
										<option value="<?php echo esc_attr( $usage->slug ); ?>" <?php selected( bbq_run_shop_value( 'bbq_usage' ), $usage->slug ); ?>><?php echo esc_html( $usage->name ); ?></option>
									<?php endforeach; ?>
								</select>
							</fieldset>
						<?php endif; ?>
						<button class="bbq-cta bbq-cta--compact bbq-shop__apply" type="submit">Appliquer les filtres</button>
					</form>
				</aside>

				<div class="bbq-shop__results">
					<div class="bbq-shop__toolbar">

						<div class="bbq-shop__search" role="search" aria-label="Rechercher dans le catalogue">
							<label for="shop-search">Rechercher un produit</label>
							<input form="bbq-shop-filters" id="shop-search" type="search" name="s" value="<?php echo esc_attr( get_search_query( false ) ); ?>" placeholder="Rechercher un produit…">
							<button class="bbq-cta" form="bbq-shop-filters" type="submit" aria-label="Lancer la recherche">Rechercher</button>
						</div>
						<div class="bbq-shop__sort">
							<label for="shop-orderby">Trier les produits</label>
							<select form="bbq-shop-filters" id="shop-orderby" name="orderby">
								<?php foreach ( $sort_options as $value => $label ) : ?>
									<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $orderby, $value ); ?>><?php echo esc_html( $label ); ?></option>
								<?php endforeach; ?>
							</select>
							<button class="bbq-cta" form="bbq-shop-filters" type="submit">Trier</button>
						</div>
					</div>
					<?php if ( woocommerce_product_loop() ) : ?>
						<div class="bbq-shop__products">
							<?php while ( have_posts() ) : the_post(); ?>
								<?php do_action( 'woocommerce_shop_loop' ); get_template_part( 'template-parts/shop/product-card' ); ?>
							<?php endwhile; ?>
						</div>
						<div class="bbq-shop__pagination"><?php woocommerce_pagination(); ?></div>
					<?php else : ?>
						<div class="bbq-shop__empty"><p>Aucun produit ne correspond à votre recherche.</p><a class="bbq-cta" href="<?php echo esc_url( $shop_url ); ?>">Voir tous les produits</a></div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>

	<section class="bbq-shop__guide" aria-labelledby="shop-guide-title">
		<div class="bbq-shop__inner">
			<h2 id="shop-guide-title" class="titre-h2-section">Besoin d’aide pour choisir ?<img class="titre-h2-section__trait" src="<?php echo esc_url( $underline ); ?>" alt="" aria-hidden="true" width="76" height="6"></h2>
			<p>Avant de comparer les modèles, pensez à votre espace, à votre installation et à vos habitudes de cuisson.</p>
			<div class="bbq-shop__guide-grid">
				<article class="bbq-shop__guide-card"><span aria-hidden="true">01</span><h3>Votre espace</h3><p>Mesurez l’emplacement disponible et consultez les consignes d’installation de chaque modèle.</p></article>
				<article class="bbq-shop__guide-card"><span aria-hidden="true">02</span><h3>Votre usage</h3><p>Repas au jardin, sorties en camping ou cuisine extérieure : partez de vos habitudes.</p></article>
				<article class="bbq-shop__guide-card"><span aria-hidden="true">03</span><h3>Vos équipements</h3><p>Comparez les dimensions, le combustible prévu et les accessoires compatibles sur chaque fiche.</p></article>
			</div>
			<a class="bbq-cta bbq-cta--compact bbq-shop__contact" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Nous contacter</a>
		</div>
	</section>
</main>
<?php get_footer(); ?>
