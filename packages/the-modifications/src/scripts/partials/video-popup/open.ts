import type { VideoPopupContext } from '../../types/video-popup';

export function open( context: VideoPopupContext ) {
	context.dialog.showModal();
	context.dialog.classList.toggle( 'video-popup_close', false );
	context.dialog.focus();

	document.documentElement.style.overflow = 'hidden';
	if ( window.innerHeight < document.documentElement.scrollHeight ) {
		document.documentElement.style.scrollbarGutter = 'stable';
		context.dialog.style.scrollbarGutter = 'stable';
	}

	Promise.all(
		[
			...context.dialog.getAnimations(),
			...( context.dialog?.firstElementChild?.getAnimations() || [] ),
		].map( ( animation ) => animation.finished )
	).then( () => {
		context.dialog.classList.toggle( 'video-popup_open', true );
		if ( context.video ) {
			if ( ! context.video.hasAttribute( 'src' ) ) {
				context.video.setAttribute( 'src', context.videoUrl );
			}
			context.video.play().then();
		}
	} );
}
