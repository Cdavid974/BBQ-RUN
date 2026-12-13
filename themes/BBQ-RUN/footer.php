<?php
/**
 * Pied de page du thème BBQ RUN.
 *
 * @package BBQ_RUN
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$bbq_run_page_url = static function ( $path, $fallback ) {
	$page = get_page_by_path( $path );

	return $page && 'publish' === $page->post_status ? get_permalink( $page ) : home_url( $fallback );
};

$bbq_run_shop_permalink = static function () {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		$shop_url = wc_get_page_permalink( 'shop' );
		if ( $shop_url ) {
			return $shop_url;
		}
	}

	return home_url( '/mon-braai/' );
};

$bbq_run_product_category_url = static function ( $slug ) use ( $bbq_run_shop_permalink ) {
	if ( function_exists( 'get_term_by' ) && function_exists( 'get_term_link' ) ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $term ) {
			$url = get_term_link( $term );
			if ( ! is_wp_error( $url ) ) {
				return $url;
			}
		}
	}

	return $bbq_run_shop_permalink();
};

$bbq_run_shop_url    = $bbq_run_shop_permalink();
$bbq_run_contact_url = $bbq_run_page_url( 'contact', '/contact/' );
$bbq_run_privacy_url = get_privacy_policy_url();
$bbq_run_legal_page  = get_page_by_path( 'mentions-legales' );
?>
			<?php do_action( 'astra_content_bottom' ); ?>
		</div>
	</div>
	<?php do_action( 'astra_content_after' ); ?>
</div>

<footer class="bbq-footer" aria-label="Pied de page">
	<div class="bbq-footer__inner">
		<div class="bbq-footer__main">
			<div class="bbq-footer__brand">
				<a class="bbq-footer__logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="BBQ RUN — Accueil">
					<img class="bbq-footer__logo" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/logos/Logo.svg' ); ?>" alt="BBQ RUN — Accueil" width="320" height="68" loading="lazy">
				</a>
				<p>BBQ RUN est votre partenaire pour tous vos besoins en matière de braais. Rejoignez-nous pour vivre des moments inoubliables.</p>
			</div>

			<nav class="bbq-footer__group" aria-label="Navigation de pied de page">
				<h2>Navigation</h2>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Accueil</a></li>
					<li><a href="<?php echo esc_url( $bbq_run_shop_url ); ?>">Mon Braai</a></li>
					<li><a href="<?php echo esc_url( $bbq_run_page_url( 'notre-histoire', '/notre-histoire/' ) ); ?>">Notre histoire</a></li>
					<li><a href="<?php echo esc_url( $bbq_run_page_url( 'astuces-recettes', '/astuces-recettes/' ) ); ?>">Astuces &amp; recettes</a></li>
				</ul>
			</nav>

			<nav class="bbq-footer__group" aria-label="Nos gammes de produits">
				<h2>Nos gammes</h2>
				<ul>
					<li><a href="<?php echo esc_url( $bbq_run_product_category_url( 'braai-autoportant' ) ); ?>">Braais autoportants</a></li>
					<li><a href="<?php echo esc_url( $bbq_run_product_category_url( 'braai-encastrable' ) ); ?>">Braais encastrables</a></li>
					<li><a href="<?php echo esc_url( $bbq_run_product_category_url( 'accessoires' ) ); ?>">Accessoires</a></li>
				</ul>
			</nav>

			<div class="bbq-footer__group bbq-footer__contact">
				<h2>À votre écoute</h2>
				<p>Une question sur votre projet ou nos produits&nbsp;? Notre équipe vous accompagne.</p>
				<a class="bbq-footer__contact-link" href="<?php echo esc_url( $bbq_run_contact_url ); ?>">Contacter BBQ RUN <span aria-hidden="true">→</span></a>
			</div>
		</div>

		<div class="bbq-footer__bottom">
			<p class="bbq-footer__copyright">&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
			<nav class="bbq-footer__legal" aria-label="Informations légales">
				<?php if ( $bbq_run_privacy_url ) : ?>
					<a href="<?php echo esc_url( $bbq_run_privacy_url ); ?>">Confidentialité</a>
				<?php endif; ?>
				<?php if ( $bbq_run_legal_page && 'publish' === $bbq_run_legal_page->post_status ) : ?>
					<a href="<?php echo esc_url( get_permalink( $bbq_run_legal_page ) ); ?>">Mentions légales</a>
				<?php endif; ?>
			</nav>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
