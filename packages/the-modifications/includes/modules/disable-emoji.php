<?php
if ( ! function_exists( 'the_modifications_remove_emoji' ) ) {
	function the_modifications_remove_emoji() : void {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
		remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
		remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	}
}

add_action( 'init', 'the_modifications_remove_emoji' );

if ( ! function_exists( 'the_modifications_remove_emoji_from_tiny_mce_plugins' ) ) {
	function the_modifications_remove_emoji_from_tiny_mce_plugins( $plugins ) : array {
		if ( is_array( $plugins ) ) {
			return array_diff( $plugins, array( 'wpemoji' ) );
		}

		return array();
	}
}

add_filter( 'tiny_mce_plugins', 'the_modifications_remove_emoji_from_tiny_mce_plugins' );

if ( ! function_exists( 'the_modifications_remove_emoji_svg_url' ) ) {
	function the_modifications_remove_emoji_svg_url() : string {
		return '';
	}
}

add_filter( 'emoji_svg_url', 'the_modifications_remove_emoji_svg_url' );
