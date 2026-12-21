<?php
if ( ! function_exists( 'the_modifications_enable_smooth_scroll' ) ) {
	function the_modifications_enable_smooth_scroll() : void {
		$build_data_file_path = THE_MODIFICATIONS_PATH . 'build/scripts/smooth-scroll.asset.php';

		if ( the_modifications_get_file_system()->is_file( $build_data_file_path ) ) {
			$build_data = include $build_data_file_path;
			wp_enqueue_script(
				'the-modifications-smooth-scroll',
				plugins_url( 'build/scripts/smooth-scroll.js', THE_MODIFICATIONS_FILE ),
				$build_data['dependencies'],
				$build_data['version'],
				array(
					'strategy' => 'defer',
				)
			);

			wp_add_inline_script(
				'the-modifications-smooth-scroll',
				"if(location.href){originalHash=location.hash;history.replaceState(null,'',location.href.split('#')[0])}",
				'before'
			);
		}
	}
}

add_action( 'wp_enqueue_scripts', 'the_modifications_enable_smooth_scroll' );

if ( ! function_exists( 'the_modifications_enable_smooth_scroll_add_preload' ) ) {
	function the_modifications_enable_smooth_scroll_add_preload( $preload_resources ) : array {
		$build_data_file_path = THE_MODIFICATIONS_PATH . 'build/scripts/smooth-scroll.asset.php';

		if ( the_modifications_get_file_system()->is_file( $build_data_file_path ) ) {
			$build_data = include $build_data_file_path;
			$url        = add_query_arg(
				'ver',
				$build_data['version'],
				plugins_url( 'build/scripts/smooth-scroll.js', THE_MODIFICATIONS_FILE )
			);

			$preload_resources[] = array(
				'href' => $url,
				'as'   => 'script',
			);
		}

		return $preload_resources;
	}
}

add_filter( 'wp_preload_resources', 'the_modifications_enable_smooth_scroll_add_preload', 11 );
