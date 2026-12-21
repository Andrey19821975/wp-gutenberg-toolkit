/**
 * WordPress dependencies
 */
import { memo } from '@wordpress/element';

/**
 * Internal dependencies
 */
import { ColorGroup } from './color-group';
import { COLOR_GROUPS } from '../store/state/colors';

export const ColorsTab = memo( () => {
	return (
		<div
			style={ {
				display: 'grid',
				gridTemplateColumns: '100%',
				gap: '20px',
				marginTop: '20px',
				marginBottom: '20px',
			} }
		>
			{ Object.keys( COLOR_GROUPS ).map( ( groupKey ) => {
				return <ColorGroup key={ groupKey } groupKey={ groupKey } />;
			} ) }
		</div>
	);
} );
