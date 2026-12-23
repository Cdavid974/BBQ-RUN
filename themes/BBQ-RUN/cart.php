<?php
/** Page panier BBQ RUN. */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="primary" class="bbq-cart-page">
	<section class="bbq-cart__intro" aria-labelledby="cart-title">
		<img class="bbq-cart__intro-image" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/galerie/braai-piscine.webp' ) ); ?>" alt="Braai Home Fires allumé sur une terrasse au bord d’une piscine au crépuscule" width="2000" height="1330" fetchpriority="high">
		<div class="bbq-cart__inner">
			<p class="bbq-cart__eyebrow">VOTRE SÉLECTION BBQ RUN</p>
			<h1 id="cart-title">Mon panier</h1>
			<p class="bbq-cart__lead">Retrouvez vos articles et vérifiez votre sélection avant de passer commande.</p>
		</div>
	</section>
	<section class="bbq-cart__content" aria-label="Articles et récapitulatif du panier">
		<div class="bbq-cart__inner">
			<?php echo do_shortcode( '[woocommerce_cart]' ); ?>
		</div>
	</section>
	<section class="bbq-cart__help" aria-labelledby="cart-help-title">
		<div class="bbq-cart__inner">
			<h2 id="cart-help-title" class="titre-h2-section">Avant de finaliser votre commande<img class="titre-h2-section__trait" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/presentation-braai/title-underline.svg' ) ); ?>" alt="" aria-hidden="true" width="76" height="6"></h2>
			<div class="bbq-cart__help-grid">
				<article><h3>Vérifiez votre sélection</h3><p>Relisez les références, les options et les quantités avant de poursuivre.</p></article>
				<article><h3>Préparez votre installation</h3><p>Consultez les dimensions et les consignes de chaque braai.</p></article>
				<article><h3>Une question ?</h3><p>Contactez-nous pour préciser un modèle ou votre projet.</p></article>
			</div>
			<a class="bbq-cta bbq-cart__cta" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Nous contacter</a>
		</div>
	</section>
</main>
<?php get_footer(); ?>
