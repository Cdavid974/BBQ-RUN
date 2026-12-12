<?php
/**
 * BBQ RUN child theme functions.
 *
 * @package BBQ_RUN
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Load the child theme stylesheet after Astra.
 *
 * @return void
 */
function bbq_run_enqueue_styles() {
	wp_enqueue_style(
		'bbq-run-style',
		get_stylesheet_uri(),
		array( 'astra-theme-css' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'bbq_run_enqueue_styles', 20 );

/**
 * Prevent Astra from generating its front-end font stylesheet.
 *
 * The child theme uses locally hosted Montserrat and Roboto instead.
 *
 * @param array $fonts Fonts registered by Astra.
 * @return array
 */
function bbq_run_disable_astra_fonts( $fonts ) {
	if ( is_admin() ) {
		return $fonts;
	}

	return array();
}
add_filter( 'astra_render_fonts', 'bbq_run_disable_astra_fonts', 100 );

/**
 * Remove Astra's font stylesheet if it has already been enqueued.
 *
 * @return void
 */
function bbq_run_dequeue_astra_fonts() {
	wp_dequeue_style( 'astra-google-fonts' );
	wp_deregister_style( 'astra-google-fonts' );
}
add_action( 'wp_enqueue_scripts', 'bbq_run_dequeue_astra_fonts', 100 );
