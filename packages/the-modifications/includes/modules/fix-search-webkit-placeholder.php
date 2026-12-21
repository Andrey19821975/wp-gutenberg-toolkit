<?php
/**
 * Fixes Safari/WebKit :placeholder-shown pseudo-class not matching
 * when placeholder attribute is empty. Replaces placeholder=""
 * with placeholder=" " so the float-label works correctly in Safari.
 */

if ( ! function_exists( 'the_modifications_fix_search_webkit_placeholder' ) ) {
	function the_modifications_fix_search_webkit_placeholder( string $block_content ): string {
		$tags = new WP_HTML_Tag_Processor( $block_content );

		if ( ! $tags->next_tag( array( 'tag_name' => 'input' ) ) ) {
			return $block_content;
		}

		$placeholder = $tags->get_attribute( 'placeholder' );

		if ( '' !== $placeholder ) {
			return $block_content;
		}

		$tags->set_attribute( 'placeholder', ' ' );

		return $tags->get_updated_html();
	}
}

add_filter( 'render_block_core/search', 'the_modifications_fix_search_webkit_placeholder' );
