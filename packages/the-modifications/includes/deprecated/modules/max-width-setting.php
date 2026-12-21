<?php
if ( ! function_exists( 'the_modifications_add_max_width_script' ) ) {
	function the_modifications_add_max_width_script( array $js_variables ) : array {
		$js_variables['isMaxWidthEnabled'] = true;

		return $js_variables;
	}
}

add_filter( 'the_modifications_js_variables', 'the_modifications_add_max_width_script' );

if ( ! function_exists( 'the_modifications_add_max_width_styles' ) ) {
	function the_modifications_add_max_width_styles() : void {
		$css = wp_style_engine_get_stylesheet_from_css_rules(
			array(
				array(
					'rules_group'  => '@media (min-width: 782px)',
					'selector'     => '.has-max-width',
					'declarations' => array( 'max-width' => 'var(--max-width)!important' ),
				),
			),
			array(
				'context'  => 'global-styles',
				'prettify' => false,
			)
		);

		// rules_group not yet available in WP
		if ( ! str_starts_with( $css, '@media (min-width: 782px)' ) ) {
			$css = '@media (min-width: 782px) { ' . $css . ' }';
		}

		wp_register_style( 'core-modification-max-width', false, array(), true, true );
		wp_add_inline_style( 'core-modification-max-width', $css );
		wp_enqueue_style( 'core-modification-max-width' );
	}
}

add_action( 'enqueue_block_assets', 'the_modifications_add_max_width_styles' );
