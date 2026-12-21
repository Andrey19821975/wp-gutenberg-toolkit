/**
 * Frontend behavior for the-slider/slider. Initializes one Embla Carousel
 * instance per Slider block found on the page, wiring up:
 *  - the Wrapper's viewport/track (rendered server-side by
 *    slider-wrapper/templates/render.php) as Embla's root/container,
 *  - any Prev/Next buttons found inside the Slider (slider-button-prev/next),
 *  - any Progress/Pagination dots found inside the Slider (shared markup,
 *    rendered by shared/dots.php).
 *
 * Embla's own `active`/`breakpoints` options (set from the Slider block's
 * attributes, see ../utils.ts) already handle turning the carousel on/off
 * per viewport width — this script does not re-implement that logic, it
 * only reacts to Embla's lifecycle events (init/reInit/select).
 */

/**
 * External dependencies
 */
import EmblaCarousel from 'embla-carousel';
import Autoplay from 'embla-carousel-autoplay';
import AutoScroll from 'embla-carousel-auto-scroll';
import Fade from 'embla-carousel-fade';
import ClassNames from 'embla-carousel-class-names';

/**
 * Internal dependencies
 */
import { viewElement } from '@the-shared/view-element';

/**
 * Type dependencies
 */
import type { EmblaCarouselType, EmblaOptionsType, EmblaPluginType } from 'embla-carousel';

interface PluginsConfig {
	autoplay?: Record< string, unknown >;
	autoScroll?: Record< string, unknown >;
	fade?: boolean;
	classNames?: boolean;
}

function parseJsonAttribute< T >( value: string | undefined, fallback: T ): T {
	if ( ! value ) {
		return fallback;
	}
	try {
		return JSON.parse( value ) as T;
	} catch {
		return fallback;
	}
}

function buildPlugins( pluginsConfig: PluginsConfig ): EmblaPluginType[] {
	const plugins: EmblaPluginType[] = [];

	if ( pluginsConfig.autoplay ) {
		plugins.push( Autoplay( pluginsConfig.autoplay ) );
	}

	if ( pluginsConfig.autoScroll ) {
		plugins.push( AutoScroll( pluginsConfig.autoScroll ) );
	}

	if ( pluginsConfig.fade ) {
		plugins.push( Fade() );
	}

	if ( pluginsConfig.classNames ) {
		plugins.push( ClassNames() );
	}

	return plugins;
}

/**
 * Collect the DOM nodes that should be hidden entirely when the carousel
 * has nothing to scroll: the Buttons wrapper (or a bare button, if no
 * wrapper block was used) for each Prev/Next pair, and each
 * Progress/Pagination dots container. Returns a de-duplicated list — a
 * Buttons wrapper containing both Prev and Next only needs to be hidden
 * once.
 */
function getControlNodes( sliderNode: HTMLElement ): HTMLElement[] {
	const nodes = new Set< HTMLElement >();

	sliderNode
		.querySelectorAll< HTMLElement >( '[data-the-slider-button]' )
		.forEach( ( button ) => {
			const wrapper = button.closest< HTMLElement >(
				'.wp-block-the-slider-slider-buttons'
			);
			nodes.add( wrapper ?? button );
		} );

	sliderNode
		.querySelectorAll< HTMLElement >( '[data-the-slider-dots]' )
		.forEach( ( dots ) => nodes.add( dots ) );

	return Array.from( nodes );
}

/**
 * Show/hide the Prev/Next buttons and Progress/Pagination dots depending on
 * whether the carousel currently has anything to scroll to. This reacts in
 * both directions: shrinking the viewport (or content) until slides no
 * longer fit reveals the controls, growing it back out until everything
 * fits again hides them.
 *
 * Embla already recomputes scroll snaps and re-emits `reInit` whenever:
 *  - a configured breakpoint's media query starts/stops matching, or
 *  - `resize: true` (the default) and its ResizeObserver sees the
 *    container/slide sizes actually change (e.g. a fluid "N per view" or
 *    "auto" width recalculating on window resize) — see Embla's
 *    ResizeHandler, which calls `reInit()` then emits both `reInit` and
 *    `resize`.
 * So listening for `init`/`reInit` alone is enough to catch every case.
 *
 * A breakpoint range where the carousel is explicitly turned off
 * (`active: false`, see slider-wrapper's disabled CSS) always hides the
 * controls unconditionally — in that state the Wrapper is a plain block
 * layout (e.g. a static grid), not a scrollable track, regardless of what
 * Embla's now-stale scroll snap measurements say.
 */
