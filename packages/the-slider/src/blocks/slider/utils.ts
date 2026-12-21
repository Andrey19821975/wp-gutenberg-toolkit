/**
 * Shared helpers for turning the Slider block's attributes into Embla
 * Carousel options / plugin configs. Used by both the editor (to compute
 * context values, though those come straight from attributes via
 * providesContext) and the frontend view module, and serialized into a
 * data attribute in save() so the frontend never needs to touch React.
 */

export interface BreakpointOverride extends Record< string, unknown > {
	mediaQuery: string;
	active: boolean;
	slidesAlign?: string;
	loop?: boolean;
	dragFree?: boolean;
	containScroll?: string;
	slidesToScroll?: number | 'auto';
	axis?: string;
	direction?: string;
	skipSnaps?: boolean;
	duration?: number;
	startSnap?: number;
	dragThreshold?: number;
	resize?: boolean;
}

export interface SliderAttributes extends Record< string, any > {
	readonly slidesAlign: string;
	readonly axis: string;
	readonly direction: string;
	readonly containScroll: string;
	readonly dragFree: boolean;
	readonly dragThreshold: number;
	readonly loop: boolean;
	readonly skipSnaps: boolean;
	readonly duration: number;
	readonly startSnap: number;
	readonly slidesToScroll: number | 'auto';
	readonly resize: boolean;
	readonly active: boolean;

	readonly hasAutoplay: boolean;
	readonly autoplayDelay: number;
	readonly autoplayStopOnInteraction: boolean;
	readonly autoplayStopOnMouseEnter: boolean;
	readonly autoplayStopOnFocusIn: boolean;
	readonly autoplayStopOnLastSnap: boolean;
	readonly autoplayPlayOnInit: boolean;

	readonly hasAutoScroll: boolean;
	readonly autoScrollSpeed: number;
	readonly autoScrollDirection: string;
	readonly autoScrollStopOnInteraction: boolean;

	readonly hasFade: boolean;
	readonly hasClassNames: boolean;

	readonly breakpoints: BreakpointOverride[];
}

/**
 * Build the plain Embla `EmblaOptionsType` object (core options only, no
 * plugins) from the block's attributes.
 */
export function getEmblaOptions(
	attributes: SliderAttributes
): Record< string, unknown > {
	const options: Record< string, unknown > = {
		align: attributes.slidesAlign,
		axis: attributes.axis,
		direction: attributes.direction,
		containScroll: attributes.containScroll || false,
		dragFree: attributes.dragFree,
		dragThreshold: attributes.dragThreshold,
		loop: attributes.loop,
		skipSnaps: attributes.skipSnaps,
		duration: attributes.duration,
		startSnap: attributes.startSnap,
		slidesToScroll: attributes.slidesToScroll,
		resize: attributes.resize,
		active: attributes.active,
		// The Wrapper's track (Embla's "container") may also hold a Buttons
		// wrapper block nested alongside the Slide blocks (so it can be
		// vertically centered against the Wrapper via plain CSS instead of
		// JS — see slider-buttons/styles/main.scss). Scoping `slides` to only
		// actual Slide elements keeps Embla from measuring/translating the
		// Buttons wrapper as if it were an extra slide; a Buttons wrapper
		// never carries this class, so this selector is always safe even
		// when nothing is nested in the track besides Slides.
		slides: '.wp-block-the-slider-slider-slide',
	};

	const breakpointsOption = getBreakpointsOption( attributes );
	if ( breakpointsOption ) {
		options.breakpoints = breakpointsOption;
	}

	return options;
}

/**
 * Convert the block's `breakpoints` repeater attribute into Embla's native
 * `breakpoints` option shape: `{ [mediaQuery]: Partial<EmblaOptionsType> }`.
 * Returns `undefined` when there are no breakpoint overrides configured.
 */
export function getBreakpointsOption(
	attributes: SliderAttributes
): Record< string, Record< string, unknown > > | undefined {
	const { breakpoints } = attributes;

	if ( ! Array.isArray( breakpoints ) || breakpoints.length === 0 ) {
		return undefined;
	}

	const result: Record< string, Record< string, unknown > > = {};

	breakpoints.forEach( ( breakpoint ) => {
		if ( ! breakpoint.mediaQuery ) {
			return;
		}

		const override: Record< string, unknown > = {
			active: breakpoint.active,
		};

		if ( breakpoint.slidesAlign !== undefined ) {
			override.align = breakpoint.slidesAlign;
		}
		if ( breakpoint.loop !== undefined ) {
			override.loop = breakpoint.loop;
		}
		if ( breakpoint.dragFree !== undefined ) {
			override.dragFree = breakpoint.dragFree;
		}
		if ( breakpoint.containScroll !== undefined ) {
			override.containScroll = breakpoint.containScroll || false;
		}
		if ( breakpoint.slidesToScroll !== undefined ) {
			override.slidesToScroll = breakpoint.slidesToScroll;
		}
		if ( breakpoint.axis !== undefined ) {
			override.axis = breakpoint.axis;
		}
		if ( breakpoint.direction !== undefined ) {
			override.direction = breakpoint.direction;
		}
		if ( breakpoint.skipSnaps !== undefined ) {
			override.skipSnaps = breakpoint.skipSnaps;
		}
		if ( breakpoint.duration !== undefined ) {
			override.duration = breakpoint.duration;
		}
		if ( breakpoint.startSnap !== undefined ) {
			override.startSnap = breakpoint.startSnap;
		}
		if ( breakpoint.dragThreshold !== undefined ) {
			override.dragThreshold = breakpoint.dragThreshold;
		}
		if ( breakpoint.resize !== undefined ) {
			override.resize = breakpoint.resize;
		}

		result[ breakpoint.mediaQuery ] = override;
	} );

	return result;
}

/**
 * Build the plugin configuration object consumed by the frontend module.
 * Only enabled plugins are included, each already shaped as the options
 * object the matching Embla plugin factory expects.
 */
export function getPluginsConfig(
	attributes: SliderAttributes
): Record< string, unknown > {
	const plugins: Record< string, unknown > = {};

	if ( attributes.hasAutoplay ) {
		plugins.autoplay = {
			delay: attributes.autoplayDelay,
			stopOnInteraction: attributes.autoplayStopOnInteraction,
			stopOnMouseEnter: attributes.autoplayStopOnMouseEnter,
			stopOnFocusIn: attributes.autoplayStopOnFocusIn,
			stopOnLastSnap: attributes.autoplayStopOnLastSnap,
			playOnInit: attributes.autoplayPlayOnInit,
		};
	}

	if ( attributes.hasAutoScroll ) {
		plugins.autoScroll = {
			speed: attributes.autoScrollSpeed,
			direction: attributes.autoScrollDirection,
			stopOnInteraction: attributes.autoScrollStopOnInteraction,
		};
	}

	if ( attributes.hasFade ) {
		plugins.fade = true;
	}

	if ( attributes.hasClassNames ) {
		plugins.classNames = true;
	}

	return plugins;
}
