<?php

if ( ! function_exists( 'the_modifications_navigation_block_change_sub_menu_arrow' ) ) {
	function the_modifications_navigation_block_change_sub_menu_arrow( string $block_content ) : string {
		$file_system  = the_modifications_get_file_system();
		$original_svg = '';

		if ( function_exists( 'block_core_shared_navigation_render_submenu_icon' ) ) {
			$original_svg = block_core_shared_navigation_render_submenu_icon();
		} elseif ( function_exists( 'block_core_navigation_render_submenu_icon' ) ) {
			$original_svg = block_core_navigation_render_submenu_icon();
		}

		if ( $original_svg ) {
			$theme_svg_path = get_theme_file_path( 'build/menu-icons/submenu-arrow.svg' );
			if ( $file_system->is_file( $theme_svg_path ) ) {
				$theme_svg = $file_system->get_contents( $theme_svg_path );

				return str_replace( $original_svg, $theme_svg, $block_content );
			}
		}

		return $block_content;
	}
}

add_filter( 'render_block_core/navigation', 'the_modifications_navigation_block_change_sub_menu_arrow' );
