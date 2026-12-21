<?php
if ( THE_MODIFICATIONS_IS_IFRAME ) {
	return;
}

if ( is_admin() ) {
	return;
}

if ( ! function_exists( 'the_modifications_gravity_forms_load_optimization_scripts' ) ) {
	function the_modifications_gravity_forms_load_optimization_scripts(): stdClass {
		static $scripts = null;

		if ( null === $scripts ) {
			$scripts = new stdClass();

			$scripts->original             = array();
			$scripts->for_form             = array();
			$scripts->original_on_get_form = array();
		}

		return $scripts;
	}
}

if ( ! function_exists( 'the_modifications_gravity_forms_load_optimization_set_original_scripts' ) ) {
	function the_modifications_gravity_forms_load_optimization_set_original_scripts(): void {
		the_modifications_gravity_forms_load_optimization_scripts()->original = wp_scripts()->queue;
	}
}

if ( ! function_exists( 'the_modifications_gravity_forms_load_optimization_is_plupload_handle' ) ) {
	/**
	 * Checks if the script handle loads the plupload library (or one of its aliases).
	 *
	 * @param string $handle Script handle.
	 *
	 * @return bool
	 */
	function the_modifications_gravity_forms_load_optimization_is_plupload_handle( string $handle ): bool {
		return 'moxiejs' === $handle || str_starts_with( $handle, 'plupload' );
	}
}

if ( ! function_exists( 'the_modifications_gravity_forms_load_optimization_requires_plupload' ) ) {
	/**
	 * Checks if the script handle needs the plupload global to be defined already.
	 *
	 * gravityforms.js disables every .gform_button_select_files button on document ready when
	 * typeof plupload is 'undefined', while gform_gravityforms has no plupload dependency at all.
	 *
	 * @param string $handle  Script handle.
	 * @param array  $visited Handles already checked, protects from circular dependencies.
	 *
	 * @return bool
	 */
	function the_modifications_gravity_forms_load_optimization_requires_plupload( string $handle, array $visited = array() ): bool {
		if ( 'gform_gravityforms' === $handle ) {
			return true;
		}

		if ( in_array( $handle, $visited, true ) ) {
			return false;
		}

		$visited[] = $handle;
		$script    = wp_scripts()->registered[ $handle ] ?? null;

		if ( ! $script ) {
			return false;
		}

		foreach ( $script->deps as $dependency ) {
			if ( the_modifications_gravity_forms_load_optimization_is_plupload_handle( $dependency )
			     || the_modifications_gravity_forms_load_optimization_requires_plupload( $dependency, $visited ) ) {
				return true;
			}
		}

		return false;
	}
}

if ( ! function_exists( 'the_modifications_gravity_forms_load_optimization_normalize_order' ) ) {
	/**
	 * Moves the plupload scripts in front of the scripts that need the plupload global.
	 *
	 * WordPress prints the scripts in the queue order, so plupload/moxie have to precede
	 * gravityforms.js, otherwise the file upload buttons are disabled on document ready.
	 *
	 * @param array $handles Script handles.
	 *
	 * @return array Script handles.
	 */
	function the_modifications_gravity_forms_load_optimization_normalize_order( array $handles ): array {
		$handles = array_values( $handles );

		$plupload_handles = array_values(
			array_filter( $handles, 'the_modifications_gravity_forms_load_optimization_is_plupload_handle' )
		);

		if ( empty( $plupload_handles ) ) {
			return $handles;
		}

		$plupload_position = null;
		$position          = null;

		foreach ( $handles as $index => $handle ) {
			if ( null === $plupload_position && in_array( $handle, $plupload_handles, true ) ) {
				$plupload_position = $index;
			}

			if ( null === $position && the_modifications_gravity_forms_load_optimization_requires_plupload( $handle ) ) {
				$position = $index;
			}
		}

		if ( null === $position || null === $plupload_position || $plupload_position < $position ) {
			return $handles;
		}

		$rest   = array_values( array_diff( $handles, $plupload_handles ) );
		$target = array_search( $handles[ $position ], $rest, true );

		if ( false === $target ) {
			return $handles;
		}

		return array_merge(
			array_slice( $rest, 0, $target ),
			$plupload_handles,
			array_slice( $rest, $target )
		);
	}
}

