<?php
if ( ! function_exists( 'the_modifications_set_remove_link_from_site_logo_for_front_page' ) ) {
	function the_modifications_set_remove_link_from_site_logo_for_front_page() : void {
		if ( is_front_page() ) {
			/**
			 * @see WP_Block::render() hook "render_block_{$this->name}"
			 */
			add_filter( 'render_block_core/site-logo', 'the_modifications_remove_link_from_site_logo_for_front_page' );
		}
	}
}

add_action( 'template_redirect', 'the_modifications_set_remove_link_from_site_logo_for_front_page' );

if ( ! function_exists( 'the_modifications_remove_link_from_site_logo_for_front_page' ) ) {
	function the_modifications_remove_link_from_site_logo_for_front_page( string $block_content ) : string {
		return preg_replace( '~<a[^>]+>(.*)</a>~Us', '\1', $block_content );
	}
}

add_action( 'template_redirect', 'the_modifications_set_remove_link_from_site_logo_for_front_page' );

if ( ! function_exists( 'the_modifications_remove_link_from_site_logo_for_front_page' ) ) {
	function the_modifications_remove_link_from_site_logo_for_front_page( string $block_content ) : string {
		return preg_replace( '~<a[^>]+>(.*)</a>~Us', '\1', $block_content );
	}
}

if ( ! function_exists( 'the_modifications_scroll_to_top_on_logo_click_inline' ) ) {
	function the_modifications_scroll_to_top_on_logo_click_inline() : void {
		if ( is_front_page() ) {
			$handle  = 'the-modifications-scroll-to-top-on-logo-click-inline';
			$js_code = <<<JS
				document.addEventListener( 'DOMContentLoaded', () => {
					document.querySelectorAll( '.wp-block-site-logo' ).forEach( logo => {
						logo.style.cursor = 'pointer';
						logo.addEventListener( 'click', () => window.scrollTo( { top: 0, behavior: 'smooth' } ) );
					} );
				} );
			JS;

			wp_register_script( $handle, false, array(), 1, array( 'in_footer' => true ) );
			wp_add_inline_script( $handle, $js_code );
			wp_enqueue_script( $handle );
		}
	}
}

add_action( 'wp_enqueue_scripts', 'the_modifications_scroll_to_top_on_logo_click_inline' );
