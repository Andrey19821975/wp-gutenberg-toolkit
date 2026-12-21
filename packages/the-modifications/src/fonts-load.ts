import type { Config } from './scripts/types/fonts';

declare global {
	interface Window {
		sendFontsData: Function;
	}
}

const jsonDataScriptTag = document.getElementById(
	'wp-script-data-the-modifications-fonts-load'
) as HTMLScriptElement;

const config = JSON.parse( jsonDataScriptTag.textContent as string ) as Config;

function fontsGetKeyFromFontFace( fontFace: FontFace ) {
	return (
		fontFace.family.toLowerCase().replace( /^"|"$/g, '' ) +
		'-' +
		fontFace.weight +
		'-' +
		fontFace.style
	).replace( / /g, '-' );
}

function addClasses(
	fontFaces: readonly FontFace[],
	status: 'done' | 'error'
) {
	if ( fontFaces.length ) {
		fontFaces.forEach( ( fontFace ) => {
			const fontKey = fontsGetKeyFromFontFace( fontFace );
			document.documentElement.classList.add(
				'font-' + fontKey + '-' + status
			);
		} );
	}
}

document.fonts.ready.then( () => {
	const loadedFontFaces: FontFace[] = [];
	const errorFontFaces: FontFace[] = [];

	document.fonts.forEach( ( fontFace ) => {
		if ( 'loaded' === fontFace.status ) {
			loadedFontFaces.push( fontFace );
		} else if ( 'error' === fontFace.status ) {
			errorFontFaces.push( fontFace );
		}
	} );

	addClasses( loadedFontFaces, 'done' );
	addClasses( errorFontFaces, 'error' );

	document.fonts.addEventListener( 'loadingdone', ( event ) =>
		addClasses( event.fontfaces, 'done' )
	);
	document.fonts.addEventListener( 'loadingerror', ( event ) =>
		addClasses( event.fontfaces, 'error' )
	);

	if ( window.parent && window.parent !== window ) {
		setTimeout( () => {
			const loadedFontFaces2 = [ ...document.fonts ]
				.filter( ( fontFace ) => fontFace.status === 'loaded' )
				.map( ( fontFace ) => {
					return {
						family: fontFace.family,
						display: fontFace.display,
						style: fontFace.style,
						weight: fontFace.weight,
					};
				} );

			window.parent.postMessage(
				{
					type: 'the-modifications-fonts-loaded',
					payload: {
						loadedFontFaces: loadedFontFaces2,
					},
				},
				window.location.origin
			);
		}, 500 );
	}
} );

for ( const fontData of config.fonts ) {
	const fontFace = new FontFace(
		fontData[ 0 ],
		fontData[ 1 ],
		fontData[ 2 ]
	);

	if ( 'loaded' === fontFace.status ) {
		addClasses( [ fontFace ], 'done' );
	} else if ( 'error' === fontFace.status ) {
		addClasses( [ fontFace ], 'error' );

		// eslint-disable-next-line no-console
		console.error( fontFace );
	} else {
		fontFace.loaded
			.then( () => {
				addClasses( [ fontFace ], 'done' );
			} )
			.catch( () => {
				addClasses( [ fontFace ], 'error' );
			} );
	}

	document.fonts.add( fontFace );
}
