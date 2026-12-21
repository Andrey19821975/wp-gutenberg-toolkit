<?php
function the_slider_add_blocks() : void {
	foreach ( glob( THE_SLIDER_DIR . 'build/blocks/*', GLOB_ONLYDIR ) as $block_path ) {
		$register_block_result = register_block_type( $block_path );
		if ( false === $register_block_result && 'production' !== wp_get_environment_type() ) {
			/** @noinspection ForgottenDebugOutputInspection */
			wp_die( 'Error when registering the ' . esc_html( $block_path ) . ' block.' );
		}
	}
}

add_action( 'init', 'the_slider_add_blocks' );

function the_slider_add_category( array $categories ) : array {
	array_unshift(
		$categories,
		array(
			'slug'  => 'the-slider',
			'title' => __( 'Slider', 'the-slider' ),
		)
	);

	return $categories;
}

add_filter( 'block_categories_all', 'the_slider_add_category', 100 );
