import { cookieYesLoad } from '../partials/cookie-yes';

interface Config {
	scripts: {
		url: string;
		name: string;
	}[];
	jqueryUrl: string;
	isCookieYes: boolean;
}

import { userActivationLoadScript, loadScript } from '@the-shared/load-script';

const jsonDataScriptTag = document.getElementById(
	'wp-script-module-data-@the-modifications/juicer-optimisation-cookie-yes'
) as HTMLScriptElement;

const config = JSON.parse( jsonDataScriptTag.textContent as string ) as Config;

if ( typeof window.jQuery === 'undefined' ) {
	await userActivationLoadScript( config.jqueryUrl, 'jquery-core-js' );
}

cookieYesLoad( () => {
	config.scripts.forEach( ( script ) => {
		const id = `juicerembed-${ script.name }-js`;

		loadScript( script.url, id );
	} );
} );
