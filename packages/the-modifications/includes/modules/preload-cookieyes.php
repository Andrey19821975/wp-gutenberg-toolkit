<?php
// phpcs:ignore WordPress.Security.NonceVerification.Recommended
if ( 'speed' === ( $_GET['test'] ?? '' ) ) {
	return;
}

if ( ! function_exists( 'the_modification_preload_cookieyes' ) ) {
	function the_modification_preload_cookieyes( array $preload_resources ) : array {
		if ( $_SERVER['REQUEST_METHOD'] !== 'GET' ) {
			return $preload_resources;
		}

		if (
			function_exists( 'cky_disable_banner' ) &&
			class_exists( 'CookieYes\Lite\Admin\Modules\Settings\Includes\Settings' ) &&
			false === cky_disable_banner()
		) {
			global $cky_loader;

			$href     = false;
			$settings = new CookieYes\Lite\Admin\Modules\Settings\Includes\Settings();

			if ( $settings->is_connected() ) {
				$href = $settings->get_script_url();
			} elseif ( isset( $cky_loader ) ) {
				$cookie_front_path = WP_PLUGIN_DIR . '/cookie-law-info/lite/frontend/';
				$suffix            = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ? '' : '.min';

				if ( file_exists( $cookie_front_path . 'js/script' . $suffix . '.js' ) ) {
					$version = $cky_loader->get_version();
					$url     = plugin_dir_url( $cookie_front_path . 'class-frontend.php' ) . 'js/script' . $suffix . '.js';
					$href    = add_query_arg( 'ver', $version, $url );
				}
			}

			if ( $href ) {
				$preload_resources[] = array(
					'href'          => $href,
					'as'            => 'script',
					'fetchpriority' => 'high',
				);
			}
		}

		return $preload_resources;
	}
}

add_filter( 'wp_preload_resources', 'the_modification_preload_cookieyes' );

if ( ! function_exists( 'the_modification_preconnect_cookieyes' ) ) {
	function the_modification_preconnect_cookieyes(): void {
		if ( $_SERVER['REQUEST_METHOD'] !== 'GET' ) {
			return;
		}

		header( 'Link: <https://cdn-cookieyes.com>; rel=preconnect;', false );
		header( 'Link: <https://log.cookieyes.com>; rel=preconnect;', false );
	}
}

add_action( 'send_headers', 'the_modification_preconnect_cookieyes', 999 );

/*

// Not needed for now — it's unclear whether it actually has any effect.

if ( ! function_exists( 'the_modification_preload_cookieyes_disabled_script_optimisation' ) ) {
	function the_modification_preload_cookieyes_disabled_script_optimisation() : false {
		return false;
	}
}

add_filter( 'the_modification_scripts_optimisation_fetchpriority_cookie-law-info', 'the_modification_preload_cookieyes_disabled_script_optimisation' );

if ( ! function_exists( 'the_modification_preload_cookieyes_set_fetchpriority_high' ) ) {
	function the_modification_preload_cookieyes_set_fetchpriority_high( array $attributes ) : array {
		if ( 'cookie-law-info-js' === $attributes['id'] ) {
			$attributes['fetchpriority'] = 'high';
		}

		return $attributes;
	}
}

add_filter( 'wp_script_attributes', 'the_modification_preload_cookieyes_set_fetchpriority_high' );
*/
