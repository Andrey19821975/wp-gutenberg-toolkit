<?php
if ( ! function_exists( 'the_modifications_fix_juicer_plugin' ) ) {
	function the_modifications_fix_juicer_plugin() : void {
		$screen = get_current_screen();

		if ( $screen && 'toplevel_page_juicer-settings' !== $screen->id ) {
			remove_action( 'admin_enqueue_scripts', 'load_custom_wp_admin_script' );
			remove_action( 'admin_enqueue_scripts', 'juicer_enqueue_admin_scripts' );
			remove_action( 'admin_notices', 'juicer_review_notice' );
			remove_action( 'admin_init', 'juicer_check_feed_existence' );
		}
	}
}

add_action( 'current_screen', 'the_modifications_fix_juicer_plugin' );
