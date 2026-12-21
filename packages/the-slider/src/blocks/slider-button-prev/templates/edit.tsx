import type { JSX } from 'react';
import React from 'react';
import {
	SliderButtonEdit,
	type SliderButtonAttributes,
} from '../../../shared/button-edit';

const defaultIcon = (
	<svg
		className="the-slider-button__icon"
		xmlns="http://www.w3.org/2000/svg"
		width="24"
		height="24"
		viewBox="0 0 24 24"
		aria-hidden="true"
	>
		<path
			fill="none"
			stroke="currentColor"
			strokeLinecap="square"
			strokeLinejoin="round"
			strokeWidth="2"
			d="M19.02 11.996H6.294M11.95 5.008 4.879 12.08l7.071 7.071"
		/>
	</svg>
);

export interface EditProps {
	readonly attributes: SliderButtonAttributes;
	readonly setAttributes: ( attrs: Partial< SliderButtonAttributes > ) => void;
}

export function Edit( { attributes, setAttributes }: EditProps ): JSX.Element {
	return (
		<SliderButtonEdit
			attributes={ attributes }
			setAttributes={ setAttributes }
			direction="prev"
			defaultIcon={ defaultIcon }
		/>
	);
}
