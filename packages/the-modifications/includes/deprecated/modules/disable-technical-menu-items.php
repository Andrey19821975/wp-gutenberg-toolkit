<?php
if ( ! function_exists( 'the_modifications_remove_technical_menu_items' ) ) {
	function the_modifications_remove_technical_menu_items() : void {
		remove_menu_page( 'tools.php' );
		remove_menu_page( 'plugins.php' );
		remove_menu_page( 'gutenberg' );
	}
}

add_action( 'admin_menu', 'the_modifications_remove_technical_menu_items' );
