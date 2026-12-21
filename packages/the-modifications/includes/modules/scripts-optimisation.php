<?php
if ( THE_MODIFICATIONS_IS_IFRAME ) {
	return;
}

require_once THE_MODIFICATIONS_PATH . 'includes/classes/class-the-modifications-defer-scripts.php';

The_Modifications_Defer_Scripts::init();

if ( ! function_exists( 'the_modification_scripts_optimisation_fetchpriority_low' ) ) {
	function the_modification_scripts_optimisation_fetchpriority_low( array $attributes ) : array {
		if ( 'module' !== ( $attributes['type'] ?? '' ) ) {
			$id = str_replace( '-', '_', ( $attributes['id'] ?? '') );
			if (
				$id &&
				empty( $attributes['fetchpriority'] ) &&
				apply_filters( 'the_modification_scripts_optimisation_fetchpriority_' . $id, true )
			) {
				$attributes['fetchpriority'] = 'low';
			}
		}

		return $attributes;
	}
}

add_filter( 'wp_script_attributes', 'the_modification_scripts_optimisation_fetchpriority_low' );

if ( ! function_exists( 'the_modification_scripts_optimisation_dequeue_wp_polyfill' ) ) {
	function the_modification_scripts_optimisation_dequeue_wp_polyfill() : void {
		global $wp_scripts;

		if ( ! isset( $wp_scripts->registered['wp-polyfill'] ) ) {
			return;
		}

		wp_dequeue_script( 'wp-polyfill' );

		foreach ( $wp_scripts->registered as $handle => $script ) {
			if ( is_array( $script->deps ) ) {
				$key = array_search( 'wp-polyfill', $script->deps, true );
				if ( false !== $key ) {
					unset( $wp_scripts->registered[ $handle ]->deps[ $key ] );
					$wp_scripts->registered[ $handle ]->deps = array_values( $wp_scripts->registered[ $handle ]->deps );
				}
			}
		}
	}
}

add_action( 'wp_enqueue_scripts', 'the_modification_scripts_optimisation_dequeue_wp_polyfill', 999 );

if ( ! function_exists( 'the_modification_scripts_optimisation_defer' ) ) {
	function the_modification_scripts_optimisation_defer() : void {
		$handles = apply_filters(
			'the_modification_scripts_optimisation_defer_scripts',
			array(
				'wp-api-fetch',
				'wp-url',
				'wp-i18n',
				'wp-hooks',
			)
		);

		foreach ( $handles as $handle ) {
			The_Modifications_Defer_Scripts::add( $handle );
		}
	}
}

add_action( 'wp_enqueue_scripts', 'the_modification_scripts_optimisation_defer' );

if ( ! function_exists( 'the_modification_scripts_optimisation_print_script_module_preloads_fetchpriority_low' ) ) {
	function the_modification_scripts_optimisation_print_script_module_preloads_fetchpriority_low() : void {
		$priority = has_action('wp_head', array( wp_script_modules(), 'print_script_module_preloads' ) );
		if ( $priority ) {
			remove_action(
				'wp_head',
				array( wp_script_modules(), 'print_script_module_preloads' ),
				$priority
			);
			add_action(
				'wp_head',
				static function () {
					ob_start();
					wp_script_modules()->print_script_module_preloads();

					echo str_replace(
						'<link ',
						'<link fetchpriority="low" ',
						ob_get_clean()
					);
				},
				$priority
			);
		}
	}
}

add_action( 'wp_head', 'the_modification_scripts_optimisation_print_script_module_preloads_fetchpriority_low', 0 );
