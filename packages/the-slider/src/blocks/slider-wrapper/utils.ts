export interface BreakpointOverride extends Record< string, unknown > {
	mediaQuery: string;
	active: boolean;
}

/**
 * Compute the CSS value assigned to --the-slider-wrapper-slide-width from
 * the Wrapper's slide-sizing attributes. Mirrors
 * the_slider_wrapper_effective_slide_width() in shared/wrapper-css.php —
 * keep both in sync. Used for the editor preview only — the frontend always
 * renders this same value server-side via render.php since the Wrapper
 * block is dynamic.
 */
export function getEffectiveSlideWidth(
	mode: 'fill' | 'multiple' | 'auto' | 'custom',
	slideWidth: string,
	slidesPerView: number,
	slideMinWidth: string = ''
): string {
	switch ( mode ) {
		case 'auto':
			return 'auto';

		case 'multiple': {
			// See the_slider_wrapper_effective_slide_width() in
			// shared/wrapper-css.php for why this is clamped with max()
			// against a minimum instead of left as a bare percentage.
			const n = Math.max( 1, slidesPerView );
			const percentageWidth = `calc((100% - (${ n } - 1) * var(--the-slider-gap, 0px)) / ${ n })`;
			if ( ! slideMinWidth ) {
				return percentageWidth;
			}
			return `max(${ slideMinWidth }, ${ percentageWidth })`;
		}

		case 'custom':
			return slideWidth || '280px';

		case 'fill':
		default:
			return '100%';
	}
}

export interface GetWrapperCarouselCssArgs {
	readonly selectorTrack: string;
	readonly selectorViewport: string;
	readonly isYAxis: boolean;
	readonly isActive: boolean;
	readonly breakpoints: BreakpointOverride[];
}

function carouselRules(
	selectorTrack: string,
	selectorViewport: string,
	isYAxis: boolean
): string {
	const overflowProp = isYAxis ? 'overflow-y' : 'overflow-x';

	return `
		${ selectorViewport } { ${ overflowProp }: hidden; }
		${ selectorTrack } {
			display: flex;
			flex-direction: ${ isYAxis ? 'column' : 'row' };
			flex-wrap: nowrap;
			gap: var(--the-slider-gap, 0px);
		}
		${ selectorTrack } > * {
			flex: 0 0 auto;
			min-width: 0;
			min-height: 0;
		}
	`;
}

/**
 * A breakpoint override must actively switch the carousel on or off for its
 * range, not just skip emitting CSS — the base (unconditional) carousel
 * rule emitted by getWrapperCarouselCss() when `isActive` is true would
 * otherwise keep applying inside this range. Mirrors
 * the_slider_wrapper_disabled_css() in shared/wrapper-css.php.
 */
function disabledRules(
	selectorTrack: string,
	selectorViewport: string,
	isYAxis: boolean
): string {
	const overflowProp = isYAxis ? 'overflow-y' : 'overflow-x';

	return `
		${ selectorViewport } { ${ overflowProp }: visible; }
		${ selectorTrack } {
			display: revert-layer;
			flex-direction: revert-layer;
			flex-wrap: revert-layer;
			gap: revert-layer;
		}
		${ selectorTrack } > * {
			flex: revert-layer;
			min-width: revert-layer;
			min-height: revert-layer;
		}
	`;
}

/**
 * Mirrors the PHP implementation in render.php: emits scoped, @layer-wrapped
 * carousel CSS for the base (non-breakpoint) state and for every active
 * breakpoint override. This is used for the editor preview only — the
 * frontend always renders this same CSS server-side via render.php since
 * the Wrapper block is dynamic.
 */
export function getWrapperCarouselCss( {
	selectorTrack,
	selectorViewport,
	isYAxis,
	isActive,
	breakpoints,
}: GetWrapperCarouselCssArgs ): string {
	const rules: string[] = [];

	if ( isActive ) {
		rules.push( carouselRules( selectorTrack, selectorViewport, isYAxis ) );
	}

	breakpoints.forEach( ( breakpoint ) => {
		if ( ! breakpoint.mediaQuery ) {
			return;
		}

		const breakpointRules = breakpoint.active === false
			? disabledRules( selectorTrack, selectorViewport, isYAxis )
			: carouselRules( selectorTrack, selectorViewport, isYAxis );

		rules.push( `@media ${ breakpoint.mediaQuery } { ${ breakpointRules } }` );
	} );

	if ( rules.length === 0 ) {
		return '';
	}

	return `@layer the-slider-carousel { ${ rules.join( '\n' ) } }`;
}
