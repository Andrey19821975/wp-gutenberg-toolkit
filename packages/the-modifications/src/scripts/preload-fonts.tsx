/**
 * WordPress dependencies
 */
import { registerPlugin } from '@wordpress/plugins';
import { useEffect } from '@wordpress/element';
import { useSelect } from '@wordpress/data';
import { store as coreDataStore } from '@wordpress/core-data';
import { store as editorStore } from '@wordpress/editor';

/**
 * Internal dependencies
 */
import { useAfterSave } from './partials/use-after-save';

/**
 * Types dependencies
 */
import type { Page, Post } from '@wordpress/core-data/src/entity-types';
import { createHiddenIframe } from './partials/create-hidden-iframe';

declare const wpApiSettings: {
	root: string;
	nonce: string;
};

function PreloadFontsPlugin() {
	const isAfterSave = useAfterSave();

	const { postId, postType } = useSelect( ( select ) => {
		return {
			// @ts-ignore
			postId: select( editorStore ).getCurrentPostId() as number,
			// @ts-ignore
			postType: select( editorStore ).getCurrentPostType() as string,
		};
	}, [] );

	const postRecord = useSelect(
		( select ) => {
			return select( coreDataStore ).getEditedEntityRecord(
				'postType',
				postType,
				postId
			) as unknown as Page | Post;
		},
		[ postId, postType ]
	);

	useEffect( () => {
		if (
			isAfterSave &&
			postRecord &&
			postId &&
			'page' === postRecord.type
		) {
			updatedPreloadFonts( postId, postRecord.link );
		}
	}, [ isAfterSave, postId, postRecord ] );

	return null;
}

registerPlugin( 'preload-fonts-plugin', {
	render: PreloadFontsPlugin,
} );

const types = {
	woff2: 'font/woff2',
	truetype: 'font/ttf',
	woff: 'font/woff',
	opentype: 'font/otf',
	svg: 'image/svg+xml',
	eot: 'application/vnd.ms-fontobject',
};

function beforeUnloadListener( event: BeforeUnloadEvent ) {
	event.preventDefault();

	// eslint-disable-next-line no-console
	console.info( 'preload-fonts' );
}

function updatedPreloadFonts( postId: number, permalink: string ) {
	window.addEventListener( 'beforeunload', beforeUnloadListener, {
		capture: true,
	} );

	const url = new URL( permalink );
	url.searchParams.append( 'preload-fonts', Date.now().toString() );

	const iFrame = createHiddenIframe( url.toString() );
	if ( ! iFrame.contentDocument ) {
		window.removeEventListener( 'beforeunload', beforeUnloadListener, {
			capture: true,
		} );

		return;
	}

	const messageHandler = ( event: MessageEvent ) => {
		if ( event.data.type === 'the-modifications-fonts-loaded' ) {
			const { loadedFontFaces } = event.data.payload as {
				loadedFontFaces: any[];
			};

			const fonts: { src: string; type: string }[] = [];

			loadedFontFaces.forEach( ( fontFace ) => {
				const isThemeFont = theModifications.preloadFonts.find(
					( themeFont ) => {
						if (
							fontFace.family.replace( /^"|"$/g, '' ) ===
							themeFont[ 0 ]
						) {
							for ( const p of Object.keys(
								themeFont[ 2 ]
							) as Array< keyof FontFaceDescriptors > ) {
								if ( fontFace[ p ] !== themeFont[ 2 ][ p ] ) {
									return false;
								}
							}

							return true;
						}

						return false;
					}
				);

				if ( isThemeFont ) {
					const regex = /url\('([^']+)'\)\s*format\('([^']+)'\)/;
					const match = isThemeFont[ 1 ].match( regex );

					if ( match && match.length === 3 && match[ 2 ] in types ) {
						fonts.push( {
							src: match[ 1 ],
							type: types[ match[ 2 ] as keyof typeof types ],
						} );
					}
				}
			} );

			window.removeEventListener( 'beforeunload', beforeUnloadListener, {
				capture: true,
			} );

			window.removeEventListener( 'message', messageHandler );

			if ( fonts.length ) {
				const data = new Blob( [ JSON.stringify( { fonts } ) ], {
					type: 'application/json',
				} );

				navigator.sendBeacon(
					`${ wpApiSettings.root }the-modifications/v1/fonts-preloader/${ postId }/`,
					data
				);
			}
		}
	};

	window.addEventListener( 'message', messageHandler );
}
