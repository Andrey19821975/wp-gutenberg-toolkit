<?php
if ( ! function_exists( 'the_modifications_disabled_default_sizes' ) ) {
	function the_modifications_disabled_default_sizes( array $sizes ) : array {
		$default_sizes = array( 'medium', 'large', 'medium_large', '1536x1536', '2048x2048' );
		$gf_sizes      = array( 'gform-image-choice-sm', 'gform-image-choice-md', 'gform-image-choice-lg' );

		return array_diff( $sizes, $default_sizes, $gf_sizes );
	}
}

add_filter( 'intermediate_image_sizes', 'the_modifications_disabled_default_sizes' );
