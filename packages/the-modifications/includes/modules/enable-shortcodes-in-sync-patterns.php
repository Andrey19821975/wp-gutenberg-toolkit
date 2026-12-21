<?php
if ( ! function_exists( 'the_modifications_enable_shortcodes_in_sync_patterns' ) ) {
	function the_modifications_enable_shortcodes_in_sync_patterns( string $block_content ) : string {
		if ( str_contains( $block_content, '[' ) ) {
			return do_shortcode( shortcode_unautop( $block_content ) );
		}

		return $block_content;
	}
}

add_filter( 'render_block_core/block', 'the_modifications_enable_shortcodes_in_sync_patterns' );
add_filter( 'render_block_core/pattern', 'the_modifications_enable_shortcodes_in_sync_patterns' );

/**
 * The trustindex block does not work in templates.
 * This is because the do_shortcode template is called before do_blocks.
 * And at this moment, the shortcode is not yet available.
 * Therefore, I decided to always call do_shortcode on my own.
 */
if ( ! function_exists( 'the_modifications_enable_shortcodes_in_trustindex' ) ) {
	function the_modifications_enable_shortcodes_in_trustindex( string $block_content ) : string {
		return do_shortcode( $block_content );
	}
}

add_action( 'render_block_trustindex/block-selector', 'the_modifications_enable_shortcodes_in_trustindex' );
