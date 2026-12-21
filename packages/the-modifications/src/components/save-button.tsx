import { Button } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import React from 'react';

function SaveButton( { saveSettings }: { saveSettings: () => void } ) {
	return (
		<Button variant="primary" onClick={ saveSettings }>
			{ __( 'Save Setting', 'the-modifications' ) }
		</Button>
	);
}

export { SaveButton };