function initControlsVisibility(
	sliderNode: HTMLElement,
	emblaApi: EmblaCarouselType
): void {
	const controlNodes = getControlNodes( sliderNode );

	if ( controlNodes.length === 0 ) {
		return;
	}

	const updateVisibility = (): void => {
		const isActive = emblaApi.internalEngine().options.active;
		const hasOverflow = isActive && emblaApi.scrollSnapList().length > 1;

		controlNodes.forEach( ( node ) => {
			node.classList.toggle( 'the-slider-controls--hidden', ! hasOverflow );
		} );
	};

	emblaApi.on( 'init', updateVisibility );
	emblaApi.on( 'reInit', updateVisibility );
}

/**
 * A Slider can contain more than one Buttons block — e.g. an "Inside" pair
 * layered over the slides plus an "Outside" pair beyond the edges, or
 * simply more than one Buttons block placed anywhere by the author. Every
 * Prev/Next button anywhere in the slider must drive (and reflect the
 * state of) the same Embla instance, so this queries *all* of them
 * (`querySelectorAll`, not `querySelector`) instead of only ever wiring up
 * the first pair found.
 */
function initButtons( sliderNode: HTMLElement, emblaApi: EmblaCarouselType ): void {
	const prevBtns = sliderNode.querySelectorAll< HTMLButtonElement >(
		'[data-the-slider-button="prev"]'
	);
	const nextBtns = sliderNode.querySelectorAll< HTMLButtonElement >(
		'[data-the-slider-button="next"]'
	);

	const toggleDisabled = (): void => {
		const prevDisabled = ! emblaApi.canScrollPrev();
		const nextDisabled = ! emblaApi.canScrollNext();
		prevBtns.forEach( ( btn ) =>
			btn.toggleAttribute( 'disabled', prevDisabled )
		);
		nextBtns.forEach( ( btn ) =>
			btn.toggleAttribute( 'disabled', nextDisabled )
		);
	};

	prevBtns.forEach( ( btn ) =>
		btn.addEventListener( 'click', () => emblaApi.scrollPrev() )
	);
	nextBtns.forEach( ( btn ) =>
		btn.addEventListener( 'click', () => emblaApi.scrollNext() )
	);

	emblaApi.on( 'init', toggleDisabled );
	emblaApi.on( 'reInit', toggleDisabled );
	emblaApi.on( 'select', toggleDisabled );
}

function initDots( sliderNode: HTMLElement, emblaApi: EmblaCarouselType ): void {
	const dotsNodes = sliderNode.querySelectorAll< HTMLElement >(
		'[data-the-slider-dots]'
	);

	dotsNodes.forEach( ( dotsNode ) => {
		const elementTag = dotsNode.dataset.theSliderDots || 'span';
		const isClickable = 'button' === elementTag;

		const renderDots = (): void => {
			const scrollSnaps = emblaApi.scrollSnapList();

			dotsNode.innerHTML = scrollSnaps
				.map( ( _, index ) => {
					const isActive = index === emblaApi.selectedScrollSnap();
					const activeClass = isActive
						? ' the-slider-dot--active'
						: '';
					const attrs = isClickable ? ' type="button"' : '';
					return `<${ elementTag } class="the-slider-dot${ activeClass }"${ attrs } data-the-slider-dot-index="${ index }"><span class="the-slider-dot__text screen-reader-text">${
						index + 1
					}</span></${ elementTag }>`;
				} )
				.join( '' );

			if ( isClickable ) {
				dotsNode
					.querySelectorAll< HTMLElement >( '.the-slider-dot' )
					.forEach( ( dot, index ) => {
						dot.addEventListener( 'click', () =>
							emblaApi.scrollTo( index )
						);
					} );
			}
		};

		const updateActiveDot = (): void => {
			const dots = Array.from(
				dotsNode.querySelectorAll< HTMLElement >( '.the-slider-dot' )
			);
			const selected = emblaApi.selectedScrollSnap();

			dots.forEach( ( dot, index ) => {
				dot.classList.toggle(
					'the-slider-dot--active',
					index === selected
				);
			} );
		};

		emblaApi.on( 'init', renderDots );
		emblaApi.on( 'reInit', renderDots );
		emblaApi.on( 'select', updateActiveDot );
	} );
}

function initSlider( sliderNode: HTMLElement ): void {
	const viewportNode = sliderNode.querySelector< HTMLElement >(
		'.the-slider-wrapper__viewport'
	);

	if ( ! viewportNode ) {
		return;
	}

	const options = parseJsonAttribute< EmblaOptionsType >(
		sliderNode.dataset.sliderOptions,
		{}
	);
	const pluginsConfig = parseJsonAttribute< PluginsConfig >(
		sliderNode.dataset.sliderPlugins,
		{}
	);

	const emblaApi = EmblaCarousel(
		viewportNode,
		options,
		buildPlugins( pluginsConfig )
	);

	initButtons( sliderNode, emblaApi );
	initDots( sliderNode, emblaApi );
	initControlsVisibility( sliderNode, emblaApi );
}

viewElement< HTMLElement >(
	'.wp-block-the-slider-slider[data-slider-options]',
	initSlider
);
