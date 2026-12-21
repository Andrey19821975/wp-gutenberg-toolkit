<?php
if ( ! function_exists( 'the_modifications_change_social_icons' ) ) {
	function the_modifications_change_social_icons( string $block_content ) : string {
		foreach ( glob( get_stylesheet_directory() . '/build/social-icons/*.svg' ) as $file_path ) {
			$service = basename( $file_path, '.svg' );
			$icon    = block_core_social_link_services( $service, 'icon' );
			if ( is_string( $icon ) ) {
				$new_icon = preg_replace_callback(
					'/id="([^"]+)"/',
					static function ( $matches ) {
						return 'id="' . the_modifications_id_map( $matches[1], true ) . '"';
					},
					file_get_contents( get_stylesheet_directory() . '/build/social-icons/' . $service . '.svg' )
				);

				$new_icon = preg_replace_callback(
					'/url\(#([^)]+)\)/',
					static function ( $matches ) {
						return 'url(#' . the_modifications_id_map( $matches[1] ) . ')';
					},
					$new_icon
				);

				$block_content = str_replace( $icon, $new_icon, $block_content );
			}
		}

		return $block_content;
	}
}

add_filter( 'render_block_core/social-links', 'the_modifications_change_social_icons' );
