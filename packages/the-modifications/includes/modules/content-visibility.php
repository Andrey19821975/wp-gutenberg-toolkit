<?php

if ( ! function_exists( 'the_modifications_content_visibility_add_script' ) ) {
	function the_modifications_content_visibility_add_script( array $js_variables ) : array {
		$js_variables['isContentVisibilityEnabled'] = true;

		return $js_variables;
	}
}

add_filter( 'the_modifications_js_variables', 'the_modifications_content_visibility_add_script' );

if ( ! function_exists( 'the_modification_content_visibility_registration_rest_routes' ) ) {
	function the_modification_content_visibility_registration_rest_routes() : void {
		register_rest_route(
			'the-modifications/v1',
			'content-visibility/(?P<postId>\d+)',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => static function ( WP_REST_Request $request ) : WP_REST_Response {
					update_post_meta(
						$request->get_param( 'postId' ),
						'_the_modifications_content_visibility_css',
						$request->get_param( 'css' )
					);

					return new WP_REST_Response( array( 'message' => 'Saved.' ) );
				},
				'permission_callback' => static function ( WP_REST_Request $request ) : string {
					return current_user_can( 'edit_post', $request->get_param( 'postId' ) );
				},
				'args'                => array(
					'css' => array(
						'type' => 'string',
					),
				),
			)
		);
	}
}

add_action( 'rest_api_init', 'the_modification_content_visibility_registration_rest_routes' );

if ( ! function_exists( 'the_modification_content_visibility_the_styles' ) ) {
	function the_modification_content_visibility_the_styles() : void {
		$css = get_post_meta( get_the_ID(), '_the_modifications_content_visibility_css', true );
		if ( $css ) {
			wp_register_style( 'the-modifications-content-visibility', false, array(), 1 );
			wp_add_inline_style( 'the-modifications-content-visibility', $css );
			wp_enqueue_style( 'the-modifications-content-visibility' );

			$data_path = THE_MODIFICATIONS_PATH . 'build/modules/content-visibility.asset.php';
			if ( the_modifications_get_file_system()->is_file( $data_path ) ) {
				$build_data = require $data_path;
				wp_enqueue_script_module(
					'@the-modifications/content-visibility',
					plugins_url( 'build/modules/content-visibility.js', THE_MODIFICATIONS_FILE ),
					$build_data['dependencies'],
					$build_data['version']
				);
			}
		}
	}
}

add_action( 'wp_enqueue_scripts', 'the_modification_content_visibility_the_styles', 1000 );

if ( ! function_exists( 'the_modification_content_visibility_disabled_assets_for_calculate' ) ) {
	function the_modification_content_visibility_disabled_assets_for_calculate() : void {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! isset( $_GET['content-visibility'] ) ) {
			return;
		}

		add_action(
			'wp_head',
			static function () {
				echo '<style>*{animation-duration:0s!important;transition-duration:0s!important;animation-play-state:paused!important}</style>';
			},
			1000
		);

		add_action(
			'wp_print_scripts',
			static function () {
				foreach ( wp_scripts()->queue as $handle ) {
					wp_dequeue_script( $handle );
				}
			},
			1000
		);

		add_action(
			'wp_print_footer_scripts',
			static function () {
				foreach ( wp_scripts()->queue as $handle ) {
					wp_dequeue_script( $handle );
				}
			},
			1000
		);

		add_action(
			'wp_head',
			static function () {
				remove_action( 'wp_head', array( wp_script_modules(), 'print_enqueued_script_modules' ) );
				remove_action( 'wp_head', array( wp_script_modules(), 'print_script_module_preloads' ) );
			},
			9
		);

		add_action(
			'wp',
			static function () {
				remove_action( 'wp', 'od_maybe_add_template_output_buffer_filter' );
			},
			9
		);
	}
}

add_action( 'template_redirect', 'the_modification_content_visibility_disabled_assets_for_calculate' );
