import { cookieYesLoad } from '../partials/cookie-yes';

interface Config {
	url: string;
	id: string;
	isCookieYes: boolean;
}

import { loadScript } from '@the-shared/load-script';

const jsonDataScriptTag = document.getElementById(
	'wp-script-module-data-@the-modifications/trustindex-optimisation-cookie-yes'
) as HTMLScriptElement;

const config = JSON.parse( jsonDataScriptTag.textContent as string ) as Config;

cookieYesLoad( () => {
	loadScript( config.url, config.id );
} );
