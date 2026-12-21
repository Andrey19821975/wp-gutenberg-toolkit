<?php
/**
 * Plugin Name: The To AVIF
 * Description: Utilities for cleaning up WEBP images and switching content to AVIF after migration.
 * Version: 1.0.0
 * Requires PHP: 8.0
 * Author: Andrii Grebenshchikov
 * Author URI: https://github.com/Andrey19821975
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'THE_TO_AVIF_PLUGIN_FILE', wp_normalize_path( __FILE__ ) );
define( 'THE_TO_AVIF_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );

require_once THE_TO_AVIF_PLUGIN_DIR . 'includes/class-the-to-avif-file-service.php';
require_once THE_TO_AVIF_PLUGIN_DIR . 'includes/class-the-to-avif-admin-pages.php';

add_action( 'plugins_loaded', array( 'The_To_Avif_Admin_Pages', 'init' ) );
