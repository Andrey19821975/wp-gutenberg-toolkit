import { liveElement } from '@the-shared/live-element';

interface Config {
	url: string;
	id: string;
}

import { documentReady } from '@the-shared/document-ready';
import { userActivation } from '@the-shared/user-activation';
import {
	viewActivationLoadScript,
	preFetchScript,
} from '@the-shared/load-script';

export function preFetchStyle(
	url: string,
	id: string,
	fetchPriority: 'high' | 'low' | 'auto' = 'low'
) {
	if ( document.getElementById( id ) ) {
		return;
	}

	const link = document.createElement( 'link' );
	link.href = url;
	link.rel = 'prefetch';
	link.as = 'style';
	link.fetchPriority = fetchPriority;

	document.head.appendChild( link );
}

function addStyleLink( url: string, id: string ) {
	if ( document.getElementById( id ) ) {
		return;
	}

	const link = document.createElement( 'link' );
	link.href = url;
	link.rel = 'stylesheet';
	link.id = id;

	document.head.appendChild( link );
}

documentReady( () => {
	const jsonDataScriptTag = document.getElementById(
		'wp-script-module-data-@the-modifications/trustindex-optimisation'
	) as HTMLScriptElement;

	const config = JSON.parse(
		jsonDataScriptTag.textContent as string
	) as Config;

	userActivation( () => {
		preFetchScript( config.url, config.id );
		viewActivationLoadScript(
			'[data-src*=".trustindex."][data-src*="loader.js"]',
			config.url,
			config.id
		);

		liveElement(
			'[data-css-url*="trustindex-google-widget.css"]',
			( widget ) => {
				const cssUrl = widget.dataset.cssUrl;
				if ( cssUrl ) {
					preFetchStyle( cssUrl, config.id + '-css' );
				}

				viewActivationLoadScript(
					'[data-css-url*="trustindex-google-widget.css"]',
					config.url,
					config.id
				).then(
					() => cssUrl && addStyleLink( cssUrl, config.id + '-css' )
				);
			}
		);
	} );
} );
