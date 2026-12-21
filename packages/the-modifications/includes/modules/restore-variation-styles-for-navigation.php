<?php
if ( ! function_exists( 'the_modifications_restore_variation_styles_for_navigation' ) ) {
	function the_modifications_restore_variation_styles_for_navigation( $block_content, $parsed_block ) {
		$classes    = $parsed_block['attrs']['className'] ?? null;
		$variations = wp_get_block_style_variation_name_from_class( $classes );

		if ( $variations ) {
			$new_parsed_block = wp_render_block_style_variation_support_styles( $parsed_block );
			$new_classes      = $new_parsed_block['attrs']['className'] ?? null;

			if ( $new_classes && $classes !== $new_classes ) {
				$new_classes = array_diff(
					explode( ' ', $new_classes ),
					explode( ' ', $classes ),
				);

				$tags = new WP_HTML_Tag_Processor( $block_content );
				$tags->next_tag( 'LI' );

				foreach ( $new_classes as $new_class ) {
					$tags->add_class( $new_class );
				}

				return $tags->get_updated_html();
			}
		}

		return $block_content;
	}
}

add_filter( 'render_block_core/navigation-link', 'the_modifications_restore_variation_styles_for_navigation', 10, 2 );
add_filter( 'render_block_core/navigation-submenu', 'the_modifications_restore_variation_styles_for_navigation', 10, 2 );
add_filter( 'render_block_the-builder/mega-menu', 'the_modifications_restore_variation_styles_for_navigation', 10, 2 );
