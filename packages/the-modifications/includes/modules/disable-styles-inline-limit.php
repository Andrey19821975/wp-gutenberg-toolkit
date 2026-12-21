<?php
if ( ! function_exists( 'the_modifications_remove_styles_inline_limit' ) ) {
	function the_modifications_remove_styles_inline_limit() : bool {
		return PHP_INT_MAX;
	}
}

add_filter( 'styles_inline_size_limit', 'the_modifications_remove_styles_inline_limit' );
