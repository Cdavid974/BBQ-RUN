<?php
/**
 * Modèle de la page d'accueil BBQ RUN.
 *
 * @package BBQ_RUN
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$bbq_video_url = 'https://youtu.be/3RkFeUkDYoc';
$bbq_catalogue_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : '';
if ( ! $bbq_catalogue_url ) {
	$bbq_catalogue_url = home_url( '/boutique/' );
}

wp_enqueue_style(
	'bbq-run-front-page-style',
	get_theme_file_uri( 'assets/css/front-page.css' ),
	array( 'bbq-run-global-style' ),
	filemtime( get_theme_file_path( 'assets/css/front-page.css' ) )
);
wp_enqueue_script(
	'bbq-run-front-page',
	get_theme_file_uri( 'assets/js/front-page.js' ),
	array(),
	filemtime( get_theme_file_path( 'assets/js/front-page.js' ) ),
	true
);

get_header();
?>

<main id="primary" class="site-main">
	<section class="bbq-hero" aria-labelledby="bbq-hero-title" data-bbq-hero>
		<div class="bbq-hero__slider" aria-hidden="true">
			<?php
			$hero_slide_descriptions = array(
				__( 'Braai encastrable allumé dans un espace repas aux murs de pierre', 'bbq-run' ),
				__( 'Braai sous une terrasse couverte près d’une piscine au crépuscule', 'bbq-run' ),
				__( 'Braai encastrable allumé au-dessus d’une réserve de bois, près d’une table', 'bbq-run' ),
				__( 'Un homme cuisine au feu de bois sur un braai autoportant en plein air', 'bbq-run' ),
				__( 'Braai allumé dans une cuisine ouverte de restaurant', 'bbq-run' ),
			);

			foreach ( $hero_slide_descriptions as $slide_index => $slide_description ) :
				$slide_number = $slide_index + 1;
			?>
				<figure class="bbq-hero__slide<?php echo 1 === $slide_number ? ' is-active' : ''; ?>" data-bbq-hero-slide>
					<img
						src="<?php echo esc_url( get_theme_file_uri( 'assets/images/slider-hero/desktop/slide-0' . $slide_number . '.jpeg' ) ); ?>"
						alt="<?php echo esc_attr( $slide_description ); ?>"
						loading="<?php echo 1 === $slide_number ? 'eager' : 'lazy'; ?>"
						<?php echo 1 === $slide_number ? 'fetchpriority="high"' : ''; ?>
					>
				</figure>
			<?php endforeach; ?>
		</div>

		<div class="bbq-hero__content">
			<h1 id="bbq-hero-title" class="bbq-hero__title">
				<?php echo nl2br( esc_html( "Bienvenue chez\nBBQ RUN" ) ); ?>
			</h1>

			<p class="bbq-hero__description">
				<?php esc_html_e( 'Découvrez le braai sud-africain au feu de bois et réunissez vos proches autour de moments gourmands et conviviaux, ici à La Réunion.', 'bbq-run' ); ?>
			</p>

			<a class="bbq-cta bbq-hero__cta" href="<?php echo esc_url( $bbq_catalogue_url ); ?>">
				<span><?php esc_html_e( 'Découvrir nos braais', 'bbq-run' ); ?></span>
				<span class="bbq-hero__cta-icon" aria-hidden="true">
					<img class="bbq-hero__cta-icon-default" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/cta/cta-arrow-01.svg' ) ); ?>" alt="">
					<img class="bbq-hero__cta-icon-hover" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/cta/cta-arrow-04.svg' ) ); ?>" alt="">
				</span>
			</a>
		</div>
	</section>

	<section id="section-presentation-braai" class="presentation-braai" aria-labelledby="presentation-braai-title">
		<div class="presentation-braai__inner">
			<header class="presentation-braai__intro">
				<p class="presentation-braai__eyebrow"><?php esc_html_e( 'L’ESPRIT BRAAI', 'bbq-run' ); ?></p>
				<h2 id="presentation-braai-title" class="titre-h2-section presentation-braai__title">
					<?php esc_html_e( 'Le feu nous rassemble.', 'bbq-run' ); ?>
					<img class="titre-h2-section__trait" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/presentation-braai/title-underline.svg' ) ); ?>" alt="" aria-hidden="true">
				</h2>
			</header>

			<div class="presentation-braai__grid">
				<div class="presentation-braai__column presentation-braai__column--left">
					<div class="presentation-braai__copy">
						<p><?php esc_html_e( 'Le braai, c’est une cuisson sur la grille et une tradition sud-africaine de partage. On prépare le feu, on laisse naître les braises, puis on cuisine pendant que les conversations se prolongent.', 'bbq-run' ); ?></p>
						<p><?php esc_html_e( 'Avec BBQ RUN, cet esprit prend place à La Réunion. Autoportant ou encastrable, le braai au feu de bois invite à se retrouver dehors et à faire du repas un moment à vivre ensemble.', 'bbq-run' ); ?></p>
					</div>
					<figure class="presentation-braai__image presentation-braai__image--encastrable">
						<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/presentation-braai/braai-encastrable.png' ) ); ?>" alt="<?php esc_attr_e( 'Braai encastrable au feu de bois dans une cuisine extérieure', 'bbq-run' ); ?>" loading="lazy">
					</figure>
				</div>

				<figure class="presentation-braai__image presentation-braai__image--exterieur">
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/presentation-braai/braai-exterieur.png' ) ); ?>" alt="<?php esc_attr_e( 'Braai autoportant au bord d’un lac au coucher du soleil', 'bbq-run' ); ?>" loading="lazy">
				</figure>
			</div>
		</div>
	</section>

	<section id="section-autour-du-feu" class="autour-du-feu" aria-labelledby="autour-du-feu-title">
		<div class="autour-du-feu__inner">
			<div class="autour-du-feu__content">
				<h2 id="autour-du-feu-title" class="titre-h2-section titre-h2-section--clair">
					<?php esc_html_e( 'Autour du feu, tout se partage.', 'bbq-run' ); ?>
					<img class="titre-h2-section__trait" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/presentation-braai/title-underline.svg' ) ); ?>" alt="" aria-hidden="true">
				</h2>
				<p class="autour-du-feu__description"><?php esc_html_e( 'La chaleur du braai. Le plaisir de cuisiner. Le bonheur d’être ensemble.', 'bbq-run' ); ?></p>
			</div>
			<div class="autour-du-feu__video-placeholder">
				<img class="autour-du-feu__video-preview" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/autour-du-feu/video-preview.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Aperçu de la vidéo : cuisson au feu de bois sur un braai Home Fires', 'bbq-run' ); ?>" width="1280" height="720" loading="lazy">
				<button class="autour-du-feu__video-trigger" type="button" data-bbq-video-trigger data-bbq-video-url="<?php echo esc_url( $bbq_video_url ); ?>" aria-label="<?php esc_attr_e( 'Lire la vidéo YouTube', 'bbq-run' ); ?>" aria-haspopup="dialog" aria-controls="bbq-video-dialog"></button>
			</div>
		</div>
	</section>

	<section id="section-gammes" class="gammes-braai" aria-labelledby="gammes-braai-title">
		<div class="gammes-braai__inner">
			<header class="gammes-braai__intro">
				<h2 id="gammes-braai-title" class="titre-h2-section gammes-braai__title">
					<?php esc_html_e( 'Deux façons de vivre le braai', 'bbq-run' ); ?>
					<img class="titre-h2-section__trait" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/presentation-braai/title-underline.svg' ) ); ?>" alt="" aria-hidden="true">
				</h2>
				<p class="gammes-braai__subtitle"><?php esc_html_e( 'Autoportant ou encastrable, trouvez le braai adapté à votre espace.', 'bbq-run' ); ?></p>
			</header>

			<?php
			$gammes_braai = array(
				array(
					'slug'        => 'autoportant',
					'title'       => __( 'Braais autoportants', 'bbq-run' ),
					'description' => __( 'Installé sur une terrasse ou dans un jardin, le braai autoportant crée un espace de cuisson dédié. Il trouve sa place dans un coin repas pensé pour profiter du plein air. On prépare les braises, on cuisine sur la grille et on partage le repas dehors, autour du feu.', 'bbq-run' ),
					'image'       => 'braai-autoportant.jpg',
					'alt'         => __( 'Braai autoportant allumé sur une terrasse, avec une réserve de bois', 'bbq-run' ),
				),
				array(
					'slug'        => 'encastrable',
					'title'       => __( 'Braais encastrables', 'bbq-run' ),
					'description' => __( 'Intégré à une cuisine extérieure, le braai encastrable s’inscrit au cœur de votre aménagement. Il devient le point de cuisson autour duquel organiser le plan de travail et l’espace repas. Préparez le feu, cuisinez sur la grille et prolongez le moment avec vos proches.', 'bbq-run' ),
					'image'       => 'braai-encastrable.jpg',
					'alt'         => __( 'Braai encastrable intégré à une cuisine extérieure en pierre, près d’un évier', 'bbq-run' ),
				),
			);

			foreach ( $gammes_braai as $gamme_index => $gamme ) :
				$gamme_url = $bbq_catalogue_url;
				$gamme_term = get_term_by( 'slug', $gamme['slug'], 'product_cat' );
				if ( $gamme_term && ! is_wp_error( $gamme_term ) ) {
					$term_url = get_term_link( $gamme_term );
					if ( ! is_wp_error( $term_url ) ) {
						$gamme_url = $term_url;
					}
				}
				$gamme_id = 'gammes-braai-' . ( $gamme_index + 1 );
			?>
				<article class="gammes-braai__row<?php echo 1 === $gamme_index ? ' gammes-braai__row--reverse' : ''; ?>" aria-labelledby="<?php echo esc_attr( $gamme_id ); ?>">
					<figure class="gammes-braai__image">
						<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/gammes/' . $gamme['image'] ) ); ?>" alt="<?php echo esc_attr( $gamme['alt'] ); ?>" width="<?php echo 1 === $gamme_index ? '1065' : '1194'; ?>" height="799" loading="lazy">
					</figure>
					<div class="gammes-braai__content">
						<h3 id="<?php echo esc_attr( $gamme_id ); ?>" class="gammes-braai__heading"><?php echo esc_html( $gamme['title'] ); ?></h3>
						<p class="gammes-braai__description"><?php echo esc_html( $gamme['description'] ); ?></p>
						<a class="bbq-cta gammes-braai__cta" href="<?php echo esc_url( $gamme_url ); ?>"><?php esc_html_e( 'Découvrir la gamme', 'bbq-run' ); ?></a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</section>

	<section id="section-notre-histoire" class="histoire-bbq-run" aria-labelledby="histoire-bbq-run-title">
		<div class="histoire-bbq-run__inner">
			<div class="histoire-bbq-run__intro">
				<h2 id="histoire-bbq-run-title" class="titre-h2-section histoire-bbq-run__title">
					<?php esc_html_e( 'En savoir plus sur BBQ RUN', 'bbq-run' ); ?>
					<img class="titre-h2-section__trait" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/presentation-braai/title-underline.svg' ) ); ?>" alt="" aria-hidden="true">
				</h2>
				<div class="histoire-bbq-run__invitation">
					<p class="histoire-bbq-run__copy"><?php esc_html_e( 'Découvrez la culture du braai, inspirée de la tradition sud-africaine de cuisson au feu de bois, et les valeurs de partage que nous souhaitons faire vivre à La Réunion.', 'bbq-run' ); ?></p>
					<a class="bbq-cta histoire-bbq-run__cta" href="<?php echo esc_url( home_url( '/notre-histoire/' ) ); ?>">
						<span><?php esc_html_e( 'Notre histoire', 'bbq-run' ); ?></span>
						<span class="histoire-bbq-run__cta-icon" aria-hidden="true">
							<img class="histoire-bbq-run__cta-icon-default" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/notre-histoire/cta-arrow.svg' ) ); ?>" alt="">
							<img class="histoire-bbq-run__cta-icon-hover" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/notre-histoire/cta-arrow-hover.svg' ) ); ?>" alt="">
						</span>
					</a>
				</div>
			</div>
			<div class="histoire-bbq-run__gallery" role="group" aria-label="<?php esc_attr_e( 'Le braai en situation', 'bbq-run' ); ?>">
				<figure class="histoire-bbq-run__photo histoire-bbq-run__photo--main">
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/galerie/braai-jardin.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Braai autoportant allumé dans un jardin, avec une réserve de bois en dessous', 'bbq-run' ); ?>" width="2000" height="1500" loading="lazy">
				</figure>
				<div class="histoire-bbq-run__gallery-side">
					<figure class="histoire-bbq-run__photo">
						<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/galerie/braai-terrasse.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Braai encastrable allumé sur une terrasse, près d’une table dressée', 'bbq-run' ); ?>" width="2000" height="1324" loading="lazy">
					</figure>
					<figure class="histoire-bbq-run__photo">
						<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/galerie/braai-piscine.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Braai encastrable allumé près d’une piscine éclairée au crépuscule', 'bbq-run' ); ?>" width="2000" height="1330" loading="lazy">
					</figure>
				</div>
			</div>
		</div>
	</section>

	<section id="section-selection-produits" class="selection-produits" aria-labelledby="selection-produits-title">
		<div class="selection-produits__inner">
			<header class="selection-produits__intro">
				<h2 id="selection-produits-title" class="titre-h2-section selection-produits__title">
					<?php esc_html_e( 'Trouver votre prochain braai', 'bbq-run' ); ?>
					<img class="titre-h2-section__trait" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/presentation-braai/title-underline.svg' ) ); ?>" alt="" aria-hidden="true">
				</h2>
				<p class="selection-produits__subtitle"><?php esc_html_e( 'Une première sélection pour découvrir nos deux gammes.', 'bbq-run' ); ?></p>
			</header>

			<?php
			$selection_catalogue_url = $bbq_catalogue_url;
			$selection_produits = array(
				array(
					'slug' => 'autoportant',
					'name' => __( 'Hexagon 1000', 'bbq-run' ),
					'type' => __( 'Autoportant', 'bbq-run' ),
					'image' => 'hexagon-1000.png',
					'alt' => __( 'Braai autoportant Hexagon 1000 avec son conduit et son chapeau de cheminée', 'bbq-run' ),
					'class' => 'selection-produits__card--hexagon-1000',
				),
				array(
					'slug' => 'encastrable',
					'name' => __( 'Super De Luxe', 'bbq-run' ),
					'type' => __( 'Encastrable', 'bbq-run' ),
					'image' => 'super-de-luxe-desktop.png',
					'alt' => __( 'Braai encastrable Super De Luxe, grille et foyer ouverts', 'bbq-run' ),
					'class' => 'selection-produits__card--super-de-luxe',
				),
				array(
					'slug' => 'autoportant',
					'name' => __( 'Hexagon 800', 'bbq-run' ),
					'type' => __( 'Autoportant', 'bbq-run' ),
					'image' => 'hexagon-800.png',
					'alt' => __( 'Braai autoportant Hexagon 800 avec son conduit et son chapeau de cheminée', 'bbq-run' ),
					'class' => 'selection-produits__card--hexagon-800',
				),
				array(
					'slug' => 'autoportant',
					'name' => __( '800 Super Deluxe', 'bbq-run' ),
					'type' => __( 'Autoportant', 'bbq-run' ),
					'image' => '',
					'attachment_id' => 120,
					'product_id' => 119,
					'alt' => __( 'Braai autoportant 800 Super Deluxe avec son conduit et son chapeau de cheminée', 'bbq-run' ),
					'class' => 'selection-produits__card--800-super-deluxe',
				),
			);
			?>
			<div class="selection-produits__grid">
				<?php foreach ( $selection_produits as $produit ) :
					$produit_url = $selection_catalogue_url;
					$produit_term = get_term_by( 'slug', $produit['slug'], 'product_cat' );
					if ( $produit_term && ! is_wp_error( $produit_term ) ) {
						$term_url = get_term_link( $produit_term );
						if ( ! is_wp_error( $term_url ) ) {
							$produit_url = $term_url;
						}
					}
					if ( ! empty( $produit['product_id'] ) && 'product' === get_post_type( $produit['product_id'] ) && 'publish' === get_post_status( $produit['product_id'] ) ) {
						$produit_url = get_permalink( $produit['product_id'] );
					}
				?>
					<article class="selection-produits__card <?php echo esc_attr( $produit['class'] ); ?>">
						<figure class="selection-produits__image">
							<?php if ( ! empty( $produit['attachment_id'] ) ) : ?>
								<?php echo wp_get_attachment_image( $produit['attachment_id'], 'large', false, array( 'alt' => $produit['alt'], 'loading' => 'lazy' ) ); ?>
							<?php elseif ( 'super-de-luxe-desktop.png' === $produit['image'] ) : ?>
								<picture>
									<source media="(max-width: 767px)" srcset="<?php echo esc_url( get_theme_file_uri( 'assets/images/selection-produits/super-de-luxe-mobile.png' ) ); ?>">
									<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/selection-produits/' . $produit['image'] ) ); ?>" alt="<?php echo esc_attr( $produit['alt'] ); ?>" width="1008" height="886" loading="lazy">
								</picture>
							<?php else : ?>
								<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/selection-produits/' . $produit['image'] ) ); ?>" alt="<?php echo esc_attr( $produit['alt'] ); ?>" width="<?php echo 'hexagon-1000.png' === $produit['image'] ? '2634' : '2170'; ?>" height="<?php echo 'hexagon-1000.png' === $produit['image'] ? '2057' : '2162'; ?>" loading="lazy">
							<?php endif; ?>
						</figure>
						<div class="selection-produits__details">
							<h3 class="selection-produits__name"><?php echo esc_html( $produit['name'] . ' · ' . $produit['type'] ); ?></h3>
							<p class="selection-produits__availability"><?php esc_html_e( 'Prix et délai à renseigner', 'bbq-run' ); ?></p>
						</div>
						<a class="bbq-cta selection-produits__card-cta" href="<?php echo esc_url( $produit_url ); ?>"><?php esc_html_e( 'Voir le modèle', 'bbq-run' ); ?></a>
					</article>
				<?php endforeach; ?>
			</div>

			<a class="bbq-cta selection-produits__all-cta" href="<?php echo esc_url( $selection_catalogue_url ); ?>">
				<span><?php esc_html_e( 'Explorer tous nos modèles', 'bbq-run' ); ?></span>
				<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/selection-produits/cta-arrow.svg' ) ); ?>" alt="" aria-hidden="true" width="16" height="16">
			</a>
		</div>
	</section>

	<div class="bbq-home-suite">
	<section id="section-accompagnement-braai" class="accompagnement-braai" aria-labelledby="accompagnement-braai-title">
		<img class="accompagnement-braai__background" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/galerie/braai-interieur.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Braai encastrable allumé dans un espace repas aux murs de pierre', 'bbq-run' ); ?>" width="2000" height="1125" loading="lazy">
		<div class="accompagnement-braai__inner">
			<h2 id="accompagnement-braai-title" class="titre-h2-section titre-h2-section--clair accompagnement-braai__title">
				<?php esc_html_e( 'Un accompagnement pour votre commande', 'bbq-run' ); ?>
				<img class="titre-h2-section__trait" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/presentation-braai/title-underline.svg' ) ); ?>" alt="" aria-hidden="true">
			</h2>
			<div class="accompagnement-braai__steps">
				<?php
				$accompagnement_etapes = array(
					array(
						'title' => __( 'Bien choisir votre modèle', 'bbq-run' ),
						'description' => __( 'Les deux gammes et leurs caractéristiques, pour trouver le modèle qui vous correspond.', 'bbq-run' ),
						'icon' => 'choisir.svg',
						'mobile_icon' => 'choisir-mobile.svg',
						'class' => 'accompagnement-braai__step--choisir',
					),
					array(
						'title' => __( 'Préciser votre projet', 'bbq-run' ),
						'description' => __( 'Échangeons sur votre espace et vos besoins d’installation.', 'bbq-run' ),
						'icon' => 'mesurer.svg',
						'mobile_icon' => 'mesurer-mobile.svg',
						'class' => 'accompagnement-braai__step--mesurer',
					),
					array(
						'title' => __( 'Valider en toute clarté', 'bbq-run' ),
						'description' => __( 'Disponibilité, délai, prix total et conditions précisés avant validation.', 'bbq-run' ),
						'icon' => 'valider.svg',
						'mobile_icon' => 'valider-mobile.svg',
						'class' => 'accompagnement-braai__step--valider',
					),
				);
				foreach ( $accompagnement_etapes as $etape ) :
				?>
					<article class="accompagnement-braai__step <?php echo esc_attr( $etape['class'] ); ?>">
						<picture class="accompagnement-braai__icon">
							<source media="(max-width: 767px)" srcset="<?php echo esc_url( get_theme_file_uri( 'assets/images/accompagnement/' . $etape['mobile_icon'] ) ); ?>">
							<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/accompagnement/' . $etape['icon'] ) ); ?>" alt="" aria-hidden="true" loading="lazy">
						</picture>
						<h3 class="accompagnement-braai__step-title"><?php echo esc_html( $etape['title'] ); ?></h3>
						<p class="accompagnement-braai__step-description"><?php echo esc_html( $etape['description'] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section id="section-contact-braai" class="contact-braai" aria-labelledby="contact-braai-title">
		<div class="contact-braai__inner">
			<h2 id="contact-braai-title" class="titre-h2-section contact-braai__title">
				<?php esc_html_e( 'Parlons de votre projet.', 'bbq-run' ); ?>
				<img class="titre-h2-section__trait" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/presentation-braai/title-underline.svg' ) ); ?>" alt="" aria-hidden="true">
			</h2>
			<p class="contact-braai__description"><?php esc_html_e( 'Une question sur un modèle ou sur votre installation ? Présentez-nous vos envies.', 'bbq-run' ); ?></p>
			<a class="bbq-cta contact-braai__cta" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contacter BBQ RUN', 'bbq-run' ); ?></a>
		</div>
	</section>

	<section id="section-galerie" class="galerie-braai" aria-labelledby="galerie-braai-title">
		<div class="galerie-braai__inner">
			<header class="galerie-braai__intro">
				<h2 id="galerie-braai-title" class="titre-h2-section galerie-braai__title">
					<span class="galerie-braai__title-desktop"><?php esc_html_e( 'Le braai en images', 'bbq-run' ); ?></span>
					<span class="galerie-braai__title-mobile"><?php esc_html_e( 'Notre univers en images', 'bbq-run' ); ?></span>
					<img class="titre-h2-section__trait" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/presentation-braai/title-underline.svg' ) ); ?>" alt="" aria-hidden="true">
				</h2>
				<p class="galerie-braai__subtitle galerie-braai__subtitle--desktop"><?php esc_html_e( 'Des braises, des repas et des moments à partager.', 'bbq-run' ); ?></p>
				<p class="galerie-braai__subtitle galerie-braai__subtitle--mobile"><?php esc_html_e( 'Des braais Home Fires en situation, entre cuisine extérieure, feu de bois et moments à partager.', 'bbq-run' ); ?></p>
			</header>

			<div class="galerie-braai__grid galerie-braai__grid--desktop" aria-label="<?php esc_attr_e( 'Galerie photo du braai', 'bbq-run' ); ?>">
				<figure class="galerie-braai__photo galerie-braai__photo--jardin">
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/galerie/braai-jardin.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Braai autoportant au feu de bois dans un jardin', 'bbq-run' ); ?>" width="2000" height="1500" loading="lazy">
				</figure>
				<figure class="galerie-braai__photo galerie-braai__photo--terrasse">
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/galerie/braai-terrasse.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Braai encastrable et table dressée sur une terrasse', 'bbq-run' ); ?>" width="2000" height="1324" loading="lazy">
				</figure>
				<figure class="galerie-braai__photo galerie-braai__photo--potjie">
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/galerie/potjie.png' ) ); ?>" alt="<?php esc_attr_e( 'Marmite potjie qui mijote près du feu de bois', 'bbq-run' ); ?>" width="252" height="268" loading="lazy">
				</figure>
				<figure class="galerie-braai__photo galerie-braai__photo--interieur">
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/galerie/braai-interieur.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Braai encastrable dans une pièce aux murs de pierre', 'bbq-run' ); ?>" width="2000" height="1125" loading="lazy">
				</figure>
				<figure class="galerie-braai__photo galerie-braai__photo--cuisine">
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/galerie/cuisine-plein-air.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Un homme prépare un repas sur un braai en plein air', 'bbq-run' ); ?>" width="2000" height="1500" loading="lazy">
				</figure>
				<figure class="galerie-braai__photo galerie-braai__photo--piscine">
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/galerie/braai-piscine.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Braai allumé sur une terrasse près d’une piscine', 'bbq-run' ); ?>" width="2000" height="1330" loading="lazy">
				</figure>
			</div>

			<div class="galerie-braai__grid galerie-braai__grid--mobile" aria-label="<?php esc_attr_e( 'Galerie photo du braai', 'bbq-run' ); ?>">
				<figure class="galerie-braai__photo">
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/gammes/braai-autoportant.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Braai autoportant allumé sur une terrasse, avec une réserve de bois', 'bbq-run' ); ?>" width="1194" height="799" loading="lazy">
				</figure>
				<figure class="galerie-braai__photo">
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/gammes/braai-encastrable.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Braai encastrable dans une cuisine extérieure en pierre, près d’un évier', 'bbq-run' ); ?>" width="1065" height="799" loading="lazy">
				</figure>
				<figure class="galerie-braai__photo">
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/galerie/cuisson-mobile.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Saucisses grillées au-dessus des braises sur le braai', 'bbq-run' ); ?>" width="2000" height="1125" loading="lazy">
				</figure>
				<figure class="galerie-braai__photo">
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/galerie/braai-mobile.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Braai autoportant dans un jardin sur une terrasse en pierre', 'bbq-run' ); ?>" width="600" height="360" loading="lazy">
				</figure>
			</div>
		</div>
	</section>
	</div>

	<dialog class="bbq-video-dialog" id="bbq-video-dialog" aria-labelledby="bbq-video-dialog-title">
		<div class="bbq-video-dialog__content">
			<button class="bbq-video-dialog__close" type="button" data-bbq-video-close aria-label="<?php esc_attr_e( 'Fermer la vidéo', 'bbq-run' ); ?>">×</button>
			<h2 class="screen-reader-text" id="bbq-video-dialog-title"><?php esc_html_e( 'Vidéo BBQ RUN', 'bbq-run' ); ?></h2>
			<div class="bbq-video-dialog__player" data-bbq-video-player>
				<p class="bbq-video-dialog__message" data-bbq-video-message><?php esc_html_e( 'La vidéo sera bientôt disponible.', 'bbq-run' ); ?></p>
			</div>
		</div>
	</dialog>
</main>

<?php
get_footer();
