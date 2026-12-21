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
import { bodyReady } from './partials/body-ready';
import { waitForFrame } from './partials/wait-for-frame';

/**
 * Types dependencies
 */
import type { Page, Post } from '@wordpress/core-data/src/entity-types';
import { createHiddenIframe } from './partials/create-hidden-iframe';

declare const wpApiSettings: {
	root: string;
	nonce: string;
};

function ContentVisibilityPlugin() {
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
		if ( isAfterSave && postRecord ) {
			updatedContentVisibility( postId, postRecord.link );
		}
	}, [ isAfterSave, postId, postRecord ] );

	return null;
}

registerPlugin( 'content-visibility-plugin', {
	render: ContentVisibilityPlugin,
} );

const sizes: Record< string, Record< number, number > > = {};
const breakpoints = [ 360, 375, 385, 393, 414, 430, 800, 1042, 1280, 1440 ];

async function iFrameRunContentVisibilitySizesCalculate(
	permalink: string
): Promise< string > {
	await bodyReady();

	const url = new URL( permalink );
	url.searchParams.append( 'content-visibility', Date.now().toString() );

	return new Promise( ( resolve ) => {
		//console.time( `Load` );

		const iFrame = createHiddenIframe( url.toString(), breakpoints[ 0 ] );
		if ( ! iFrame.contentWindow ) {
			return;
		}

		const lastHeight = {} as Record< string, number >;

		let currentBreakpointIndex = 0;
		let iFrameWidth = breakpoints[ 0 ];

		iFrame.contentWindow.addEventListener( 'load', async function () {
			if ( ! iFrame.contentDocument ) {
				return;
			}

			function setBlockHeight( block: Element ): void {
				if ( ! ids.has( block ) ) {
					return;
				}

				const targetId = ids.get( block );
				const react = block.getBoundingClientRect();
				if ( react.top < 1080 ) {
					ids.delete( block );
					resizeObserver.unobserve( block );
					delete lastHeight[ targetId ];
					delete sizes[ targetId ];

					return;
				}

				const blockHeight = Math.round( react.height );

				if ( lastHeight[ targetId ] === blockHeight ) {
					return;
				}

				lastHeight[ targetId ] = sizes[ targetId ][ iFrameWidth ] =
					blockHeight;
			}

			const ids = new Map();
			const resizeObserver = new ResizeObserver( ( entries ) => {
				entries.forEach( ( entry ) => {
					setBlockHeight( entry.target );
				} );
			} );

			const mainContentBlocks = iFrame.contentDocument.querySelectorAll(
				'.page-main > .entry-content > *'
			);

			mainContentBlocks.forEach( ( block, index ) => {
				const targetId = `.page-main>.entry-content>:nth-child(${
					index + 1
				})`;

				ids.set( block, targetId );

				if ( ! sizes[ targetId ] ) {
					sizes[ targetId ] = {};
				}

				if ( ! lastHeight[ targetId ] ) {
					lastHeight[ targetId ] = 0;
				}

				setBlockHeight( block );

				resizeObserver.observe( block );
			} );

			const afterContentBlocks =
				iFrame.contentDocument.querySelectorAll( '.page-main ~ *' );

			if ( afterContentBlocks.length > 0 ) {
				const parent = afterContentBlocks[ 0 ].parentNode;
				if ( ! parent ) {
					return;
				}

				afterContentBlocks.forEach( ( block ) => {
					const index = Array.prototype.indexOf.call(
						parent.children,
						block
					);
					const targetId = `.wp-site-blocks>:nth-child(${
						index + 1
					})`;

					ids.set( block, targetId );

					if ( ! sizes[ targetId ] ) {
						sizes[ targetId ] = {};
					}
					if ( ! lastHeight[ targetId ] ) {
						lastHeight[ targetId ] = 0;
					}

					setBlockHeight( block );

					resizeObserver.observe( block );
				} );
			}

			while ( currentBreakpointIndex < breakpoints.length ) {
				iFrameWidth = breakpoints[ currentBreakpointIndex ];
				iFrame.width = `${ iFrameWidth }px`;

				await waitForFrame();

				if ( iFrameWidth === 1042 ) {
					iFrame.style.setProperty(
						'overflow-y',
						'scroll',
						'important'
					);
				}

				mainContentBlocks.forEach( setBlockHeight );
				afterContentBlocks.forEach( setBlockHeight );

				currentBreakpointIndex++;
			}

			resolve( '' );
		} );
	} );
}

function getContentVisibilityCSS( css: string ) {
	//console.time( `Calculate2` );

	for ( const id in sizes ) {
		const tmp = [] as {
			endpoint: number;
			jump: number;
			height: number;
		}[];

		Object.keys( sizes[ id ] )
			.sort()
			.forEach( ( endpointStr, index, endpoints ) => {
				const endpoint = parseInt( endpointStr );
				const currentHeight = sizes[ id ][ endpoint ];
				if ( ! index ) {
					tmp.push( {
						endpoint,
						jump: 10000,
						height: currentHeight,
					} );
				}

				const nextEndpoint = parseInt( endpoints[ index + 1 ] );
				if ( nextEndpoint ) {
					const nextHeight = sizes[ id ][ nextEndpoint ];
					const jump = Math.abs( nextHeight - currentHeight );

					tmp.push( { endpoint, jump, height: currentHeight } );
				} else if ( index ) {
					tmp.push( {
						endpoint,
						jump: 10000,
						height: currentHeight,
					} );
				}
			} );

		const endpoints = tmp
			.sort( ( a, b ) => b.jump - a.jump )
			.slice( 0, 10 )
			.sort( ( a, b ) => a.endpoint - b.endpoint )
			.filter( ( current, index, array ) => {
				const next = array[ index + 1 ];

				return ! next || Math.abs( next.height - current.height ) > 10;
			} )
			.map( ( a ) => a.endpoint );

		const firstEndpoint = endpoints.shift();
		if ( firstEndpoint ) {
			const height = sizes[ id ][ firstEndpoint ];
			css += `${ id }{position:relative;content-visibility:auto;contain-intrinsic-height:auto ${ height }px}`;
		}

		endpoints.forEach( ( endpoint ) => {
			const height = sizes[ id ][ endpoint ];
			css += `@media all and (min-width: ${ endpoint }px){${ id }{contain-intrinsic-height:auto ${ height }px}}`;
		} );
	}

	//console.timeLog( `Calculate2` );

	return css;
}

function beforeUnloadListener( event: BeforeUnloadEvent ) {
	event.preventDefault();

	// eslint-disable-next-line no-console
	console.info( 'content-visibility' );
}

function updatedContentVisibility( postId: number, permalink: string ) {
	window.addEventListener( 'beforeunload', beforeUnloadListener, {
		capture: true,
	} );

	iFrameRunContentVisibilitySizesCalculate( permalink )
		.then( getContentVisibilityCSS )
		.then( ( css ) => {
			const data = new Blob( [ JSON.stringify( { css } ) ], {
				type: 'application/json',
			} );

			navigator.sendBeacon(
				`${ wpApiSettings.root }the-modifications/v1/content-visibility/${ postId }/`,
				data
			);
		} )
		.finally( () => {
			window.removeEventListener( 'beforeunload', beforeUnloadListener, {
				capture: true,
			} );
		} );
}
