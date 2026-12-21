interface Config {
	scripts: {
		url: string;
		name: string;
	}[];
	jqueryUrl: string;
}

import { documentReady } from '@the-shared/document-ready';
import { userActivation } from '@the-shared/user-activation';
import {
	userActivationLoadScript,
	viewActivationLoadScript,
	preFetchScript,
} from '@the-shared/load-script';

documentReady( async () => {
	const jsonDataScriptTag = document.getElementById(
		'wp-script-module-data-@the-modifications/juicer-optimisation'
	) as HTMLScriptElement;

	const config = JSON.parse(
		jsonDataScriptTag.textContent as string
	) as Config;

	if ( typeof window.jQuery === 'undefined' ) {
		await userActivationLoadScript( config.jqueryUrl, 'jquery-core-js' );
	}

	config.scripts.forEach( ( script ) => {
		const id = `juicerembed-${ script.name }-js`;
		userActivation( () => preFetchScript( script.url, id ) );
		viewActivationLoadScript(
			`.juicer-feed[data-feed-id="${ script.name }"]`,
			script.url,
			id
		);
	} );
} );
