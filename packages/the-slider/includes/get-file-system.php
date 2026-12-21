<?php
/**
 * WP_Filesystem accessor.
 *
 * @package the-slider
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'the_slider_get_file_system' ) ) {
	/**
	 * Returns the initialized global WP_Filesystem instance.
	 *
	 * @return WP_Filesystem_Base
	 */
	function the_slider_get_file_system() : WP_Filesystem_Base {
		/** @var WP_Filesystem_Base $wp_filesystem */
		global $wp_filesystem;

		if ( null === $wp_filesystem ) {
			if ( ! function_exists( 'WP_Filesystem' ) ) {
				require_once ABSPATH . 'wp-admin/includes/file.php';
			}

			WP_Filesystem();
		}

		return $wp_filesystem;
	}
}