if ( ! function_exists( 'the_modifications_gravity_forms_load_optimization_set_for_form_scripts' ) ) {
	function the_modifications_gravity_forms_load_optimization_set_for_form_scripts(): void {
		$dequeue_scripts = array_diff( wp_scripts()->queue, the_modifications_gravity_forms_load_optimization_scripts()->original );

		foreach ( $dequeue_scripts as $handle ) {
			wp_dequeue_script( $handle );
		}

		the_modifications_gravity_forms_load_optimization_scripts()->for_form =
			the_modifications_gravity_forms_load_optimization_normalize_order(
				array_values(
					array_unique(
						array_merge(
							the_modifications_gravity_forms_load_optimization_scripts()->for_form,
							$dequeue_scripts
						)
					)
				)
			);
	}
}

if ( ! function_exists( 'the_modifications_gravity_forms_load_optimization_dequeue_scripts' ) ) {
	function the_modifications_gravity_forms_load_optimization_dequeue_scripts(): void {
		if ( empty( the_modifications_gravity_forms_load_optimization_scripts()->for_form ) ) {
			return;
		}

		foreach ( the_modifications_gravity_forms_load_optimization_scripts()->for_form as $handle ) {
			wp_dequeue_script( $handle );
		}

		$gf_load_optimization_build_data_path = THE_MODIFICATIONS_PATH . 'build/modules/gravity-forms-load-optimization.asset.php';
		if ( the_modifications_get_file_system()->is_file( $gf_load_optimization_build_data_path ) ) {
			$gf_load_optimization_build_data = require $gf_load_optimization_build_data_path;

			wp_enqueue_script_module(
				'@the-modifications/gravity-forms-load-optimization',
				plugins_url( 'build/modules/gravity-forms-load-optimization.js', THE_MODIFICATIONS_FILE ),
				$gf_load_optimization_build_data['dependencies'],
				$gf_load_optimization_build_data['version']
			);
		}
	}
}

if ( ! function_exists( 'the_modifications_gravity_forms_load_optimization_set_original_scripts_on_get_form' ) ) {
	/** @noinspection JSCheckFunctionSignatures */
	function the_modifications_gravity_forms_load_optimization_set_original_scripts_on_get_form( string $form_string ): string {
		the_modifications_gravity_forms_load_optimization_scripts()->original_on_get_form = wp_scripts()->queue;

		return $form_string;
	}
}

if ( ! function_exists( 'the_modifications_gravity_forms_load_optimization_set_for_form_scripts_on_get_form' ) ) {
	/** @noinspection JSCheckFunctionSignatures */
	function the_modifications_gravity_forms_load_optimization_set_for_form_scripts_on_get_form( string $form_string ): string {
		$dequeue_scripts = array_diff(
			wp_scripts()->queue,
			the_modifications_gravity_forms_load_optimization_scripts()->original_on_get_form
		);

		foreach ( $dequeue_scripts as $handle ) {
			wp_dequeue_script( $handle );
		}

		the_modifications_gravity_forms_load_optimization_scripts()->for_form =
			the_modifications_gravity_forms_load_optimization_normalize_order(
				array_values(
					array_unique(
						array_merge(
							the_modifications_gravity_forms_load_optimization_scripts()->for_form,
							$dequeue_scripts
						)
					)
				)
			);

		return $form_string;
	}
}

if ( ! function_exists( 'the_modifications_gravity_forms_load_optimization_replace_onclick' ) ) {
	function the_modifications_gravity_forms_load_optimization_replace_onclick( string $submit ): string {
		if ( 'GET' === $_SERVER['REQUEST_METHOD'] ) {
			return preg_replace(
				array(
					"/type=['\"]submit['\"]/",
					'/onclick=/',
				),
				array(
					"type='button' data-original-type='submit'",
					'data-original-onclick=',
				),
				$submit
			);
		}

		return $submit;
	}
}

