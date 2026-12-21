<?php
/**
 * Renders a set of slider dots (progress indicator or pagination), shared
 * between the-slider/slider-progress and the-slider/slider-pagination —
 * they're identical except for the tag used per dot and whether it's
 * clickable. The actual dot count and "active" state are computed on the
 * frontend by scripts/module.ts (they depend on the live Embla instance);
 * here we only render a reasonable number of placeholder dots so the block
 * isn't empty before JS runs, all marked up so the frontend script can find
 * and replace/update them.
 *
 * @param string $wrapper_attributes Pre-built get_block_wrapper_attributes() string.
 * @param string $element_tag        'button' for pagination (clickable), 'span' for progress (not clickable).
 * @param int    $placeholder_count  Number of placeholder dots to render before JS initializes (default 3). @todo: нужно вынксти в $attributes, если не настроено можно попробовать посчитать детей во враппере.
 */
function the_slider_render_dots( array $attributes, string $element_tag, int $placeholder_count = 3 ) : string {
	var_dump( $attributes['style']['dimensions'] );

	if ( $attributes ) {

	}

	$wrapper_attributes = get_block_wrapper_attributes();

	$dots = '';
	for ( $index = 0; $index < $placeholder_count; $index++ ) {
		$is_active    = 0 === $index;
		$active_class = $is_active ? ' the-slider-dot--active' : '';
		$attrs        = 'button' === $element_tag ? ' type="button"' : '';

		$dots .= sprintf(
			'<%1$s class="the-slider-dot%2$s"%3$s data-the-slider-dot-index="%4$d"><span class="the-slider-dot__text screen-reader-text">%5$s</span></%1$s>',
			esc_attr( $element_tag ),
			esc_attr( $active_class ),
			$attrs,
			$index,
			esc_html( sprintf( /* translators: %d: slide number. */ __( 'Go to slide %d', 'the-slider' ), $index + 1 ) )
		);
	}

	return sprintf(
		'<div %1$s data-the-slider-dots="%2$s">%3$s</div>',
		$wrapper_attributes,
		esc_attr( $element_tag ),
		$dots // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	);
}
