<?php
if ( ! function_exists( 'the_modifications_get_file_system' ) ) {
	function the_modifications_get_file_system() : WP_Filesystem_Base {
		/** @var WP_Filesystem_Base $wp_filesystem */
		global $wp_filesystem;

		if ( null === $wp_filesystem ) {
			if ( ! function_exists( 'WP_Filesystem' ) ) {
				/** @noinspection PhpIncludeInspection, RedundantSuppression */
				require_once ABSPATH . 'wp-admin/includes/file.php';
			}

			WP_Filesystem();
		}

		return $wp_filesystem;
	}
}
