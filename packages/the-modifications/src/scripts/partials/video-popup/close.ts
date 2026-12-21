import type { VideoPopupContext } from '../../types/video-popup';

export function close( context: VideoPopupContext ) {
	context.dialog.classList.remove( 'video-popup_open' );

	Promise.all(
		[
			...context.dialog.getAnimations(),
			...( context.dialog?.firstElementChild?.getAnimations() || [] ),
		].map( ( animation ) => animation.finished )
	).then( () => {
		document.documentElement.style.overflow = '';
		if ( document.documentElement.style.scrollbarGutter ) {
			document.documentElement.style.scrollbarGutter = '';
			context.dialog.style.scrollbarGutter = '';
		}

		context.dialog.classList.add( 'video-popup_close' );

		if ( context.iframe ) {
			context.iframe.setAttribute( 'src', 'about:blank' );
			context.dialog.close();
			context.iframe.setAttribute( 'src', context.videoUrl );
		} else if ( context.video ) {
			context.video.pause();
			context.dialog.close();
		}
	} );
}
