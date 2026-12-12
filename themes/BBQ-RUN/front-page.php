<?php
/**
 * Modèle de la page d'accueil BBQ RUN.
 *
 * @package BBQ_RUN
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main">
	<section class="bbq-hero" aria-labelledby="bbq-hero-title" data-bbq-hero>
		<div class="bbq-hero__slider" aria-hidden="true">
			<?php for ( $slide_number = 1; $slide_number <= 5; $slide_number++ ) : ?>
				<figure class="bbq-hero__slide<?php echo 1 === $slide_number ? ' is-active' : ''; ?>" data-bbq-hero-slide>
					<img
						src="<?php echo esc_url( get_theme_file_uri( 'assets/images/slider-hero/desktop/slide-0' . $slide_number . '.jpeg' ) ); ?>"
						alt=""
						loading="<?php echo 1 === $slide_number ? 'eager' : 'lazy'; ?>"
						<?php echo 1 === $slide_number ? 'fetchpriority="high"' : ''; ?>
					>
				</figure>
			<?php endfor; ?>
		</div>

		<div class="bbq-hero__content">
			<h1 id="bbq-hero-title" class="bbq-hero__title">
				<?php echo nl2br( esc_html( "Bienvenue chez\nBBQ RUN" ) ); ?>
			</h1>

			<p class="bbq-hero__description">
				<?php esc_html_e( 'Découvrez le braai sud-africain au feu de bois et réunissez vos proches autour de moments gourmands et conviviaux, ici à La Réunion.', 'bbq-run' ); ?>
			</p>

			<a class="bbq-hero__cta" href="<?php echo esc_url( home_url( '/produits/' ) ); ?>">
				<span><?php esc_html_e( 'Découvrir nos braais', 'bbq-run' ); ?></span>
				<span class="bbq-hero__cta-icon" aria-hidden="true">
					<img class="bbq-hero__cta-icon-default" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/cta/cta-arrow-01.svg' ) ); ?>" alt="">
					<img class="bbq-hero__cta-icon-hover" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/cta/cta-arrow-04.svg' ) ); ?>" alt="">
				</span>
			</a>
		</div>
	</section>
</main>

<?php
get_footer();
