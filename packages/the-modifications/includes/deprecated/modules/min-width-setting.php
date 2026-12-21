<?php
if ( ! function_exists( 'the_modifications_add_min_width_script' ) ) {
	function the_modifications_add_min_width_script( array $js_variables ) : array {
		$js_variables['isMinWidthEnabled'] = true;

		return $js_variables;
	}
}

add_filter( 'the_modifications_js_variables', 'the_modifications_add_min_width_script' );

if ( ! function_exists( 'the_modifications_add_min_width_styles' ) ) {
	function the_modifications_add_min_width_styles() : void {
		$css = wp_style_engine_get_stylesheet_from_css_rules(
			array(
				array(
					'selector'     => '.has-min-width',
					'declarations' => array( 'min-width' => 'var(--min-width)!important' ),
				),
			),
			array(
				'context'  => 'global-styles',
				'prettify' => false,
			)
		);

		wp_register_style( 'core-modification-min-width', false, array(), true, true );
		wp_add_inline_style( 'core-modification-min-width', $css );
		wp_enqueue_style( 'core-modification-min-width' );
	}
}

add_action( 'enqueue_block_assets', 'the_modifications_add_min_width_styles' );
