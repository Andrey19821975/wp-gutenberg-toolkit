import { ToggleControl, FlexItem, Disabled } from '@wordpress/components';
import type { Dispatch, SetStateAction } from 'react';
import type { Modules } from './types';

declare global {
	let theModificationsModules: Array< string >;
}

function ModuleToggleControl( {
	module,
	modules,
	value,
	setModules,
}: {
	module: string;
	modules: Modules;
	value: 'yes' | 'no';
	setModules: Dispatch< SetStateAction< Modules > >;
} ) {
	return (
		<ToggleControl
			checked={ value === 'yes' }
			label={ module }
			onChange={ ( newValue ) => {
				setModules( {
					...modules,
					[ module ]: newValue ? 'yes' : 'no',
				} );
			} }
		/>
	);
}

function ModuleList( {
	modules,
	setModules,
	isInitialization,
}: {
	modules: Modules;
	setModules: Dispatch< SetStateAction< Modules > >;
	isInitialization: boolean;
} ) {
	const modulesToggleControls = theModificationsModules.map(
		( module, index ) => (
			<ModuleToggleControl
				key={ index }
				module={ module }
				modules={ modules }
				value={ modules[ module ] }
				setModules={ setModules }
			/>
		)
	);

	return (
		<FlexItem>
			<Disabled isDisabled={ isInitialization }>
				{ modulesToggleControls }
			</Disabled>
		</FlexItem>
	);
}

export { ModuleList };
