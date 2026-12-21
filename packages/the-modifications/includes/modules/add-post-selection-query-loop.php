<?php
if ( ! function_exists( 'the_modification_add_post_selection_query_loop_assets' ) ) {
	function the_modification_add_post_selection_query_loop_assets() : void {
		$build_data_file_path = THE_MODIFICATIONS_PATH . 'build/scripts/add-post-selection-query-loop.asset.php';

		if ( the_modifications_get_file_system()->is_file( $build_data_file_path ) ) {
			$build_data = include $build_data_file_path;
			wp_enqueue_script(
				'the-modifications-add-post-selection-query-loop',
				plugins_url( 'build/scripts/add-post-selection-query-loop.js', THE_MODIFICATIONS_FILE ),
				$build_data['dependencies'],
				$build_data['version'],
				array(
					'strategy' => 'defer',
				)
			);
		}
	}
}

add_action( 'enqueue_block_editor_assets', 'the_modification_add_post_selection_query_loop_assets' );

if ( ! function_exists( 'the_modification_add_post_selection_query_loop_vars' ) ) {
	function the_modification_add_post_selection_query_loop_vars( array $query, WP_Block $block ) : array {
		if ( isset( $block->context['query']['theModificationsSelectedPostIds'] ) && count( $block->context['query']['theModificationsSelectedPostIds'] ) > 0 ) {
			$query['post__in'] = $block->context['query']['theModificationsSelectedPostIds'];
			$query['orderby']  = 'post__in';
		}

		return $query;
	}
}

add_filter( 'query_loop_block_query_vars', 'the_modification_add_post_selection_query_loop_vars', 10, 2 );

if ( ! function_exists( 'the_modification_add_post_selection_query_loop_rest_filter' ) ) {
	function the_modification_add_post_selection_query_loop_rest_filter( array $args, WP_REST_Request $request ) : array {
		$post_in = $request->get_param( 'theModificationsSelectedPostIds' );
		if ( ! empty( $post_in ) ) {
			$args['post__in'] = $post_in;
			$args['orderby']  = 'post__in';
		}

		return $args;
	}
}

if ( ! function_exists( 'the_modification_add_post_selection_query_loop_rest_init' ) ) {
	function the_modification_add_post_selection_query_loop_rest_init() : void {
		$public_post_types = get_post_types( array( 'public' => true ) );
		foreach ( $public_post_types as $post_type ) {
			add_filter( "rest_{$post_type}_query", 'the_modification_add_post_selection_query_loop_rest_filter', 10, 2 );
		}
	}
}

add_action( 'rest_api_init', 'the_modification_add_post_selection_query_loop_rest_init' );
