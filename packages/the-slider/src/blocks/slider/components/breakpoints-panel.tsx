import {
	PanelBody,
	PanelRow,
	Button,
	TextControl,
	ToggleControl,
	Icon,
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import { plus, trash } from '@wordpress/icons';
import React from 'react';
import type { SettingsProps } from './settings';
import type { BreakpointOverride } from '../utils';
import { BreakpointOverrideControls } from './breakpoint-override-controls';

export function BreakpointsPanel( { attributes, setAttributes }: SettingsProps ) {
	const breakpoints: BreakpointOverride[] = attributes.breakpoints || [];

	const updateBreakpoint = ( index: number, changes: Partial< BreakpointOverride > ) => {
		const next = breakpoints.slice();
		next[ index ] = { ...next[ index ], ...changes };
		setAttributes( { breakpoints: next } );
	};

	const removeBreakpoint = ( index: number ) => {
		setAttributes( {
			breakpoints: breakpoints.filter( ( _, i ) => i !== index ),
		} );
	};

	const addBreakpoint = () => {
		setAttributes( {
			breakpoints: [
				...breakpoints,
				{
					mediaQuery: '(min-width: 62rem)',
					active: false,
				},
			],
		} );
	};

	return (
		<PanelBody title={ __( 'Breakpoints', 'the-slider' ) } initialOpen={ false }>
			<PanelRow>
				<p>
					{ __(
						'Override the carousel behavior at specific viewport widths — matching Embla\'s native breakpoints option. Set "Active" to false to disable the carousel entirely above/below a breakpoint (the Wrapper and Slide blocks then render as a plain layout).',
						'the-slider'
					) }
				</p>
			</PanelRow>
			{ breakpoints.map( ( breakpoint, index ) => (
				<div className="the-slider-breakpoint" key={ index }>
					<PanelRow>
						<TextControl
							label={ __( 'Media query', 'the-slider' ) }
							value={ breakpoint.mediaQuery }
							placeholder="(min-width: 62rem)"
							onChange={ ( mediaQuery ) =>
								updateBreakpoint( index, { mediaQuery } )
							}
						/>
						<Button
							icon={ trash }
							label={ __( 'Remove breakpoint', 'the-slider' ) }
							isDestructive
							onClick={ () => removeBreakpoint( index ) }
						/>
					</PanelRow>
					<PanelRow>
						<ToggleControl
							label={ __( 'Carousel active at this breakpoint', 'the-slider' ) }
							checked={ breakpoint.active }
							onChange={ ( active ) =>
								updateBreakpoint( index, { active } )
							}
						/>
					</PanelRow>
					<BreakpointOverrideControls
						attributes={ attributes }
						breakpoint={ breakpoint }
						onChange={ ( changes ) =>
							updateBreakpoint( index, changes )
						}
					/>
				</div>
			) ) }
			<PanelRow>
				<Button variant="secondary" icon={ <Icon icon={ plus } /> } onClick={ addBreakpoint }>
					{ __( 'Add breakpoint', 'the-slider' ) }
				</Button>
			</PanelRow>
		</PanelBody>
	);
}
