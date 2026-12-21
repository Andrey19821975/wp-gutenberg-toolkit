/**
 * Makes the whole core/cover block clickable when it has a "Link" set.
 *
 * The rendered link (`.wp-block-cover__link`) is visually hidden (screen
 * reader text) and kept in its natural place among the inner content for
 * accessibility, while this script forwards clicks/middle-clicks on any
 * non-interactive part of the cover to that link — mirroring how
 * `theme-card` (packages/project/theme-child) makes a whole card clickable
 * without wrapping its content in an <a>.
 *
 * Every ordinary click is forwarded at once, however long the button was held
 * (touchpads and touch screens often hold it longer than a mouse). A click is
 * ignored only when the user is clearly selecting text: the pointer was
 * dragged, or a selection exists. The second click of a double click is
 * ignored, so the link is followed once.
 */

import { liveElement } from '@the-shared/live-element';

interface Context {
	link: HTMLAnchorElement;
	x: number;
	y: number;
}

/** How far (px) the pointer may move between press and release to count as a click. */
const DRAG_THRESHOLD = 5;

function isInteractiveElement( event: MouseEvent ) {
	const target = event.target as HTMLElement;
	const selector = 'a,button,input,textarea,select';

	return target.matches( selector ) || target.closest( selector );
}

function hasTextSelection() {
	const selection = window.getSelection();

	return !! selection && ! selection.isCollapsed;
}

function onMouseDown( event: MouseEvent, context: Context ) {
	if ( isInteractiveElement( event ) ) {
		return;
	}

	if ( 1 === event.button ) {
		// Prevents the browser autoscroll mode on a middle click.
		event.preventDefault();
		return;
	}

	context.x = event.clientX;
	context.y = event.clientY;
}

function onClick( event: MouseEvent, context: Context ) {
	if ( isInteractiveElement( event ) ) {
		return;
	}

	// The second click of a double click: the first one has already worked.
	if ( event.detail > 1 ) {
		return;
	}

	const moved = Math.hypot(
		event.clientX - context.x,
		event.clientY - context.y
	);

	if ( moved > DRAG_THRESHOLD || hasTextSelection() ) {
		return;
	}

	context.link.click();
}

function onAuxClick( event: MouseEvent, context: Context ) {
	if ( isInteractiveElement( event ) ) {
		return;
	}

	if ( 1 === event.button ) {
		window.open( context.link.href, '_blank' );
	}
}

liveElement< HTMLAnchorElement >( '.wp-block-cover__link', ( link ) => {
	const cover = link.closest< HTMLElement >( '.wp-block-cover' );

	if ( ! cover ) {
		return;
	}

	const context: Context = {
		link,
		x: 0,
		y: 0,
	};

	cover.style.cursor = 'pointer';
	cover.addEventListener( 'mousedown', ( event ) =>
		onMouseDown( event, context )
	);
	cover.addEventListener( 'click', ( event ) => onClick( event, context ) );
	cover.addEventListener( 'auxclick', ( event ) =>
		onAuxClick( event, context )
	);
} );
