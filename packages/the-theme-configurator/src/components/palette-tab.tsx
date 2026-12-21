/**
 * WordPress dependencies
 */
import { useSelect } from '@wordpress/data';

/**
 * Internal dependencies
 */
import { store } from '../store';
import { PaletteField } from './palette-field';

/**
 * Types dependencies
 */
import type { PaletteColorKey } from '../types/state';

import { memo } from '@wordpress/element';

export const PaletteTab = memo( () => {
	const palette = useSelect( ( select ) => {
		return select( store ).getPalette();
	}, [] );

	return (
		<div
			style={ {
				display: 'grid',
				gridTemplateColumns: 'repeat(auto-fill, minmax(300px, 1fr))',
				gap: '20px',
				marginTop: '20px',
				marginBottom: '20px',
			} }
		>
			{ Object.keys( palette ).map( ( paletteKey: PaletteColorKey ) => {
				return (
					<PaletteField
						paletteKey={ paletteKey }
						key={ paletteKey }
					/>
				);
			} ) }
		</div>
	);
} );
