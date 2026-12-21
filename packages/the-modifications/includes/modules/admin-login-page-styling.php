<?php
if ( ! function_exists( 'the_modifications_change_admin_login_page_set_logo_url' ) ) {
	function the_modifications_change_admin_login_page_set_logo_url() : string {
		return home_url();
	}
}

add_filter( 'login_headerurl', 'the_modifications_change_admin_login_page_set_logo_url' );

if ( ! function_exists( 'the_modifications_change_admin_login_page_set_logo_text' ) ) {
	function the_modifications_change_admin_login_page_set_logo_text() : string {
		return get_option( 'blogname' );
	}
}

add_filter( 'login_headertext', 'the_modifications_change_admin_login_page_set_logo_text' );

if ( ! function_exists( 'the_modifications_change_admin_login_page_add_styles' ) ) {
	function the_modifications_change_admin_login_page_add_styles() : void {
		register_block_type(
			'theme/admin-login',
			array(
				'selectors' => array(
					'root' => '.login',
				),
			)
		);

		$theme = WP_Theme_JSON_Resolver::get_merged_data( 'theme' );
		$login = array(
			'version' => WP_Theme_JSON::LATEST_SCHEMA,
			'styles' => array(
				'blocks' => array(
					'theme/admin-login' => array(
						'elements' => array()
					)
				)
			)
		);
		if ( empty( $theme->get_data()['styles']['blocks']['theme/admin-login']['elements']['button'] ) ) {
			$login['styles']['blocks']['theme/admin-login']['elements']['button'] =  array(
				'color' => array(
					'text' => 'var(--wp--custom--color--root-accent-and-interactivity-element-contrast, var(--wp--preset--color--accent-contrast))',
					'background' => 'var(--wp--custom--color--root-accent-and-interactivity-element, var(--wp--preset--color--accent))'
				),
				'border' => array(
					'color' => 'var(--wp--custom--color--root-accent-and-interactivity-element, var(--wp--preset--color--accent))'
				),
				':hover' => array(
					'color' => array(
						'text' => 'var(--wp--custom--color--root-accent-and-interactivity-element-contrast-hover, var(--wp--preset--color--accent-contrast))',
						'background' => 'var(--wp--custom--color--root-accent-and-interactivity-element-hover, var(--wp--preset--color--accent-hover))'
					),
					'border' => array(
						'color' => 'var(--wp--custom--color--root-accent-and-interactivity-element-hover, var(--wp--preset--color--accent-hover))'
					)
				),
				':focus' => array(
					'color' => array(
						'text' => 'var(--wp--custom--color--root-accent-and-interactivity-element-contrast-hover, var(--wp--preset--color--accent-contrast))',
						'background' => 'var(--wp--custom--color--root-accent-and-interactivity-element-hover, var(--wp--preset--color--accent-hover))'
					),
					'border' => array(
						'color' => 'var(--wp--custom--color--root-accent-and-interactivity-element-hover, var(--wp--preset--color--accent-hover))'
					)
				)
			);
		}

		$theme->merge( new WP_Theme_JSON( $login, 'custom' ) );

		$css   = str_replace(
			array(
				'.login a',
				'.login .wp-element-button',
			),
			array(
				'.login :is(#nav,#backtoblog) a',
				'.login :is(.wp-element-button,.button-primary)',
			),
			$theme->get_stylesheet( array( 'styles', 'variables' ), array( 'theme' ) )
		);

		$site_logo_id = get_theme_mod( 'custom_logo', 0 );
		if ( $site_logo_id ) {
			$data = wp_get_attachment_image_src( $site_logo_id, 'full' );
			$css .= sprintf(
				'.login h1 a {background-image:url("%s");background-size:contain;max-height:100px;height:%dpx;width:auto}',
				esc_url( $data[0] ),
				$data[1]
			);
		}

		// Remove the autofill highlight from the fields.
		$css .= '.login input:-webkit-autofill,.login input:-webkit-autofill:focus{transition:background-color 0s 600000s,color 0s 600000s}';

		// We manually display the CSS field since it does not yet work inside blocks.
		if ( ! empty( $theme->get_data()['styles']['blocks']['theme/admin-login']['css'] ) ) {
			$css .= $theme->get_data()['styles']['blocks']['theme/admin-login']['css'];
		}

		// Styles for password visibility button.
		if ( ! empty( $theme->get_data()['styles']['color']['text'] ) ) {
			$color = $theme->get_data()['styles']['color']['text'];
			$css  .= '.dashicons {color:' . $color . ';}';
		}
		if ( ! empty( $theme->get_data()['styles']['blocks']['theme/admin-login']['elements']['button'][':hover']['color']['background'] ) ) {
			$color = $theme->get_data()['styles']['blocks']['theme/admin-login']['elements']['button'][':hover']['color']['background'];
			$css  .= '.dashicons:hover, .dashicons-visibility:focus {color:' . $color . ';}';
		}

		// We need this to interrupt WP styles, although it is possible to be too self-confident, and you can BFT problems.
		$css = str_replace( ';', ' !important;', $css );

		wp_add_inline_style(
			'login',
			$css
		);

		add_action( 'login_head', 'wp_print_font_faces' );
	}
}

add_action( 'login_enqueue_scripts', 'the_modifications_change_admin_login_page_add_styles' );
