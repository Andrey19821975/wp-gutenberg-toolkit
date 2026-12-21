import { PanelBody, PanelRow, ToggleControl, RangeControl, SelectControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import React from 'react';
import type { SettingsProps } from './settings';

export function AutoScrollPanel( { attributes, setAttributes }: SettingsProps ) {
	return (
		<PanelBody title={ __( 'Auto Scroll', 'the-slider' ) } initialOpen={ false }>
			<PanelRow>
				<ToggleControl
					label={ __( 'Enable auto scroll', 'the-slider' ) }
					help={ __(
						'Continuously scrolls the carousel at a constant speed, instead of snapping between slides.',
						'the-slider'
					) }
					checked={ attributes.hasAutoScroll }
					onChange={ ( hasAutoScroll ) =>
						setAttributes( { hasAutoScroll } )
					}
				/>
			</PanelRow>
			{ attributes.hasAutoScroll && (
				<>
					<PanelRow>
						<RangeControl
							label={ __( 'Speed', 'the-slider' ) }
							value={ attributes.autoScrollSpeed }
							min={ 1 }
							max={ 20 }
							onChange={ ( autoScrollSpeed ) =>
								setAttributes( { autoScrollSpeed } )
							}
						/>
					</PanelRow>
					<PanelRow>
						<SelectControl
							label={ __( 'Direction', 'the-slider' ) }
							value={ attributes.autoScrollDirection }
							options={ [
								{ label: __( 'Forward', 'the-slider' ), value: 'forward' },
								{ label: __( 'Backward', 'the-slider' ), value: 'backward' },
							] }
							onChange={ ( autoScrollDirection ) =>
								setAttributes( { autoScrollDirection } )
							}
						/>
					</PanelRow>
					<PanelRow>
						<ToggleControl
							label={ __( 'Stop on interaction', 'the-slider' ) }
							checked={ attributes.autoScrollStopOnInteraction }
							onChange={ ( autoScrollStopOnInteraction ) =>
								setAttributes( { autoScrollStopOnInteraction } )
							}
						/>
					</PanelRow>
				</>
			) }
		</PanelBody>
	);
}
