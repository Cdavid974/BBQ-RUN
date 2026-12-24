<?php
/**
 * Fonctions du thème enfant BBQ RUN.
 *
 * @package BBQ_RUN
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_stylesheet_directory() . '/inc/shop.php';
require_once get_stylesheet_directory() . '/inc/pricing.php';
require_once get_stylesheet_directory() . '/inc/product.php';
require_once get_stylesheet_directory() . '/inc/cart.php';
require_once get_stylesheet_directory() . '/inc/media.php';

/** Charge la même bannière dans les pages et dans l'éditeur de blocs. */
function bbq_run_enqueue_page_hero() {
	wp_enqueue_style(
		'bbq-run-page-hero',
		get_stylesheet_directory_uri() . '/assets/css/page-hero.css',
		array(),
		filemtime( get_stylesheet_directory() . '/assets/css/page-hero.css' )
	);
}
add_action( 'enqueue_block_assets', 'bbq_run_enqueue_page_hero' );

/** Enregistre aussi les styles dans le canevas de l'éditeur classique/Astra. */
function bbq_run_register_editor_styles() {
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/bbqrun.css' );
	add_editor_style( 'assets/css/page-hero.css' );
}
add_action( 'after_setup_theme', 'bbq_run_register_editor_styles', 20 );

/**
 * Charge la feuille de style globale du site après Astra.
 *
 * @return void
 */
function bbq_run_enqueue_styles() {
	wp_enqueue_style(
		'bbq-run-global-style',
		get_stylesheet_directory_uri() . '/assets/css/bbqrun.css',
		array( 'astra-theme-css' ),
		filemtime( get_stylesheet_directory() . '/assets/css/bbqrun.css' )
	);

	wp_enqueue_style(
		'bbq-run-header-style',
		get_stylesheet_directory_uri() . '/assets/css/header.css',
		array( 'bbq-run-global-style' ),
		filemtime( get_stylesheet_directory() . '/assets/css/header.css' )
	);

	wp_enqueue_style(
		'bbq-run-footer-style',
		get_stylesheet_directory_uri() . '/assets/css/footer.css',
		array( 'bbq-run-global-style' ),
		filemtime( get_stylesheet_directory() . '/assets/css/footer.css' )
	);

	wp_enqueue_style(
		'bbq-run-hero-style',
		get_stylesheet_directory_uri() . '/assets/css/hero.css',
		array( 'bbq-run-global-style' ),
		filemtime( get_stylesheet_directory() . '/assets/css/hero.css' )
	);

	wp_enqueue_script(
		'bbq-run-header',
		get_stylesheet_directory_uri() . '/assets/js/bbqrun-header.js',
		array(),
		filemtime( get_stylesheet_directory() . '/assets/js/bbqrun-header.js' ),
		true
	);

	wp_enqueue_script(
		'bbq-run-hero',
		get_stylesheet_directory_uri() . '/assets/js/hero.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		true
	);

	$font_titres = bbq_run_get_font_setting( 'headings-font-family', 'Montserrat' );
	$font_texte  = bbq_run_get_font_setting( 'body-font-family', 'Roboto' );

	wp_add_inline_style(
		'bbq-run-global-style',
		':root { --font-family-titres: "' . esc_attr( $font_titres ) . '", sans-serif; --font-family-texte: "' . esc_attr( $font_texte ) . '", sans-serif; }'
	);
}
add_action( 'wp_enqueue_scripts', 'bbq_run_enqueue_styles', 20 );

/**
 * Enregistre l'emplacement du menu principal du thème.
 *
 * @return void
 */
function bbq_run_register_menus() {
	register_nav_menus(
		array(
			'primary' => __( 'Menu principal', 'bbq-run' ),
		)
	);
}
add_action( 'after_setup_theme', 'bbq_run_register_menus' );

/**
 * Dirige le lien Astuces & Recettes vers la page des articles du blog.
 *
 * @param array    $atts Attributs du lien du menu.
 * @param WP_Post  $item Élément du menu.
 * @param stdClass $args Arguments du menu.
 * @return array Attributs du lien modifiés.
 */
