/**
 * Types dependencies
 */
import type { SchemeKey } from '../types/state';
import { SCHEME_COLOR_GROUPS } from '../store/state/schemes';
import { SchemeGroup } from './scheme-group';

export const SchemeTab = ( { schemeKey }: { schemeKey: SchemeKey } ) => {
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
			{ Object.keys( SCHEME_COLOR_GROUPS ).map( ( groupKey ) => {
				return (
					<SchemeGroup
						key={ groupKey }
						groupKey={ groupKey }
						schemeKey={ schemeKey }
					/>
				);
			} ) }
		</div>
	);
};