if ( ! function_exists( 'the_modifications_gravity_forms_load_optimization_print_scripts_in_footer' ) ) {
	/** @noinspection JSCheckFunctionSignatures */
	function the_modifications_gravity_forms_load_optimization_print_scripts_in_footer(): void {
		if ( empty( the_modifications_gravity_forms_load_optimization_scripts()->for_form ) ) {
			return;
		}

		if ( the_modifications_gravity_forms_load_optimization_scripts()->for_form ) {
			foreach ( the_modifications_gravity_forms_load_optimization_scripts()->for_form as $handle ) {
				wp_enqueue_script( $handle );
			}
		}

		wp_register_script( 'theme-gf-scripts-end', null, array(), 1, true );
		wp_add_inline_script(
			'theme-gf-scripts-end',
			'( function () {' .
			'var po = 0;' .
			'function fire() { if ( window.gform && window.gform.tools && window.gform.tools.trigger ) { window.gform.tools.trigger( "gform_the_scripts_loaded" ); } else if ( po++ < 300 ) { window.setTimeout( fire, 50 ); } }' .
			'fire();' .
			'} )();'
		);
		wp_enqueue_script( 'theme-gf-scripts-end' );

		echo "\r\n" . '<template id="theme-gf-scripts-template">' . "\r\n";

		ob_start();
		print_footer_scripts();
		$footer_scripts = ob_get_clean();

		// Jetpack Boost matches every `<script>` tag in the output buffer and moves
		// the ones without an ignore attribute to the end of the document. Inline
		// ``extra`` scripts (e.g. `gform_gravityforms_theme-js-extra`) and third-party
		// handles outside the exclude list (e.g. Turnstile) would therefore be torn
		// out of the template, breaking the lazy-loading chain. Mark every script in
		// the template as ignored so Boost leaves the whole block in place.
		if ( is_string( $footer_scripts ) && '' !== $footer_scripts ) {
			$footer_scripts = preg_replace(
				'/<script(?![^>]*\/>)(?![^>]*data-jetpack-boost=)/i',
				'<script data-jetpack-boost="ignore"',
				$footer_scripts
			);
		}

		echo is_string( $footer_scripts ) ? $footer_scripts : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Buffered wp_footer scripts printed back with only the ignore attribute added.

		echo "\r\n" . '</template>' . "\r\n";
	}
}

if ( ! function_exists( 'the_modifications_gravity_forms_load_optimization_exclude_from_boost' ) ) {
	/**
	 * Keeps Gravity Forms scripts away from Jetpack Boost "render-blocking JS".
	 *
	 * Boost moves every movable script to the end of `</body>` and marks it
	 * `defer`, including the ones printed inside `<template id="theme-gf-scripts-template">`.
	 * That empties the template and lets the inline `theme-gf-scripts-end` trigger run
	 * before `gravityforms.min.js` has defined `gform.tools`, which breaks the module's
	 * lazy-loading chain (submit button stays `type="button"`).
	 *
	 * Excluding the GF handles makes Boost leave those tags in place, so the template
	 * keeps its scripts and the module manages their execution as designed.
	 *
	 * @param array $handles Handles Boost should not move.
	 *
	 * @return array
	 */
	function the_modifications_gravity_forms_load_optimization_exclude_from_boost( array $handles ): array {
		$gf_handles = array(
			'gform_gravityforms',
			'gform_json',
			'gform_placeholder',
			'gform_gravityforms_theme_vendors',
			'gform_gravityforms_theme',
			'theme-gf-scripts-end',
			'gf-zero-spam',
			'gform_turnstile_vendor_script',
			'gform_turnstile_vendor_theme',
			'gform_turnstile_theme',
		);

		return array_values( array_unique( array_merge( $handles, $gf_handles ) ) );
	}
}

if ( ! function_exists( 'the_modifications_gravity_forms_load_optimization_init' ) ) {
	function the_modifications_gravity_forms_load_optimization_init(): void {
		$enabled = apply_filters( 'the_modifications_gravity_forms_load_optimization_init', true );
		if ( $enabled ) {
			add_filter( 'gform_pre_enqueue_scripts', 'the_modifications_gravity_forms_load_optimization_set_original_scripts' );
			add_action( 'gform_enqueue_scripts', 'the_modifications_gravity_forms_load_optimization_set_for_form_scripts', 1000 );
			add_action( 'wp_enqueue_scripts', 'the_modifications_gravity_forms_load_optimization_dequeue_scripts', 12 );
			add_filter( 'gform_get_form_filter', 'the_modifications_gravity_forms_load_optimization_set_original_scripts_on_get_form', - PHP_INT_MAX );
			add_action( 'gform_get_form_filter', 'the_modifications_gravity_forms_load_optimization_set_for_form_scripts_on_get_form', PHP_INT_MAX );
			add_action( 'gform_get_form_filter', 'the_modifications_gravity_forms_load_optimization_replace_onclick' );
			add_action( 'wp_footer', 'the_modifications_gravity_forms_load_optimization_print_scripts_in_footer', 111 );

			add_filter(
				'jetpack_boost_render_blocking_js_exclude_handles',
				'the_modifications_gravity_forms_load_optimization_exclude_from_boost'
			);
			add_filter(
				'jetpack_boost_render_blocking_js_exclude_scripts',
				static function ( $scripts ) {
					foreach ( (array) $scripts as $key => $script_tag ) {
						if ( is_array( $script_tag ) && strpos( $script_tag[0] ?? '', 'theme-gf-scripts-template' ) !== false ) {
							unset( $scripts[ $key ] );
						}
					}

					return $scripts;
				}
			);
		}
	}
}

add_action( 'wp', 'the_modifications_gravity_forms_load_optimization_init' );
