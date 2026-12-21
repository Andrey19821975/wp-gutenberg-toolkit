import { PanelRow, ToggleControl, SelectControl, RangeControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import React from 'react';
import type { BreakpointOverride, SliderAttributes } from '../utils';

export interface BreakpointOverrideControlsProps {
	readonly attributes: SliderAttributes;
	readonly breakpoint: BreakpointOverride;
	readonly onChange: ( changes: Partial< BreakpointOverride > ) => void;
}

/**
 * A checkbox-gated override row: unchecked means "inherit the base Carousel
 * panel value for this option at this breakpoint", checked reveals the
 * control to set an explicit override.
 */
export function BreakpointOverrideControls( {
	breakpoint,
	onChange,
}: BreakpointOverrideControlsProps ) {
	const has = ( key: keyof BreakpointOverride ) => breakpoint[ key ] !== undefined;

	return (
		<>
			<PanelRow>
				<ToggleControl
					label={ __( 'Override: slides align', 'the-slider' ) }
					checked={ has( 'slidesAlign' ) }
					onChange={ ( checked ) =>
						onChange( { slidesAlign: checked ? 'start' : undefined } )
					}
				/>
			</PanelRow>
			{ has( 'slidesAlign' ) && (
				<PanelRow>
					<SelectControl
						label={ __( 'Slides align', 'the-slider' ) }
						value={ breakpoint.slidesAlign }
						options={ [
							{ label: __( 'Start', 'the-slider' ), value: 'start' },
							{ label: __( 'Center', 'the-slider' ), value: 'center' },
							{ label: __( 'End', 'the-slider' ), value: 'end' },
						] }
						onChange={ ( slidesAlign ) => onChange( { slidesAlign } ) }
					/>
				</PanelRow>
			) }

			<PanelRow>
				<ToggleControl
					label={ __( 'Override: loop', 'the-slider' ) }
					checked={ has( 'loop' ) }
					onChange={ ( checked ) =>
						onChange( { loop: checked ? true : undefined } )
					}
				/>
			</PanelRow>
			{ has( 'loop' ) && (
				<PanelRow>
					<ToggleControl
						label={ __( 'Loop', 'the-slider' ) }
						checked={ !! breakpoint.loop }
						onChange={ ( loop ) => onChange( { loop } ) }
					/>
				</PanelRow>
			) }

			<PanelRow>
				<ToggleControl
					label={ __( 'Override: drag free', 'the-slider' ) }
					checked={ has( 'dragFree' ) }
					onChange={ ( checked ) =>
						onChange( { dragFree: checked ? true : undefined } )
					}
				/>
			</PanelRow>
			{ has( 'dragFree' ) && (
				<PanelRow>
					<ToggleControl
						label={ __( 'Drag free', 'the-slider' ) }
						checked={ !! breakpoint.dragFree }
						onChange={ ( dragFree ) => onChange( { dragFree } ) }
					/>
				</PanelRow>
			) }

			<PanelRow>
				<ToggleControl
					label={ __( 'Override: contain scroll', 'the-slider' ) }
					checked={ has( 'containScroll' ) }
					onChange={ ( checked ) =>
						onChange( {
							containScroll: checked ? 'trimSnaps' : undefined,
						} )
					}
				/>
			</PanelRow>
			{ has( 'containScroll' ) && (
				<PanelRow>
					<SelectControl
						label={ __( 'Contain scroll', 'the-slider' ) }
						value={ breakpoint.containScroll }
						options={ [
							{ label: __( 'Trim snaps', 'the-slider' ), value: 'trimSnaps' },
							{ label: __( 'Keep snaps', 'the-slider' ), value: 'keepSnaps' },
							{ label: __( 'None', 'the-slider' ), value: '' },
						] }
						onChange={ ( containScroll ) =>
							onChange( { containScroll } )
						}
					/>
				</PanelRow>
			) }

			<PanelRow>
				<ToggleControl
					label={ __( 'Override: slides to scroll', 'the-slider' ) }
					checked={ has( 'slidesToScroll' ) }
					onChange={ ( checked ) =>
						onChange( { slidesToScroll: checked ? 1 : undefined } )
					}
				/>
			</PanelRow>
			{ has( 'slidesToScroll' ) && (
				<>
					<PanelRow>
						<ToggleControl
							label={ __( 'Auto', 'the-slider' ) }
							checked={ breakpoint.slidesToScroll === 'auto' }
							onChange={ ( isAuto ) =>
								onChange( {
									slidesToScroll: isAuto ? 'auto' : 1,
								} )
							}
						/>
					</PanelRow>
					{ breakpoint.slidesToScroll !== 'auto' && (
						<PanelRow>
							<RangeControl
								label={ __( 'Slides to scroll', 'the-slider' ) }
								value={ Number( breakpoint.slidesToScroll ) }
								min={ 1 }
								max={ 10 }
								onChange={ ( slidesToScroll ) =>
									onChange( { slidesToScroll } )
								}
							/>
						</PanelRow>
					) }
				</>
			) }
		</>
	);
}
