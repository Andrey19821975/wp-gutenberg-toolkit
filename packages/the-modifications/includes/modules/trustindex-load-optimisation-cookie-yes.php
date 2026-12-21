<?php
/**
 * Settings for CookieYes
 *
 * Cookie ID   trustindex_widget
 * Domain      current-site.com
 * Duration    session
 * Category    Functional
 * Description We use Trustindex to display review widgets on our site. Trustindex widgets do not set cookies by default and instead use the Storage Access API for functionality . However, loading the widget script from cdn.trustindex.io may transmit data such as your IP address to their servers for content delivery . No personal data is stored via cookies.
 * URL pattern trustindex.io
 */

if ( THE_MODIFICATIONS_IS_IFRAME ) {
	return;
}

if ( ! function_exists( 'the_modification_trustindex_load_optimisation_cookie_yes_has_block' ) ) {
	function the_modification_trustindex_load_optimisation_cookie_yes_has_block( $has_trustindex_block = null ) : bool {
		static $_has_trustindex_block = false;

		if ( null !== $has_trustindex_block ) {
			$_has_trustindex_block = $has_trustindex_block;
		}

		return $_has_trustindex_block;
	}
}

if ( ! function_exists( 'the_modification_trustindex_load_optimisation_cookie_yes_assets' ) ) {
	function the_modification_trustindex_load_optimisation_cookie_yes_assets() : void {
		if ( the_modification_trustindex_load_optimisation_cookie_yes_has_block() ) {
			$trustindex_optimisation_build_data_path = THE_MODIFICATIONS_PATH . 'build/modules/trustindex-optimisation-cookie-yes.asset.php';
			if ( the_modifications_get_file_system()->is_file( $trustindex_optimisation_build_data_path ) ) {
				$trustindex_optimisation_build_data = require $trustindex_optimisation_build_data_path;

				wp_enqueue_script_module(
					'@the-modifications/trustindex-optimisation-cookie-yes',
					plugins_url( 'build/modules/trustindex-optimisation-cookie-yes.js', THE_MODIFICATIONS_FILE ),
					$trustindex_optimisation_build_data['dependencies'],
					$trustindex_optimisation_build_data['version']
				);

				$handles = array( 'trustindex-loader-js', 'trustindex-js' );
				foreach ( $handles as $handle ) {
					if ( isset( wp_scripts()->registered[ $handle ] ) ) {
						$url = wp_scripts()->registered[ $handle ]->src;
						wp_dequeue_script( $handle );

						add_filter(
							'script_module_data_@the-modifications/trustindex-optimisation-cookie-yes',
							static function ( array $data ) use ( $url, $handle ): array {
								$data['url'] = $url;
								$data['id']  = $handle . '-js';

								return $data;
							}
						);

						break;
					}
				}
			}
		}
	}
}

add_action( 'wp_enqueue_scripts', 'the_modification_trustindex_load_optimisation_cookie_yes_assets' );

if ( ! function_exists( 'the_modification_trustindex_load_optimisation_cookie_yes' ) ) {
	function the_modification_trustindex_load_optimisation_cookie_yes_block( string $block_content, array $block ) : string {
		if ( ! empty( $block['attrs']['widget_id'] ) ) {
			the_modification_trustindex_load_optimisation_cookie_yes_has_block( true );
		}

		return $block_content;
	}
}

function the_modification_trustindex_load_optimisation_cookie_yes_shortcode( string $block_content, array $block ) : string {
	if ( has_shortcode( $block['innerHTML'], 'trustindex' ) ) {
		the_modification_trustindex_load_optimisation_cookie_yes_has_block( true );
	}

	return $block_content;
}


if ( ! is_admin() ) {
	add_filter( 'render_block_trustindex/block-selector', 'the_modification_trustindex_load_optimisation_cookie_yes_block', 10, 2 );
	add_filter( 'render_block_core/shortcode', 'the_modification_trustindex_load_optimisation_cookie_yes_shortcode', 10, 2 );
}
