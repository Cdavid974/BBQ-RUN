<?php
/**
 * Conversion des nouvelles images de la médiathèque en WebP.
 *
 * @package BBQ_RUN
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Convertit l'original avant la création de la pièce jointe et de ses miniatures.
 * Conserve le fichier source et utilise celui-ci si WebP est indisponible.
 *
 * @param array $upload Résultat du téléversement WordPress.
 * @return array
 */
function bbq_run_webp_upload( $upload ) {
	if ( ! empty( $upload['error'] ) || empty( $upload['type'] ) || ! in_array( $upload['type'], array( 'image/jpeg', 'image/png' ), true ) ) {
		return $upload;
	}

	$editor = wp_get_image_editor( $upload['file'] );
	if ( is_wp_error( $editor ) || ! $editor->supports_mime_type( 'image/webp' ) ) {
		return $upload;
	}

	$directory = dirname( $upload['file'] );
	$filename  = wp_unique_filename( $directory, pathinfo( $upload['file'], PATHINFO_FILENAME ) . '.webp' );
	$editor->set_quality( 85 );
	$saved = $editor->save( $directory . '/' . $filename, 'image/webp' );
	if ( is_wp_error( $saved ) ) {
		return $upload;
	}

	$upload['url']  = substr( $upload['url'], 0, strrpos( $upload['url'], '/' ) + 1 ) . rawurlencode( $filename );
	$upload['file'] = $saved['path'];
	$upload['type'] = 'image/webp';
	return $upload;
}
add_filter( 'wp_handle_upload', 'bbq_run_webp_upload' );
add_filter( 'wp_handle_sideload', 'bbq_run_webp_upload' );
