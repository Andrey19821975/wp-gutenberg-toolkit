import { getCloseSvg } from './get-close-svg';
import type { VideoPopupContext } from '../../types/video-popup';

interface DialogPolyfillType {
	registerDialog: ( dialog: HTMLDialogElement ) => void;
	forceRegisterDialog: ( dialog: HTMLDialogElement ) => void;
}

let polyfill: DialogPolyfillType;
let polyfillLoaded: boolean = false;
async function loadPolyfill( dialog: HTMLDialogElement ) {
	if ( window.HTMLDialogElement === undefined ) {
		if ( ! polyfillLoaded ) {
			polyfill = ( await import( 'dialog-polyfill' ) ).default;
			polyfillLoaded = true;
		}

		polyfill.registerDialog( dialog );
	}

	return true;
}

export async function create( context: VideoPopupContext ) {
	if ( context.dialog ) {
		return;
	}

	const closeButton = document.createElement( 'button' );
	closeButton.classList.add( 'video-popup__close-btn' );
	closeButton.setAttribute( 'type', 'button' );
	closeButton.innerHTML = `${ getCloseSvg() }<span class="video-popup__popup__close-text screen-reader-text">Close</span>`;
	closeButton.addEventListener( 'click', () => {
		context.isOpen = false;
	} );

	const wrapper = document.createElement( 'div' );
	wrapper.classList.add( 'video-popup__wrapper' );
	wrapper.prepend( closeButton );

	if (
		context.videoUrl.endsWith( '.mp4' ) ||
		context.videoUrl.endsWith( '.webm' )
	) {
		const video = document.createElement( 'video' );
		video.classList.add( 'video-popup__iframe' );
		video.setAttribute( 'controls', '' );
		video.setAttribute( 'preload', 'none' );

		context.video = video;
		wrapper.append( video );
	} else {
		const iframe = document.createElement( 'iframe' );
		iframe.classList.add( 'video-popup__iframe' );
		iframe.setAttribute( 'src', context.videoUrl );
		iframe.setAttribute( 'allowfullscreen', '' );

		context.iframe = iframe;
		wrapper.append( iframe );
	}

	const dialog = document.createElement( 'dialog' );
	await loadPolyfill( dialog );
	dialog.classList.add( 'video-popup' );
	dialog.classList.add( 'video-popup_close' );
	dialog.setAttribute( 'aria-label', 'Video Popup' );
	dialog.append( wrapper );
	dialog.addEventListener( 'close', ( event ) => {
		if ( context.isOpen ) {
			event.preventDefault();
			event.stopImmediatePropagation();

			context.isOpen = false;
		}
	} );
	dialog.addEventListener( 'click', ( event ) => {
		const target = event.target as HTMLElement;

		if ( dialog === target || ! dialog.contains( target ) ) {
			context.isOpen = false;
		}
	} );

	const dialogObserver = new MutationObserver( ( mutationsList ) => {
		for ( const mutation of mutationsList ) {
			if ( mutation.attributeName === 'open' && context.dialog.open ) {
				context.isOpen = true;
			}
		}
	} );

	dialogObserver.observe( dialog, { attributes: true } );

	context.dialog = dialog;
	context.wrapper = wrapper;

	document.body.appendChild( dialog );
}
