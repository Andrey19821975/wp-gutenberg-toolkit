import { Spinner, FlexItem } from '@wordpress/components';
import { SaveButton } from './save-button';
import React from 'react';

function Footer( {
	saveSettings,
	isSaving,
}: {
	saveSettings: () => void;
	isSaving: boolean;
} ) {
	return (
		<FlexItem>
			<SaveButton saveSettings={ saveSettings } />
			{ isSaving && <Spinner /> }
		</FlexItem>
	);
}

export { Footer };
