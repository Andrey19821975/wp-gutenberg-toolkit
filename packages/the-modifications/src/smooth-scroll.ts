function stopAnimationsAndTransitions() {
	const style = document.createElement( 'style' );
	style.innerHTML = `
        * {
            animation: none !important;
            transition: none !important;
            content-visibility: visible !important;
        }
    `;
	document.head.appendChild( style );
	return style;
}

function resumeAnimationsAndTransitions( style: HTMLStyleElement ) {
	if ( style && style.parentNode ) {
		style.parentNode.removeChild( style );
	}
}

function getTargetY( targetElement: HTMLElement, fixY: number ) {
	const scrollPaddingTop = parseInt(
		getComputedStyle( document.documentElement ).scrollPaddingTop,
		10
	);

	const stickyElements = document.querySelectorAll(
		'.is-sticky-scroll-padding'
	);

	let fixYWitchBlockSticks = 0;

	stickyElements.forEach( ( stickyElement ) => {
		if ( 'sticky' === window.getComputedStyle( stickyElement ).position ) {
			const stickyElementParent = stickyElement.parentElement;
			if (
				stickyElementParent &&
				stickyElementParent.contains( targetElement )
			) {
				fixYWitchBlockSticks +=
					stickyElement.getBoundingClientRect().height;
			}
		}
	} );

	if ( fixYWitchBlockSticks ) {
		fixY += fixYWitchBlockSticks;
	}

	return targetElement.getBoundingClientRect().top - fixY - scrollPaddingTop;
}

export function smoothScroll( targetElement: HTMLElement, fixY: number = 18 ) {
	document.dispatchEvent( new CustomEvent( 'smooth-scroll-before' ) );

	const styleElement = stopAnimationsAndTransitions();
	const stickyHeader = document.querySelector< HTMLElement >(
		'header[data-wp-interactive="the-modifications/sticky"]:not(.is-sticky)'
	);

	if ( stickyHeader ) {
		stickyHeader.classList.add( 'is-sticky' );
	}

	let start: number | undefined;
	let previousTimeStamp: number | undefined;
	let done = false;

	const targetInitY = getTargetY( targetElement, fixY );
	const duration = targetInitY > 1000 ? 1000 : 500;
	const stepInitY = targetInitY / ( duration / 60 );

	const step = ( timestamp: number ) => {
		if ( start === undefined ) {
			start = timestamp;
		}

		const elapsed = timestamp - start;
		const targetY = getTargetY( targetElement, fixY );
		const stepY =
			targetY < 0
				? Math.max( stepInitY, targetY )
				: Math.min( stepInitY, targetY );

		if ( previousTimeStamp !== timestamp ) {
			if ( stepY === targetY ) {
				done = true;
			}

			window.scrollBy( 0, stepY );
		}

		if ( elapsed < duration || done ) {
			previousTimeStamp = timestamp;
			if ( ! done ) {
				requestAnimationFrame( step );
			} else {
				resumeAnimationsAndTransitions( styleElement );
				document.dispatchEvent(
					new CustomEvent( 'smooth-scroll-after' )
				);
			}
		} else {
			window.scrollBy( 0, targetY );
			resumeAnimationsAndTransitions( styleElement );
			document.dispatchEvent( new CustomEvent( 'smooth-scroll-after' ) );
		}
	};

	setTimeout( step, 10 );
}

if ( window.originalHash ) {
	const scrollTarget = document.querySelector< HTMLElement >(
		window.originalHash
	);
	if ( scrollTarget ) {
		const stickyHeader = document.querySelector(
			'header[data-wp-interactive="the-modifications/sticky"]'
		);

		if ( stickyHeader ) {
			document.addEventListener( 'sticky-done', () => {
				smoothScroll( scrollTarget );
			} );
		} else {
			smoothScroll( scrollTarget );
		}
	} else {
		window.location.hash = window.originalHash;
	}
}

window.addEventListener( 'hashchange', () => {
	const scrollHash = window.location.hash;
	const scrollTarget = document.querySelector< HTMLElement >( scrollHash );
	if ( scrollTarget ) {
		window.lastHash = scrollHash;
		window.history.replaceState(
			null,
			'',
			window.location.href.split( '#' )[ 0 ]
		);
		smoothScroll( scrollTarget );
	}
} );
