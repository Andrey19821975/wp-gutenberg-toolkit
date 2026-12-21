<?php
if ( ! function_exists( 'the_modifications_enable_load_separate_core_block_assets' ) ) {
	function the_modifications_enable_load_separate_core_block_assets() : bool {
		return true;
	}
}

add_filter( 'should_load_separate_core_block_assets', 'the_modifications_enable_load_separate_core_block_assets' );
