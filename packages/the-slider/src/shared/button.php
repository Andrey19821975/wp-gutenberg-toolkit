<?php
/**
 * Renders a Prev/Next slider button — shared between
 * the-slider/slider-button-prev and the-slider/slider-button-next.
 *
 * @param array  $attributes Block attributes (label, iconId, iconUrl, borderRadius, borderWidth).
 * @param string $direction  'prev' or 'next'.
 */
function the_slider_render_button( array $attributes, string $direction ) : string {
	$label         = $attributes['label'] ?? ( 'prev' === $direction ? __( 'Previous slide', 'the-slider' ) : __( 'Next slide', 'the-slider' ) );
	$border_radius = $attributes['borderRadius'] ?? '50%';
	$border_width  = $attributes['borderWidth'] ?? '1px';

	$style = sprintf(
		'--the-slider-button-radius:%s;--the-slider-button-border-width:%s;',
		esc_attr( $border_radius ),
		esc_attr( $border_width )
	);

	$icon = the_slider_render_button_icon( $attributes, $direction );

	$wrapper_attributes = get_block_wrapper_attributes(
		array(
			'class' => 'the-slider-button the-slider-button--' . $direction,
			'style' => $style,
		)
	);

	return sprintf(
		'<button %1$s type="button" data-the-slider-button="%2$s">%3$s<span class="the-slider-button__text screen-reader-text">%4$s</span></button>',
		$wrapper_attributes,
		esc_attr( $direction ),
		$icon, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		esc_html( $label )
	);
}

/**
 * Renders the button's icon: a custom uploaded SVG/image if set, otherwise
 * a sensible default chevron for the given direction.
 *
 * Custom icon preparation instructions (shown in the editor's Inspector,
 * see components/icon-control.tsx):
 *  - Use an SVG.
 *  - Remove any fill="..."/stroke="..." colors from the paths and replace
 *    them with fill="currentColor" (or stroke="currentColor" for outlined
 *    icons) so the icon inherits the button's text color, including on
 *    hover/focus — this plugin intentionally has no color settings of its
 *    own for these buttons (see plugin-level note on relying on core's
 *    upcoming block state styling instead).
 *  - Keep the SVG's viewBox square-ish and remove explicit width/height
 *    attributes; CSS controls the rendered size.
 */
function the_slider_render_button_icon( array $attributes, string $direction ) : string {
	if ( ! empty( $attributes['iconId'] ) ) {
		$icon_html = wp_get_attachment_image(
			(int) $attributes['iconId'],
			'thumbnail',
			false,
			array( 'class' => 'the-slider-button__icon' )
		);

		if ( $icon_html ) {
			return $icon_html;
		}
	}

	if ( 'prev' === $direction ) {
		return '<svg class="the-slider-button__icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-linecap="square" stroke-linejoin="round" stroke-width="2" d="M19.02 11.996H6.294M11.95 5.008 4.879 12.08l7.071 7.071"/></svg>';
	}

	return '<svg class="the-slider-button__icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-linecap="square" stroke-linejoin="round" stroke-width="2" d="M4.98 12.004h12.726m-5.656 6.988 7.071-7.072-7.071-7.071"/></svg>';
}
