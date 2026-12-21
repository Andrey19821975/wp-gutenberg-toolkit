<?php
if ( ! function_exists( 'the_modifications_enable_avif_polyfill' ) ) {
	function the_modifications_enable_avif_polyfill() : void {
		wp_enqueue_script( 'the-modifications-avif' );
	}
}

add_action( 'wp_enqueue_scripts', 'the_modifications_enable_avif_polyfill' );
