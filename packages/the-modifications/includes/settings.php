<?php
if ( ! function_exists( 'the_modifications_settings_page' ) ) {
	function the_modifications_settings_page() : void {
		add_options_page(
			__( 'The Modifications', 'the-modifications' ),
			__( 'The Modifications', 'the-modifications' ),
			'manage_options',
			'the-modifications-settings',
			'the_modifications_settings_page_html'
		);
	}
}

add_action( 'admin_menu', 'the_modifications_settings_page' );

if ( ! function_exists( 'the_modifications_settings_page_html' ) ) {
	function the_modifications_settings_page_html() : void {
		printf(
			'<h1>%s</h1><div class="the-modifications-settings wrap">%s</div>',
			esc_html__( 'The Modifications', 'the-modifications' ),
			esc_html__( 'Loading…', 'the-modifications' )
		);
	}
}

if ( ! function_exists( 'the_modifications_settings_page_enqueue_assets' ) ) {
	function the_modifications_settings_page_enqueue_assets( ?string $admin_page ) : void {
		if ( 'settings_page_the-modifications-settings' !== $admin_page ) {
			return;
		}

		$build_data_file_path = THE_MODIFICATIONS_PATH . 'build/scripts/settings.asset.php';

		if ( ! the_modifications_get_file_system()->is_file( $build_data_file_path ) ) {
			return;
		}

		$build_data = include $build_data_file_path;

		if ( ! wp_script_is( 'react-jsx-runtime', 'registered' ) ) {
			wp_register_script(
				'react-jsx-runtime',
				plugins_url( 'build/polyfill/react-jsx-runtime.js', THE_MODIFICATIONS_FILE ),
				array( 'react' ),
				'18.3.1',
				array(
					'in_footer' => true,
				)
			);
		}

		wp_enqueue_script(
			'the-modifications-settings',
			plugins_url( 'build/scripts/settings.js', THE_MODIFICATIONS_FILE ),
			$build_data['dependencies'],
			$build_data['version'],
			array(
				'in_footer' => true,
			)
		);

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( isset( $_GET['show_deprecated'] ) ) {
			$modules = array_merge( THE_MODIFICATIONS_MODULES, THE_MODIFICATIONS_DEPRECATED_MODULES );
		} else {
			$settings = get_option( 'the_modifications', array() );
			$modules  = THE_MODIFICATIONS_MODULES;
			foreach ( THE_MODIFICATIONS_DEPRECATED_MODULES as $module ) {
				if ( isset( $settings['modules'][ $module ] ) && 'yes' === $settings['modules'][ $module ] ) {
					$modules[] = $module;
				}
			}
		}

		wp_add_inline_script(
			'the-modifications-settings',
			'var theModificationsModules = ' . wp_json_encode( $modules ),
			'before'
		);

		wp_enqueue_style(
			'the-modifications-settings',
			plugins_url( 'build/scripts/settings.css', THE_MODIFICATIONS_FILE ),
			array_filter(
				$build_data['dependencies'],
				static fn( $style ) => wp_style_is( $style, 'registered' )
			),
			$build_data['version'],
		);
	}
}

add_action( 'admin_enqueue_scripts', 'the_modifications_settings_page_enqueue_assets' );

if ( ! function_exists( 'the_modifications_settings' ) ) {
	function the_modifications_settings() : void {
		$default = array(
			'modules' => array_fill_keys( THE_MODIFICATIONS_MODULES, 'no' ),
		);

		$schema = array(
			'type'       => 'object',
			'properties' => array(
				'modules' => array(
					'type'                 => 'object',
					'properties'           => array_fill_keys(
						THE_MODIFICATIONS_MODULES,
						array(
							'type' => 'string',
							'enum' => array(
								'yes',
								'no',
							),
						)
					),
					'additionalProperties' => true,
				),
			),
		);

		register_setting(
			'options',
			'the_modifications',
			array(
				'type'         => 'object',
				'default'      => $default,
				'show_in_rest' => array(
					'schema' => $schema,
				),
			)
		);
	}
}

add_action( 'init', 'the_modifications_settings' );
