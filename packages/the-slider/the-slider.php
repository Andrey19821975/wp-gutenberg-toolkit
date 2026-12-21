<?php
/**
 * Plugin Name: The Slider
 * Description: A flexible, fully editable slider/carousel built on Embla Carousel — slider, wrapper, slide, progress, pagination, buttons wrapper and prev/next button blocks.
 * Text Domain: the-slider
 * Version: 1.0.0
 * Requires at least: 6.9
 * Requires PHP: 7.4
 * Author: Andrii Grebenshchikov
 * Author URI: https://github.com/Andrey19821975
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Update URI: false
 *
 * @noinspection PhpDefineCanBeReplacedWithConstInspection
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'THE_SLIDER_FILE' ) ) {
	define( 'THE_SLIDER_FILE', wp_normalize_path( __FILE__ ) );
}
if ( ! defined( 'THE_SLIDER_DIR' ) ) {
	define( 'THE_SLIDER_DIR', plugin_dir_path( THE_SLIDER_FILE ) );
}
if ( ! defined( 'THE_SLIDER_URL' ) ) {
	define( 'THE_SLIDER_URL', plugin_dir_url( THE_SLIDER_FILE ) );
}

require THE_SLIDER_DIR . 'includes/get-file-system.php';
require THE_SLIDER_DIR . 'includes/register-blocks.php';