function bbq_run_blog_menu_link( $atts, $item, $args ) {
	$menu_slug = sanitize_title( $item->title );
	$is_blog_link = false !== strpos( $menu_slug, 'astuce' ) && false !== strpos( $menu_slug, 'recette' );

	if ( 'primary' !== $args->theme_location || ! $is_blog_link ) {
		return $atts;
	}

	$blog_page_id = get_option( 'page_for_posts' );

	if ( ! $blog_page_id && 'page' === $item->object && ! empty( $item->object_id ) ) {
		$blog_page_id = (int) $item->object_id;
	}

	if ( ! $blog_page_id ) {
		$blog_page = get_page_by_path( 'astuces-recettes' );

		if ( ! $blog_page ) {
			$blog_page = get_page_by_path( 'astuce-recettes' );
		}

		$blog_page_id = $blog_page ? $blog_page->ID : 0;
	}

	$blog_url     = $blog_page_id ? get_permalink( $blog_page_id ) : get_post_type_archive_link( 'post' );

	if ( $blog_url ) {
		$atts['href'] = $blog_url;
	}

	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'bbq_run_blog_menu_link', 10, 3 );

/**
 * Rend les polices locales disponibles dans la typographie globale d'Astra.
 *
	* @param array $fonts Polices personnalisées déjà enregistrées par Astra.
	* @return array Polices personnalisées complétées.
 */
function bbq_run_register_custom_fonts( $fonts ) {
	$local_fonts = array(
		'Montserrat' => array(
			'fallback' => 'sans-serif',
			'weights'  => array( '100', '200', '300', '400', '500', '600', '700', '800', '900' ),
		),
		'Roboto' => array(
			'fallback' => 'sans-serif',
			'weights'  => array( '100', '200', '300', '400', '500', '600', '700', '800', '900' ),
		),
	);

	return array_merge( $fonts, $local_fonts );
}
add_filter( 'astra_custom_fonts', 'bbq_run_register_custom_fonts' );

/**
 * Ajoute la palette BBQ RUN à la palette globale d'Astra par défaut.
 *
	* @param array $palettes Palettes disponibles dans Astra.
	* @return array Palettes disponibles avec la palette BBQ RUN.
 */
function bbq_run_register_global_palette( $palettes ) {
	if ( ! get_option( 'astra-color-palettes', false ) && isset( $palettes['palettes'] ) ) {
		$palettes['currentPalette']        = 'palette_1';
		$palettes['palettes']['palette_1'] = array(
			'#eb9933',
			'#8c6633',
			'#0e0e0f',
			'#404040',
			'#ffffff',
			'#fefaf5',
			'#fbebd6',
			'#f7d6ad',
			'#181005',
		);
	}

	return $palettes;
}
add_filter( 'astra_global_color_palette', 'bbq_run_register_global_palette' );

/**
 * Retourne une police locale sélectionnée dans la typographie globale Astra.
 *
	* @param string $setting Réglage typographique Astra.
	* @param string $default Police locale par défaut.
	* @return string Police locale utilisable par le thème.
 */
function bbq_run_get_font_setting( $setting, $default ) {
	$font = function_exists( 'astra_get_option' ) ? astra_get_option( $setting, $default ) : $default;

	if ( false !== stripos( $font, 'Montserrat' ) ) {
		return 'Montserrat';
	}

	if ( false !== stripos( $font, 'Roboto' ) ) {
		return 'Roboto';
	}

	return $default;
}

/**
 * Empêche Astra de générer sa feuille de style de polices sur le site public.
 *
 * Le thème enfant utilise Montserrat et Roboto hébergées localement.
 *
 * @param array $fonts Polices enregistrées par Astra.
 * @return array Polices à conserver.
 */
function bbq_run_disable_astra_fonts( $fonts ) {
	if ( is_admin() ) {
		return $fonts;
	}

	return array();
}
add_filter( 'astra_render_fonts', 'bbq_run_disable_astra_fonts', 100 );

/**
 * Retire la feuille de style des polices Astra si elle a déjà été chargée.
 *
 * @return void
 */
function bbq_run_dequeue_astra_fonts() {
	wp_dequeue_style( 'astra-google-fonts' );
	wp_deregister_style( 'astra-google-fonts' );
}
add_action( 'wp_enqueue_scripts', 'bbq_run_dequeue_astra_fonts', 100 );
