<?php
/**
 * Shared helper for the-slider/slider-wrapper's render.php.
 *
 * A block's render.php file can be executed multiple times per request
 * (e.g. the block editor rendering multiple Wrapper instances via separate
 * REST/ServerSideRender calls, or multiple Sliders on one page) — any
 * `function` declared directly inside render.php's top level would then
 * trigger a "Cannot redeclare function" fatal on the second render. Shared
 * PHP used by more than one render call must live in its own required-once
 * file, guarded with function_exists(), never inline in render.php.
 */

if ( ! function_exists( 'the_slider_wrapper_carousel_css' ) ) {
	/**
	 * Build the scoped CSS that switches the track between "carousel" (flex
	 * row/column, overflow hidden on the outer viewport) and "plain layout"
	 * (whatever Layout/Group styles the block's own supports already
	 * produced).
	 *
	 * @param string $selector_track    CSS id selector for the track element (the block's own wrapper).
	 * @param string $selector_viewport CSS id selector for the outer viewport element.
	 * @param bool   $is_y_axis         Whether the carousel scrolls vertically.
	 */
	function the_slider_wrapper_carousel_css( string $selector_track, string $selector_viewport, bool $is_y_axis ) : string {
		$overflow_prop = $is_y_axis ? 'overflow-y' : 'overflow-x';

		// Note: this deliberately does NOT set `flex` or `flex-basis` on the
		// track's children — that's owned entirely by slider-slide's own
		// stylesheet (flex-basis driven by --the-slider-slide-width /
		// --the-slider-wrapper-slide-width). An ID-selector rule here would
		// always win specificity over the Slide's class selector and silently
		// force every slide back to its intrinsic/auto size, making any
		// configured slide width (percentage, fixed px, "N per view", etc.)
		// impossible to apply. Only reset the flex *shrink protection* here,
		// which is safe to own at the track level regardless of slide width.
		return "
			{$selector_viewport} { {$overflow_prop}: hidden; }
			{$selector_track} {
				display: flex;
				flex-direction: " . ( $is_y_axis ? 'column' : 'row' ) . ";
				flex-wrap: nowrap;
				gap: var(--the-slider-gap, 0px);
			}
			{$selector_track} > * {
				min-width: 0;
				min-height: 0;
			}
		";
	}
}

if ( ! function_exists( 'the_slider_wrapper_effective_slide_width' ) ) {
	/**
	 * Compute the CSS value assigned to --the-slider-wrapper-slide-width from
	 * the Wrapper's slide-sizing attributes. Mirrors getEffectiveSlideWidth()
	 * in utils.ts — keep both in sync.
	 *
	 * @param string $mode            One of 'fill' | 'multiple' | 'auto' | 'custom'.
	 * @param string $slide_width     Raw CSS value, used by the 'custom' mode.
	 * @param int    $slides_per_view Number of slides to fit per view, used by the 'multiple' mode.
	 * @param string $slide_min_width Minimum CSS width a slide is allowed to shrink to in 'multiple' mode.
	 */
	function the_slider_wrapper_effective_slide_width( string $mode, string $slide_width, int $slides_per_view, string $slide_min_width = '' ) : string {
		switch ( $mode ) {
			case 'auto':
				// Each slide sizes to its own content (e.g. a row of
				// differently-sized logos) instead of a uniform column width.
				return 'auto';

			case 'multiple':
				// N equal-width slides visible per view, accounting for the
				// gaps between them (there are N-1 gaps for N visible slides).
				// A pure percentage always divides the track evenly no matter
				// how narrow the viewport gets — it can never overflow, so the
				// carousel/controls would never have anything to scroll to on
				// small screens. Clamping with max() against a minimum slide
				// width means slides only shrink down to that floor; once the
				// viewport is too narrow to fit N of them at that floor, the
				// track genuinely overflows and the carousel + controls kick
				// in — exactly the "work in both directions" behavior wanted.
				$n = max( 1, $slides_per_view );
				$percentage_width = "calc((100% - ({$n} - 1) * var(--the-slider-gap, 0px)) / {$n})";
				if ( ! $slide_min_width ) {
					return $percentage_width;
				}
				return "max({$slide_min_width}, {$percentage_width})";

			case 'custom':
				return $slide_width ? $slide_width : '280px';

			case 'fill':
			default:
				return '100%';
		}
	}
}

if ( ! function_exists( 'the_slider_wrapper_disabled_css' ) ) {
	/**
	 * Build the CSS that turns the carousel back OFF for a breakpoint range
	 * where it's explicitly disabled (`active: false`) — reverting the track
	 * and viewport to a plain block layout (whatever Layout/Group styles the
	 * block's own supports already produce).
	 *
	 * This is needed, not just "don't emit the carousel rule", because the
	 * Slider's own base `active` setting (default true) is unconditional and
	 * always emitted first; without an explicit override at this breakpoint,
	 * that base rule keeps applying inside the range where this breakpoint
	 * says the carousel should be off. Relies on ordinary CSS cascade order
	 * (same @layer, same specificity, later rule in the same stylesheet
	 * wins) — the caller must emit this after the base carousel rule.
	 *
	 * @param string $selector_track    CSS id selector for the track element (the block's own wrapper).
	 * @param string $selector_viewport CSS id selector for the outer viewport element.
	 * @param bool   $is_y_axis         Whether the carousel would otherwise scroll vertically.
	 */
	function the_slider_wrapper_disabled_css( string $selector_track, string $selector_viewport, bool $is_y_axis ) : string {
		$overflow_prop = $is_y_axis ? 'overflow-y' : 'overflow-x';

		return "
			{$selector_viewport} { {$overflow_prop}: visible; }
			{$selector_track} {
				display: revert-layer;
				flex-direction: revert-layer;
				flex-wrap: revert-layer;
				gap: revert-layer;
			}
			{$selector_track} > * {
				min-width: revert-layer;
				min-height: revert-layer;
			}
		";
	}
}
