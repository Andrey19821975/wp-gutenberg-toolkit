/**
 * Internal dependencies
 */
import { documentReady } from '@the-shared/document-ready';

documentReady( () => {
	function elementIsSticky( element: HTMLDivElement ) {
		const stickyHeight = parseInt(
			window
				.getComputedStyle( document.documentElement )
				.getPropertyValue( '--sticky-height' )
		);

		return window.scrollY + stickyHeight > tops.get( element );
	}

	const data = new Map();
	const tops = new Map();

	const observer = new IntersectionObserver(
		( entries ) => {
			const entry = entries[ 0 ];
			if ( entry.isIntersecting ) {
				document.addEventListener( 'scroll', data.get( entry.target ) );
			} else {
				document.removeEventListener(
					'scroll',
					data.get( entry.target )
				);
				entry.target.classList.remove( 'is-sticky-visible' );
			}
		},
		{
			threshold: 0.0,
		}
	);

	document
		.querySelectorAll< HTMLDivElement >( '.is-position-sticky' )
		.forEach( ( element ) => {
			let ticking = false;
			let isSticky = false;

			tops.set( element, element.getBoundingClientRect().top );
			data.set( element, function () {
				if ( ! ticking ) {
					window.requestAnimationFrame( () => {
						const newIsSticky = elementIsSticky( element );
						if ( newIsSticky !== isSticky ) {
							isSticky = newIsSticky;

							element.classList.toggle(
								'is-sticky',
								newIsSticky
							);
						}

						if ( isSticky ) {
							element.classList.add( 'is-sticky-visible' );
						} else {
							element.classList.remove( 'is-sticky-visible' );
						}

						ticking = false;
					} );

					ticking = true;
				}
			} );

			observer.observe( element );
		} );
} );
