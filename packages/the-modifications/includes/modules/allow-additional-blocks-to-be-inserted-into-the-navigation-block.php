<?php
if ( ! function_exists( 'the_modifications_add_blocks_in_navigation' ) ) {
	function the_modifications_add_blocks_in_navigation( array $metadata ) : array {
		if ( 'core/navigation' === $metadata['name'] ) {
			$metadata['allowedBlocks'][] = 'core/paragraph';
			$metadata['allowedBlocks'][] = 'core/group';
		}

		return $metadata;
	}
}

add_filter( 'block_type_metadata', 'the_modifications_add_blocks_in_navigation' );

if ( ! function_exists( 'the_modifications_wrap_blocks_in_navigation' ) ) {
	function the_modifications_wrap_blocks_in_navigation( array $blocks ) : array {
		$blocks[] = 'core/paragraph';
		$blocks[] = 'core/group';

		return $blocks;
	}
}

add_filter( 'block_core_navigation_listable_blocks', 'the_modifications_wrap_blocks_in_navigation' );
