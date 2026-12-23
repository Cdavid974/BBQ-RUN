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

	return home_url( '/boutique/' );
};

$bbq_run_product_category_url = static function ( $slug ) use ( $bbq_run_shop_permalink ) {
	if ( function_exists( 'get_term_by' ) && function_exists( 'get_term_link' ) ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $term && ! is_wp_error( $term ) ) {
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
$bbq_run_faq_page    = get_page_by_path( 'faq' );
if ( ! $bbq_run_faq_page ) {
	$bbq_run_faq_page = get_page_by_path( 'foire-aux-questions' );
}
$bbq_run_terms_page = function_exists( 'wc_get_page_id' ) ? get_post( wc_get_page_id( 'terms' ) ) : null;
if ( ! $bbq_run_terms_page || 'publish' !== $bbq_run_terms_page->post_status ) {
	$bbq_run_terms_page = get_page_by_path( 'conditions-generales-de-vente' );
	if ( ! $bbq_run_terms_page || 'publish' !== $bbq_run_terms_page->post_status ) {
		$bbq_run_terms_page = get_page_by_path( 'cgv' );
	}
}
$bbq_run_legal_items = array(
	'Mentions légales' => $bbq_run_legal_page && 'publish' === $bbq_run_legal_page->post_status ? get_permalink( $bbq_run_legal_page ) : '',
	'Conditions générales de vente (CGV)' => $bbq_run_terms_page && 'publish' === $bbq_run_terms_page->post_status ? get_permalink( $bbq_run_terms_page ) : '',
	'Politique de confidentialité' => $bbq_run_privacy_url,
);
// Renseigner les URL des profils une fois les comptes créés.
$bbq_run_social_profiles = array(
	'instagram' => array( 'label' => 'Instagram', 'icon' => 'instagram', 'url' => '' ),
	'facebook' => array( 'label' => 'Facebook', 'icon' => 'facebook-f', 'url' => '' ),
	'linkedin' => array( 'label' => 'LinkedIn', 'icon' => 'linkedin-in', 'url' => '' ),
	'youtube' => array( 'label' => 'YouTube', 'icon' => 'youtube', 'url' => '' ),
);
?>
			<?php do_action( 'astra_content_bottom' ); ?>
		</div>
	</div>
	<?php do_action( 'astra_content_after' ); ?>

<footer class="bbq-footer" aria-label="Pied de page">
	<div class="bbq-footer__inner">
        <section class="bbq-footer__newsletter" aria-labelledby="footer-newsletter-title">
            <div class="bbq-footer__newsletter-copy">
                <h2 id="footer-newsletter-title" class="titre-h2-section titre-h2-section--clair">Gardons le feu allumé
                    <img class="titre-h2-section__trait" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/presentation-braai/title-underline.svg' ) ); ?>" alt="" aria-hidden="true" width="76" height="6">
                </h2>
                <p>Inscrivez-vous à notre newsletter pour recevoir nos nouveautés, conseils et inspirations autour du braai.</p>
            </div>
            <?php
            // Renseigner le shortcode du formulaire une fois le service newsletter choisi.
            $bbq_run_newsletter_shortcode = get_theme_mod( 'bbq_run_newsletter_shortcode', '' );
            ?>
            <div class="bbq-footer__newsletter-form">
                <?php if ( $bbq_run_newsletter_shortcode ) : ?>
                    <?php echo do_shortcode( $bbq_run_newsletter_shortcode ); ?>
                <?php else : ?>
                    <div class="bbq-footer__newsletter-fields">
                        <label class="screen-reader-text" for="footer-newsletter-email">Votre adresse e-mail</label>
                        <input id="footer-newsletter-email" type="email" placeholder="Votre adresse e-mail" autocomplete="email" disabled aria-describedby="footer-newsletter-status">
                        <button class="bbq-cta bbq-cta--primary bbq-cta--with-icon" type="button" disabled aria-describedby="footer-newsletter-status">
                            <span>Je m’inscris</span>
                            <span class="bbq-cta__icon" aria-hidden="true"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/cta/cta-arrow-01.svg' ) ); ?>" alt="" width="16" height="16"></span>
                        </button>
                    </div>
                    <label class="bbq-footer__newsletter-consent" for="footer-newsletter-consent">
                        <input id="footer-newsletter-consent" type="checkbox" name="newsletter_consent" value="1" required aria-describedby="footer-newsletter-privacy">
                        <span>J’accepte de recevoir par e-mail la newsletter de BBQ RUN : nouveautés, conseils et offres commerciales.</span>
                    </label>
                    <p class="bbq-footer__newsletter-note" id="footer-newsletter-privacy">
                        Vous pourrez vous désinscrire à tout moment grâce au lien présent dans chaque e-mail.
                        <?php if ( $bbq_run_privacy_url ) : ?>
                            <a href="<?php echo esc_url( $bbq_run_privacy_url ); ?>">Politique de confidentialité</a>.
                        <?php endif; ?>
                    </p>
                    <p class="bbq-footer__newsletter-note" id="footer-newsletter-status">Les inscriptions seront bientôt ouvertes.</p>
                <?php endif; ?>
            </div>
        </section>
		<div class="bbq-footer__main">
			<div class="bbq-footer__brand">
				<a class="bbq-footer__logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<img class="bbq-footer__logo" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/logos/Logo.svg' ); ?>" alt="<?php echo esc_attr( sprintf( __( '%s — Accueil', 'bbq-run' ), get_bloginfo( 'name' ) ) ); ?>" width="320" height="68" loading="lazy">
				</a>
				<ul class="bbq-footer__socials" aria-label="Réseaux sociaux">
					<?php foreach ( $bbq_run_social_profiles as $bbq_run_social ) : ?>
						<li>
							<?php if ( $bbq_run_social['url'] ) : ?>
								<a class="bbq-footer__social-icon" href="<?php echo esc_url( $bbq_run_social['url'] ); ?>" target="_blank" rel="noopener noreferrer">
							<?php else : ?>
								<span class="bbq-footer__social-icon">
							<?php endif; ?>
								<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/reseaux-sociaux/' . $bbq_run_social['icon'] . '.svg' ); ?>" alt="<?php echo esc_attr( $bbq_run_social['label'] ); ?>" width="20" height="20" loading="lazy">
							<?php if ( $bbq_run_social['url'] ) : ?></a><?php else : ?></span><?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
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
					<li><a href="<?php echo esc_url( $bbq_run_product_category_url( 'autoportant' ) ); ?>">Braais autoportants</a></li>
					<li><a href="<?php echo esc_url( $bbq_run_product_category_url( 'encastrable' ) ); ?>">Braais encastrables</a></li>
					<li><a href="<?php echo esc_url( $bbq_run_product_category_url( 'accessoires' ) ); ?>">Accessoires</a></li>
				</ul>
			</nav>

			<nav class="bbq-footer__group bbq-footer__legal" aria-label="Informations légales">
				<h2>Informations légales</h2>
				<ul>
					<?php foreach ( $bbq_run_legal_items as $bbq_run_label => $bbq_run_url ) : ?>
						<li>
							<?php if ( $bbq_run_url ) : ?>
								<a href="<?php echo esc_url( $bbq_run_url ); ?>"><?php echo esc_html( $bbq_run_label ); ?></a>
							<?php else : ?>
								<span><?php echo esc_html( $bbq_run_label ); ?></span>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</nav>

			<div class="bbq-footer__group bbq-footer__contact">
				<h2>À votre écoute</h2>
				<p>Une question sur votre projet ou nos produits&nbsp;? Notre équipe vous accompagne.</p>
				<a class="bbq-footer__contact-link" href="<?php echo esc_url( $bbq_run_contact_url ); ?>">Contacter BBQ RUN <span aria-hidden="true">→</span></a>
				<?php if ( $bbq_run_faq_page && 'publish' === $bbq_run_faq_page->post_status ) : ?>
					<a class="bbq-footer__faq" href="<?php echo esc_url( get_permalink( $bbq_run_faq_page ) ); ?>"><?php esc_html_e( 'Questions fréquentes', 'bbq-run' ); ?></a>
				<?php endif; ?>
			</div>
		</div>

		<div class="bbq-footer__bottom">
			<p class="bbq-footer__copyright">&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
		</div>
	</div>
</footer>
</div>

<?php wp_footer(); ?>
</body>
</html>
