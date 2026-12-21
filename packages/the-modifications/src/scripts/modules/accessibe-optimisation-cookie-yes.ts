import { cookieYesLoad } from '../partials/cookie-yes';

declare let theModificationAccessibeWpInit: Function | undefined;

interface Config {
	url: string;
	version: string;
}

import { loadScript } from '@the-shared/load-script';

const jsonDataScriptTag = document.getElementById(
	'wp-script-module-data-@the-modifications/accessibe-optimisation-cookie-yes'
) as HTMLScriptElement;

const config = JSON.parse( jsonDataScriptTag.textContent as string ) as Config;

cookieYesLoad( () => {
	loadScript( config.url, 'accessibe-js' ).then(
		( script: HTMLScriptElement ) => {
			script.setAttribute( 'data-source', 'WordPress' );
			script.setAttribute( 'data-plugin-version', config.version );

			if ( typeof theModificationAccessibeWpInit === 'function' ) {
				theModificationAccessibeWpInit();
			}
		}
	);
} );
