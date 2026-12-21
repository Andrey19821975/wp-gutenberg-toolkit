import { PanelBody, PanelRow, ToggleControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import React from 'react';
import type { SettingsProps } from './settings';

export function EffectsPanel( { attributes, setAttributes }: SettingsProps ) {
	return (
		<PanelBody title={ __( 'Effects & Plugins', 'the-slider' ) } initialOpen={ false }>
			<PanelRow>
				<ToggleControl
					label={ __( 'Fade effect', 'the-slider' ) }
					help={ __(
						'Cross-fades between slides instead of sliding. Best combined with 1 slide per view.',
						'the-slider'
					) }
					checked={ attributes.hasFade }
					onChange={ ( hasFade ) => setAttributes( { hasFade } ) }
				/>
			</PanelRow>
			<PanelRow>
				<ToggleControl
					label={ __( 'State class names', 'the-slider' ) }
					help={ __(
						'Adds is-snapped / is-in-view / is-draggable / is-loop classes to slides for custom CSS/JS.',
						'the-slider'
					) }
					checked={ attributes.hasClassNames }
					onChange={ ( hasClassNames ) =>
						setAttributes( { hasClassNames } )
					}
				/>
			</PanelRow>
		</PanelBody>
	);
}
