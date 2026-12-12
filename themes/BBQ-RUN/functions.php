<?php
/**
 * Fonctions du thème enfant BBQ RUN.
 *
 * @package BBQ_RUN
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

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
		wp_get_theme()->get( 'Version' )
	);

	$font_titres = bbq_run_get_font_setting( 'headings-font-family', 'Montserrat' );
	$font_texte  = bbq_run_get_font_setting( 'body-font-family', 'Roboto' );

	wp_add_inline_style(
		'bbq-run-global-style',
		':root { --font-family-titres: "' . esc_attr( $font_titres ) . '", sans-serif; --font-family-texte: "' . esc_attr( $font_texte ) . '", sans-serif; --color-or-500: var(--ast-global-color-0, #efad5c); --color-principale: var(--ast-global-color-0, #efad5c); --color-noir: var(--ast-global-color-2, #0e0e0f); --color-texte: var(--ast-global-color-2, #0e0e0f); --color-blanc: var(--ast-global-color-4, #ffffff); --color-fond: var(--ast-global-color-4, #ffffff); }'
	);
}
add_action( 'wp_enqueue_scripts', 'bbq_run_enqueue_styles', 20 );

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
			'#efad5c',
			'#bc7a28',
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
