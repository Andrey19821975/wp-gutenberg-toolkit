import { addFilter } from '@wordpress/hooks';

function setMinimumApiVersion3( settings: any ) {
	if ( ! settings.apiVersion || settings.apiVersion < 3 ) {
		settings.apiVersion = 3;
	}

	return settings;
}

addFilter(
	'blocks.registerBlockType',
	'my-plugin/set-minimum-api-version-3',
	setMinimumApiVersion3
);
