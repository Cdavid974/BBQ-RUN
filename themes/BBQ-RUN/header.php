<?php
/**
 * En-tête personnalisé du thème BBQ RUN.
 *
 * @package BBQ_RUN
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="bbq-skip-link screen-reader-text" href="#content">
	<?php esc_html_e( 'Aller au contenu', 'bbq-run' ); ?>
</a>

<div id="page" class="hfeed site">
	<header class="bbq-header" data-bbq-header>
		<div class="bbq-header__inner ast-container">
			<a class="bbq-header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logos/Logo.svg' ) ); ?>" alt="<?php echo esc_attr( sprintf( __( '%s — Accueil', 'bbq-run' ), get_bloginfo( 'name' ) ) ); ?>" width="320" height="68">
			</a>

			<button class="bbq-header__toggle" type="button" aria-controls="bbq-primary-menu" aria-expanded="false" data-bbq-menu-toggle>
				<span class="screen-reader-text"><?php esc_html_e( 'Ouvrir le menu', 'bbq-run' ); ?></span>
				<span aria-hidden="true"></span>
				<span aria-hidden="true"></span>
				<span aria-hidden="true"></span>
			</button>

			<nav class="bbq-header__navigation" aria-label="<?php esc_attr_e( 'Navigation principale', 'bbq-run' ); ?>" data-bbq-menu>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'menu_id'        => 'bbq-primary-menu',
						'container'      => false,
						'fallback_cb'    => false,
					)
				);
				?>
			</nav>

			<div class="bbq-header__icons" aria-label="<?php esc_attr_e( 'Actions du site', 'bbq-run' ); ?>">
				<form class="bbq-header__search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" data-bbq-search>
					<button class="bbq-header__search-toggle" type="button" aria-controls="bbq-header-search" aria-expanded="false" data-bbq-search-toggle>
						<span class="screen-reader-text"><?php esc_html_e( 'Afficher la recherche', 'bbq-run' ); ?></span>
						<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/icones/icons.svg' ) ); ?>" alt="" aria-hidden="true" width="24" height="24">
					</button>
					<div class="bbq-header__search-field">
						<label class="screen-reader-text" for="bbq-header-search">
							<?php esc_html_e( 'Rechercher', 'bbq-run' ); ?>
						</label>
						<input id="bbq-header-search" type="search" name="s" placeholder="<?php esc_attr_e( 'Rechercher', 'bbq-run' ); ?>" data-bbq-search-input>
					</div>
				</form>

				<a href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/panier/' ) ); ?>" aria-label="<?php esc_attr_e( 'Voir le panier', 'bbq-run' ); ?>">
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/icones/icons-3.svg' ) ); ?>" alt="" aria-hidden="true" width="24" height="24">
				</a>

				<a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url() ); ?>" aria-label="<?php esc_attr_e( 'Accéder à mon compte', 'bbq-run' ); ?>">
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/icones/icons-1.svg' ) ); ?>" alt="" aria-hidden="true" width="24" height="24">
				</a>
			</div>
		</div>
	</header>

	<?php do_action( 'astra_content_before' ); ?>
	<div id="content" class="site-content">
		<div class="ast-container">
			<?php do_action( 'astra_content_top' ); ?>
