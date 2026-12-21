/**
 * WordPress dependencies
 */
import { createRoot } from '@wordpress/element';
import domReady from '@wordpress/dom-ready';

/**
 * Internal dependencies
 */
import { Root } from './components/root';

domReady( () => {
	const rootElement = document.querySelector(
		'.the-theme-configurator-settings'
	);
	if ( rootElement ) {
		const root = createRoot( rootElement );

		root.render( <Root /> );
	}
} );
