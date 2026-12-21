<?php
/**
 * Plugin Name: The Shared
 * Description: Shared functionality for multiple plugins and themes.
 * Text Domain: the-shared
 * Version: 1.3.0
 * Requires at least: 6.9.1
 * Requires PHP: 8.2
 * Author: Andrii Grebenshchikov
 * Author URI: https://github.com/Andrey19821975
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if ( ! defined( 'THE_SHARED_FILE' ) ) {
	define( 'THE_SHARED_FILE', wp_normalize_path( __FILE__ ) );
}
if ( ! defined( 'THE_SHARED_PATH' ) ) {
	define( 'THE_SHARED_PATH', plugin_dir_path( THE_SHARED_FILE ) );
}
if ( ! defined( 'THE_SHARED_URL' ) ) {
	define( 'THE_SHARED_URL', plugin_dir_url( THE_SHARED_FILE ) );
}

require THE_SHARED_PATH . 'build/modules.php';

function the_shared_init() : void {
	if ( ! has_action( 'wp_default_scripts', 'wp_default_script_modules' ) ) {
		add_action( 'wp_default_scripts', 'wp_default_script_modules' );
	}
}

add_action( 'plugins_loaded', 'the_shared_init' );
