<?php
/**
 * Adds a real, selectable "Custom" aspect ratio option to the core/cover
 * block's Aspect ratio control (mirroring core/image's own aspect-ratio +
 * width/height "dimensions" tool). See
 * src/scripts/add-custom-aspect-ratio-to-cover.tsx for the editor-side
 * implementation; this module only needs to flip the JS feature flag - no
 * server-side rendering is required because we keep writing to the same
 * `style.dimensions.aspectRatio` attribute WordPress core already applies
 * via its own (untouched, PHP-side) `wp_render_dimensions_support()`.
 */

if ( ! function_exists( 'the_modifications_add_custom_aspect_ratio_to_cover_add_script' ) ) {
	function the_modifications_add_custom_aspect_ratio_to_cover_add_script( array $js_variables ) : array {
		$js_variables['isAddCustomAspectRatioToCoverEnabled'] = true;

		return $js_variables;
	}
}

add_filter( 'the_modifications_js_variables', 'the_modifications_add_custom_aspect_ratio_to_cover_add_script' );

if ( ! function_exists( 'the_modifications_add_custom_aspect_ratio_to_cover_editor_styles' ) ) {
	/**
	 * Lays the two custom width/height fields side by side, matching the
	 * two-column layout core's own WidthHeightTool uses in the Dimensions panel.
	 */
	function the_modifications_add_custom_aspect_ratio_to_cover_editor_styles() : void {
		$css = '
			.the-modifications-cover-custom-aspect-ratio {
				display: grid;
				grid-template-columns: 1fr 1fr;
				gap: 8px;
				margin-top: 8px;
			}
		';

		wp_register_style( 'the-modifications-add-custom-aspect-ratio-to-cover', false, array(), THE_MODIFICATIONS_IS_IFRAME ? null : filemtime( __FILE__ ) );
		wp_add_inline_style( 'the-modifications-add-custom-aspect-ratio-to-cover', $css );
		wp_enqueue_style( 'the-modifications-add-custom-aspect-ratio-to-cover' );
	}
}

add_action( 'enqueue_block_editor_assets', 'the_modifications_add_custom_aspect_ratio_to_cover_editor_styles' );
