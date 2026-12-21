<?php

if ( ! function_exists( 'the_modifications_change_link_to_span_for_empty_menu_links' ) ) {
	/** @noinspection HtmlUnknownAttribute */
	function the_modifications_change_link_to_span_for_empty_menu_links( string $block_content ) : string {
		$pattern     = '~<a\b ([^>]*)>(.*?)</a>~is';

		$tags = new WP_HTML_Tag_Processor( $block_content );
		$tags->next_tag( 'A' );
		if ( empty( $tags->remove_attribute( 'href' ) ) ) {
			if ( $tags->next_tag('BUTTON') ) {
				$replacement = '<span data-empty-menu-link $1>$2</span>';
			} else {
				$replacement = '<span style="pointer-events:none;" $1>$2</span>';
			}

			return preg_replace( $pattern, $replacement, $block_content, 1 );
		}

		return $block_content;
	}
}

add_filter( 'render_block_core/navigation-link', 'the_modifications_change_link_to_span_for_empty_menu_links' );
add_filter( 'render_block_core/navigation-submenu', 'the_modifications_change_link_to_span_for_empty_menu_links' );
add_filter( 'render_block_the-builder/mega-menu', 'the_modifications_change_link_to_span_for_empty_menu_links' );

if ( ! function_exists( 'the_modifications_change_link_to_span_for_empty_menu_links_script' ) ) {
	function the_modifications_change_link_to_span_for_empty_menu_links_script() : void {
		wp_register_script( 'empty-menu-link', false, array(), false, array( 'in_footer' => true ) );
		wp_add_inline_script(
			'empty-menu-link',
			<<<'JS'
			document.addEventListener( 'DOMContentLoaded', function() {
				document.querySelectorAll( '[data-empty-menu-link] + button' ).forEach( (button) => {
					button.previousElementSibling.addEventListener( 'click', () => button.click() );
				});
			});
			JS
		);
		wp_enqueue_script( 'empty-menu-link' );
	}
}

add_action( 'wp_enqueue_scripts', 'the_modifications_change_link_to_span_for_empty_menu_links_script' );
