<?php
/**
 * Plugin Name: The Modifications
 * Description: This plugin contains a set of core and plugins modifications for your site.
 * Text Domain: the-modifications
 * Version: 2.13.8
 * Requires at least: 6.7.2
 * Requires PHP: 8.2
 * Author: Andrii Grebenshchikov
 * Author URI: https://github.com/Andrey19821975
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */
if ( ! defined( 'THE_MODIFICATIONS_FILE' ) ) {
	define( 'THE_MODIFICATIONS_FILE', wp_normalize_path( __FILE__ ) );
}
if ( ! defined( 'THE_MODIFICATIONS_PATH' ) ) {
	define( 'THE_MODIFICATIONS_PATH', plugin_dir_path( THE_MODIFICATIONS_FILE ) );
}
if ( ! defined( 'THE_MODIFICATIONS_URL' ) ) {
	define( 'THE_MODIFICATIONS_URL', plugin_dir_url( THE_MODIFICATIONS_FILE ) );
}
if ( ! defined( 'THE_MODIFICATIONS_IS_IFRAME' ) ) {
	define( 'THE_MODIFICATIONS_IS_IFRAME', isset( $_GET['tm-iframe-load'] ) );
}
if ( ! defined( 'THE_MODIFICATIONS_MODULES' ) ) {
	define(
		'THE_MODIFICATIONS_MODULES',
		array_map(
			static fn( $p ) => basename( $p, '.php' ),
			glob( THE_MODIFICATIONS_PATH . 'includes/modules/*' )
		)
	);
}
if ( ! defined( 'THE_MODIFICATIONS_DEPRECATED_MODULES' ) ) {
	define(
		'THE_MODIFICATIONS_DEPRECATED_MODULES',
		array_map(
			static fn( $p ) => basename( $p, '.php' ),
			glob( THE_MODIFICATIONS_PATH . 'includes/deprecated/modules/*' )
		)
	);
}

if ( ! function_exists( 'the_modifications_load' ) ) {
	function the_modifications_load() : void {
		require THE_MODIFICATIONS_PATH . 'includes/functions.php';
		require THE_MODIFICATIONS_PATH . 'includes/get-file-system.php';
		require THE_MODIFICATIONS_PATH . 'includes/assets.php';
		require THE_MODIFICATIONS_PATH . 'includes/settings.php';
		require THE_MODIFICATIONS_PATH . 'includes/hooks.php';

		$settings = get_option( 'the_modifications', array() );

		foreach ( THE_MODIFICATIONS_MODULES as $module ) {
			if ( isset( $settings['modules'][ $module ] ) && 'yes' === $settings['modules'][ $module ] ) {
				require THE_MODIFICATIONS_PATH . 'includes/modules/' . $module . '.php';
			}
		}

		foreach ( THE_MODIFICATIONS_DEPRECATED_MODULES as $module ) {
			if ( isset( $settings['modules'][ $module ] ) && 'yes' === $settings['modules'][ $module ] ) {
				require THE_MODIFICATIONS_PATH . 'includes/deprecated/modules/' . $module . '.php';
			}
		}
	}
}

add_action( 'plugins_loaded', 'the_modifications_load' );
