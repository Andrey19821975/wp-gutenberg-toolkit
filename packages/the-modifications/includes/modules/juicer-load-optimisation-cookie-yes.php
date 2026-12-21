<?php
/**
 * Settings for CookieYes
 *
 * Cookie ID   juicer
 * Domain      current-site.com
 * Duration    session
 * Category    Functional
 * Description We use Juicer.io to display social media feeds on our site. The Juicer widget does not use cookies or track visitors, but data (such as your IP address) is transmitted to their servers for content delivery. This script falls under functional cookies as it enables social feed display.
 * URL pattern juicer.io
 */

if ( THE_MODIFICATIONS_IS_IFRAME ) {
	return;
}

if ( ! function_exists( 'the_modification_juicer_load_optimisation_cookie_yes_data' ) ) {
	function the_modification_juicer_load_optimisation_cookie_yes_data( ?string $url = null, ?string $name = null ) : array {
		static $data = array();

		if ( $url && $name ) {
			$data[] = array(
				'url'  => $url,
				'name' => $name,
			);
		}

		return $data;
	}
}

if ( ! function_exists( 'the_modification_juicer_load_optimisation_cookie_yes_assets' ) ) {
	function the_modification_juicer_load_optimisation_cookie_yes_assets() : void {
		if ( ! empty( the_modification_juicer_load_optimisation_cookie_yes_data() ) ) {
			$juicer_optimisation_build_data_path = THE_MODIFICATIONS_PATH . 'build/modules/juicer-optimisation-cookie-yes.asset.php';
			if ( the_modifications_get_file_system()->is_file( $juicer_optimisation_build_data_path ) ) {
				$juicer_optimisation_build_data = require $juicer_optimisation_build_data_path;

				wp_enqueue_script_module(
					'@the-modifications/juicer-optimisation-cookie-yes',
					plugins_url( 'build/modules/juicer-optimisation-cookie-yes.js', THE_MODIFICATIONS_FILE ),
					$juicer_optimisation_build_data['dependencies'],
					$juicer_optimisation_build_data['version']
				);

				add_filter(
					'script_module_data_@the-modifications/juicer-optimisation-cookie-yes',
					static function ( array $data ): array {
						$data['scripts']     = the_modification_juicer_load_optimisation_cookie_yes_data();
						$data['jqueryUrl']   = wp_scripts()->registered['jquery-core']->src;

						return $data;
					}
				);
			}
		}
	}
}

if ( ! function_exists( 'the_modification_juicer_load_optimisation_cookie_yes' ) ) {
	function the_modification_juicer_load_optimisation_cookie_yes( string $block_content, array $block ) : string {
		preg_match( '~\[juicer(.+)]~s', $block['innerHTML'], $matches );

		if ( ! empty( $matches ) ) {
			$scripts     = wp_scripts();
			$attributes  = shortcode_parse_atts( $matches[1] );
			$need_jquery = in_array( 'jquery', $scripts->queue, true );
			$juicer_feed = new Juicer_Feed();
			$html        = $juicer_feed->render( $attributes );

			if ( false === $need_jquery ) {
				wp_dequeue_script( 'jquery' );
			}

			$handle = 'juicerembed-' . $attributes['name'];
			if ( isset( wp_scripts()->registered[ $handle ] ) ) {
				$script = wp_scripts()->registered[ $handle ]->src;
				if ( str_starts_with( $script, '//' ) ) {
					$script = 'https:' . $script;
				}

				the_modification_juicer_load_optimisation_cookie_yes_data( $script, $attributes['name'] );
				wp_dequeue_script( $handle );

				return $html;
			}

			preg_match('/<script[^>]*src="([^"]*)"[^>]*>/i', $html, $matches);
			if ( $matches[1] ) {
				the_modification_juicer_load_optimisation_cookie_yes_data( $matches[1], $attributes['name'] );

				return preg_replace('/<script[^>]*>.*?<\/script>/is', '', $html);
			}
		}

		return $block_content;
	}
}

add_action(
	'template_redirect',
	static function () {
		if ( class_exists( 'Juicer_Feed' ) ) {
			add_action( 'wp_enqueue_scripts', 'the_modification_juicer_load_optimisation_cookie_yes_assets' );
			add_filter( 'render_block_core/shortcode', 'the_modification_juicer_load_optimisation_cookie_yes', 10, 2 );
		}
	}
);
