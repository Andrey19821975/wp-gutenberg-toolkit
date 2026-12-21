<?php
if ( ! function_exists( 'the_modifications_add_unregister_block_styles_script' ) ) {
	function the_modifications_add_unregister_block_styles_script( array $js_variables ) : array {
		$js_variables['isUnregisterBlockStylesEnabled'] = true;

		return $js_variables;
	}
}

add_filter( 'the_modifications_js_variables', 'the_modifications_add_unregister_block_styles_script' );
