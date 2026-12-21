<?php
/**
 * Override the default WordPress navigation overlay behavior in mobile
 * (responsive container) so that submenus are initially collapsed and
 * opened/closed by tapping their toggle button, instead of being always
 * expanded.
 *
 * The script module only activates inside
 * `.wp-block-navigation__responsive-container.is-menu-open` and does not
 * touch desktop submenus at all, preserving keyboard navigation (Tab,
 * Escape) and focus management on the desktop.
 *
 * @package the-modifications
 */

if ( ! function_exists( 'the_modifications_fix_navigation_submenu_toggle_assets' ) ) {
	function the_modifications_fix_navigation_submenu_toggle_assets() : void {
		$asset_path = THE_MODIFICATIONS_PATH . 'build/modules/fix-navigation-submenu-toggle.asset.php';

		if ( ! the_modifications_get_file_system()->is_file( $asset_path ) ) {
			return;
		}

		$data = require $asset_path;

		wp_enqueue_script_module(
			'@the-modifications/fix-navigation-submenu-toggle',
			plugins_url( 'build/modules/fix-navigation-submenu-toggle.js', THE_MODIFICATIONS_FILE ),
			$data['dependencies'],
			$data['version']
		);
	}
}

if ( ! is_admin() ) {
	add_action( 'wp_enqueue_scripts', 'the_modifications_fix_navigation_submenu_toggle_assets' );
}