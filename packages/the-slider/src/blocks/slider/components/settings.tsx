import { InspectorControls } from '@wordpress/block-editor';
import React from 'react';
import { CarouselPanel } from './carousel-panel';
import { AutoplayPanel } from './autoplay-panel';
import { AutoScrollPanel } from './auto-scroll-panel';
import { EffectsPanel } from './effects-panel';
import { BreakpointsPanel } from './breakpoints-panel';
import type { SliderBlockAttributes } from '../templates/edit';

export interface SettingsProps {
	readonly attributes: SliderBlockAttributes;
	readonly setAttributes: ( attrs: Partial< SliderBlockAttributes > ) => void;
}

export function Settings( { attributes, setAttributes }: SettingsProps ) {
	return (
		<InspectorControls>
			<CarouselPanel attributes={ attributes } setAttributes={ setAttributes } />
			<AutoplayPanel attributes={ attributes } setAttributes={ setAttributes } />
			<AutoScrollPanel attributes={ attributes } setAttributes={ setAttributes } />
			<EffectsPanel attributes={ attributes } setAttributes={ setAttributes } />
			<BreakpointsPanel attributes={ attributes } setAttributes={ setAttributes } />
		</InspectorControls>
	);
}
