<?php
header( 'Content-Type: application/javascript' );
header( 'Service-Worker-Allowed: /' );

echo <<<JS
async function get( event, extension ) {
	const request = new Request( event.request.url.replace( /(-\d+x\d+).avif$/, '.' + extension ), {
		method: event.request.method,
		headers: event.request.headers,
		mode: 'cors',
		credentials: event.request.credentials,
		redirect: 'follow',
	} );

	return fetch( request );
}

self.addEventListener( 'install', async () => {
	await self.skipWaiting();
} );

self.addEventListener( 'fetch', ( event ) => {
	if ( event.request.url.endsWith( '.avif' ) ) {
		event.respondWith( get( event, 'png' )
			.then( pngResponse => {
				if ( pngResponse.status === 200 ) {
					return pngResponse;
				}

				return get( event, 'jpeg' ).then( jpegResponse => {
					if ( jpegResponse.status === 200 ) {
						return jpegResponse;
					}

					return get( event, 'jpg' );
				} )
			} )
		)
	}
} );
JS;
