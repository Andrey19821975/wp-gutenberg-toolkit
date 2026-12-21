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
			d="M4.98 12.004h12.726m-5.656 6.988 7.071-7.072-7.071-7.071"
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
			direction="next"
			defaultIcon={ defaultIcon }
		/>
	);
}
