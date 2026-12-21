import {
	getContext,
	getElement,
	store,
	withScope,
} from '@wordpress/interactivity';

interface Context {
	isSticky: boolean;
	isHeader: boolean | undefined;
	_isTicking: boolean | undefined;
}

import { userActivation } from '@the-shared/user-activation';

function getHeight( elements: HTMLElement[] ) {
	return elements.reduce( ( height, element ) => {
		height += element.offsetHeight;

		return height;
	}, 0 );
}

function setHeightProperty( element: HTMLElement, height: number ) {
	const top = element.getBoundingClientRect().top;
	document.documentElement.style.setProperty(
		'--sticky-height',
		`${ top + height }px`
	);
}

function calculateAndSetHeight(
	element: HTMLElement,
	children: HTMLElement[]
) {
	const height = getHeight( children );
	element.style.height = `${ height }px`;
	setHeightProperty( element, height );
}

function reCalculateHeight(
	context: Context,
	element: HTMLElement,
	children: HTMLElement[]
) {
	if ( context._isTicking ) {
		return;
	}
	context._isTicking = true;

	requestAnimationFrame( () => {
		calculateAndSetHeight( element, children );
		context._isTicking = false;
	} );
}

let hasScrolled = false;

store( 'the-modifications/sticky', {
	state: {
		get isSticky(): boolean {
			const { isSticky } = getContext< Context >();

			return isSticky;
		},
	},
	callbacks: {
		init: () => {
			userActivation(
				withScope( () => {
					const { ref: element } = getElement();
					if ( ! element ) {
						return;
					}

					const context = getContext< Context >();

					// Read layout once, before any style writes, so the
					// IntersectionObserver rootMargin and --sticky-height are
					// computed without forcing reflow between writes.
					const initialHeight = element.offsetHeight;
					const children: HTMLElement[] = [];
					element.childNodes.forEach( ( childNode ) => {
						if ( childNode instanceof HTMLElement ) {
							children.push( childNode );
						}
					} );
					const childrenHeight = getHeight( children );
					const top = -1 * element.getBoundingClientRect().top - 1;

					// Apply styles — all writes in one batch after reads.
					document.documentElement.style.setProperty(
						'scroll-padding-top',
						'var(--sticky-height)'
					);

					element.style.setProperty( 'pointer-events', 'none' );
					element.style.setProperty(
						'height',
						`${ initialHeight }px`
					);

					children.forEach( ( childElement ) => {
						childElement.style.setProperty(
							'pointer-events',
							'all'
						);
					} );

					document.documentElement.style.setProperty(
						'--sticky-height',
						`${ top + childrenHeight }px`
					);

					const resizeObserver = new ResizeObserver( () => {
						calculateAndSetHeight( element, children );
					} );

					children.forEach( ( childElement ) => {
						resizeObserver.observe( childElement );
					} );

					const intersectionObserver = new IntersectionObserver(
						( [ entry ] ) => {
							const wasSticky = context.isSticky;
							context.isSticky = entry.intersectionRatio === 1;

							// Header returned to top — recalculate so async
							// content loaded during scroll is picked up.
							if ( wasSticky && ! context.isSticky ) {
								// Wait for CSS transitions (padding, shadows, etc.)
								// to finish before recalculating height.
								setTimeout( () => {
									reCalculateHeight(
										context,
										element,
										children
									);
								}, 1000 );
							}

							// First time sticky: no more live recalculation,
							// height stays frozen for the whole scroll phase.
							if ( context.isSticky && ! hasScrolled ) {
								hasScrolled = true;
								resizeObserver.disconnect();
							}
						},
						{
							root: document.documentElement,
							rootMargin: top + 'px 0px 0px 0px',
							threshold: [ 1 ],
						}
					);

					intersectionObserver.observe( element );

					document.dispatchEvent( new CustomEvent( 'sticky-done' ) );
				} ),
				0,
				window.scrollY > 5 || !! window.originalHash
			);
		},
	},
} );
