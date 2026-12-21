<?php
/**
 * Remove empty paragraphs inside core/cover inner containers.
 *
 * When an editor leaves a cover empty, Gutenberg saves a placeholder
 * `<p class="wp-block-paragraph"></p>` inside
 * `.wp-block-cover__inner-container`. Screen readers announce those empty
 * paragraphs as blank lines while they carry no visual content.
 *
 * To stay safe for any third-party content (blocks, shortcodes) that might
 * legally render their own empty `<p>` wrappers, we only match the exact
 * placeholder case: the inner container whose entire content is one or more
 * empty `<p>` elements and nothing else. Anything else in the container
 * (text, elements, `&nbsp;`) short-circuits the removal.
 *
 * @package the-modifications
 */

if ( ! function_exists( 'the_modifications_remove_empty_cover_paragraphs' ) ) {
	function the_modifications_remove_empty_cover_paragraphs( string $block_content, array $block ) : string {
		if ( 'core/cover' !== $block['blockName'] ) {
			return $block_content;
		}

		$updated = preg_replace(
			'~(<div[^>]*\bwp-block-cover__inner-container\b[^>]*>)\s*(?:<p(?:\s[^>]*)?>\s*</p>\s*)+</div>~i',
			'$1</div>',
			$block_content
		);

		return $updated ?? $block_content;
	}
}

if ( ! is_admin() ) {
	add_filter( 'render_block', 'the_modifications_remove_empty_cover_paragraphs', 10, 2 );
}