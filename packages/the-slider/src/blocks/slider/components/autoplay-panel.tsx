import { PanelBody, PanelRow, ToggleControl, RangeControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import React from 'react';
import type { SettingsProps } from './settings';

export function AutoplayPanel( { attributes, setAttributes }: SettingsProps ) {
	return (
		<PanelBody title={ __( 'Autoplay', 'the-slider' ) } initialOpen={ false }>
			<PanelRow>
				<ToggleControl
					label={ __( 'Enable autoplay', 'the-slider' ) }
					checked={ attributes.hasAutoplay }
					onChange={ ( hasAutoplay ) => setAttributes( { hasAutoplay } ) }
				/>
			</PanelRow>
			{ attributes.hasAutoplay && (
				<>
					<PanelRow>
						<RangeControl
							label={ __( 'Delay (ms)', 'the-slider' ) }
							value={ attributes.autoplayDelay }
							min={ 500 }
							max={ 20000 }
							step={ 100 }
							onChange={ ( autoplayDelay ) =>
								setAttributes( { autoplayDelay } )
							}
						/>
					</PanelRow>
					<PanelRow>
						<ToggleControl
							label={ __( 'Stop on interaction', 'the-slider' ) }
							checked={ attributes.autoplayStopOnInteraction }
							onChange={ ( autoplayStopOnInteraction ) =>
								setAttributes( { autoplayStopOnInteraction } )
							}
						/>
					</PanelRow>
					<PanelRow>
						<ToggleControl
							label={ __( 'Stop on mouse enter', 'the-slider' ) }
							checked={ attributes.autoplayStopOnMouseEnter }
							onChange={ ( autoplayStopOnMouseEnter ) =>
								setAttributes( { autoplayStopOnMouseEnter } )
							}
						/>
					</PanelRow>
					<PanelRow>
						<ToggleControl
							label={ __( 'Stop on focus', 'the-slider' ) }
							checked={ attributes.autoplayStopOnFocusIn }
							onChange={ ( autoplayStopOnFocusIn ) =>
								setAttributes( { autoplayStopOnFocusIn } )
							}
						/>
					</PanelRow>
					<PanelRow>
						<ToggleControl
							label={ __( 'Stop on last slide', 'the-slider' ) }
							checked={ attributes.autoplayStopOnLastSnap }
							onChange={ ( autoplayStopOnLastSnap ) =>
								setAttributes( { autoplayStopOnLastSnap } )
							}
						/>
					</PanelRow>
					<PanelRow>
						<ToggleControl
							label={ __( 'Play on init', 'the-slider' ) }
							checked={ attributes.autoplayPlayOnInit }
							onChange={ ( autoplayPlayOnInit ) =>
								setAttributes( { autoplayPlayOnInit } )
							}
						/>
					</PanelRow>
				</>
			) }
		</PanelBody>
	);
}
