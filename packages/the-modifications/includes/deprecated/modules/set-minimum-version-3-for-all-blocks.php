<?php
if ( ! function_exists( 'the_modifications_set_minimum_version_3_for_all_blocks' ) ) {
	function the_modifications_set_minimum_version_3_for_all_blocks( array $settings ) : array {
		$api_version = (int) ( $settings['api_version'] ?? 0 );
		if ( $api_version < 3 ) {
			$settings['api_version'] = 3;
		}

		return $settings;
	}
}

add_filter( 'register_block_type_args', 'the_modifications_set_minimum_version_3_for_all_blocks' );

if ( ! function_exists( 'the_modification_set_minimum_version_3_for_all_blocks_add_script' ) ) {
	function the_modification_set_minimum_version_3_for_all_blocks_add_script( array $js_variables ) : array {
		$js_variables['isSetMinimumVersion3ForAllBlocks'] = true;

		return $js_variables;
	}
}

add_filter( 'the_modifications_js_variables', 'the_modification_set_minimum_version_3_for_all_blocks_add_script' );
