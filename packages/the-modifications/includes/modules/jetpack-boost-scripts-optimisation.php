<?php

use CookieYes\Lite\Admin\Modules\Settings\Includes\Settings;
use CookieYes\Lite\Frontend\Frontend;

if ( ! function_exists( 'the_modifications_jetpack_boost_scripts_optimisation_set_ignore_in_cookie_yes' ) ) {
	function the_modifications_jetpack_boost_scripts_optimisation_set_ignore_in_cookie_yes() : void {
		global $wp_filter;

		if ( ! function_exists( 'cky_disable_banner' ) || ! class_exists( Settings::class ) ) {
			return;
		}

		$settings = new Settings();
		if ( false === $settings->is_connected() || true === cky_disable_banner() ) {
			return;
		}

		$priority  = 1;
		$hook_name = 'wp_head';

		if ( class_exists( Frontend::class ) && isset( $wp_filter[ $hook_name ]->callbacks[ $priority ] ) ) {
			foreach ( $wp_filter[ $hook_name ]->callbacks[1] as $key => $data ) {
				if ( str_ends_with( $key, 'insert_script' ) ) {
					if ( isset( $data['function'] ) ) {
						remove_action( $hook_name, $data['function'], $priority );

						add_action(
							'wp_head',
							static function () use ( $data ) {
								ob_start();
								call_user_func( $data['function'] );

								echo str_replace(
									'<script ',
									'<script data-jetpack-boost="ignore" ',
									ob_get_clean()
								);
							},
							1
						);
					}
					break;
				}
			}
		}
	}
}

add_action( 'wp_head', 'the_modifications_jetpack_boost_scripts_optimisation_set_ignore_in_cookie_yes', 0 );

if ( ! function_exists( 'the_modifications_jetpack_boost_scripts_optimisation_set_ignore_scripts' ) ) {
	function the_modifications_jetpack_boost_scripts_optimisation_set_ignore_scripts( array $handles ) : array {
		return array_merge(
			$handles,
			array(
				'the-modifications-fonts-load',
				'the-modifications-smooth-scroll',
				'gform_turnstile_vendor_script',
				'gform_turnstile_vendor_theme',
				'gform_turnstile_theme',
			)
		);
	}
}

add_filter( 'jetpack_boost_render_blocking_js_exclude_handles', 'the_modifications_jetpack_boost_scripts_optimisation_set_ignore_scripts' );
