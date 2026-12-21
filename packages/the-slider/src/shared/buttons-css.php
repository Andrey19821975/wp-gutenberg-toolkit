<?php
/**
 * Shared helper for the-slider/slider-buttons' render.php.
 *
 * See shared/wrapper-css.php for why shared PHP used by more than one
 * render call must live in its own required-once file, guarded with
 * function_exists(), never declared inline in render.php.
 */

if ( ! function_exists( 'the_slider_buttons_visibility_css' ) ) {
	/**
	 * Build the CSS that hides the Buttons wrapper outside a chosen
	 * viewport-width range. Both thresholds are optional and independent:
	 * set only `hide_below` to hide on narrow screens, only `hide_above` to
	 * hide on wide screens, or both to keep the block visible only in the
	 * range between them.
	 *
	 * An ID selector is used so this always wins over the class-based
	 * `display: flex` emitted by the block's own `layout` support — no
	 * `!important` needed.
	 *
	 * @param string $selector   CSS id selector for the Buttons wrapper.
	 * @param string $hide_below CSS length; hide when the viewport is narrower than this (e.g. "782px"). Empty to disable.
	 * @param string $hide_above CSS length; hide when the viewport is wider than this (e.g. "1200px"). Empty to disable.
	 */
	function the_slider_buttons_visibility_css( string $selector, string $hide_below, string $hide_above ) : string {
		$rules = array();

		if ( $hide_below ) {
			$rules[] = "@media (max-width: {$hide_below}) { {$selector} { display: none; } }";
		}

		if ( $hide_above ) {
			$rules[] = "@media (min-width: {$hide_above}) { {$selector} { display: none; } }";
		}

		return implode( "\n", $rules );
	}
}
