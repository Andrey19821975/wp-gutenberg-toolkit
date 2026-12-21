/**
 * WordPress dependencies
 */
import { TabPanel } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { memo } from '@wordpress/element';

/**
 * Internal dependencies
 */
import { store } from '../store';
import { SchemeTab } from './scheme-tab';

/**
 * Types dependencies
 */
import type { SchemeKey } from '../types/state';

export const SchemesTab = memo( () => {
	const schemes = useSelect( ( select ) => {
		return select( store ).getSchemes();
	}, [] );

	return (
		<TabPanel
			initialTabName={ schemes.root.name }
			tabs={ Object.keys( schemes ).map( ( key ) => {
				return {
					name: schemes[ key ].name,
					title: schemes[ key ].title,
				};
			} ) }
		>
			{ ( { name: schemeKey } ) => {
				return <SchemeTab schemeKey={ schemeKey as SchemeKey } />;
			} }
		</TabPanel>
	);
} );
