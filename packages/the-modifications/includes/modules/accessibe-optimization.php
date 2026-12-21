<?php
if ( THE_MODIFICATIONS_IS_IFRAME ) {
	return;
}

if ( ! class_exists( 'AccessibeWp' ) || ! is_callable( array( 'AccessibeWp', 'accessibe_render_js_in_footer' ) ) ) {
	return;
}

if ( ! function_exists( 'the_modification_accessibe_load_optimisation_data' ) ) {
	function the_modification_accessibe_load_optimisation_data() : array|null {
		static $data = null;

		if ( null === $data ) {
			ob_start();

			AccessibeWp::accessibe_render_js_in_footer();

			$url     = 'https://acsbapp.com/apps/app/dist/js/app.js';
			$version = esc_js( AccessibeWp::accessibe_get_plugin_version() );
			$script  = ob_get_clean();
			$before  = "(function(){var s=document.createElement('script');var e = !document.body ? document.querySelector('head'):document.body;s.src='$url';s.setAttribute('data-source', 'WordPress');s.setAttribute('data-plugin-version', '$version');s.defer=true;s.onload=function";
			$after   = 'e.appendChild(s);}());';

			if ( str_contains( $script, $before ) && str_contains( $script, $after ) ) {
				$script = str_replace(
					array( $before, $after ),
					array(
						'function theModificationAccessibeWpInit',
						'',
					),
					$script
				);

				$data = array(
					'url'     => $url,
					'script'  => $script,
					'version' => $version,
				);
			}
		}

		return $data;
	}
}

if ( ! function_exists( 'the_modification_accessibe_load_optimisation_assets' ) ) {
	function the_modification_accessibe_load_optimisation_assets() : void {
		if ( ! empty( the_modification_accessibe_load_optimisation_data() ) ) {
			$accessibe_optimisation_build_data_path = THE_MODIFICATIONS_PATH . 'build/modules/accessibe-optimisation.asset.php';
			if ( the_modifications_get_file_system()->is_file( $accessibe_optimisation_build_data_path ) ) {
				$accessibe_optimisation_build_data = require $accessibe_optimisation_build_data_path;

				wp_enqueue_script_module(
					'@the-modifications/accessibe-optimisation',
					plugins_url( 'build/modules/accessibe-optimisation.js', THE_MODIFICATIONS_FILE ),
					$accessibe_optimisation_build_data['dependencies'],
					$accessibe_optimisation_build_data['version']
				);

				add_filter(
					'script_module_data_@the-modifications/accessibe-optimisation',
					static function ( array $data ) : array {
						$data['url']     = the_modification_accessibe_load_optimisation_data()['url'];
						$data['version'] = the_modification_accessibe_load_optimisation_data()['version'];

						return $data;
					}
				);

				remove_action( 'wp_footer', array( 'AccessibeWp', 'accessibe_render_js_in_footer' ) );
				add_action( 'wp_footer', 'the_modification_accessibe_load_optimisation' );
			}
		}
	}
}

add_action( 'wp_enqueue_scripts', 'the_modification_accessibe_load_optimisation_assets' );

if ( ! function_exists( 'the_modification_accessibe_load_optimisation' ) ) {
	function the_modification_accessibe_load_optimisation() : void {
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- we can't escape a script from another plugin.
		echo the_modification_accessibe_load_optimisation_data()['script'];
	}
}
