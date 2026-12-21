<?php
if ( ! function_exists( 'the_modifications_remove_jquery_migrate' ) ) {
	function the_modifications_remove_jquery_migrate( WP_Scripts $scripts ) : void {
		if ( empty( $scripts->registered['jquery'] ) ) {
			return;
		}

		$scripts->registered['jquery']->deps = array_diff(
			$scripts->registered['jquery']->deps,
			array( 'jquery-migrate' )
		);
	}
}

add_action( 'wp_default_scripts', 'the_modifications_remove_jquery_migrate' );
