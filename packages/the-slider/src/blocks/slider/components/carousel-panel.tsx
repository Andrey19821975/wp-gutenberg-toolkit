import {
	PanelBody,
	PanelRow,
	ToggleControl,
	RangeControl,
	SelectControl,
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import React from 'react';
import type { SettingsProps } from './settings';

export function CarouselPanel( { attributes, setAttributes }: SettingsProps ) {
	return (
		<PanelBody title={ __( 'Carousel', 'the-slider' ) } initialOpen={ true }>
			<PanelRow>
				<ToggleControl
					label={ __( 'Carousel active', 'the-slider' ) }
					help={ __(
						'Turn off to render the Wrapper/Slide blocks as a plain layout with no carousel behavior — useful when a breakpoint below re-enables it.',
						'the-slider'
					) }
					checked={ attributes.active }
					onChange={ ( active ) => setAttributes( { active } ) }
				/>
			</PanelRow>
			<PanelRow>
				<SelectControl
					label={ __( 'Axis', 'the-slider' ) }
					value={ attributes.axis }
					options={ [
						{ label: __( 'Horizontal', 'the-slider' ), value: 'x' },
						{ label: __( 'Vertical', 'the-slider' ), value: 'y' },
					] }
					onChange={ ( axis ) => setAttributes( { axis } ) }
				/>
			</PanelRow>
			<PanelRow>
				<SelectControl
					label={ __( 'Direction', 'the-slider' ) }
					value={ attributes.direction }
					options={ [
						{ label: __( 'LTR', 'the-slider' ), value: 'ltr' },
						{ label: __( 'RTL', 'the-slider' ), value: 'rtl' },
					] }
					onChange={ ( direction ) => setAttributes( { direction } ) }
				/>
			</PanelRow>
			<PanelRow>
				<SelectControl
					label={ __( 'Slides align', 'the-slider' ) }
					value={ attributes.slidesAlign }
					options={ [
						{ label: __( 'Start', 'the-slider' ), value: 'start' },
						{ label: __( 'Center', 'the-slider' ), value: 'center' },
						{ label: __( 'End', 'the-slider' ), value: 'end' },
					] }
					onChange={ ( slidesAlign ) => setAttributes( { slidesAlign } ) }
				/>
			</PanelRow>
			<PanelRow>
				<ToggleControl
					label={ __( 'Loop', 'the-slider' ) }
					checked={ attributes.loop }
					onChange={ ( loop ) => setAttributes( { loop } ) }
				/>
			</PanelRow>
			<PanelRow>
				<ToggleControl
					label={ __( 'Drag free (no snapping)', 'the-slider' ) }
					checked={ attributes.dragFree }
					onChange={ ( dragFree ) => setAttributes( { dragFree } ) }
				/>
			</PanelRow>
			<PanelRow>
				<SelectControl
					label={ __( 'Contain scroll', 'the-slider' ) }
					value={ attributes.containScroll }
					options={ [
						{ label: __( 'Trim snaps', 'the-slider' ), value: 'trimSnaps' },
						{ label: __( 'Keep snaps', 'the-slider' ), value: 'keepSnaps' },
						{ label: __( 'None', 'the-slider' ), value: '' },
					] }
					onChange={ ( containScroll ) =>
						setAttributes( { containScroll } )
					}
				/>
			</PanelRow>
			<PanelRow>
				<ToggleControl
					label={ __( 'Slides to scroll: auto', 'the-slider' ) }
					checked={ attributes.slidesToScroll === 'auto' }
					onChange={ ( isAuto ) =>
						setAttributes( {
							slidesToScroll: isAuto ? 'auto' : 1,
						} )
					}
				/>
			</PanelRow>
			{ attributes.slidesToScroll !== 'auto' && (
				<PanelRow>
					<RangeControl
						label={ __( 'Slides to scroll', 'the-slider' ) }
						value={ Number( attributes.slidesToScroll ) }
						min={ 1 }
						max={ 10 }
						onChange={ ( slidesToScroll ) =>
							setAttributes( { slidesToScroll } )
						}
					/>
				</PanelRow>
			) }
			<PanelRow>
				<ToggleControl
					label={ __( 'Skip snaps', 'the-slider' ) }
					checked={ attributes.skipSnaps }
					onChange={ ( skipSnaps ) => setAttributes( { skipSnaps } ) }
				/>
			</PanelRow>
			<PanelRow>
				<RangeControl
					label={ __( 'Duration', 'the-slider' ) }
					help={ __( 'Scroll duration/momentum. Higher is slower.', 'the-slider' ) }
					value={ attributes.duration }
					min={ 1 }
					max={ 60 }
					onChange={ ( duration ) => setAttributes( { duration } ) }
				/>
			</PanelRow>
			<PanelRow>
				<RangeControl
					label={ __( 'Drag threshold (px)', 'the-slider' ) }
					value={ attributes.dragThreshold }
					min={ 0 }
					max={ 40 }
					onChange={ ( dragThreshold ) =>
						setAttributes( { dragThreshold } )
					}
				/>
			</PanelRow>
			<PanelRow>
				<RangeControl
					label={ __( 'Start slide', 'the-slider' ) }
					value={ attributes.startSnap }
					min={ 0 }
					max={ 20 }
					onChange={ ( startSnap ) => setAttributes( { startSnap } ) }
				/>
			</PanelRow>
			<PanelRow>
				<ToggleControl
					label={ __( 'Resize on content/viewport change', 'the-slider' ) }
					checked={ attributes.resize }
					onChange={ ( resize ) => setAttributes( { resize } ) }
				/>
			</PanelRow>
		</PanelBody>
	);
}
