<?php
if ( ! function_exists( 'the_modifications_enable_full_jpeg_quality' ) ) {
	function the_modifications_enable_full_jpeg_quality() : int {
		return 100;
	}
}

add_filter( 'jpeg_quality', 'the_modifications_enable_full_jpeg_quality' );
