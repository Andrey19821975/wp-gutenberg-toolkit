// noinspection JSUnusedGlobalSymbols

import { close, create, loadStyles, open } from '../partials/video-popup';
import type {
	VideoPopupContext,
	Config,
	InitialVideoPopupContext,
} from '../types/video-popup';

import { liveElement } from '@the-shared/live-element';

const jsonDataScriptTag = document.getElementById(
	'wp-script-module-data-@the-modifications/video-popup'
) as HTMLScriptElement;
const config = JSON.parse( jsonDataScriptTag.textContent as string ) as Config;

liveElement(
	`a[href^="https://"]:not([href^="${ config.site }"]),a[href^="${ config.site }"][href$=".mp4"],a[href^="${ config.site }"][href$=".webm"]`,
	( element ) => {
		const link = element as HTMLLinkElement;
		const embedUrl = link.dataset.embedUrl;
		if ( ! embedUrl ) {
			return;
		}

		const initContext = {
			iframe: null,
			link: null,
			dialog: null,
			wrapper: null,
			isOpen: false,
			isFirstWatch: true,
			videoUrl: embedUrl,
		} as InitialVideoPopupContext;

		const context: VideoPopupContext = new Proxy(
			initContext as VideoPopupContext,
			{
				set( targetContext, property: keyof VideoPopupContext, value ) {
					const oldValue = targetContext[ property ];

					if ( oldValue !== value ) {
						// @ts-ignore
						targetContext[ property ] = value;
						if ( 'isOpen' === property ) {
							if ( targetContext.link ) {
								if ( targetContext.isOpen ) {
									open( targetContext );
									link.setAttribute(
										'aria-expanded',
										'true'
									);
								} else {
									close( targetContext );
									link.setAttribute(
										'aria-expanded',
										'false'
									);
								}
							}
						}
					}

					return true;
				},
			}
		);

		link.addEventListener( 'pointerenter', async () => {
			await loadStyles();
			await create( context );
		} );

		link.addEventListener( 'click', async ( event ) => {
			event.preventDefault();

			await loadStyles();
			await create( context );

			context.link = link;
			context.isOpen = true;
		} );

		if ( ! link.hasAttribute( 'role' ) ) {
			link.setAttribute( 'role', 'button' );
		}
		if ( ! link.hasAttribute( 'aria-label' ) ) {
			link.setAttribute( 'aria-label', 'Watch video' );
		}
		if ( ! link.hasAttribute( 'aria-haspopup' ) ) {
			link.setAttribute( 'aria-haspopup', 'dialog' );
		}
		if ( ! link.hasAttribute( 'aria-expanded' ) ) {
			link.setAttribute( 'aria-expanded', 'false' );
		}
		if ( ! link.classList.contains( 'is-video-popup' ) ) {
			link.classList.add( 'is-video-popup' );
		}
	}
);
