/**
 * WordPress dependencies
 */
import domReady from '@wordpress/dom-ready';
import { createRoot } from '@wordpress/element';
import { SettingsPage } from './components/settings-page';

/**
 * External dependencies
 */
import React from 'react';

/**
 * Internal dependencies
 */
import './styles/settihgs.scss';

domReady( () => {
	const rootElement = document.querySelector( '.the-modifications-settings' );
	if ( rootElement ) {
		const root = createRoot( rootElement );

		root.render( <SettingsPage /> );
	}
} );
