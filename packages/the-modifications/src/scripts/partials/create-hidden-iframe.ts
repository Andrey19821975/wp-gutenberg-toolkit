function createHiddenIframe(
	src: string,
	width: number = 1920,
	stopPropagationError: boolean = true
): HTMLIFrameElement {
	const iFrame = document.createElement( 'iframe' );
	// @ts-ignore
	iFrame.credentialless = true;
	iFrame.style.setProperty( 'max-width', 'none', 'important' );
	iFrame.style.setProperty( 'height', '0', 'important' );
	iFrame.style.setProperty( 'position', 'absolute', 'important' );
	iFrame.style.setProperty( 'overflow-y', 'hidden', 'important' );
	iFrame.src = `${ src }${ src.includes( '?' ) ? '&' : '?' }tm-iframe-load=1`;
	iFrame.width = width.toString();
	iFrame.height = '1080';

	document.body.appendChild( iFrame );

	if ( iFrame.contentWindow ) {
		iFrame.contentWindow.onerror = function () {};
		// @ts-ignore
		iFrame.contentWindow.console.log = function () {};
		// @ts-ignore
		iFrame.contentWindow.console.error = function () {};
		if ( stopPropagationError ) {
			iFrame.contentWindow.addEventListener(
				'error',
				( e ) => {
					e.stopPropagation();
					e.preventDefault();
				},
				false
			);
		}
	}

	return iFrame;
}

export { createHiddenIframe };
