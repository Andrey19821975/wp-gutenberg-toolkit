/**
 * External dependencies
 */
import React from 'react';

/**
 * WordPress dependencies
 */
import { Flex } from '@wordpress/components';

/**
 * Internal dependencies
 */
import { Notices } from './notices';
import { ModuleList } from './modules';
import { CriticalCssUpdate } from './critical-css-update';
import { useSettings } from './hooks';
import { Footer } from './footer';

function SettingsPage() {
	const { modules, setModules, saveSettings, isSaving, isInitialization } =
		useSettings();

	const isCriticalCssEnabled = modules[ 'critical-css' ] === 'yes';

	return (
		<Flex direction="column" gap="20px">
			<Notices />
			<ModuleList
				modules={ modules }
				setModules={ setModules }
				isInitialization={ isInitialization }
			/>
			<Footer saveSettings={ saveSettings } isSaving={ isSaving } />
			{ isCriticalCssEnabled && <CriticalCssUpdate /> }
		</Flex>
	);
}

export { SettingsPage };
