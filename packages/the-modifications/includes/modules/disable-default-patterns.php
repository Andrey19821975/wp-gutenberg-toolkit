<?php
if ( ! function_exists( 'the_modifications_remove_core_patterns' ) ) {
	function the_modifications_remove_core_patterns() : void {
		remove_theme_support( 'core-block-patterns' );
	}
}

add_action( 'after_setup_theme', 'the_modifications_remove_core_patterns' );
