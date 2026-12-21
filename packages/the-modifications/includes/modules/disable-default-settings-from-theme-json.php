<?php
if ( ! function_exists( 'the_modifications_change_default_theme_json' ) ) {
	function the_modifications_change_default_theme_json( $theme_json ) {
		$new_data = array(
			'version'  => 2,
			'settings' => array(
				'color'      => array(
					'palette'   => array(),
					'gradients' => array(),
					'duotone'   => array(),
				),
				'shadow'     => array(
					'presets' => array(),
				),
				'typography' => array(
					'fontSizes' => array(),
				),
			),
			'styles'   => array(
				'elements' => array(
					'button' => array(),
					'link'   => array(),
				),
			),
		);

		return $theme_json->update_with( $new_data );
	}
}

add_filter( 'wp_theme_json_data_default', 'the_modifications_change_default_theme_json' );
