<?php
require_once THE_MODIFICATIONS_PATH . 'includes/deprecated/functions.php';

if ( ! function_exists( 'the_modifications_enable_avif_for_jpeg_set_format_for_thumbnails' ) ) {
	/**
	 * @deprecated 1.2.0 Instead, use the Modern Image Formats plugin.
	 */
	function the_modifications_enable_avif_for_jpeg_set_format_for_thumbnails( array $formats ) : array {
		return the_modifications_set_format( 'image/jpeg', 'image/avif', $formats );
	}
}

add_filter( 'image_editor_output_format', 'the_modifications_enable_avif_for_jpeg_set_format_for_thumbnails' );

if ( ! function_exists( 'the_modifications_enable_avif_for_jpeg_replace_full_size' ) ) {
	/**
	 * @deprecated 1.2.0 Instead, use the Modern Image Formats plugin.
	 */
	function the_modifications_enable_avif_for_jpeg_replace_full_size( string $block_content ) : string {
		return the_modifications_replace_full_size( $block_content, 'avif', 'jpeg' );
	}
}

if ( ! is_admin() ) {
	add_filter( 'wp_content_img_tag', 'the_modifications_enable_avif_for_jpeg_replace_full_size', 100 );
}

if ( ! function_exists( 'the_modifications_enable_avif_for_jpeg_enqueue_script' ) ) {
	/**
	 * @deprecated 1.2.0 Instead, use the Modern Image Formats plugin.
	 */
	function the_modifications_enable_avif_for_jpeg_enqueue_script() : void {
		wp_enqueue_script( 'the-modifications-avif' );
	}
}

add_action( 'wp_enqueue_scripts', 'the_modifications_enable_avif_for_jpeg_enqueue_script' );
