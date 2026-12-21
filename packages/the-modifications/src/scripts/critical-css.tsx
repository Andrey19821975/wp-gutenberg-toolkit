/**
 * WordPress dependencies
 */
import { registerPlugin } from '@wordpress/plugins';
import { useEffect } from '@wordpress/element';
import { useSelect } from '@wordpress/data';
import { store as coreDataStore } from '@wordpress/core-data';
import { store as editorStore } from '@wordpress/editor';
import apiFetch from '@wordpress/api-fetch';

/**
 * External dependencies
 */
import postcss, { Rule, AtRule, ChildNode } from 'postcss';
import init, { transform } from 'lightningcss-wasm';

/**
 * Internal dependencies
 */
import { createHiddenIframe } from './partials/create-hidden-iframe';
import { useAfterSave } from './partials/use-after-save';

/**
 * Types dependencies
 */
import type { Page, Post } from '@wordpress/core-data/src/entity-types';

type LazyMedia = { [ key: string ]: string };

// Selectors that must be added to Critical CSS even if they are below the fold.
const CRITICAL_SELECTORS = [
	'html .cky-accordion .cky-accordion-chevron .cky-chevron-right',
];

// Selectors that are not present in the DOM initially, but which will be needed
// later. Will be added to CSS.
const PRESERVED_SELECTORS = [
	/\[open/,
	/\[hidden/,
	/\[disabled/,
	/\[aria-expanded/,
	/\[aria-selected/,
	/\[aria-hidden/,
	/\[aria-current/,
	/gform_validation_errors/,
	/gfield--type-fileupload/, // Actually needed only if there is a download field.
	/validation_message/,
	/video-popup/,
	/is-menu-open/,
	/is-sticky/,
	/screen-reader/,
	/\.cky-/,
	/\.ti-/,
	/\.theme-gallery/,
	/::-webkit-/,
	/::-moz-/,
];

// Sometimes we need to change selectors because the order of styles changes,
// and unfortunately something may be overridden...
const REPLACE_SELECTORS = {
	'.wp-block-navigation__responsive-container :where(.wp-block-navigation-item a)':
		'.wp-block-navigation__responsive-container :where(.wp-block-navigation-item a:not(.wp-element-button))',
};

function CriticalCssPlugin() {
	const isAfterSave = useAfterSave();

	const { postId, postType } = useSelect( ( select ) => {
		return {
			postId: parseInt(
				select( editorStore ).getCurrentPostId()?.toString() || '0'
			),
			postType: select( editorStore ).getCurrentPostType(),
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
		if ( isAfterSave && postRecord && postId > 0 && postRecord.link ) {
			updatedCriticalCss( postId, postRecord.link );
		}
	}, [ isAfterSave, postId, postRecord ] );

	return null;
}

registerPlugin( 'critical-css-plugin', {
	render: CriticalCssPlugin,
} );

function beforeUnloadListener( event: BeforeUnloadEvent ) {
	event.preventDefault();

	// eslint-disable-next-line no-console
	console.info( 'critical-css' );
}

let critical = '';
let lazy = '';
const lazyMedia: LazyMedia = {};
const handles: string[] = [];

function parseComplexSelectors( selectorText: string ) {
	const selectors = [];
	let currentSelector = '';
	let depth = 0;
	let inString = false;

	for ( let i = 0; i < selectorText.length; i++ ) {
		const char = selectorText[ i ];

		if (
			( char === '"' || char === "'" ) &&
			selectorText[ i - 1 ] !== '\\'
		) {
			inString = ! inString;
		}

		if ( char === '(' && ! inString ) {
			depth++;
		} else if ( char === ')' && ! inString ) {
			depth--;
		}

		if ( char === ',' && depth === 0 && ! inString ) {
			selectors.push( currentSelector.trim() );
			currentSelector = '';
		} else {
			currentSelector += char;
		}
	}

	if ( currentSelector.trim() ) {
		selectors.push( currentSelector.trim() );
	}

	return selectors;
}

function cleanSelector( selector: string ) {
	let cleaned = selector;
	for ( const key of Object.keys( REPLACE_SELECTORS ) as Array<
		keyof typeof REPLACE_SELECTORS
	> ) {
		if ( cleaned === key ) {
			cleaned = cleaned.replace( key, REPLACE_SELECTORS[ key ] );
			break;
		}
	}

	cleaned = cleaned.replace(
		/::(before|after|first-line|first-letter|placeholder|selection)/gi,
		''
	);

	cleaned = cleaned.replace(
		/(?<!\\):(hover|active|focus|visited|link|checked|disabled|enabled|before|after)/gi,
		''
	);

	cleaned = cleaned.replace( /:not\(\s*\)/gi, '' );

	return cleaned.trim();
}

function separatingCss(
	rules: ChildNode[],
	iFrameDocument: Document,
	isRootLevel: boolean
) {
	let currentRuleText = '';
	let isCritical = false;

	for ( const rule of rules ) {
		if ( rule.type === 'rule' ) {
			const cssRule = rule as Rule;
			const ruleText = cssRule.toString();
			const rawSelector = cssRule.selector;

			const selectors = parseComplexSelectors( rawSelector );
			let found = false;

			for ( const selector of selectors ) {
				const cleaned = cleanSelector( selector );

				if ( ! cleaned ) {
					continue;
				}

				if ( CRITICAL_SELECTORS.includes( cleaned ) ) {
					found = true;
					break;
				}

				try {
					if ( iFrameDocument.querySelector( cleaned ) ) {
						found = true;
						break;
					}
				} catch ( e: unknown ) {
					if ( e instanceof SyntaxError ) {
						// eslint-disable-next-line no-console
						console.error(
							`❌ INVALID/ERROR: Skipping selector: ${ selector } (Cleaned: ${ cleaned }) | Error: ${ e.message }`
						);
					}
				}
			}

			if ( found ) {
				isCritical = true;
				if ( isRootLevel ) {
					critical += ruleText + '\n';
				} else {
					currentRuleText += ruleText + '\n';
				}
			} else if ( isRootLevel ) {
				lazy += ruleText + '\n';
			} else {
				currentRuleText += ruleText + '\n';
			}
		} else if ( rule.type === 'atrule' && rule.name === 'media' ) {
			const mediaRule = rule as AtRule;
			const mediaResult = separatingCss(
				mediaRule.nodes || [],
				iFrameDocument,
				false
			);

			if ( mediaResult.isCritical ) {
				critical += `@media ${ mediaRule.params } {\n${ mediaResult.currentRuleText }}\n`;
				isCritical = true;
			} else {
				if ( typeof lazyMedia[ mediaRule.params ] === 'undefined' ) {
					lazyMedia[ mediaRule.params ] = '';
				}
				lazyMedia[ mediaRule.params ] += mediaResult.currentRuleText;
			}
		} else if ( isRootLevel ) {
			lazy += rule.toString() + '\n';
		} else {
			currentRuleText += rule.toString() + '\n';
		}
	}

	return { currentRuleText, isCritical };
}

function cleanDom( iFrameDocument: Document ) {
	const cleanupTargets = [];
	const wpSiteBlocks = iFrameDocument.querySelector( '.wp-site-blocks' );
	if ( wpSiteBlocks ) {
		cleanupTargets.push( {
			startElement: wpSiteBlocks,
		} );
		let current = wpSiteBlocks.previousElementSibling;
		while ( current ) {
			const prev = current.previousElementSibling;
			current.remove();
			current = prev;
		}
	}

	const pageMain = iFrameDocument.querySelector( '.page-main' );
	if ( pageMain ) {
		cleanupTargets.push( {
			startElement: pageMain,
		} );
	}

	for ( const { startElement } of cleanupTargets ) {
		let current = startElement.nextElementSibling;
		while ( current ) {
			const next = current.nextElementSibling;
			current.remove();
			current = next;
		}
	}

	const hiddenMobileMenu = iFrameDocument.querySelector(
		'.wp-block-navigation__responsive-container.hidden-by-default'
	);
	if ( hiddenMobileMenu ) {
		hiddenMobileMenu.innerHTML = '';
	}

	const entryContent = iFrameDocument.querySelector(
		'.page-main > .entry-content'
	);
	if ( entryContent ) {
		const children = Array.from( entryContent.children );
		children.forEach( ( child ) => {
			const rect = child.getBoundingClientRect();
			if ( rect.top > 1080 ) {
				child.remove();
			}
		} );
	}
}

function cleanRules(
	rules: CSSRuleList,
	parent: CSSMediaRule | CSSStyleSheet,
	iFrameDocument: Document,
	iFrameWindow: Window & typeof globalThis
) {
	for ( let i = rules.length - 1; i >= 0; i-- ) {
		const rule = rules[ i ];

		if ( rule instanceof iFrameWindow.CSSStyleRule ) {
			const rawSelector = rule.selectorText;
			const cleanedSelector = cleanSelector( rawSelector );

			let foundInDom = false;
			try {
				foundInDom = !! iFrameDocument.querySelector( cleanedSelector );
			} catch ( e: unknown ) {
				if ( e instanceof SyntaxError ) {
					// eslint-disable-next-line no-console
					console.error(
						`❌ INVALID/ERROR: Skipping selector: ${ rawSelector } | Error: ${ e.message }`
					);
				}
				foundInDom = false;
			}

			const isPreserved = PRESERVED_SELECTORS.some( ( pattern ) => {
				return pattern.test( cleanedSelector );
			} );

			if ( ! foundInDom && ! isPreserved ) {
				parent.deleteRule( i );
			}
		} else if ( rule instanceof iFrameWindow.CSSMediaRule ) {
			cleanRules( rule.cssRules, rule, iFrameDocument, iFrameWindow );

			if ( rule.cssRules.length === 0 ) {
				parent.deleteRule( i );
			}
		}
	}
}

function analyzeCriticalCSS( iFrame: HTMLIFrameElement ) {
	if ( ! iFrame.contentWindow ) {
		return;
	}

	const iFrameDocument =
		iFrame.contentDocument || iFrame.contentWindow.document;
	const iFrameWindow = iFrame.contentWindow as Window & typeof globalThis;

	const sheets = Array.from( iFrameDocument.styleSheets ).filter(
		( sheet ) => {
			const isNeed =
				sheet.ownerNode instanceof iFrameWindow.Element &&
				sheet.ownerNode &&
				sheet.ownerNode.tagName &&
				sheet.ownerNode.id &&
				sheet.ownerNode.tagName === 'STYLE' &&
				sheet.ownerNode.id.endsWith( '-inline-css' ) &&
				sheet.ownerNode.id !==
					'the-modifications-content-visibility-inline-css' &&
				sheet.ownerNode.parentNode &&
				sheet.ownerNode.parentNode instanceof iFrameWindow.Element &&
				sheet.ownerNode.parentNode.tagName === 'HEAD';

			if ( isNeed ) {
				handles.push(
					sheet.ownerNode.id.replace( /-inline-css$/, '' )
				);
			}

			return isNeed;
		}
	);

	// We clear the styles and leave in them only the selector rules for which there are in the DOM.
	for ( const sheet of sheets ) {
		if ( sheet.cssRules ) {
			cleanRules( sheet.cssRules, sheet, iFrameDocument, iFrameWindow );
		}
	}

	// We clean the DOM leave the elements necessary for critical CSS.
	cleanDom( iFrameDocument );

	critical = '';
	lazy = '';

	for ( const sheet of sheets ) {
		const ownerNode = sheet.ownerNode as HTMLStyleElement;
		const rawCss = ownerNode.textContent || '';
		if ( ! rawCss ) {
			continue;
		}

		try {
			const root = postcss.parse( rawCss );

			separatingCss( root.nodes, iFrameDocument, true );
		} catch ( error ) {
			// eslint-disable-next-line no-console
			console.error( 'PostCSS Parse Error', error, rawCss );

			critical += rawCss;
		}
	}
}

function sortMediaQueries( mediaQueries: LazyMedia ) {
	const keys = Object.keys( mediaQueries );

	const maxWidthQueries: string[] = [];
	const minWidthQueries: string[] = [];
	const otherQueries: string[] = [];

	keys.forEach( ( query ) => {
		if ( query.includes( 'max-width' ) ) {
			maxWidthQueries.push( query );
		} else if ( query.includes( 'min-width' ) ) {
			minWidthQueries.push( query );
		} else {
			otherQueries.push( query );
		}
	} );

	maxWidthQueries.sort( ( a, b ) => {
		const widthA = parseInt( a.match( /(\d+)/ )?.[ 0 ] ?? '0' );
		const widthB = parseInt( b.match( /(\d+)/ )?.[ 0 ] ?? '0' );
		return widthB - widthA;
	} );

	minWidthQueries.sort( ( a, b ) => {
		const widthA = parseInt( a.match( /(\d+)/ )?.[ 0 ] ?? '0' );
		const widthB = parseInt( b.match( /(\d+)/ )?.[ 0 ] ?? '0' );
		return widthA - widthB;
	} );

	const sortedKeys = [
		...maxWidthQueries,
		...minWidthQueries,
		...otherQueries,
	];

	const sortedMediaQueries: LazyMedia = {};
	sortedKeys.forEach( ( key ) => {
		sortedMediaQueries[ key ] = mediaQueries[ key ];
	} );

	return sortedMediaQueries;
}

let isLightningCssInitialized = false;

async function minifyCss( css: string ): Promise< string > {
	try {
		if ( ! isLightningCssInitialized ) {
			await init();
			isLightningCssInitialized = true;
		}

		const result = transform( {
			filename: 'style.css',
			code: new TextEncoder().encode( css ),
			minify: true,
		} );

		return new TextDecoder().decode( result.code );
	} catch ( error ) {
		// eslint-disable-next-line no-console
		console.error( 'CSS Minification Error', error, css );

		return css;
	}
}

export async function updatedCriticalCss( postId: number, permalink: string ) {
	return new Promise( async ( resolve, reject ) => {
		window.addEventListener( 'beforeunload', beforeUnloadListener, {
			capture: true,
		} );

		const url = new URL( permalink );
		url.searchParams.append( 'critical-css', Date.now().toString() );

		const response = await fetch( url.toString(), {
			method: 'HEAD',
			redirect: 'manual',
		} );
		if ( 200 !== response.status ) {
			reject(
				`HTTP Status: ${ response.status ? response.status : 301 }`
			);

			return;
		}

		const iFrame = createHiddenIframe( url.toString(), 1920, false );
		if ( ! iFrame.contentWindow ) {
			window.removeEventListener( 'beforeunload', beforeUnloadListener, {
				capture: true,
			} );
			reject( 'No contentWindow' );

			return;
		}

		iFrame.contentWindow.addEventListener( 'error', ( e ) => {
			window.removeEventListener( 'beforeunload', beforeUnloadListener, {
				capture: true,
			} );
			reject( e );
		} );

		iFrame.contentWindow.addEventListener( 'load', async function () {
			analyzeCriticalCSS( iFrame );

			const minifiedCritical = await minifyCss( critical );
			const minifiedLazy = await minifyCss( lazy );
			const minifiedLazyMedia: LazyMedia = {};
			for ( const key of Object.keys( lazyMedia ) ) {
				minifiedLazyMedia[ key ] = await minifyCss( lazyMedia[ key ] );
			}

			apiFetch( {
				path: `/the-modifications/v1/critical-css/${ postId }/`,
				method: 'POST',
				data: {
					critical: minifiedCritical,
					lazy: minifiedLazy,
					lazyMedia: sortMediaQueries( minifiedLazyMedia ),
					handles,
				},
			} )
				.then( resolve )
				.catch( reject )
				.finally( () => {
					window.removeEventListener(
						'beforeunload',
						beforeUnloadListener,
						{
							capture: true,
						}
					);
				} );
		} );
	} );
}
